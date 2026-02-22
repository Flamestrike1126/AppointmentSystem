<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Schedule;
use App\Models\PosTransaction;
use App\Models\StockMovement;


class AdminController extends Controller
{
    /**
     * Dashboard
     */
    public function dashboard(Request $request)
    {
        $period = $request->get('period', 'month');
        
        $dateFilter = match($period) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            'last_year' => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
            'last_month' => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            'quarter' => [now()->startOfQuarter(), now()->endOfQuarter()],
            'last_quarter' => [now()->subQuarter()->startOfQuarter(), now()->subQuarter()->endOfQuarter()],
            default => [now()->startOfMonth(), now()->endOfMonth()]
        };

        $currentRevenue = DB::table('pos_transactions')
            ->whereBetween('created_at', $dateFilter)
            ->sum('final_amount');

        $prevPeriodRevenue = DB::table('pos_transactions')
            ->whereBetween('created_at', [
                $dateFilter[0]->copy()->subYear(),
                $dateFilter[1]->copy()->subYear()
            ])
            ->sum('final_amount');

        $revenueGrowth = $prevPeriodRevenue > 0 ? (($currentRevenue - $prevPeriodRevenue) / $prevPeriodRevenue) * 100 : 0;

        $totalTransactions = DB::table('pos_transactions')->whereBetween('created_at', $dateFilter)->count();
        $totalAppointments = DB::table('schedule')->whereBetween('date', $dateFilter)->count();
        $completedAppts = DB::table('schedule')->whereBetween('date', $dateFilter)->whereIn('status', ['done', 'completed'])->count();

        $revenueFrames = DB::table('pos_transaction_items as pti')
            ->join('frames', 'pti.product_id', '=', 'frames.id')
            ->whereBetween('pti.created_at', $dateFilter)
            ->sum(DB::raw('pti.quantity * pti.price')) ?? 0;

        $revenueLenses = DB::table('pos_transaction_items as pti')
            ->join('lenses', 'pti.product_id', '=', 'lenses.id')
            ->whereBetween('pti.created_at', $dateFilter)
            ->sum(DB::raw('pti.quantity * pti.price')) ?? 0;

        $revenueServices = $currentRevenue - $revenueFrames - $revenueLenses;

        $monthlyTrends = DB::table('pos_transactions')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as period, SUM(final_amount) as revenue, COUNT(*) as txns')
            ->where('created_at', '>=', now()->subYear())
            ->groupBy('period')
            ->orderBy('period')
            ->pluck('revenue', 'period')
            ->toArray();

        $topFrames = DB::table('pos_transaction_items as pti')
            ->join('frames', 'pti.product_id', '=', 'frames.id')
            ->whereBetween('pti.created_at', $dateFilter)
            ->selectRaw('frames.brand, SUM(pti.quantity) as units_sold')
            ->groupBy('frames.id', 'frames.brand')
            ->orderByDesc('units_sold')
            ->limit(5)
            ->get();

        $lowStockThreshold = max(0, (int) config('inventory.low_stock_threshold', 10));

        $lowStockFrames = DB::table('frames')
            ->select('id', 'brand', 'type', 'quantity')
            ->where('quantity', '<=', $lowStockThreshold)
            ->orderBy('quantity')
            ->orderBy('brand')
            ->limit(10)
            ->get()
            ->map(function ($row) {
                $row->item_type = 'frame';
                $row->label = trim(($row->brand ?? '') . ' - ' . ($row->type ?? ''), ' -');
                return $row;
            });

        $lowStockLenses = DB::table('lenses')
            ->select('id', 'brand', 'type', 'quantity')
            ->where('quantity', '<=', $lowStockThreshold)
            ->orderBy('quantity')
            ->orderBy('brand')
            ->limit(10)
            ->get()
            ->map(function ($row) {
                $row->item_type = 'lens';
                $row->label = trim(($row->brand ?? '') . ' - ' . ($row->type ?? ''), ' -');
                return $row;
            });

