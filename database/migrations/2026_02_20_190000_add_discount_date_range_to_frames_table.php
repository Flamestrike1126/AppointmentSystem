<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('frames', function (Blueprint $table) {
            if (!Schema::hasColumn('frames', 'discount_start_at')) {
                $table->date('discount_start_at')->nullable()->after('discount_value');
            }
            if (!Schema::hasColumn('frames', 'discount_end_at')) {
                $table->date('discount_end_at')->nullable()->after('discount_start_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('frames', function (Blueprint $table) {
            if (Schema::hasColumn('frames', 'discount_end_at')) {
                $table->dropColumn('discount_end_at');
            }
            if (Schema::hasColumn('frames', 'discount_start_at')) {
                $table->dropColumn('discount_start_at');
            }
        });
    }
};

