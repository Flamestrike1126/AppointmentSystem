<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Older migration created `service` (singular). Align to app usage: `services`.
        if (Schema::hasTable('service') && !Schema::hasTable('services')) {
            Schema::rename('service', 'services');
        }

        if (!Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->string('service_id')->unique();
                $table->string('service_name');
                $table->text('description')->nullable();
                $table->decimal('price', 10, 2)->default(0);
                $table->timestamps();
            });

            return;
        }

        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'service_id')) {
                $table->string('service_id')->nullable()->unique();
            }
            if (!Schema::hasColumn('services', 'service_name')) {
                $table->string('service_name')->nullable();
            }
            if (!Schema::hasColumn('services', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('services', 'price')) {
                $table->decimal('price', 10, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        // Intentionally no-op to avoid destructive rollback of production data.
    }
};

