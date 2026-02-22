<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('schedule', function (Blueprint $table) {
        $table->string('paymongo_checkout_id')->nullable()->after('payment_proof');
        $table->string('paymongo_payment_intent_id')->nullable()->after('paymongo_checkout_id');
        $table->timestamp('paid_at')->nullable()->after('paymongo_payment_intent_id');
    });
}

public function down(): void
{
    Schema::table('schedule', function (Blueprint $table) {
        $table->dropColumn(['paymongo_checkout_id', 'paymongo_payment_intent_id', 'paid_at']);
    });
}

};
