<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\ClinicUpdate;
use App\Models\BlockedDate; // ✅ ADDED

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $totalSlots = 10;

        // ✅ FIXED: Query CORRECT blocked_dates table
        $adminBlockedDates = BlockedDate::where('is_active', true)
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        $fullyBookedDates = DB::table('schedule')
            ->select('date')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['approved'])
            ->groupBy('date')
            ->havingRaw('COUNT(*) >= ?', [$totalSlots])
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        $blockedDates = array_unique(array_merge($adminBlockedDates, $fullyBookedDates));

        $today = Carbon::today()->toDateString();
        $slotsTaken = DB::table('schedule')
            ->whereDate('date', $today)
            ->whereRaw('LOWER(TRIM(status)) = ?', ['approved'])
            ->count();
        $slotsLeft = max(0, $totalSlots - $slotsTaken);

        $services = DB::table('services')->get();
        $updates = ClinicUpdate::latest()->take(5)->get();

        return view('dashboard', compact(
            'user', 'slotsTaken', 'slotsLeft', 'services', 
            'updates', 'blockedDates'
        ));
    }
}
