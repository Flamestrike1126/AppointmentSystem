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
    Schema::create('failed_schedules', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('member_id');
        $table->string('email');
        $table->string('client_name');
        $table->string('phone_number');
        $table->date('date');
        $table->string('status');
        $table->boolean('is_read')->default(0);
        $table->time('Time');
        $table->timestamps();
        $table->json('services')->nullable();

        $table->foreign('member_id')->references('id')->on('users')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('failed_schedules');
    }
};
