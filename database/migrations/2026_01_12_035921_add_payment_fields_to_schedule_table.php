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
        if (!Schema::hasColumn('schedule', 'reference_code')) {
            $table->string('reference_code')->after('services');
        }

        if (!Schema::hasColumn('schedule', 'payment_status')) {
            $table->string('payment_status')->nullable();
        }

        if (!Schema::hasColumn('schedule', 'payment_proof')) {
            $table->string('payment_proof')->nullable();
        }
    });
}

public function down()
{
    Schema::table('schedule', function (Blueprint $table) {
        $table->dropColumn(['reference_code','payment_status','payment_proof']);
    });
}

};
