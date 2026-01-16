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
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_active')->default(true)->after('role');
        $table->boolean('is_blocked')->default(false)->after('is_active');
        $table->timestamp('blocked_until')->nullable()->after('is_blocked');
        $table->text('blocked_reason')->nullable()->after('blocked_until');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'is_active',
            'is_blocked',
            'blocked_until',
            'blocked_reason',
        ]);
    });
}

};
