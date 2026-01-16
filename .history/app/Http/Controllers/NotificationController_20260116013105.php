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

    // Schedules (unchanged)
    $schedules = Schedule::where('member_id', $userId)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($item) {
            // ... your existing schedule mapping ...
        });

    // ✅ CLINIC UPDATES - SUPER SIMPLE
    $clinicUpdates = ClinicUpdate::where('read_by', 'NOT LIKE', "%\"{$userId}%\"")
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

public function markAsRead($id)
{
    $userId = Auth::id();
    
    ClinicUpdate::find($id)?->markReadBy($userId);
    
    // Handle schedules too
    Schedule::where('id', $id)->where('member_id', $userId)->update(['is_read' => 1]);
    
    return response()->json(['success' => true]);
}

public function clearAll()
{
    $userId = Auth::id();
    
    // Schedules
    Schedule::where('member_id', $userId)->update(['is_read' => 1]);
    
    // Clinic updates - mark all as read for this user
    ClinicUpdate::where('read_by', 'NOT LIKE', "%\"{$userId}%\"")
        ->update([
            'read_by' => DB::raw("JSON_ARRAY_APPEND(COALESCE(read_by, '[]'), '$', {$userId})")
        ]);

    return response()->json(['success' => true]);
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
