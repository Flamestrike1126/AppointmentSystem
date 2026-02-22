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
    Schema::table('frame_colors', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->string('color_code')->nullable()->after('color_name');
    });
}

public function down(): void
{
    Schema::table('frame_colors', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->dropColumn('color_code');
    });
}

};
