<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('team1_id')
                ->constrained('teams')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('team2_id')
                ->constrained('teams')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->string('dataset_name')->nullable();
            $table->string('metric')->default('F1-Score');
            $table->string('game_winner')->default('Pending');
            $table->dateTime('game_date')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
