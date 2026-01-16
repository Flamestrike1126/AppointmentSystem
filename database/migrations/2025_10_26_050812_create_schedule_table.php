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
    Schema::create('schedule', function (Blueprint $table) {
        $table->id(); // Primary key
        $table->unsignedBigInteger('member_id')->nullable();
        $table->string('email')->nullable();
        $table->string('client_name')->nullable();
        $table->string('phone_number', 15)->nullable();
        $table->date('date')->nullable();
        $table->unsignedBigInteger('services')->nullable();
        $table->string('Number')->nullable();
        $table->string('status')->default('Pending');
        $table->boolean('is_read')->default(false);
        $table->text('admin_comment')->nullable();
        $table->time('Time')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule');
    }
};