        $lowStockItems = $lowStockFrames
            ->concat($lowStockLenses)
            ->sortBy('quantity')
            ->values();

        $lowStockCount = $lowStockItems->count();
        $criticalStockCount = $lowStockItems->where('quantity', '<=', 0)->count();

        return view('admin.dashboard', compact(
            'period', 'dateFilter', 'currentRevenue', 'revenueGrowth', 'totalTransactions',
            'totalAppointments', 'completedAppts', 'revenueFrames', 'revenueLenses', 
            'revenueServices', 'monthlyTrends', 'topFrames', 'prevPeriodRevenue',
            'lowStockThreshold', 'lowStockItems', 'lowStockCount', 'criticalStockCount'
        ));
    }

    public function transactions(Request $request)
    {
        $search = trim((string) $request->get('q', ''));
        $method = (string) $request->get('method', 'all');
        $status = (string) $request->get('status', 'all');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $query = PosTransaction::query()
            ->with(['user', 'items'])
            ->withCount('items')
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                    ->orWhere('reference_code', 'like', '%' . $search . '%')
                    ->orWhere('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('customer_email', 'like', '%' . $search . '%')
                    ->orWhere('customer_phone', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($method !== 'all') {
            $query->where('payment_method', $method);
        }

        if ($status !== 'all') {
            $query->where('payment_status', $status);
        }

        if (!empty($dateFrom)) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if (!empty($dateTo)) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $transactions = $query->paginate(20)->withQueryString();

        return view('admin.transactions.index', compact(
            'transactions',
            'search',
            'method',
            'status',
            'dateFrom',
            'dateTo'
        ));
    }

    public function stockHistory(Request $request)
    {
        $search = trim((string) $request->get('q', ''));
        $source = (string) $request->get('source', 'all');
        $movement = (string) $request->get('movement', 'all');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $query = StockMovement::query()
            ->with('actor')
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', '%' . $search . '%')
                    ->orWhere('reason', 'like', '%' . $search . '%')
                    ->orWhere('reference_id', 'like', '%' . $search . '%');
            });
        }

        if ($source !== 'all') {
            $query->where('source_table', $source);
        }

        if ($movement !== 'all') {
            $query->where('movement_type', $movement);
        }

        if (!empty($dateFrom)) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if (!empty($dateTo)) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $movements = $query->paginate(25)->withQueryString();

        return view('admin.stock_history.index', compact(
            'movements',
            'search',
            'source',
            'movement',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Users list
     */
    public function users()
    {
        $users = DB::table('users')->get();
        return view('admin.users', compact('users'));
    }

    /**
     * UPCOMING APPOINTMENTS ONLY
     */
    public function appointments(Request $request)
{
    $range = $request->get('range', 'all');
    $statusNormSql = "REPLACE(REPLACE(LOWER(TRIM(COALESCE(schedule.status, ''))), '_', ' '), '-', ' ')";

    $query = DB::table('schedule')
        ->leftJoin('users', 'schedule.member_id', '=', 'users.id')
        ->select(
            'schedule.*',
            'users.name as user_name',
            'users.email as user_email',
            'users.contact_number as user_phone'
        );

    // Exclude closed/finalized appointments from "All Appointments".
    $query->where(function ($q) {
        $q->whereNull('schedule.status')
          ->orWhereRaw(
              "REPLACE(REPLACE(LOWER(TRIM(COALESCE(schedule.status, ''))), '_', ' '), '-', ' ') NOT IN (?, ?, ?, ?, ?, ?)",
              ['completed', 'cancelled', 'declined', 'did not attend', 'no show', 'done']
          );
    });

    /*
    |--------------------------------------------------------------------------
    | BASE RULE:
    | - ALWAYS show APPROVED (any date)
    | - Show others only if date >= today
    |--------------------------------------------------------------------------
    */
    $query->where(function ($q) use ($statusNormSql) {
        $q->whereRaw("{$statusNormSql} IN (?, ?)", ['approved', 'confirmed'])
          ->orWhereDate('schedule.date', '>=', Carbon::today());
    });

    /*
    |--------------------------------------------------------------------------
    | DATE RANGE FILTERS (OPTIONAL)
    |--------------------------------------------------------------------------
    */
    if ($range !== 'all') {
        switch ($range) {
            case 'today':
                $query->whereDate('schedule.date', Carbon::today());
                break;

            case 'this_week':
    $query->whereBetween('schedule.date', [
        Carbon::today()->startOfWeek(),
        Carbon::today()->endOfWeek()
    ]);
    break;


            case 'next_week':
                $query->whereBetween('schedule.date', [
                    Carbon::today()->addWeek()->startOfWeek(),
                    Carbon::today()->addWeek()->endOfWeek()
                ]);
                break;

            case 'this_month':
    $query->whereBetween('schedule.date', [
        Carbon::today()->startOfMonth(),
        Carbon::today()->endOfMonth()
    ]);
    break;


            case 'next_month':
                $query->whereBetween('schedule.date', [
                    Carbon::today()->addMonth()->startOfMonth(),
                    Carbon::today()->addMonth()->endOfMonth()
                ]);
                break;
        }
    }

    $appointments = $query
        ->orderBy('schedule.date', 'desc')
        ->orderBy('schedule.Time', 'desc')
        ->get();

    // Slots logic (unchanged)
    $today = Carbon::today()->toDateString();
    $slotsTaken = DB::table('schedule')
    ->where('date', $today)
    ->whereIn('status', ['pending','approved'])
    ->where('payment_status', 'paid')
    ->count();


    $totalSlots = 10;
    $slotsLeft = max(0, $totalSlots - $slotsTaken);

    return view('admin.appointments', compact(
        'appointments', 'slotsTaken', 'slotsLeft', 'totalSlots'
    ));
}


    /**
     * Approved appointments (NEW method)
     */
    public function approvedAppointments()
    {
        $appointments = DB::table('schedule')
            ->leftJoin('users', 'schedule.member_id', '=', 'users.id')
            ->select(
                'schedule.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.contact_number as user_phone'
            )
            ->whereIn('schedule.status', ['approved', 'confirmed'])
            ->orderBy('schedule.date')
            ->orderBy('schedule.Time')
            ->get();

        return view('admin.appointments.approved', compact('appointments'));
    }

    /**
     * Pending appointments
     */
    public function pendingAppointments()
    {
        $appointments = DB::table('schedule')
            ->leftJoin('users', 'schedule.member_id', '=', 'users.id')
            ->select(
                'schedule.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.contact_number as user_phone'
            )
            ->where('schedule.status', 'pending')
            ->where('schedule.payment_status', 'paid')

            ->orderBy('schedule.created_at', 'desc')
            ->get();

        return view('admin.appointments.pending', compact('appointments'));
    }

    /**
     * Appointment actions
     */
    public function markDone($id)
    {
        return $this->updateStatusInternal($id, 'completed');
    }

    public function markNoShow($id)
    {
        return $this->updateStatusInternal($id, 'did_not_attend');
    }

    public function markCancelled($id)
    {
        return $this->updateStatusInternal($id, 'cancelled');
    }

    public function rescheduleForm($id)
    {
        $appointment = Schedule::findOrFail($id);
        return redirect()->route('admin.appointments')->with('info', 'Reschedule feature not implemented yet.');
    }

   public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|string|in:completed,cancelled,declined,approved,pending,reschedule_requested,rescheduled,did_not_attend,no-show,done',
        'requester' => 'nullable|string|in:user,admin',
        'reason' => 'nullable|string|max:255',
        'notes' => 'nullable|string|max:500',
    ]);

    try {
        $appointment = Schedule::findOrFail($id);
        $status = $this->normalizeAppointmentStatus($request->status);
        $currentStatus = $this->normalizeAppointmentStatus((string) $appointment->status);

        if ($this->isFinalAppointmentStatus($currentStatus) && $status !== $currentStatus) {
            return response()->json([
                'success' => false,
                'message' => 'This appointment is finalized and can no longer be changed.'
            ], 422);
        }

        if (!$this->canTransitionAppointmentStatus($currentStatus, $status)) {
            return response()->json([
                'success' => false,
                'message' => "Invalid status transition: {$currentStatus} to {$status}."
            ], 422);
        }

        // ✅ BLOCK APPROVAL IF NOT PAID
        if ($status === 'approved' && !in_array((string) $appointment->payment_status, ['paid', 'verified'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot approve. Payment is not confirmed yet.'
            ], 422);
        }

        $statusComment = ucwords(str_replace('_', ' ', $status)) . ' by admin - ' . now()->format('M d, Y H:i');
        $requesterForStatus = null;
        $reasonForStatus = null;
        $notesForStatus = null;

        $declineTypeUpdate = null;
        if (in_array($status, ['cancelled', 'reschedule_requested'], true)) {
            $requester = strtolower(trim((string) $request->input('requester', '')));
            $reason = trim((string) $request->input('reason', ''));
            $notes = trim((string) $request->input('notes', ''));

            if (!in_array($requester, ['user', 'admin'], true) || $reason === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select who requested this and provide a reason.'
                ], 422);
            }

            $requesterForStatus = $requester;
            $reasonForStatus = $reason;
            $notesForStatus = $notes;
            $requestedByLabel = $requester === 'admin' ? 'admin' : 'user';
            $statusLabel = $status === 'cancelled' ? 'Cancelled' : 'Reschedule requested';
            $statusComment = $statusLabel . " ({$requestedByLabel} request): {$reason}";
            if ($notes !== '') {
                $statusComment .= ' | Notes: ' . $notes;
            }

            if ($status === 'cancelled') {
                $declineTypeUpdate = $requester === 'admin' ? 'clinic_fault' : null;
            }
        }

        $shouldNotifyAdminRequested = false;
        if (in_array($status, ['cancelled', 'reschedule_requested'], true)) {
            $requester = strtolower(trim((string) $request->input('requester', '')));
            $shouldNotifyAdminRequested = ($requester === 'admin');
        }

        $updateData = [
            'status' => $status,
            'is_read' => 0,
            'admin_comment' => $statusComment
        ];
        if (!is_null($declineTypeUpdate) || $status === 'cancelled') {
            $updateData['decline_type'] = $declineTypeUpdate;
        }
        if ($status === 'reschedule_requested') {
            $updateData['reschedule_reason'] = $reasonForStatus;
            $updateData['reschedule_notes'] = $notesForStatus !== '' ? $notesForStatus : null;
            $updateData['reschedule_requested_at'] = now();

            if ($requesterForStatus === 'admin') {
                // Admin-requested reschedule is a prompt for user to pick a new slot.
                $updateData['reschedule_date'] = null;
                $updateData['reschedule_time'] = null;
            }
        }
        $appointment->update($updateData);

        if ($shouldNotifyAdminRequested) {
            $user = User::find($appointment->member_id);
            if ($user) {
                $this->sendInstantNotification(
                    $user,
                    $status,
                    $appointment->date,
                    $appointment->Time,
                    $statusComment
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'data' => [
                'status' => $status,
                'display_text' => ucwords(str_replace(['-', '_'], ' ', $status))
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update status'
        ], 500);
    }
}



    /**
     * Approve / Decline appointments
     */
    public function approve($id)
    {
        return $this->updateStatusInternal($id, 'approved');
        
    }

    public function decline(Request $request, $id)
    {
        $request->validate([
            'admin_comment' => 'required|string|max:255'
        ]);

        $appointment = Schedule::findOrFail($id);
        $currentStatus = $this->normalizeAppointmentStatus((string) $appointment->status);
        if ($this->isFinalAppointmentStatus($currentStatus) && $currentStatus !== 'declined') {
            return redirect()->back()->with('error', 'This appointment is finalized and can no longer be changed.');
        }
        if (!$this->canTransitionAppointmentStatus($currentStatus, 'declined')) {
            return redirect()->back()->with('error', "Invalid status transition: {$currentStatus} to declined.");
        }

        $appointment->status = 'declined';
        $appointment->admin_comment = $request->admin_comment;
        $appointment->is_read = 1;
        $appointment->save();

        $user = User::find($appointment->member_id);
        if ($user) {
            $this->sendInstantNotification($user, 'declined', $appointment->date, $appointment->Time);
        }

        return redirect()->back()->with('success', 'Appointment declined: ' . $request->admin_comment);
    }

    private function updateStatusInternal($id, $status)
{
    if ($status === 'rejected') {
        $status = 'declined';
    }
    $status = $this->normalizeAppointmentStatus($status);

    $appointment = Schedule::findOrFail($id);
    $currentStatus = $this->normalizeAppointmentStatus((string) $appointment->status);

    if ($this->isFinalAppointmentStatus($currentStatus) && $status !== $currentStatus) {
        return redirect()->back()->with('error', 'This appointment is finalized and can no longer be changed.');
    }

    if (!$this->canTransitionAppointmentStatus($currentStatus, $status)) {
        return redirect()->back()->with('error', "Invalid status transition: {$currentStatus} to {$status}.");
    }

    // ✅ BLOCK APPROVAL IF NOT PAID (PayMongo)
    if ($status === 'approved') {
        if (!in_array((string) $appointment->payment_status, ['paid', 'verified'], true)) {
            return redirect()->back()->with('error', '❌ Cannot approve. Payment is not confirmed yet.');
        }
    }

    $appointment->status = $status;
    $appointment->is_read = 1;
    $appointment->admin_comment = ucwords(str_replace('_', ' ', $status)) . ' by admin';
    $appointment->save();

    $user = User::find($appointment->member_id);
    if ($user) {
        $this->sendInstantNotification($user, $status, $appointment->date, $appointment->Time);
    }

    return redirect()->back()->with('success', 'Appointment updated successfully.');
}



    private function sendInstantNotification($user, $type, $appointmentDate, $appointmentTime, ?string $reasonOverride = null)
    {
        $appointment = Schedule::where('member_id', $user->id)
            ->where('date', $appointmentDate)
            ->where('Time', $appointmentTime)
            ->first();
        $reason = $reasonOverride ?? $appointment?->admin_comment ?? null;

        switch ($type) {
            case 'approved':
                $subject = '✅ Appointment Approved';
                $message = "Hello {$user->name}, your appointment is APPROVED!\n📅 {$appointmentDate}\n🕒 {$appointmentTime}";
                break;
            case 'declined':
                $subject = '❌ Appointment Declined';
                $reasonText = $reason ? "\n\nReason: {$reason}" : '';
                $message = "Hello {$user->name}, your appointment was declined.{$reasonText}\n📅 {$appointmentDate}\n🕒 {$appointmentTime}";
                break;
            case 'completed':
            case 'done':
                $subject = 'Appointment Completed';
                $message = "Hello {$user->name}, thank you for visiting EyeOpticare!";
                break;
            case 'cancelled':
                $subject = 'Appointment Cancelled';
                $reasonText = $reason ? "\nReason: {$reason}" : '';
                $message = "Hello {$user->name}, we sincerely apologize for the inconvenience. Your appointment has been cancelled by the clinic/admin.{$reasonText}\n📅 {$appointmentDate}\n🕒 {$appointmentTime}\n\nPolicy options:\n1) You may request reschedule (subject to availability).\n2) If already paid, you may request refund and claim it in-clinic after admin approval.\n\nPlease message us if you need help.";
                break;
            case 'reschedule_requested':
                $subject = 'Reschedule Requested by Clinic';
                $reasonText = $reason ? "\nReason: {$reason}" : '';
                $message = "Hello {$user->name}, we sincerely apologize for the inconvenience. The clinic/admin requested to reschedule your appointment.{$reasonText}\n📅 {$appointmentDate}\n🕒 {$appointmentTime}\n\nPolicy options:\n1) You may confirm and reschedule to a new available slot.\n2) If already paid and you prefer not to proceed, you may request refund and claim it in-clinic after admin approval.\n\nPlease message us so we can assist you right away.";
                break;
            default:
                return;
        }

        try {
            Mail::raw($message, fn($mail) => $mail->to($user->email)->subject($subject));
        } catch (\Exception $e) {
            Log::error('Email failed: ' . $e->getMessage());
        }

        $phone = $user->contact_number;
        $this->sendHttpsms($phone, $message, [
            'source' => 'sendInstantNotification',
            'user_id' => $user->id ?? null,
            'type' => $type,
        ]);
    }

    /**
     * Appointment history
     */
    public function history(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));
        $paymentStatusFilter = trim((string) $request->query('payment_status', 'all'));
        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));

        $statusNormSql = "REPLACE(REPLACE(LOWER(TRIM(COALESCE(status, ''))), '_', ' '), '-', ' ')";
        $historyQuery = Schedule::query()
            ->where(function ($q) {
                $q->whereRaw(
                    "REPLACE(REPLACE(LOWER(TRIM(COALESCE(status, ''))), '_', ' '), '-', ' ') IN (?, ?, ?, ?, ?, ?)",
                    ['completed', 'cancelled', 'did not attend', 'declined', 'no show', 'done']
                )
                  ->orWhereIn('payment_status', ['refunded', 'refund_claim_expired']);
            });

        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $statusAliases = $this->statusAliasesForHistory($this->normalizeAppointmentStatus($statusFilter));
            $placeholders = implode(', ', array_fill(0, count($statusAliases), '?'));
            $historyQuery->whereRaw("{$statusNormSql} IN ({$placeholders})", $statusAliases);
        }

        if ($paymentStatusFilter !== '' && $paymentStatusFilter !== 'all') {
            $historyQuery->where('payment_status', $paymentStatusFilter);
        }

        if ($dateFrom !== '') {
            $historyQuery->whereDate('updated_at', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $historyQuery->whereDate('updated_at', '<=', $dateTo);
        }

        if ($q !== '') {
            $historyQuery->where(function ($sub) use ($q) {
                $sub->where('client_name', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%')
                    ->orWhere('phone_number', 'like', '%' . $q . '%')
                    ->orWhere('reference_code', 'like', '%' . $q . '%')
                    ->orWhere('admin_comment', 'like', '%' . $q . '%')
                    ->orWhere('status', 'like', '%' . $q . '%')
                    ->orWhere('payment_status', 'like', '%' . $q . '%');
            });
        }

        $historyAppointments = $historyQuery
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.appointments.history', compact(
            'historyAppointments',
            'q',
            'statusFilter',
            'paymentStatusFilter',
            'dateFrom',
            'dateTo'
        ));
    }

    private function normalizeAppointmentStatus(?string $status): string
    {
        $value = strtolower(trim((string) $status));
        $value = str_replace('-', ' ', $value);

        return match ($value) {
            'done', 'completed' => 'completed',
            'cancelled', 'canceled' => 'cancelled',
            'declined', 'rejected' => 'declined',
            'no show', 'did not attend', 'did_not_attend' => 'did_not_attend',
            'rescheduled', 'reschedule requested', 'reschedule_requested' => 'reschedule_requested',
            'approved', 'confirmed' => 'approved',
            default => $value === '' ? 'pending' : str_replace(' ', '_', $value),
        };
    }

    private function isFinalAppointmentStatus(string $status): bool
    {
        return in_array($status, ['completed', 'cancelled', 'declined', 'did_not_attend'], true);
    }

    private function canTransitionAppointmentStatus(string $from, string $to): bool
    {
        if ($from === $to) {
            return true;
        }

        $allowed = [
            'pending' => ['approved', 'cancelled', 'declined', 'reschedule_requested'],
            'approved' => ['completed', 'cancelled', 'declined', 'did_not_attend', 'reschedule_requested'],
            'reschedule_requested' => ['approved', 'cancelled', 'declined'],
            'completed' => [],
            'cancelled' => [],
            'declined' => [],
            'did_not_attend' => [],
        ];

        return in_array($to, $allowed[$from] ?? [], true);
    }

    private function statusAliasesForHistory(string $normalizedStatus): array
    {
        return match ($normalizedStatus) {
            'completed' => ['completed', 'done'],
            'did_not_attend' => ['did not attend', 'no show'],
            default => [str_replace('_', ' ', $normalizedStatus)],
        };
    }

    public function userShow($id)
    {
        $user = User::with(['appointments.doctor', 'transactions.items.product', 'transactions.doctor'])->findOrFail($id);
        $appointments = $user->appointments()->latest()->get();
        $transactions = $user->transactions()->with('items.product')->latest()->get();
        return view('admin.users_show_table', compact('user', 'appointments', 'transactions'));
    }
    public function sendReminder($id)
{
    try {
        $appt = Schedule::findOrFail($id);

        // ✅ get email/phone/name from schedule table first, then fallback to users
        $user = $appt->member_id ? User::find($appt->member_id) : null;

        $name  = $appt->client_name ?? $user?->name ?? 'Customer';
        $email = $appt->email ?? $user?->email;
        $phone = $appt->phone_number ?? $user?->contact_number;

        $date = Carbon::parse($appt->date)->format('M d, Y');

        // safe time formatting
        try {
            $time = Carbon::parse($appt->date . ' ' . $appt->Time)->format('g:i A');
        } catch (\Throwable $e) {
            $time = (string) $appt->Time;
        }

        $subject = "⏰ Appointment Reminder";
        $message = "Hello {$name}, this is a reminder that you have an appointment.\n📅 {$date}\n🕒 {$time}";

        // ✅ EMAIL
        if (!empty($email)) {
            Mail::raw($message, fn($mail) => $mail->to($email)->subject($subject));
        }

        // ✅ SMS
        $this->sendHttpsms($phone, $message, [
            'source' => 'sendReminder',
            'schedule_id' => $appt->id ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reminder sent successfully.'
        ]);
    } catch (\Throwable $e) {
        Log::error("Manual reminder failed: " . $e->getMessage());

        return response()->json([
            'success' => false,
            'error' => 'Failed to send reminder: ' . $e->getMessage()
        ], 500);
    }
    }

    private function sendHttpsms(?string $rawPhone, string $message, array $context = []): void
    {
        $to = $this->normalizeSmsPhone($rawPhone);
        $from = trim((string) env('HTTPSMS_FROM_NUMBER'));

        if (!$to) {
            Log::warning('HTTPSMS skipped: invalid recipient phone', array_merge($context, [
                'raw_phone' => $rawPhone,
            ]));
            return;
        }

        if ($from === '') {
            Log::error('HTTPSMS skipped: missing HTTPSMS_FROM_NUMBER', array_merge($context, [
                'to' => $to,
            ]));
            return;
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => env('HTTPSMS_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.httpsms.com/v1/messages/send', [
                'from' => $from,
                'to' => $to,
                'content' => $message,
            ]);

            if (!$response->successful()) {
                Log::error('HTTPSMS failed', array_merge($context, [
                    'to' => $to,
                    'from' => $from,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]));
                return;
            }

            Log::info('HTTPSMS accepted', array_merge($context, [
                'to' => $to,
                'from' => $from,
                'status' => $response->status(),
            ]));
        } catch (\Throwable $e) {
            Log::error('HTTPSMS exception: ' . $e->getMessage(), array_merge($context, [
                'to' => $to,
                'from' => $from,
            ]));
        }
    }

    private function normalizeSmsPhone(?string $rawPhone): ?string
    {
        if (!$rawPhone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $rawPhone);
        if (!$digits) {
            return null;
        }

        if (preg_match('/^09\d{9}$/', $digits)) {
            return '+63' . substr($digits, 1);
        }

        if (preg_match('/^9\d{9}$/', $digits)) {
            return '+63' . $digits;
        }

        if (preg_match('/^63\d{10}$/', $digits)) {
            return '+' . $digits;
        }

        return null;
    }


    
}
