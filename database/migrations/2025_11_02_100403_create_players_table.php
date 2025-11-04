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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // real name
            $table->string('alias'); // in-game name (e.g., "IndraX")
            $table->string('country');
            $table->unsignedInteger('age')->default(15);
            $table->string('title')->default('rookie'); // rookie, star, retired, etc.
            $table->unsignedInteger('skill')->default(50);
            $table->json('preferred_roles')->nullable(); // e.g., ["Support", "Tank"]
            $table->json('hero_proficiency')->nullable(); // hero_id => score
            $table->json('stats'); // reaction, decision, teamplay
            $table->foreignId('team_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
