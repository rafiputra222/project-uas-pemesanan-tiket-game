<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_matches', function (Blueprint $table) {
    $table->id();
    $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
    $table->string('game'); // Mobile Legends, PUBG Mobile, Free Fire
    $table->string('team_a');
    $table->string('team_b');
    $table->date('match_date');
    $table->string('image_path')->nullable();
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('event_matches');
    }
};
