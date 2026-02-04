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
        $table->date('reschedule_date')->nullable()->after('date');
        $table->time('reschedule_time')->nullable()->after('Time');
        $table->string('reschedule_reason')->nullable()->after('admin_comment');
        $table->text('reschedule_notes')->nullable()->after('reschedule_reason');
        $table->timestamp('reschedule_requested_at')->nullable()->after('reschedule_notes');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedule', function (Blueprint $table) {
            //
        });
    }
};
