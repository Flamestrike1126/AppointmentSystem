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

        return view('admin.dashboard', compact(
            'period', 'dateFilter', 'currentRevenue', 'revenueGrowth', 'totalTransactions',
            'totalAppointments', 'completedAppts', 'revenueFrames', 'revenueLenses', 
            'revenueServices', 'monthlyTrends', 'topFrames', 'prevPeriodRevenue'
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
        $query = DB::table('schedule')
            ->leftJoin('users', 'schedule.member_id', '=', 'users.id')
            ->select(
                'schedule.*',
                'users.name as user_name',
                'users.email as user_email',
                'users.contact_number as user_phone'
            )
            ->whereIn('schedule.status', ['approved', 'confirmed'])
            ->whereDate('schedule.date', '>=', Carbon::today());

        $range = $request->get('range');
        switch ($range) {
            case 'today':
                $query->whereDate('schedule.date', Carbon::today());
                break;
            case 'this_week':
                $query->whereBetween('schedule.date', [Carbon::today(), Carbon::today()->endOfWeek()]);
                break;
            case 'next_week':
                $query->whereBetween('schedule.date', [Carbon::today()->addWeek()->startOfWeek(), Carbon::today()->addWeek()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereBetween('schedule.date', [Carbon::today(), Carbon::today()->endOfMonth()]);
                break;
            case 'next_month':
                $query->whereBetween('schedule.date', [Carbon::today()->addMonth()->startOfMonth(), Carbon::today()->addMonth()->endOfMonth()]);
                break;
            case 'all':
            default:
                break;
        }

        $appointments = $query->orderBy('schedule.date', 'asc')->orderBy('schedule.Time', 'asc')->get();

        $today = Carbon::today()->toDateString();
        $slotsTaken = DB::table('schedule')->where('date', $today)->where('status', 'approved')->count();
        $totalSlots = 10;
        $slotsLeft = max(0, $totalSlots - $slotsTaken);

        return view('admin.appointments', compact('appointments', 'slotsTaken', 'slotsLeft', 'totalSlots'));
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
            ->orderBy('schedule.created_at', 'desc')
            ->get();

        return view('admin.appointments.pending', compact('appointments'));
    }

    /**
     * Appointment actions
     */
    public function markDone($id)
    {
        $appointment = Schedule::findOrFail($id);
        $appointment->status = 'done';
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment marked as done.');
    }

    public function markNoShow($id)
    {
        $appointment = Schedule::findOrFail($id);
        $appointment->status = 'did not attend';
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment marked as Did Not Attend.');
    }

    public function markCancelled($id)
    {
        $appointment = Schedule::findOrFail($id);
        $appointment->status = 'cancelled';
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment cancelled.');
    }

    public function rescheduleForm($id)
    {
        $appointment = Schedule::findOrFail($id);
        return redirect()->route('admin.appointments')->with('info', 'Reschedule feature not implemented yet.');
    }

    public function updateStatus(Request $request, $id)
    {
        $appointment = Schedule::findOrFail($id);
        $appointment->status = $request->status;
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment status updated successfully.');
    }

    /**
     * Approve / Decline appointments
     */
    public function approve($id)
    {
        return $this->updateStatusInternal($id, 'approved');
        return redirect()->back()->with('success', 'Appointment updated successfully.');

    }

    public function decline(Request $request, $id)
    {
        $request->validate([
            'admin_comment' => 'required|string|max:255'
        ]);

        $appointment = Schedule::findOrFail($id);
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
        if ($status === 'rejected') $status = 'declined';

        $appointment = Schedule::findOrFail($id);
        $appointment->status = $status;
        $appointment->is_read = 1;
        $appointment->admin_comment = ucfirst($status) . ' by admin';
        $appointment->save();

        $user = User::find($appointment->member_id);
        if ($user) {
            $this->sendInstantNotification($user, $status, $appointment->date, $appointment->Time);
        }

        return redirect()->back()->with('success', 'Appointment updated successfully.');
    }

    private function sendInstantNotification($user, $type, $appointmentDate, $appointmentTime)
    {
        $appointment = Schedule::where('member_id', $user->id)
            ->where('date', $appointmentDate)
            ->where('Time', $appointmentTime)
            ->first();
        $reason = $appointment?->admin_comment ?? null;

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
            case 'done':
                $subject = 'Appointment Completed';
                $message = "Hello {$user->name}, thank you for visiting EyeOpticare!";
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
        if (preg_match('/^09\d{9}$/', $phone)) $phone = '+63' . substr($phone, 1);

        try {
            Http::withHeaders([
                'x-api-key' => env('HTTPSMS_API_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.httpsms.com/v1/messages/send', [
                'from' => env('HTTPSMS_FROM_NUMBER'),
                'to' => $phone,
                'content' => $message,
            ]);
        } catch (\Exception $e) {
            Log::error('SMS failed: ' . $e->getMessage());
        }
    }

    /**
     * Appointment history
     */
    public function history()
    {
        $historyAppointments = Schedule::whereIn('status', [
            'completed', 'cancelled', 'did not attend'
        ])->orderBy('updated_at', 'desc')->get();

        return view('admin.appointments.history', compact('historyAppointments'));
    }

    public function userShow($id)
    {
        $user = User::with(['appointments.doctor', 'transactions.items.product', 'transactions.doctor'])->findOrFail($id);
        $appointments = $user->appointments()->latest()->get();
        $transactions = $user->transactions()->with('items.product')->latest()->get();
        return view('admin.users_show_table', compact('user', 'appointments', 'transactions'));
    }

    /**
     * Send reminder (SMS + Email)
     */
    public function sendReminder($id)
    {
        try {
            $appointment = Schedule::findOrFail($id);
            $user = User::find($appointment->member_id);

            if (!$user) {
                return response()->json(['success' => false, 'error' => 'User not found'], 404);
            }

            $message = "🔔 EyeOpticare Reminder: Hello {$user->name}! Your appointment is on {$appointment->date} at {$appointment->Time}. Please arrive 10 mins early. Thank you!";

            try {
                Mail::raw($message, fn($mail) => $mail->to($user->email)->subject('🔔 Appointment Reminder'));
            } catch (\Exception $e) {
                Log::warning('Reminder email failed: ' . $e->getMessage());
            }

            $phone = $user->contact_number;
            if (preg_match('/^09\d{9}$/', $phone)) $phone = '+63' . substr($phone, 1);

            $response = Http::withHeaders([
                'x-api-key' => env('HTTPSMS_API_KEY'),
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.httpsms.com/v1/messages/send', [
                'from' => env('HTTPSMS_FROM_NUMBER'),
                'to' => $phone,
                'content' => $message,
            ]);

            Log::info('HTTPSMS Request', [
                'appointment_id' => $id,
                'phone' => $phone,
                'status_code' => $response->status(),
                'response_body' => $response->body(),
            ]);

            if ($response->successful()) {
                $appointment->admin_comment = ($appointment->admin_comment ?? '') . ' | Reminder: ' . now();
                $appointment->save();
                return response()->json(['success' => true, 'message' => '✅ Reminder sent to ' . $phone]);
            } else {
                return response()->json(['success' => false, 'error' => 'SMS failed: ' . $response->status() . ' - ' . $response->body()], 500);
            }

        } catch (\Exception $e) {
            Log::error('Reminder exception: ' . $e->getMessage(), ['appointment_id' => $id ?? 'unknown', 'trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
}
