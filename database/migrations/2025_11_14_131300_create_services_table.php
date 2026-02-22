<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('schedule', 'services')) {
            Schema::table('schedule', function (Blueprint $table) {
                $table->text('services')->nullable();
            });
        }
    }
public function down(): void
    {
        if (Schema::hasColumn('schedule', 'services')) {
            Schema::table('schedule', function (Blueprint $table) {
                $table->dropColumn('services');
            });
        }
    }
};

