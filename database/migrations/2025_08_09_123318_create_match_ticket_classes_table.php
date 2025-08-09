<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_ticket_classes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('match_id')->constrained('event_matches')->onDelete('cascade');
    $table->string('rank');  // misal Epic, Legend, Mythic
    $table->decimal('price', 10, 2);
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('match_ticket_classes');
    }
};
