<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\ClinicUpdate; // ✅ ADD THIS

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Redirect admin if they accidentally access this
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
            $blockedDates = DB::table('schedule')
        ->where(function($q) {
            $q->where('status', 'blocked')
            ->orWhereRaw('LOWER(TRIM(status)) = "approved"'); // optional: fully booked
        })
        ->pluck('date')
        ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
        ->toArray();

        // Today's date
        $today = Carbon::today()->toDateString();

        // Count today's approved appointments
        $slotsTaken = DB::table('schedule')
            ->whereDate('date', $today)
            ->whereRaw('LOWER(TRIM(status)) = ?', ['approved'])
            ->count();

        $totalSlots = 10;
        $slotsLeft = max(0, $totalSlots - $slotsTaken);

        $services = DB::table('services')->get();

        // ✅ FETCH CLINIC UPDATES FOR RIGHT SIDEBAR
        $updates = ClinicUpdate::latest()->take(5)->get();

        $brand = [
            "name" => "VisionCare Optical",
            "subtitle" => "Service Hours",
            "serviceHours" => "09:00 AM – 05:00 PM (Mon–Sat)",
        ];

        $quickReplies = [
            "I want to book an eye exam",
            "Do you sell prescription glasses?",
            "Tell me about contact lenses",
            "What are your store hours?",
        ];

        return view('dashboard', compact(
            'user',
            'slotsTaken',
            'slotsLeft',
            'services',
            'updates', // ✅ PASS TO VIEW
            'brand',
            'quickReplies',
            'blockedDates'
        ));
    }
}
