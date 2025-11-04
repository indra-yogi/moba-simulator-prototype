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
        Schema::create('game_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_a_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('team_b_id')->constrained('teams')->onDelete('cascade');
            $table->string('winner')->nullable();
            $table->string('score')->nullable(); // e.g., "2-1"
            $table->string('mvp')->nullable();
            $table->string('phase')->default('group'); // group, playoff, final
            $table->string('patch_version')->nullable(); // e.g., "1.2.3"
            $table->json('simulation_seed')->nullable();
            $table->foreignId('bracket_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('bracket_round_id')->nullable()->constrained()->onDelete('set null');
            $table->unsignedInteger('team_a_kills')->default(0);
            $table->unsignedInteger('team_b_kills')->default(0);
            $table->json('team_a_draft')->nullable(); // array of hero_ids
            $table->json('team_b_draft')->nullable();
            $table->unsignedInteger('team_a_networth')->default(0);
            $table->unsignedInteger('team_b_networth')->default(0);
            $table->integer('gold_difference')->default(0); // team_a - team_b
            $table->json('objectives')->nullable(); // e.g., { "team_a": { "dragon": 2, "baron": 1 }, "team_b": { "dragon": 1 } }
            $table->unsignedInteger('duration_minutes')->default(0); // e.g., 30
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_matches');
    }
};
