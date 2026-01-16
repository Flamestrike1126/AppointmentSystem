<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\ClinicUpdate;
use App\Models\ClinicUpdateRead;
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

        // ✅ SCHEDULES (unchanged - works perfectly)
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

        // ✅ FIXED CLINIC UPDATES - More efficient raw query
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
            \Log::error('Clinic updates query failed: ' . $e->getMessage());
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

    // ✅ NEW: Single ID endpoint for frontend (matches new frontend)
    public function markAsRead($id)
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return response()->json(['success' => false], 401);
        }

        try {
            // Check if it's a clinic update first
            $clinicUpdate = ClinicUpdate::find($id);
            if ($clinicUpdate) {
                ClinicUpdateRead::firstOrCreate([
                    'clinic_update_id' => $id,
                    'user_id' => $userId,
                ], ['read_at' => now()]);
                return response()->json(['success' => true]);
            }

            // Fallback to schedule
            Schedule::where('id', $id)
                ->where('member_id', $userId)
                ->update(['is_read' => 1]);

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
                // ✅ Mark ALL schedules as read
                Schedule::where('member_id', $userId)->update(['is_read' => 1]);
                
                // ✅ Mark ALL clinic updates as read - BULK INSERT (faster)
                $unreadClinicUpdates = ClinicUpdate::whereDoesntHave('reads', function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                })->pluck('id');

                if ($unreadClinicUpdates->isNotEmpty()) {
                    $readRecords = $unreadClinicUpdates->map(function ($id) use ($userId) {
                        return [
                            'clinic_update_id' => $id,
                            'user_id' => $userId,
                            'read_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                    })->toArray();

                    DB::table('clinic_update_reads')->insert($readRecords);
                }
            });

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Clear all notifications failed: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    // ✅ DEPRECATED: Keep for backward compatibility but log warning
    public function markAsReadOld(Request $request)
    {
        \Log::warning('Deprecated markAsReadOld called', $request->all());
        return $this->markAsRead($request->input('id'));
    }

    // ✅ DEPRECATED: Keep for backward compatibility
    public function clearOne(Request $request)
    {
        \Log::warning('Deprecated clearOne called', $request->all());
        return $this->markAsRead($request->input('id'));
    }
}
