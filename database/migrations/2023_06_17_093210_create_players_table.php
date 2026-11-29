<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('last_name');
            $table->string('email')->nullable();
            $table->integer('age');
            $table->string('image')->nullable();
            $table->string('position')->default('student');
            $table->string('nif')->unique();

            $table->foreignId('team_id')
                ->nullable()
                ->constrained('teams')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->foreignId('course_id')
                ->nullable()
                ->constrained('courses')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
