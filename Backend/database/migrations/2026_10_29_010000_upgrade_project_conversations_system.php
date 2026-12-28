<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add status and client_token to messages table
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'status')) {
                $table->string('status', 30)->default('pending')->index()->after('budget_range');
            }
            if (!Schema::hasColumn('messages', 'client_token')) {
                $table->string('client_token', 64)->nullable()->unique()->after('status');
            }
            if (!Schema::hasColumn('messages', 'last_client_activity_at')) {
                $table->timestamp('last_client_activity_at')->nullable()->after('updated_at');
            }
        });

        // Generate client_tokens for existing messages
        $existing = DB::table('messages')->whereNull('client_token')->get();
        foreach ($existing as $msg) {
            DB::table('messages')->where('id', $msg->id)->update([
                'client_token' => Str::random(60),
                'status' => 'pending',
                'last_client_activity_at' => $msg->updated_at ?? now(),
            ]);
        }

        // 2. Create project_conversations table
        if (!Schema::hasTable('project_conversations')) {
            Schema::create('project_conversations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('message_id')->constrained('messages')->cascadeOnDelete();
                $table->enum('sender_type', ['admin', 'client', 'system'])->default('client');
                $table->string('sender_name', 150);
                $table->string('sender_email', 150);
                $table->text('message');
                $table->boolean('is_read_by_admin')->default(false);
                $table->boolean('is_read_by_client')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_conversations');

        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['status', 'client_token', 'last_client_activity_at']);
        });
    }
};
