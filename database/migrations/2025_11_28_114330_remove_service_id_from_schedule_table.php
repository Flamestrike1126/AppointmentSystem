<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('schedule', function (Blueprint $table) {
            if (Schema::hasColumn('schedule', 'service_id')) {
                // If you had a foreign key, drop it first (name may differ)
                // $table->dropForeign(['service_id']);

                $table->dropColumn('service_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('schedule', function (Blueprint $table) {
            if (!Schema::hasColumn('schedule', 'service_id')) {
                // adjust type to what it used to be
                $table->unsignedBigInteger('service_id')->nullable();

                // optionally restore FK
                // $table->foreign('service_id')->references('id')->on('services')->nullOnDelete();
            }
        });
    }
};

    

