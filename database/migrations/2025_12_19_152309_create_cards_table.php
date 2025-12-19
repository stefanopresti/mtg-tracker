<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->uuid('scryfall_id')->unique();
            $table->uuid('oracle_id')->nullable()->index();
            $table->string('name');
            $table->string('mana_cost', 100)->nullable();
            $table->decimal('cmc', 5, 2)->default(0);
            $table->string('type_line')->nullable();
            $table->text('oracle_text')->nullable();
            $table->jsonb('colors')->default('[]');
            $table->jsonb('color_identity')->default('[]');
            $table->jsonb('keywords')->default('[]');
            $table->string('power', 10)->nullable();
            $table->string('toughness', 10)->nullable();
            $table->string('loyalty', 10)->nullable();
            $table->string('set_code', 10)->nullable()->index();
            $table->string('set_name')->nullable();
            $table->string('collector_number', 20)->nullable();
            $table->string('rarity', 20)->nullable();
            $table->jsonb('image_uris')->nullable();
            $table->jsonb('prices')->default('{}');
            $table->jsonb('legalities')->default('{}');
            $table->integer('edhrec_rank')->nullable();
            $table->date('released_at')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
        });

        DB::statement("CREATE INDEX cards_name_fulltext_idx ON cards USING gin(to_tsvector('english', name))");
        DB::statement("CREATE INDEX cards_type_fulltext_idx ON cards USING gin(to_tsvector('english', type_line))");
    }

    public function down(): void
    {
        DB::statement("DROP INDEX IF EXISTS cards_name_fulltext_idx");
        DB::statement("DROP INDEX IF EXISTS cards_type_fulltext_idx");
        Schema::dropIfExists('cards');
    }
};
