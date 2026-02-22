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
        Schema::table('pos_transactions', function (Blueprint $table) {
    $table->unsignedBigInteger('user_id')->nullable()->after('appointment_id');
    $table->string('customer_name')->nullable()->after('user_id');
    $table->string('customer_phone')->nullable()->after('customer_name');
    $table->string('customer_email')->nullable()->after('customer_phone');
    $table->index('user_id');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pos_transactions', function (Blueprint $table) {
            //
        });
    }
};
