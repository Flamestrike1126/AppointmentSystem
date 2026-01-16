<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('schedule', function (Blueprint $table) {
        $table->string('reference_code')->unique()->after('services');
        $table->enum('payment_status', ['unpaid','pending_verification','paid','expired'])
              ->default('unpaid')
              ->after('reference_code');
        $table->string('payment_proof')->nullable()->after('payment_status');
    });
}

public function down()
{
    Schema::table('schedule', function (Blueprint $table) {
        $table->dropColumn(['reference_code','payment_status','payment_proof']);
    });
}

};
