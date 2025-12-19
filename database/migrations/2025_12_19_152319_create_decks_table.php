<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('format', 50)->nullable();
            $table->text('description')->nullable();
            $table->jsonb('color_identity')->default('[]');
            $table->boolean('is_public')->default(false);
            $table->text('cover_image_url')->nullable();
            $table->jsonb('ai_analysis')->nullable();
            $table->timestamp('ai_analyzed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'format']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decks');
    }
};
