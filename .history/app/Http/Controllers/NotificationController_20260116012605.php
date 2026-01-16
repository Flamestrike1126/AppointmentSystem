<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\ClinicUpdate;        // ✅ MODEL (not Admin\ClinicUpdateController)
use App\Models\ClinicUpdateRead;    // ✅ MODEL
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class NotificationController extends Controller
{
    public function getNotifications()
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['notifications' => [], 'unread' => 0]);
        }

        // ✅ SCHEDULES
        $schedules = Schedule::where('member_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $statusContent = $item->status === 'pending' 
                    ? 'Your appointment is pending approval'
                    : ucfirst($item->status) . ': ' . ($item->date ?? '') . ' ' . ($item->Time ?? '') . ' ' . ($item->admin_comment ?? '');

                $scheduleDateTime = null;
                if ($item->date && $item->Time) {
                    try {
                        $scheduleDateTime = Carbon::parse($item->date . ' ' . $item->Time)->toISOString();
                    } catch (\Exception $e) {
                        $scheduleDateTime = null;
                    }
                }

                return (object) [
                    'id' => $item->id,
                    'title' => $item->client_name . ' Appointment',
                    'content' => $statusContent,
                    'created_at' => $item->created_at->toISOString(),
                    'is_read' => $item->is_read ?? 0,
                    'type' => 'schedule',
                    'status' => $item->status,
                    'schedule_date' => $item->date,
                    'schedule_time' => $item->Time,
                    'schedule_datetime' => $scheduleDateTime,
                ];
            });

        // ✅ CLINIC UPDATES - SAFE
        $clinicUpdates = collect();
        try {
            $clinicUpdates = ClinicUpdate::whereDoesntHave('reads', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                })
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($item) {
                    return (object) [
                        'id' => $item->id,
                        'title' => $item->title,
                        'content' => $item->content,
                        'created_at' => $item->created_at->toISOString(),
                        'is_read' => 0,
                        'type' => 'clinic_update',
                    ];
                });
        } catch (\Exception $e) {
            // Clinic updates fail silently
        }

        $notifications = collect()
            ->concat($schedules)
            ->concat($clinicUpdates)
            ->sortByDesc('created_at')
            ->values();

        return response()->json([
            'notifications' => $notifications,
            'unread' => $notifications->where('is_read', 0)->count()
        ]);
    }

    public function markAsRead(Request $request)
    {
        $request->validate(['id' => 'required|integer', 'type' => 'required|string']);
        $userId = Auth::id();

        try {
            if ($request->type === 'schedule') {
                Schedule::where('id', $request->id)->where('member_id', $userId)->update(['is_read' => 1]);
            } elseif ($request->type === 'clinic_update') {
                ClinicUpdateRead::firstOrCreate([
                    'clinic_update_id' => $request->id,
                    'user_id' => $userId,
                ], ['read_at' => now()]);
            }
        } catch (\Exception $e) {
            // Silently fail
        }

        return response()->json(['success' => true]);
    }

    public function clearAll()
{
    $userId = Auth::id();
    
    // ✅ Mark ALL schedules as read
    Schedule::where('member_id', $userId)->update(['is_read' => 1]);
    
    // ✅ Mark ALL clinic updates as read
    try {
        $unreadClinicUpdates = ClinicUpdate::whereDoesntHave('reads', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->pluck('id');

        foreach ($unreadClinicUpdates as $id) {
            ClinicUpdateRead::firstOrCreate([
                'clinic_update_id' => $id,
                'user_id' => $userId,
            ], ['read_at' => now()]);
        }
    } catch (\Exception $e) {
        // Fail silently
    }

    return response()->json(['success' => true]);
}


    public function clearOne(Request $request)
    {
        $userId = Auth::id();
        $id = $request->input('id');
        $type = $request->input('type');

        if (!$id || !$type) {
            return response()->json(['success' => false], 400);
        }

        try {
            if ($type === 'schedule') {
                Schedule::where('id', $id)->where('member_id', $userId)->update(['is_read' => 1]);
            } elseif ($type === 'clinic_update') {
                ClinicUpdateRead::firstOrCreate([
                    'clinic_update_id' => $id,
                    'user_id' => $userId,
                ], ['read_at' => now()]);
            }
        } catch (\Exception $e) {
            // Silently fail
        }

        return response()->json(['success' => true]);
    }
}
