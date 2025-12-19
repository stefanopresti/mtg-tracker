<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deck_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deck_id')->constrained()->cascadeOnDelete();
            $table->foreignId('card_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity')->default(1);
            $table->string('category', 50)->default('mainboard');
            $table->boolean('owned')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['deck_id', 'category']);
            $table->index(['deck_id', 'card_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deck_cards');
    }
};
