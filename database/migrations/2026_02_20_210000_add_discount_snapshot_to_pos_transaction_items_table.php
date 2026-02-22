<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pos_transaction_items')) {
            return;
        }

        Schema::table('pos_transaction_items', function (Blueprint $table) {
            if (!Schema::hasColumn('pos_transaction_items', 'original_price')) {
                $table->decimal('original_price', 10, 2)->nullable()->after('price');
            }

            if (!Schema::hasColumn('pos_transaction_items', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->nullable()->after('original_price');
            }

            if (!Schema::hasColumn('pos_transaction_items', 'discount_type')) {
                $table->string('discount_type', 24)->nullable()->after('discount_amount');
            }

            if (!Schema::hasColumn('pos_transaction_items', 'discount_value')) {
                $table->decimal('discount_value', 10, 2)->nullable()->after('discount_type');
            }

            if (!Schema::hasColumn('pos_transaction_items', 'discount_label')) {
                $table->string('discount_label', 80)->nullable()->after('discount_value');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('pos_transaction_items')) {
            return;
        }

        Schema::table('pos_transaction_items', function (Blueprint $table) {
            if (Schema::hasColumn('pos_transaction_items', 'discount_label')) {
                $table->dropColumn('discount_label');
            }
            if (Schema::hasColumn('pos_transaction_items', 'discount_value')) {
                $table->dropColumn('discount_value');
            }
            if (Schema::hasColumn('pos_transaction_items', 'discount_type')) {
                $table->dropColumn('discount_type');
            }
            if (Schema::hasColumn('pos_transaction_items', 'discount_amount')) {
                $table->dropColumn('discount_amount');
            }
            if (Schema::hasColumn('pos_transaction_items', 'original_price')) {
                $table->dropColumn('original_price');
            }
        });
    }
};
