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
        Schema::table('clinic_updates', function (Blueprint $table) {
            $table->json('dismissed_by')->nullable()->after('read_by');
        });
    }


    public function down(): void
    {
        Schema::table('clinic_updates', function (Blueprint $table) {
            $table->dropColumn('dismissed_by');
        });
    }
};
