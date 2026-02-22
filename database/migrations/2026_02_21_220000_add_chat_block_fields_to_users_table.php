<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_chat_blocked')) {
                $table->boolean('is_chat_blocked')->default(false)->after('blocked_reason');
            }

            if (!Schema::hasColumn('users', 'chat_blocked_at')) {
                $table->timestamp('chat_blocked_at')->nullable()->after('is_chat_blocked');
            }

            if (!Schema::hasColumn('users', 'chat_block_reason')) {
                $table->string('chat_block_reason')->nullable()->after('chat_blocked_at');
            }

            if (!Schema::hasColumn('users', 'chat_blocked_by')) {
                $table->unsignedBigInteger('chat_blocked_by')->nullable()->after('chat_block_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'chat_blocked_by')) {
                $table->dropColumn('chat_blocked_by');
            }

            if (Schema::hasColumn('users', 'chat_block_reason')) {
                $table->dropColumn('chat_block_reason');
            }

            if (Schema::hasColumn('users', 'chat_blocked_at')) {
                $table->dropColumn('chat_blocked_at');
            }

            if (Schema::hasColumn('users', 'is_chat_blocked')) {
                $table->dropColumn('is_chat_blocked');
            }
        });
    }
};

