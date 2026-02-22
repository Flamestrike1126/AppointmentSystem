<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Schedule extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'schedule';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'member_id',
        'email',
        'client_name',
        'phone_number',
        'date',
        'reschedule_date',
        'Number',
        'Time',
        'reschedule_time',
        'services',
        'status',
        'decline_type',
        'refund_requested_at',
        'refunded_at',
        'refund_claim_expires_at',
        'refund_claim_approved_at',
        'refund_claim_first_reminder_sent_at',
        'refund_claim_reminder_sent_at',
        'is_read',
        'reschedule_reason',
        'reschedule_notes',
        'reschedule_requested_at',
        'reference_code',
        'payment_status',
        'payment_proof',
        'paymongo_checkout_id',
        'paymongo_payment_intent_id',
        'paymongo_payment_id',
        'paid_at',
        'admin_comment',
    ];

    protected $casts = [
        'refund_requested_at' => 'datetime',
        'refunded_at' => 'datetime',
        'refund_claim_expires_at' => 'datetime',
        'refund_claim_approved_at' => 'datetime',
        'refund_claim_first_reminder_sent_at' => 'datetime',
        'refund_claim_reminder_sent_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $schedule) {
            $schedule->status = self::normalizeStatusValue($schedule->status);

            $paymentStatus = strtolower(trim((string) ($schedule->payment_status ?? '')));
            if ($paymentStatus === 'refund_for_claim') {
                if (is_null($schedule->refund_requested_at)) {
                    $schedule->refund_requested_at = now();
                }

                if (is_null($schedule->refund_claim_approved_at)) {
                    $schedule->refund_claim_approved_at = now();
                }

                if (is_null($schedule->refund_claim_expires_at)) {
                    $base = $schedule->refund_claim_approved_at instanceof Carbon
                        ? $schedule->refund_claim_approved_at->copy()
                        : Carbon::parse((string) $schedule->refund_claim_approved_at);

                    $schedule->refund_claim_expires_at = $base->addDays(max(1, (int) env('REFUND_CLAIM_EXPIRY_DAYS', 7)));
                }
            }
        });
    }

    private static function normalizeStatusValue(?string $status): string
    {
        $value = strtolower(trim((string) $status));
        $value = str_replace('-', ' ', $value);

        return match ($value) {
            '', 'null' => 'pending',
            'did not attend', 'did_not_attend', 'no show', 'no_show' => 'did_not_attend',
            'reschedule requested', 'rescheduled', 'reschedule_requested' => 'reschedule_requested',
            'confirmed' => 'approved',
            'done' => 'completed',
            'canceled' => 'cancelled',
            default => str_replace(' ', '_', $value),
        };
    }
}
