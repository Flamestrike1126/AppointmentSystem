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
        $table->dropColumn('service_id');
    });
}

public function down()
{
    Schema::table('schedule', function (Blueprint $table) {
        $table->integer('service_id')->nullable(); // rollback
    });
}

    
};
