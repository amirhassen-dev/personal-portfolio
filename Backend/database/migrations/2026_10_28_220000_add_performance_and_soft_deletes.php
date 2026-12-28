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
        // 1. Add compound unique constraint on pivot table to prevent duplicates
        Schema::table('project_skill', function (Blueprint $table) {
            $table->unique(['project_id', 'skill_id']);
        });

        // 2. Add indexing and soft deletes to messages
        Schema::table('messages', function (Blueprint $table) {
            $table->index('is_read');
            $table->index(['is_read', 'created_at']);
            $table->softDeletes();
        });

        // 3. Add soft deletes to projects
        Schema::table('projects', function (Blueprint $table) {
            $table->softDeletes();
        });

        // 4. Add soft deletes to skills
        Schema::table('skills', function (Blueprint $table) {
            $table->softDeletes();
        });

        // 5. Add soft deletes to experiences
        Schema::table('experiences', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('skills', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['is_read']);
            $table->dropIndex(['is_read', 'created_at']);
            $table->dropSoftDeletes();
        });

        Schema::table('project_skill', function (Blueprint $table) {
            $table->dropUnique(['project_id', 'skill_id']);
        });
    }
};
