<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Roles table
        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name', 50)->unique();
                $table->string('display_name', 100);
                $table->string('description', 255)->nullable();
                $table->timestamps();
            });
        }

        // 2. Permissions table
        if (! Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->string('display_name', 120);
                $table->string('group', 60)->default('general')->index();
                $table->string('description', 255)->nullable();
                $table->timestamps();
            });
        }

        // 3. Role <-> User pivot
        if (! Schema::hasTable('role_user')) {
            Schema::create('role_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['role_id', 'user_id']);
            });
        }

        // 4. Permission <-> Role pivot
        if (! Schema::hasTable('permission_role')) {
            Schema::create('permission_role', function (Blueprint $table) {
                $table->id();
                $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
                $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['permission_id', 'role_id']);
            });
        }

        // 5. Enhance users table (additive, preserves existing records)
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->index()->after('password');
            }
            if (! Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('is_active');
            }
            if (! Schema::hasColumn('users', 'last_login_ip')) {
                $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            }
        });

        // 6. Client profiles table (unique 1-to-1 identity per client account)
        if (! Schema::hasTable('client_profiles')) {
            Schema::create('client_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
                $table->string('company_name', 150)->nullable();
                $table->string('job_title', 120)->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('website', 255)->nullable();
                $table->text('internal_notes')->nullable();
                $table->string('status', 30)->default('active')->index();
                $table->timestamps();
            });
        }

        // 7. Additive client-delivery metadata on projects (preserves existing portfolio data)
        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'delivery_status')) {
                $table->string('delivery_status', 40)->default('completed')->index()->after('is_featured');
            }
            if (! Schema::hasColumn('projects', 'progress_percentage')) {
                $table->unsignedTinyInteger('progress_percentage')->default(100)->after('delivery_status');
            }
            if (! Schema::hasColumn('projects', 'target_launch_date')) {
                $table->date('target_launch_date')->nullable()->after('progress_percentage');
            }
            if (! Schema::hasColumn('projects', 'deliverables_summary')) {
                $table->text('deliverables_summary')->nullable()->after('target_launch_date');
            }
        });

        // 8. Client <-> Project assignment & per-project permission pivot
        if (! Schema::hasTable('client_project')) {
            Schema::create('client_project', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('access_level', 30)->default('viewer'); // viewer | collaborator
                $table->boolean('can_view_documents')->default(true);
                $table->boolean('can_comment')->default(true);
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('assigned_at')->nullable();
                $table->timestamps();
                $table->unique(['project_id', 'user_id']);
            });
        }

        // 9. Project milestones
        if (! Schema::hasTable('project_milestones')) {
            Schema::create('project_milestones', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->string('title', 200);
                $table->text('description')->nullable();
                $table->string('status', 30)->default('pending')->index(); // pending | in_progress | completed
                $table->date('due_date')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 10. Private project documents (stored outside public disk)
        if (! Schema::hasTable('project_documents')) {
            Schema::create('project_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('title', 200);
                $table->text('description')->nullable();
                $table->string('file_path', 500);
                $table->string('original_name', 255);
                $table->string('mime_type', 120)->nullable();
                $table->unsignedBigInteger('file_size')->default(0);
                $table->boolean('is_client_visible')->default(true);
                $table->timestamps();
            });
        }

        // 11. Project updates & client-admin discussion thread
        if (! Schema::hasTable('project_updates')) {
            Schema::create('project_updates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('sender_role', 20)->default('admin'); // admin | client | system
                $table->text('body');
                $table->boolean('is_internal')->default(false)->index();
                $table->timestamps();
            });
        }

        // 12. Optional ownership link on contact messages / inquiries
        Schema::table('messages', function (Blueprint $table) {
            if (! Schema::hasColumn('messages', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
        });

        // 13. Articles table (Admin-managed engineering articles)
        if (! Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table) {
                $table->id();
                $table->string('title', 255);
                $table->string('title_am', 255)->nullable();
                $table->string('slug', 255)->unique();
                $table->text('summary');
                $table->text('summary_am')->nullable();
                $table->longText('content')->nullable();
                $table->string('thumbnail_url', 500)->nullable();
                $table->unsignedSmallInteger('read_time')->default(5);
                $table->string('published_label', 60)->nullable();
                $table->json('tags')->nullable();
                $table->boolean('is_published')->default(true)->index();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // 14. Testimonials table (Admin-managed client endorsements)
        if (! Schema::hasTable('testimonials')) {
            Schema::create('testimonials', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('role', 180);
                $table->string('role_am', 180)->nullable();
                $table->string('company', 120)->nullable();
                $table->string('avatar_url', 500)->nullable();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('quote');
                $table->text('quote_am')->nullable();
                $table->boolean('is_published')->default(true)->index();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('articles');

        Schema::table('messages', function (Blueprint $table) {
            if (Schema::hasColumn('messages', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });

        Schema::dropIfExists('project_updates');
        Schema::dropIfExists('project_documents');
        Schema::dropIfExists('project_milestones');
        Schema::dropIfExists('client_project');

        Schema::table('projects', function (Blueprint $table) {
            $cols = array_filter(
                ['delivery_status', 'progress_percentage', 'target_launch_date', 'deliverables_summary'],
                fn ($col) => Schema::hasColumn('projects', $col)
            );
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('client_profiles');

        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(
                ['is_active', 'last_login_at', 'last_login_ip'],
                fn ($col) => Schema::hasColumn('users', $col)
            );
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
