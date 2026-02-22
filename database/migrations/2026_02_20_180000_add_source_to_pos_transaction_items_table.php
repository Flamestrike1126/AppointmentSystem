<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pos_transaction_items', 'source')) {
            Schema::table('pos_transaction_items', function (Blueprint $table) {
                $table->string('source', 24)->nullable()->after('product_id');
                $table->index('source');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pos_transaction_items', 'source')) {
            Schema::table('pos_transaction_items', function (Blueprint $table) {
                $table->dropIndex(['source']);
                $table->dropColumn('source');
            });
        }
    }
};

