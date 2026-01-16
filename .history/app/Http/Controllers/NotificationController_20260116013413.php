<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\ClinicUpdate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

    // ✅ SCHEDULES (unchanged - working perfectly)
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

    // ✅ FIXED: Direct DB query - NO MODEL/RELATIONSHIP NEEDED
    $unreadClinicIds = DB::table('clinic_update_user_reads')
        ->where('user_id', $userId)
        ->pluck('clinic_update_id')
        ->toArray();

    $clinicUpdates = ClinicUpdate::whereNotIn('id', $unreadClinicIds)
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


        // ✅ CLINIC UPDATES - Your EXISTING working logic (no read_by column needed)
        $clinicUpdates = collect();
        try {
            // Check if clinic_update_user_reads table exists and has data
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
            // Fallback: Show ALL clinic updates if read tracking broken
            $clinicUpdates = ClinicUpdate::orderBy('created_at', 'desc')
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

    public function markAsRead($id)
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['success' => false], 401);
        }

        try {
            DB::transaction(function () use ($id, $userId) {
                // Try clinic update first
                $clinicUpdate = ClinicUpdate::find($id);
                if ($clinicUpdate) {
                    DB::table('clinic_update_user_reads')->updateOrInsert(
                        ['clinic_update_id' => $id, 'user_id' => $userId],
                        ['created_at' => now(), 'updated_at' => now()]
                    );
                    return;
                }

                // Fallback to schedule
                Schedule::where('id', $id)
                    ->where('member_id', $userId)
                    ->update(['is_read' => 1]);
            });

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Mark as read failed: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    public function clearAll()
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['success' => false], 401);
        }

        try {
            DB::transaction(function () use ($userId) {
                // Schedules
                Schedule::where('member_id', $userId)->update(['is_read' => 1]);
                
                // Clinic updates - bulk insert into YOUR existing table
                $unreadClinicUpdates = ClinicUpdate::whereDoesntHave('reads', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                })->pluck('id');

                if ($unreadClinicUpdates->isNotEmpty()) {
                    $readRecords = $unreadClinicUpdates->map(fn($id) => [
                        'clinic_update_id' => $id,
                        'user_id' => $userId,
                        'created_at' => now(),
                        'updated_at' => now()
                    ])->toArray();

                    DB::table('clinic_update_user_reads')->insert($readRecords);
                }
            });

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Clear all failed: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }
}
