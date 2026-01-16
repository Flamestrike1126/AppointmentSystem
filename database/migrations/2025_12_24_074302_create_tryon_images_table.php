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
    Schema::create('tryon_images', function (Blueprint $table) {
        $table->id();

        // Owner of the image
        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

        // Frame used (optional)
        $table->foreignId('frame_id')
              ->nullable()
              ->constrained()
              ->nullOnDelete();

        // Stored image path (storage/app/public/...)
        $table->string('image_path');

        // Optional flag (future use)
        $table->boolean('is_favorite')->default(false);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('tryon_images');
}

};
