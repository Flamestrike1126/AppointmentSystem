<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('clinic_updates', function (Blueprint $table) {
            if (Schema::hasColumn('clinic_updates', 'is_read')) {
                $table->dropColumn('is_read');
            }
        });
    }

    public function down()
    {
        Schema::table('clinic_updates', function (Blueprint $table) {
            $table->boolean('is_read')->default(0);
        });
    }
};
