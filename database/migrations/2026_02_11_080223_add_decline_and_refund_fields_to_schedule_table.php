<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('schedule', function (Blueprint $table) {

            // decline tracking
            $table->enum('decline_type', ['clinic_fault', 'user_fault'])
                  ->nullable()
                  ->after('status');

            // refund tracking
            $table->timestamp('refund_requested_at')
                  ->nullable()
                  ->after('decline_type');

            $table->timestamp('refunded_at')
                  ->nullable()
                  ->after('refund_requested_at');

            // strongly recommended for PayMongo refunds
            $table->string('paymongo_payment_id')
                  ->nullable()
                  ->after('paymongo_payment_intent_id');
        });
    }

    public function down(): void
    {
        Schema::table('schedule', function (Blueprint $table) {
            $table->dropColumn([
                'decline_type',
                'refund_requested_at',
                'refunded_at',
                'paymongo_payment_id',
            ]);
        });
    }
};
