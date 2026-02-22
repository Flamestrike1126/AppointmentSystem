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
    Schema::table('frames', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->string('discount_type')->default('none')->after('price'); // none|percent|fixed
        $table->decimal('discount_value', 10, 2)->default(0)->after('discount_type');
    });
}

public function down(): void
{
    Schema::table('frames', function (\Illuminate\Database\Schema\Blueprint $table) {
        $table->dropColumn(['discount_type', 'discount_value']);
    });
}

};
