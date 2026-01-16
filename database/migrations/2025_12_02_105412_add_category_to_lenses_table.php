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
    Schema::table('lenses', function (Blueprint $table) {
        $table->string('category')->nullable()->after('brand'); 
        $table->boolean('status')->default(1)->after('description'); 
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
 {
    Schema::table('lenses', function (Blueprint $table) {
        $table->dropColumn(['category', 'status']);
    });
}
};
