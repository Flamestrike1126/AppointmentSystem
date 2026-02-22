<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $adminId = Auth::id();
        if (!$adminId) {
            return response()->json(['notifications' => [], 'unread' => 0], 401);
        }

        $lastReadAt = Cache::get($this->readCacheKey($adminId));
        $lastRead = null;
        if ($lastReadAt) {
            try {
                $lastRead = Carbon::parse($lastReadAt);
            } catch (\Throwable $e) {
                $lastRead = null;
            }
        }

        $appointmentsBase = Schedule::query()
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhere('status', 'cancelled')
                    ->orWhereNotNull('refund_requested_at');
            })
            ->orderByDesc('updated_at')
            ->limit(40)
            ->get();

        $overdueFinalization = Schedule::query()
            ->whereRaw(
                "REPLACE(REPLACE(LOWER(TRIM(COALESCE(status, ''))), '_', ' '), '-', ' ') IN (?, ?)",
                ['approved', 'confirmed']
            )
            ->whereNotNull('date')
            ->whereNotNull('Time')
            ->where(function ($dt) {
                $dt->whereDate('date', '<', now()->toDateString())
                   ->orWhere(function ($sameDay) {
                       $sameDay->whereDate('date', now()->toDateString())
                               ->whereTime('Time', '<', now()->format('H:i:s'));
                   });
            })
            ->orderBy('date')
            ->orderBy('Time')
            ->limit(40)
            ->get();

        $appointments = $appointmentsBase
            ->concat($overdueFinalization)
            ->unique('id')
            ->values();

        $appointmentNotifications = $appointments->map(function (Schedule $appointment) {
            $scheduleDateTime = null;
            $dateDisplay = '-';
            $timeDisplay = '-';

            if (!empty($appointment->date) && !empty($appointment->Time)) {
                try {
                    $schedule = Carbon::parse($appointment->date . ' ' . $appointment->Time);
                    $scheduleDateTime = $schedule->toISOString();
                    $dateDisplay = $schedule->format('F d, Y');
                    $timeDisplay = $schedule->format('h:i A');
                } catch (\Throwable $e) {
                    $scheduleDateTime = null;
                }
            } else {
                if (!empty($appointment->date)) {
                    try {
                        $dateDisplay = Carbon::parse($appointment->date)->format('F d, Y');
                    } catch (\Throwable $e) {
                        $dateDisplay = (string) $appointment->date;
                    }
                }

                if (!empty($appointment->Time)) {
                    try {
                        $timeDisplay = Carbon::parse($appointment->Time)->format('h:i A');
                    } catch (\Throwable $e) {
                        $timeDisplay = (string) $appointment->Time;
                    }
                }
            }

            $notificationType = 'pending';
            $title = 'New appointment request';
            $content = sprintf(
                '%s requested an appointment on %s at %s',
                $appointment->client_name ?? 'A client',
                $dateDisplay,
                $timeDisplay
            );
            $badgeLabel = 'Pending';
            $link = route('admin.appointments.pending');

            $normalizedStatus = str_replace(['_', '-'], ' ', strtolower(trim((string) $appointment->status)));

            $scheduleIsOverdue = false;
            if ($normalizedStatus === 'pending' && !empty($appointment->date) && !empty($appointment->Time)) {
                try {
                    $scheduleIsOverdue = Carbon::parse($appointment->date . ' ' . $appointment->Time)->isPast();
                } catch (\Throwable $e) {
                    $scheduleIsOverdue = false;
                }
            }

            $approvedNeedsFinalization = false;
            if (in_array($normalizedStatus, ['approved', 'confirmed'], true) && !empty($appointment->date) && !empty($appointment->Time)) {
                try {
                    $approvedNeedsFinalization = Carbon::parse($appointment->date . ' ' . $appointment->Time)->isPast();
                } catch (\Throwable $e) {
                    $approvedNeedsFinalization = false;
                }
            }

            if (!is_null($appointment->refund_requested_at)) {
                $notificationType = 'refund_requested';
                $title = 'Refund request';
                $content = sprintf(
                    '%s requested an in-clinic refund for %s at %s',
                    $appointment->client_name ?? 'A client',
                    $dateDisplay,
                    $timeDisplay
                );
                $badgeLabel = 'Refund';
            } elseif ($normalizedStatus === 'cancelled') {
                $notificationType = 'cancelled';
                $title = 'Appointment cancelled';
                $content = sprintf(
                    '%s cancelled an appointment on %s at %s',
                    $appointment->client_name ?? 'A client',
                    $dateDisplay,
                    $timeDisplay
                );
                $badgeLabel = 'Cancelled';
            } elseif ($scheduleIsOverdue) {
                $notificationType = 'overdue_pending';
                $title = 'Overdue pending appointment';
                $content = sprintf(
                    '%s is still pending but schedule already passed (%s %s).',
                    $appointment->client_name ?? 'A client',
                    $dateDisplay,
                    $timeDisplay
                );
                $badgeLabel = 'Overdue';
            } elseif ($approvedNeedsFinalization) {
                $notificationType = 'overdue_finalization';
                $title = 'Status update needed';
                $content = sprintf(
                    '%s appointment already passed (%s %s). Please set final status (Completed or Did Not Attend).',
                    $appointment->client_name ?? 'A client',
                    $dateDisplay,
                    $timeDisplay
                );
                $badgeLabel = 'Action Needed';
                $link = route('admin.appointments');
            }

            $priority = match ($notificationType) {
                'overdue_finalization' => 3,
                'overdue_pending' => 2,
                'refund_requested', 'cancelled', 'pending' => 1,
                default => 0,
            };

            return [
                'id' => $appointment->id,
                'title' => $title,
                'content' => $content,
                'client_name' => $appointment->client_name,
                'status' => $appointment->status,
                'notification_type' => $notificationType,
                'badge_label' => $badgeLabel,
                'date' => $appointment->date,
                'time' => $appointment->Time,
                'date_display' => $dateDisplay,
                'time_display' => $timeDisplay,
                'payment_status' => $appointment->payment_status,
                'refund_requested_at' => optional($appointment->refund_requested_at)->toISOString(),
                'created_at' => optional($appointment->updated_at ?? $appointment->created_at)->toISOString(),
                'schedule_datetime' => $scheduleDateTime,
                'link' => $link,
                'priority' => $priority,
            ];
        })->values();

        $lowStockThreshold = max(0, (int) config('inventory.low_stock_threshold', 10));

        $frameLowStockNotifications = DB::table('frames')
            ->select('id', 'brand', 'type', 'quantity', 'updated_at')
            ->where('quantity', '<=', $lowStockThreshold)
            ->orderBy('quantity')
            ->orderBy('updated_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($frame) use ($lowStockThreshold) {
                $qty = (int) ($frame->quantity ?? 0);
                $label = trim(((string) ($frame->brand ?? 'Frame')) . ' - ' . ((string) ($frame->type ?? '')), ' -');
                $createdAt = null;
                if (!empty($frame->updated_at)) {
                    try {
                        $createdAt = Carbon::parse($frame->updated_at)->toISOString();
                    } catch (\Throwable $e) {
                        $createdAt = null;
                    }
                }

                return [
                    'id' => 'frame_low_' . $frame->id,
                    'title' => $qty <= 0 ? 'Frame out of stock' : 'Frame low stock',
                    'content' => $label . ' has only ' . $qty . ' pcs left. Threshold: ' . $lowStockThreshold . ' pcs.',
                    'client_name' => $label,
                    'status' => 'inventory',
                    'notification_type' => $qty <= 0 ? 'out_of_stock' : 'low_stock',
                    'badge_label' => $qty <= 0 ? 'Out of Stock' : 'Low Stock',
                    'date' => null,
                    'time' => null,
                    'date_display' => 'Inventory',
                    'time_display' => null,
                    'payment_status' => null,
                    'refund_requested_at' => null,
                    'created_at' => $createdAt,
                    'schedule_datetime' => null,
                    'link' => route('admin.frames', ['stock_filter' => 'low']),
                ];
            });

        $lensLowStockNotifications = DB::table('lenses')
            ->select('id', 'brand', 'type', 'quantity', 'updated_at')
            ->where('quantity', '<=', $lowStockThreshold)
            ->orderBy('quantity')
            ->orderBy('updated_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($lens) use ($lowStockThreshold) {
                $qty = (int) ($lens->quantity ?? 0);
                $label = trim(((string) ($lens->brand ?? 'Lens')) . ' - ' . ((string) ($lens->type ?? '')), ' -');
                $createdAt = null;
                if (!empty($lens->updated_at)) {
                    try {
                        $createdAt = Carbon::parse($lens->updated_at)->toISOString();
                    } catch (\Throwable $e) {
                        $createdAt = null;
                    }
                }

                return [
                    'id' => 'lens_low_' . $lens->id,
                    'title' => $qty <= 0 ? 'Lens out of stock' : 'Lens low stock',
                    'content' => $label . ' has only ' . $qty . ' pcs left. Threshold: ' . $lowStockThreshold . ' pcs.',
                    'client_name' => $label,
                    'status' => 'inventory',
                    'notification_type' => $qty <= 0 ? 'out_of_stock' : 'low_stock',
                    'badge_label' => $qty <= 0 ? 'Out of Stock' : 'Low Stock',
                    'date' => null,
                    'time' => null,
                    'date_display' => 'Inventory',
                    'time_display' => null,
                    'payment_status' => null,
                    'refund_requested_at' => null,
                    'created_at' => $createdAt,
                    'schedule_datetime' => null,
                    'link' => route('admin.lenses.index', ['stock_filter' => 'low']),
                ];
            });

        $notifications = $appointmentNotifications
            ->concat($frameLowStockNotifications)
            ->concat($lensLowStockNotifications)
            ->sortByDesc(function ($item) {
                $priority = (int) ($item['priority'] ?? 0);
                $ts = $item['created_at'] ?? null;
                $timestamp = $ts ? strtotime((string) $ts) : 0;
                return ($priority * 1000000000000) + $timestamp;
            })
            ->take(80)
            ->values();

        $unread = $notifications->filter(function ($item) use ($lastRead) {
            if (!$lastRead) {
                return true;
            }
            if (empty($item['created_at'])) {
                return false;
            }
            try {
                return Carbon::parse($item['created_at'])->gt($lastRead);
            } catch (\Throwable $e) {
                return false;
            }
        })->count();

        return response()->json(
            [
                'notifications' => $notifications,
                'unread' => $unread,
            ],
            200,
            [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]
        );
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $adminId = Auth::id();
        if (!$adminId) {
            return response()->json(['success' => false], 401);
        }

        $latestScheduleNotificationAt = Schedule::query()
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhere('status', 'cancelled')
                    ->orWhereNotNull('refund_requested_at')
                    ->orWhere(function ($overdue) {
                        $overdue->whereRaw(
                            "REPLACE(REPLACE(LOWER(TRIM(COALESCE(status, ''))), '_', ' '), '-', ' ') IN (?, ?)",
                            ['approved', 'confirmed']
                        )
                        ->whereNotNull('date')
                        ->whereNotNull('Time')
                        ->where(function ($dt) {
                            $dt->whereDate('date', '<', now()->toDateString())
                               ->orWhere(function ($sameDay) {
                                   $sameDay->whereDate('date', now()->toDateString())
                                           ->whereTime('Time', '<', now()->format('H:i:s'));
                               });
                        });
                    });
            })
            ->max('updated_at');

        $lowStockThreshold = max(0, (int) config('inventory.low_stock_threshold', 10));
        $latestLowFrameAt = DB::table('frames')
            ->where('quantity', '<=', $lowStockThreshold)
            ->max('updated_at');
        $latestLowLensAt = DB::table('lenses')
            ->where('quantity', '<=', $lowStockThreshold)
            ->max('updated_at');

        $latestNotificationAt = collect([
            $latestScheduleNotificationAt,
            $latestLowFrameAt,
            $latestLowLensAt,
        ])->filter()->map(function ($value) {
            try {
                return Carbon::parse($value);
            } catch (\Throwable $e) {
                return null;
            }
        })->filter()->sortDesc()->first();

        $readMarker = $latestNotificationAt
            ? $latestNotificationAt->toISOString()
            : now()->toISOString();

        Cache::put($this->readCacheKey($adminId), $readMarker, now()->addDays(30));

        return response()->json(['success' => true]);
    }

    private function readCacheKey(int $adminId): string
    {
        return 'admin_notifications_last_read_at_' . $adminId;
    }
}
