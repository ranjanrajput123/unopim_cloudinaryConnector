<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cloudinary_media_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->string('field');
            $table->string('local_path')->nullable();
            $table->string('cloudinary_url')->nullable();
            $table->string('public_id')->nullable();
            $table->boolean('status')->default(0);
            $table->json('extra')->nullable();

            $table->timestamps();

            $table->index(['model_type', 'model_id', 'field']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cloudinary_media_mappings');
    }
};
