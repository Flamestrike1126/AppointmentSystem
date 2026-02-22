<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pos_transactions', function (Blueprint $table) {
            $table->string('reference_code')->nullable()->unique();
            $table->string('payment_status')->default('unpaid');
            $table->string('paymongo_payment_intent_id')->nullable()->unique();
            $table->string('paymongo_payment_id')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('qr_expires_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pos_transactions', function (Blueprint $table) {
            $table->dropColumn([
                'reference_code',
                'payment_status',
                'paymongo_payment_intent_id',
                'paymongo_payment_id',
                'paid_at',
                'qr_expires_at',
            ]);
        });
    }
};

