<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('image')->nullable()->after('slug');
            $table->text('summary')->nullable()->after('description');
            $table->longText('detailed_content')->nullable()->after('syllabus');
            $table->text('learning_outcomes')->nullable()->after('detailed_content');
            $table->string('prerequisites', 500)->nullable()->after('learning_outcomes');
            $table->text('lab_resources')->nullable()->after('prerequisites');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'image',
                'summary',
                'detailed_content',
                'learning_outcomes',
                'prerequisites',
                'lab_resources',
            ]);
        });
    }
};
