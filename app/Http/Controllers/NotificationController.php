<?php

namespace App\Http\Controllers;

use App\Models\ClinicUpdate;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
                $paymentStatus = strtolower((string) ($item->payment_status ?? ''));
                $isAwaitingPayment = $item->status === 'pending'
                    && in_array($paymentStatus, ['unpaid', 'pending_payment', 'pending_verification'], true);

                if ($isAwaitingPayment) {
                    $statusContent = 'Your appointment is awaiting payment. Go to My Appointments and tap Pay Now or Resume Payment.';
                } elseif ($item->status === 'pending') {
                    $statusContent = 'Your appointment is pending approval.';
                } else {
                    $statusContent = ucfirst($item->status) . ': ' . ($item->date ?? '') . ' ' . ($item->Time ?? '') . ' ' . ($item->admin_comment ?? '');
                }

                $scheduleDateTime = null;
                if ($item->date && $item->Time) {
                    try {
                        $scheduleDateTime = Carbon::parse($item->date . ' ' . $item->Time)->toISOString();
                    } catch (\Exception $e) {
                        // Keep null if parsing fails.
                    }
                }

                return (object) [
                    'id' => $item->id,
                    'key' => 'schedule-' . $item->id,
                    'title' => $item->client_name . ' Appointment',
                    'content' => $statusContent,
                    'created_at' => $item->created_at->toISOString(),
                    'is_read' => (int) ($item->is_read ?? 0),
                    'type' => 'schedule',
                    'status' => $item->status,
                    'schedule_datetime' => $scheduleDateTime,
                ];
            });

        // Clinic updates (recent)
        $clinicUpdates = ClinicUpdate::orderByDesc('created_at')
            ->limit(50)
            ->get()
            ->filter(function ($item) use ($userId) {
                $dismissed = $item->dismissed_by ?? [];
                return !in_array($userId, $dismissed, true);
            })
            ->map(function ($item) use ($userId) {
                $readBy = $item->read_by ?? [];
                $isRead = in_array($userId, $readBy, true);

                return (object) [
                    'id' => $item->id,
                    'key' => 'clinic_update-' . $item->id,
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

        $id = (int) $request->input('id');
        $type = (string) $request->input('type', '');

        if ($id <= 0) {
            return response()->json(['success' => false, 'message' => 'Invalid notification id.'], 422);
        }

        if ($type === 'clinic_update') {
            $clinicUpdate = ClinicUpdate::find($id);
            if ($clinicUpdate) {
                $readBy = $clinicUpdate->read_by ?? [];
                if (!in_array($userId, $readBy, true)) {
                    $readBy[] = $userId;
                    $clinicUpdate->read_by = $readBy;
                    $clinicUpdate->save();
                }
            }

            return response()->json(['success' => true]);
        }

        if ($type === 'schedule') {
            $schedule = Schedule::where('id', $id)
                ->where('member_id', $userId)
                ->first();

            if ($schedule) {
                $schedule->is_read = 1;
                $schedule->save();
            }

            return response()->json(['success' => true]);
        }

        // Backward-compatible fallback for clients that still send only id.
        $schedule = Schedule::where('id', $id)
            ->where('member_id', $userId)
            ->first();

        if ($schedule) {
            $schedule->is_read = 1;
            $schedule->save();
            return response()->json(['success' => true]);
        }

        $clinicUpdate = ClinicUpdate::find($id);
        if ($clinicUpdate) {
            $readBy = $clinicUpdate->read_by ?? [];
            if (!in_array($userId, $readBy, true)) {
                $readBy[] = $userId;
                $clinicUpdate->read_by = $readBy;
                $clinicUpdate->save();
            }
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

        // Mark all schedules as read.
        Schedule::where('member_id', $userId)->update(['is_read' => 1]);

        // Mark all clinic updates as read for this user.
        ClinicUpdate::where(function ($query) use ($userId) {
            $query->whereRaw("JSON_LENGTH(COALESCE(read_by, '[]')) = 0")
                ->orWhereRaw("JSON_SEARCH(read_by, 'one', ?) IS NULL", [$userId]);
        })->get()->each(function ($update) use ($userId) {
            $readBy = $update->read_by ?? [];
            if (!in_array($userId, $readBy, true)) {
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
            if (!in_array($userId, $dismissed, true)) {
                $dismissed[] = $userId;
                $update->dismissed_by = $dismissed;
                $update->save();
            }
        }

        return response()->json(['success' => true]);
    }
}
