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

    // Schedules (recent)
    $schedules = Schedule::where('member_id', $userId)
        ->orderByDesc('created_at')
        ->limit(50)
        ->get()
        ->map(function ($item) {
            $statusContent = $item->status === 'pending'
                ? 'Your appointment is pending approval'
                : ucfirst($item->status) . ': ' . ($item->date ?? '') . ' ' . ($item->Time ?? '') . ' ' . ($item->admin_comment ?? '');

            $scheduleDateTime = null;
            if ($item->date && $item->Time) {
                try {
                    $scheduleDateTime = Carbon::parse($item->date . ' ' . $item->Time)->toISOString();
                } catch (\Exception $e) {}
            }

            return (object)[
                'id' => $item->id,
                'key' => 'schedule-'.$item->id,
                'title' => $item->client_name . ' Appointment',
                'content' => $statusContent,
                'created_at' => $item->created_at->toISOString(),
                'is_read' => (int)($item->is_read ?? 0),
                'type' => 'schedule',
                'status' => $item->status,
                'schedule_datetime' => $scheduleDateTime,
            ];
        });

    // Clinic updates (recent)
    $clinicUpdates = ClinicUpdate::orderBy('created_at', 'desc')
    ->limit(50)
    ->get()
    ->filter(function ($item) use ($userId) {
        $dismissed = $item->dismissed_by ?? [];
        return !in_array($userId, $dismissed);
    })
    ->map(function ($item) use ($userId) {

        $readBy = $item->read_by ?? [];
        $isRead = in_array($userId, $readBy);

        return (object) [
            'id' => $item->id,
            'key' => 'clinic_update-'.$item->id,
            'title' => $item->title,
            'content' => $item->content,
            'created_at' => $item->created_at->toISOString(),
            'is_read' => $isRead ? 1 : 0,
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
        'unread' => $notifications->where('is_read', 0)->count(),
    ]);
}

 public function markAsRead(Request $request)
{
    $userId = Auth::id();
    if (!$userId) {
        return response()->json(['success' => false], 401);
    }

    $id = $request->id;

    $clinicUpdate = ClinicUpdate::find($id);
    if ($clinicUpdate) {
        $readBy = $clinicUpdate->read_by ?? [];
        if (!in_array($userId, $readBy)) {
            $readBy[] = $userId;
            $clinicUpdate->read_by = $readBy; // ✅ assign array
            $clinicUpdate->save(); // ✅ save the Eloquent model
        }
        return response()->json(['success' => true]);
    }

    $schedule = Schedule::where('id', $id)->where('member_id', $userId)->first();
    if ($schedule) {
        $schedule->is_read = 1;
        $schedule->save();
    }

    return response()->json(['success' => true]);
}

public function clearOne(Request $request)
{
    return $this->markAsRead($request);
}



   public function clearAll()
{
    $userId = Auth::id();
    if (!$userId) {
        return response()->json(['success' => false], 401);
    }

    // Mark all schedules as read
    Schedule::where('member_id', $userId)->update(['is_read' => 1]);

    // Mark all clinic updates as read for this user
    ClinicUpdate::where(function($query) use ($userId) {
        $query->whereRaw("JSON_LENGTH(COALESCE(read_by, '[]')) = 0")
              ->orWhereRaw("JSON_SEARCH(read_by, 'one', ?) IS NULL", [$userId]);
    })->get()->each(function($update) use ($userId) {
        $readBy = $update->read_by ?? [];
        if (!in_array($userId, $readBy)) {
            $readBy[] = $userId;
            $update->read_by = $readBy;
            $update->save();
        }
    });

    return response()->json(['success' => true]);
}
public function dismiss(Request $request)
{
    $userId = Auth::id();
    if (!$userId) {
        return response()->json(['success' => false], 401);
    }

    $id = $request->id;
    $type = $request->type;

    if ($type !== 'clinic_update') {
        return response()->json(['success' => false, 'message' => 'Invalid type'], 422);
    }

    $update = ClinicUpdate::find($id);
    if ($update) {
        $dismissed = $update->dismissed_by ?? [];
        if (!in_array($userId, $dismissed)) {
            $dismissed[] = $userId;
            $update->dismissed_by = $dismissed;
            $update->save();
        }
    }

    return response()->json(['success' => true]);
}



}