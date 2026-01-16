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
     * ======================
     * DASHBOARD
     * ======================
     */
    public function dashboard(Request $request)
    {
        $period = $request->get('period', 'month');

        $dateFilter = match ($period) {
            'today'        => [now()->startOfDay(), now()->endOfDay()],
            'week'         => [now()->startOfWeek(), now()->endOfWeek()],
            'month'        => [now()->startOfMonth(), now()->endOfMonth()],
            'year'         => [now()->startOfYear(), now()->endOfYear()],
            'last_year'    => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
            'last_month'   => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
            'quarter'      => [now()->startOfQuarter(), now()->endOfQuarter()],
            'last_quarter' => [now()->subQuarter()->startOfQuarter(), now()->subQuarter()->endOfQuarter()],
            default        => [now()->startOfMonth(), now()->endOfMonth()],
        };

        $currentRevenue = DB::table('pos_transactions')
            ->whereBetween('created_at', $dateFilter)
            ->sum('final_amount');

        $prevPeriodRevenue = DB::table('pos_transactions')
            ->whereBetween('created_at', [
                $dateFilter[0]->copy()->subYear(),
                $dateFilter[1]->copy()->subYear(),
            ])
            ->sum('final_amount');

        $revenueGrowth = $prevPeriodRevenue > 0
            ? (($currentRevenue - $prevPeriodRevenue) / $prevPeriodRevenue) * 100
            : 0;

        $totalTransactions = DB::table('pos_transactions')
            ->whereBetween('created_at', $dateFilter)
            ->count();

        $totalAppointments = DB::table('schedule')
            ->whereBetween('date', $dateFilter)
            ->count();

        $completedAppts = DB::table('schedule')
            ->whereBetween('date', $dateFilter)
            ->whereIn('status', ['done', 'completed'])
            ->count();

        $monthlyTrends = DB::table('pos_transactions')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as period, SUM(final_amount) as revenue')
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
    'period',
    'currentRevenue',
    'revenueGrowth',
    'totalTransactions',
    'totalAppointments',
    'completedAppts',
    'monthlyTrends',
    'prevPeriodRevenue',
    'topFrames' // <-- add this back
));

    }

    /**
     * ======================
     * USERS
     * ======================
     */
    public function users()
    {
        return view('admin.users', [
            'users' => DB::table('users')->get(),
        ]);
    }

    /**
     * ======================
     * UPCOMING APPOINTMENTS
     * (Approved / Confirmed ONLY)
     * ======================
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

        match ($range) {
            'today' => $query->whereDate('schedule.date', Carbon::today()),
            'this_week' => $query->whereBetween(
                'schedule.date',
                [Carbon::today(), Carbon::today()->endOfWeek()]
            ),
            'next_week' => $query->whereBetween(
                'schedule.date',
                [Carbon::today()->addWeek()->startOfWeek(), Carbon::today()->addWeek()->endOfWeek()]
            ),
            'this_month' => $query->whereBetween(
                'schedule.date',
                [Carbon::today(), Carbon::today()->endOfMonth()]
            ),
            'next_month' => $query->whereBetween(
                'schedule.date',
                [Carbon::today()->addMonth()->startOfMonth(), Carbon::today()->addMonth()->endOfMonth()]
            ),
            default => null,
        };

        return view('admin.appointments', [
            'appointments' => $query
                ->orderBy('schedule.date')
                ->orderBy('schedule.Time')
                ->get(),
        ]);
    }

    /**
     * ======================
     * SIMPLE VIEWS
     * ======================
     */
    public function pos()     { return view('admin.pos'); }
    public function frames()  { return view('admin.frames'); }

    /**
     * ======================
     * STATUS ACTIONS
     * (Used outside Pending)
     * ======================
     */
    public function markDone($id)
    {
        Schedule::findOrFail($id)->update(['status' => 'done']);
        return back()->with('success', 'Appointment marked as done.');
    }

    public function markNoShow($id)
    {
        Schedule::findOrFail($id)->update(['status' => 'did not attend']);
        return back()->with('success', 'Appointment marked as Did Not Attend.');
    }

    public function markCancelled($id)
    {
        Schedule::findOrFail($id)->update(['status' => 'cancelled']);
        return back()->with('success', 'Appointment cancelled.');
    }

    /**
     * ======================
     * REMINDER (SMS + EMAIL)
     * ======================
     */
    public function sendReminder($id)
    {
        $appointment = Schedule::findOrFail($id);
        $user = User::find($appointment->member_id);

        if (!$user) {
            return response()->json(['success' => false], 404);
        }

        $message = "🔔 EyeOpticare Reminder: Hello {$user->name}! "
                 . "Your appointment is on {$appointment->date} at {$appointment->Time}.";

        try {
            Mail::raw($message, fn ($m) =>
                $m->to($user->email)->subject('Appointment Reminder')
            );
        } catch (\Exception $e) {
            Log::warning($e->getMessage());
        }

        $phone = preg_replace('/^09/', '+639', $user->contact_number);

        Http::withHeaders([
            'x-api-key' => env('HTTPSMS_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.httpsms.com/v1/messages/send', [
            'from' => env('HTTPSMS_FROM_NUMBER'),
            'to' => $phone,
            'content' => $message,
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * ======================
     * HISTORY
     * ======================
     */
    public function history()
    {
        return view('admin.appointments.history', [
            'historyAppointments' => Schedule::whereIn('status', [
                'completed', 'cancelled', 'did not attend'
            ])->latest()->get(),
        ]);
    }

    /**
     * ======================
     * USER PROFILE
     * ======================
     */
    public function userShow($id)
    {
        $user = User::with([
            'appointments',
            'transactions.items.product',
        ])->findOrFail($id);

        return view('admin.users_show_table', [
            'user' => $user,
            'appointments' => $user->appointments,
            'transactions' => $user->transactions,
        ]);
    }
    /**
 * Pending appointments (SEPARATE VIEW)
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
// For approved appointments
public function approvedAppointments()
{
    $appointments = Schedule::whereIn('status', ['approved', 'confirmed'])
        ->orderBy('date')
        ->orderBy('Time')
        ->get();

    return view('admin.appointments.approved', compact('appointments'));
}

// For reschedule form
public function rescheduleForm($id)
{
    $appointment = Schedule::findOrFail($id);
    return view('admin.appointments.reschedule', compact('appointment'));
}


}
