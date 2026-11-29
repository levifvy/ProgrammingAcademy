<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->text('description')->nullable();
            $table->text('syllabus')->nullable();
            $table->string('level')->default('Intermediate');
            $table->unsignedInteger('duration_weeks')->default(8);
            $table->unsignedInteger('hours')->default(40);
            $table->string('instructor')->default('Levi Flores');
            $table->decimal('price', 8, 2)->default(49.00);
            $table->string('tech_stack')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('students_count')->default(0);
            $table->decimal('rating', 3, 2)->default(4.90);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
