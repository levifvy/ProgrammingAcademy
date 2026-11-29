<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
            $table->string('role')->default('student')->after('email');
            $table->string('avatar')->nullable()->after('role');
            $table->string('oauth_provider', 32)->nullable()->after('avatar');
            $table->string('oauth_provider_id')->nullable()->after('oauth_provider');
            $table->text('oauth_token')->nullable()->after('oauth_provider_id');
            $table->text('oauth_refresh_token')->nullable()->after('oauth_token');

            $table->unique(['oauth_provider', 'oauth_provider_id'], 'users_oauth_provider_unique');
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_oauth_provider_unique');
            $table->dropColumn([
                'role',
                'avatar',
                'oauth_provider',
                'oauth_provider_id',
                'oauth_token',
                'oauth_refresh_token',
            ]);
            $table->string('password')->nullable(false)->change();
        });
    }
};
