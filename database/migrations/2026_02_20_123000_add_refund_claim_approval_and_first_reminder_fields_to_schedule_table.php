<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedule', function (Blueprint $table) {
            if (!Schema::hasColumn('schedule', 'refund_claim_approved_at')) {
                $table->timestamp('refund_claim_approved_at')
                    ->nullable()
                    ->after('refund_claim_expires_at');
            }

            if (!Schema::hasColumn('schedule', 'refund_claim_first_reminder_sent_at')) {
                $table->timestamp('refund_claim_first_reminder_sent_at')
                    ->nullable()
                    ->after('refund_claim_approved_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('schedule', function (Blueprint $table) {
            $drop = [];

            if (Schema::hasColumn('schedule', 'refund_claim_first_reminder_sent_at')) {
                $drop[] = 'refund_claim_first_reminder_sent_at';
            }

            if (Schema::hasColumn('schedule', 'refund_claim_approved_at')) {
                $drop[] = 'refund_claim_approved_at';
            }

            if (!empty($drop)) {
                $table->dropColumn($drop);
            }
        });
    }
};
