<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ClientProfile;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Permission;
use App\Models\ProfileSetting;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\ProjectUpdate;
use App\Models\Role;
use App\Models\Skill;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Seed RBAC Roles & Permissions
        $adminRole = Role::updateOrCreate(
            ['name' => Role::ADMIN],
            [
                'display_name' => 'Administrator',
                'description' => 'Full administrative access to portfolio, content, clients, and RBAC settings.',
            ]
        );

        $clientRole = Role::updateOrCreate(
            ['name' => Role::CLIENT],
            [
                'display_name' => 'Client',
                'description' => 'Restricted client access to assigned projects, milestones, documents, and own inquiries.',
            ]
        );

        $permissionsMatrix = [
            ['name' => 'manage_projects', 'display_name' => 'Manage Projects', 'group' => 'admin', 'description' => 'Create, edit, delete projects, milestones, and deliverables.'],
            ['name' => 'manage_content', 'display_name' => 'Manage Portfolio Content', 'group' => 'admin', 'description' => 'Manage skills, experiences, and media uploads.'],
            ['name' => 'manage_articles', 'display_name' => 'Manage Articles', 'group' => 'admin', 'description' => 'Create, edit, and publish engineering articles.'],
            ['name' => 'manage_testimonials', 'display_name' => 'Manage Testimonials', 'group' => 'admin', 'description' => 'Create, edit, and publish client testimonials.'],
            ['name' => 'manage_clients', 'display_name' => 'Manage Client Accounts', 'group' => 'admin', 'description' => 'Create, update, suspend, or remove client accounts.'],
            ['name' => 'assign_projects', 'display_name' => 'Assign Projects', 'group' => 'admin', 'description' => 'Assign projects and set per-project client access permissions.'],
            ['name' => 'manage_permissions', 'display_name' => 'Manage Permissions', 'group' => 'admin', 'description' => 'Configure role permissions and RBAC policies.'],
            ['name' => 'view_messages', 'display_name' => 'View Messages & Inquiries', 'group' => 'admin', 'description' => 'View, reply to, update status, and manage contact inquiries.'],
            ['name' => 'manage_settings', 'display_name' => 'Manage Website Settings', 'group' => 'admin', 'description' => 'Update site branding, profile, stats, and CV settings.'],
            ['name' => 'view_analytics', 'display_name' => 'View Analytics', 'group' => 'admin', 'description' => 'Access visitor and operational dashboard metrics.'],
            ['name' => 'view_assigned_projects', 'display_name' => 'View Assigned Projects', 'group' => 'client', 'description' => 'View projects explicitly assigned to the client account.'],
            ['name' => 'view_project_documents', 'display_name' => 'View Project Documents', 'group' => 'client', 'description' => 'Download authorized documents on assigned projects.'],
            ['name' => 'comment_assigned_projects', 'display_name' => 'Comment on Projects', 'group' => 'client', 'description' => 'Send messages and updates on assigned projects.'],
            ['name' => 'view_own_inquiries', 'display_name' => 'View Own Inquiries', 'group' => 'client', 'description' => 'View and reply to inquiries owned by the client account.'],
        ];

        $permissionModels = [];
        foreach ($permissionsMatrix as $perm) {
            $permissionModels[$perm['name']] = Permission::updateOrCreate(
                ['name' => $perm['name']],
                $perm
            );
        }

        $adminRole->permissions()->sync(collect($permissionModels)->pluck('id')->all());
        $clientRole->permissions()->sync([
            $permissionModels['view_assigned_projects']->id,
            $permissionModels['view_project_documents']->id,
            $permissionModels['comment_assigned_projects']->id,
            $permissionModels['view_own_inquiries']->id,
        ]);

        // 1. Create Authorized Admin User (require explicit password outside local/testing)
        $adminEmail = Str::lower(trim((string) env('SEED_ADMIN_EMAIL', 'admin@portfolio.com')));
        $envAdminPassword = env('SEED_ADMIN_PASSWORD');
        $adminPassword = (is_string($envAdminPassword) && trim($envAdminPassword) !== '')
            ? $envAdminPassword
            : (app()->environment(['local', 'testing']) ? 'Password123!' : null);

        $adminUser = User::where('email', $adminEmail)->first();
        if (! $adminUser) {
            if ($adminPassword === null) {
                $this->command?->warn("Skipping admin user seed for [{$adminEmail}]: set SEED_ADMIN_PASSWORD in production.");
            } else {
                $adminUser = User::create([
                    'email' => $adminEmail,
                    'name' => 'Amir Hassen',
                    'password' => Hash::make($adminPassword),
                    'is_active' => true,
                ]);
            }
        }
        $adminUser?->roles()->syncWithoutDetaching([$adminRole->id]);

        // 2. Seed Categorized Technical Skills (no fake percentage UI)
        $skillsData = [
            // Backend & APIs (category: backend)
            ['name' => 'Laravel 11', 'category' => 'backend', 'proficiency_percentage' => 90, 'icon_class' => 'si-laravel', 'sort_order' => 1],
            ['name' => 'PHP', 'category' => 'backend', 'proficiency_percentage' => 88, 'icon_class' => 'si-php', 'sort_order' => 2],
            ['name' => 'Python', 'category' => 'backend', 'proficiency_percentage' => 85, 'icon_class' => 'si-python', 'sort_order' => 3],
            ['name' => 'FastAPI', 'category' => 'backend', 'proficiency_percentage' => 84, 'icon_class' => 'si-fastapi', 'sort_order' => 4],
            ['name' => 'Node.js', 'category' => 'backend', 'proficiency_percentage' => 80, 'icon_class' => 'si-nodedotjs', 'sort_order' => 5],
            ['name' => 'RESTful APIs', 'category' => 'backend', 'proficiency_percentage' => 90, 'icon_class' => 'si-openapiinitiative', 'sort_order' => 6],
            ['name' => 'SQLAlchemy', 'category' => 'backend', 'proficiency_percentage' => 80, 'icon_class' => 'si-sqlalchemy', 'sort_order' => 7],
            ['name' => 'Laravel Sanctum', 'category' => 'backend', 'proficiency_percentage' => 88, 'icon_class' => 'si-laravel', 'sort_order' => 8],

            // Frontend & Mobile (category: frontend)
            ['name' => 'Vue 3', 'category' => 'frontend', 'proficiency_percentage' => 90, 'icon_class' => 'si-vuedotjs', 'sort_order' => 9],
            ['name' => 'Pinia', 'category' => 'frontend', 'proficiency_percentage' => 85, 'icon_class' => 'si-pinia', 'sort_order' => 10],
            ['name' => 'React 18', 'category' => 'frontend', 'proficiency_percentage' => 84, 'icon_class' => 'si-react', 'sort_order' => 11],
            ['name' => 'Vite', 'category' => 'frontend', 'proficiency_percentage' => 86, 'icon_class' => 'si-vite', 'sort_order' => 12],
            ['name' => 'Tailwind CSS', 'category' => 'frontend', 'proficiency_percentage' => 92, 'icon_class' => 'si-tailwindcss', 'sort_order' => 13],
            ['name' => 'Flutter', 'category' => 'frontend', 'proficiency_percentage' => 84, 'icon_class' => 'si-flutter', 'sort_order' => 14],
            ['name' => 'JavaScript (ES6+)', 'category' => 'frontend', 'proficiency_percentage' => 88, 'icon_class' => 'si-javascript', 'sort_order' => 15],
            ['name' => 'HTML5', 'category' => 'frontend', 'proficiency_percentage' => 92, 'icon_class' => 'si-html5', 'sort_order' => 16],
            ['name' => 'CSS3', 'category' => 'frontend', 'proficiency_percentage' => 90, 'icon_class' => 'si-css3', 'sort_order' => 17],

            // Databases & AI/ML (category: database)
            ['name' => 'MySQL', 'category' => 'database', 'proficiency_percentage' => 90, 'icon_class' => 'si-mysql', 'sort_order' => 18],
            ['name' => 'TiDB Cloud', 'category' => 'database', 'proficiency_percentage' => 82, 'icon_class' => 'si-tidb', 'sort_order' => 19],
            ['name' => 'SQLite', 'category' => 'database', 'proficiency_percentage' => 86, 'icon_class' => 'si-sqlite', 'sort_order' => 20],
            ['name' => 'scikit-learn (K-Means, Random Forest, Logistic Regression)', 'category' => 'database', 'proficiency_percentage' => 82, 'icon_class' => 'si-scikitlearn', 'sort_order' => 21],

            // DevOps & Workflow (category: tools)
            ['name' => 'Docker', 'category' => 'tools', 'proficiency_percentage' => 84, 'icon_class' => 'si-docker', 'sort_order' => 22],
            ['name' => 'Git', 'category' => 'tools', 'proficiency_percentage' => 90, 'icon_class' => 'si-git', 'sort_order' => 23],
            ['name' => 'GitHub', 'category' => 'tools', 'proficiency_percentage' => 90, 'icon_class' => 'si-github', 'sort_order' => 24],
            ['name' => 'Postman', 'category' => 'tools', 'proficiency_percentage' => 88, 'icon_class' => 'si-postman', 'sort_order' => 25],
            ['name' => 'Vercel', 'category' => 'tools', 'proficiency_percentage' => 86, 'icon_class' => 'si-vercel', 'sort_order' => 26],
            ['name' => 'Render', 'category' => 'tools', 'proficiency_percentage' => 84, 'icon_class' => 'si-render', 'sort_order' => 27],
        ];

        $skillModels = [];
        foreach ($skillsData as $s) {
            $skillModels[$s['name']] = Skill::updateOrCreate(
                ['name' => $s['name']],
                $s
            );
        }

        // Helper for attaching skills that are also used on projects
        $ensureSkill = function (string $name, string $category = 'frontend', string $icon = 'si-code') use (&$skillModels) {
            if (! isset($skillModels[$name])) {
                $skillModels[$name] = Skill::firstOrCreate(
                    ['name' => $name],
                    [
                        'category' => $category,
                        'proficiency_percentage' => 80,
                        'icon_class' => $icon,
                        'sort_order' => count($skillModels) + 1,
                    ]
                );
            }
            return $skillModels[$name]->id;
        };

        // 3. Seed Featured & Full-Stack Projects (Amir Hassen's real portfolio)
        $projectsData = [
            [
                'title' => 'MarketWise AI',
                'category' => 'AI & ML',
                'slug' => 'marketwise-ai',
                'summary' => 'Banking marketing analytics and customer intelligence platform featuring K-Means customer segmentation, Logistic Regression & Random Forest response prediction, a hybrid product recommendation engine, 30-day campaign contact guards, and bilingual English/Amharic campaign copy.',
                'description' => 'Full-stack banking marketing intelligence platform combining applied machine learning pipelines with an interactive React 18 analytics workspace. Enables marketing teams to segment customers, predict campaign response likelihood, prevent contact fatigue via 30-day cooldown guards, and generate localized English/Amharic campaign messaging.',
                'problem_solved' => 'Blanket bank marketing campaigns suffered from low response rates and repeated customer contact fatigue. MarketWise AI unifies K-Means clustering, Logistic Regression & Random Forest propensity scoring, hybrid product recommendations, and automated 30-day contact guardrails inside one decision dashboard.',
                'database_architecture' => 'Normalized MySQL schema accessed via SQLAlchemy ORM storing customer feature snapshots, cluster assignments, model propensity scores, recommendation rankings, and campaign contact audit logs with rolling 30-day cooldown queries.',
                'thumbnail_url' => null,
                'live_demo_url' => null,
                'github_url' => null,
                'vercel_url' => null,
                'is_featured' => true,
                'sort_order' => 1,
                'skills' => ['FastAPI', 'React 18', 'Vite', 'Tailwind CSS', 'MySQL', 'scikit-learn (K-Means, Random Forest, Logistic Regression)', 'Recharts'],
            ],
            [
                'title' => 'ArtisanConnect',
                'category' => 'Mobile & Web',
                'slug' => 'artisanconnect',
                'summary' => 'Multi-role e-commerce marketplace connecting Ethiopian artisans, customers, and admins. Includes a Flutter mobile app with SQLite offline caching, a Laravel REST API and Blade admin moderation console, artisan verification uploads, and a custom Ethiopian Modern bilingual (EN / አማ) interface.',
                'description' => 'Cross-platform marketplace bridging Ethiopian artisans directly with buyers while giving administrators full verification and moderation controls. Ships a Flutter mobile client engineered for intermittent connectivity alongside a Sanctum-secured Laravel REST backend and Blade admin console.',
                'problem_solved' => 'Independent Ethiopian artisans struggled with limited digital reach, unreliable mobile connectivity, and trust gaps with online buyers. ArtisanConnect solves these with offline-first SQLite caching, verified artisan document uploads, admin approval workflows, and a custom Ethiopian Modern bilingual (EN / አማ) UX.',
                'database_architecture' => 'Relational MySQL backend with strict role separation (artisan, customer, admin), verification media tables, product catalogs, orders, and Sanctum token auth—mirrored locally inside Flutter via SQLite cache tables for resilient offline browsing.',
                'thumbnail_url' => null,
                'live_demo_url' => null,
                'github_url' => null,
                'vercel_url' => null,
                'is_featured' => true,
                'sort_order' => 2,
                'skills' => ['Flutter', 'Laravel 11', 'MySQL', 'SQLite', 'Laravel Sanctum'],
            ],
            [
                'title' => 'Helpdesk Pro',
                'category' => 'Full-Stack',
                'slug' => 'helpdesk-pro',
                'summary' => 'Unified IT helpdesk, customer support ticketing, and billing management platform with role-based workflows and reactive state management.',
                'description' => 'Full-stack SaaS helpdesk and billing platform streamlining IT support operations. Combines ticket lifecycle tracking, priority routing, role-based access control, invoice/billing workflows, and reactive Vue 3 + Pinia client state management.',
                'problem_solved' => 'Fragmented spreadsheets and email threads made tracking support SLAs and associated client billing slow and error-prone. Helpdesk Pro centralizes tickets, role-scoped queues, and billing records in one auditable full-stack platform.',
                'database_architecture' => 'Normalized MySQL schema linking users, roles, departments, tickets, status transitions, comments, and billing invoices with indexed lookups by assignee, priority, and ticket state.',
                'thumbnail_url' => '/images/projects/helpdesk-pro.jpeg',
                'live_demo_url' => null,
                'github_url' => 'https://github.com/amirhassen-dev/helpdesk-pro',
                'vercel_url' => null,
                'is_featured' => true,
                'sort_order' => 3,
                'skills' => ['Laravel 11', 'Vue 3', 'Pinia', 'Tailwind CSS', 'MySQL'],
            ],
            [
                'title' => 'Kenean Cake & Bread',
                'category' => 'Full-Stack',
                'slug' => 'kenean-cake-and-bread',
                'summary' => 'Multi-branch bakery e-commerce and operations management system built for ordering, catalog control, and branch-level workflows.',
                'description' => 'Full-stack bakery commerce and operations platform enabling customers to browse products and place orders online while giving managers branch-level catalog, inventory, and fulfillment visibility across multiple bakery locations.',
                'problem_solved' => 'Coordinating online orders, product catalogs, and daily stock across multiple bakery branches created fulfillment mismatches. The system separates branch operations cleanly while maintaining a unified storefront and admin portal.',
                'database_architecture' => 'Multi-branch relational MySQL schema modeling branches, product categories, SKU pricing, branch-scoped order queues, line items, and customer fulfillment statuses with foreign-key integrity.',
                'thumbnail_url' => '/images/projects/kenean-cake-and-bread.jpeg',
                'live_demo_url' => null,
                'github_url' => 'https://github.com/amirhassen-dev/kenean-cake-and-bread',
                'vercel_url' => null,
                'is_featured' => false,
                'sort_order' => 4,
                'skills' => ['Laravel 11', 'Vue 3', 'Blade', 'Tailwind CSS', 'MySQL'],
            ],
            [
                'title' => 'Hotel Management PMS',
                'category' => 'Full-Stack',
                'slug' => 'hotel-management-pms',
                'summary' => 'Full-featured Property Management System with room inventory, reservation booking engine, and guest billing workflows.',
                'description' => 'Web-based Property Management System (PMS) engineered for hotel front-desk teams and guests. Supports real-time room inventory availability, reservation booking lifecycles, check-in/check-out tracking, and itemized guest billing.',
                'problem_solved' => 'Manual reservation ledgers risked double-bookings and billing discrepancies at checkout. Automated date-overlap availability validation and structured guest folio billing eliminate booking conflicts.',
                'database_architecture' => 'Relational MySQL design covering room types, individual room inventory, reservations with check-in/check-out date ranges, guests, payments, and itemized invoice folios.',
                'thumbnail_url' => '/images/projects/hotel-management-pms.jpeg',
                'live_demo_url' => null,
                'github_url' => 'https://github.com/amirhassen-dev/hotel-management-pms',
                'vercel_url' => null,
                'is_featured' => false,
                'sort_order' => 5,
                'skills' => ['Laravel 11', 'MySQL', 'Tailwind CSS', 'JavaScript (ES6+)'],
            ],
            [
                'title' => 'Dynamic Personal Portfolio & CMS',
                'category' => 'Full-Stack',
                'slug' => 'personal-portfolio',
                'summary' => 'Full-stack developer portfolio backed by a custom admin dashboard for managing projects, skills, and inquiries, deployed across Vercel, Dockerized Render, and TiDB Cloud.',
                'description' => 'Production-ready full-stack developer portfolio and CMS featuring RBAC-protected admin and client portals, OTP-verified contact inquiries, bilingual English/Amharic UI, dynamic CV generation, visitor analytics, and multi-cloud container deployment.',
                'problem_solved' => 'Static portfolios require redeploying code for every content edit and lack secure client collaboration tools. This CMS-backed platform pairs a fast Vue 3 SPA on Vercel with a Dockerized Laravel 11 API on Render and TiDB Cloud MySQL.',
                'database_architecture' => 'Normalized MySQL / TiDB Cloud schema with RBAC role/permission pivots, project-skill mappings, client delivery milestones, private documents, OTP email verifications, and soft deletes.',
                'thumbnail_url' => null,
                'live_demo_url' => null,
                'github_url' => 'https://github.com/amirhassen-dev/personal-portfolio',
                'vercel_url' => null,
                'is_featured' => false,
                'sort_order' => 6,
                'skills' => ['Laravel 11', 'Vue 3', 'Tailwind CSS', 'MySQL', 'Docker'],
            ],
        ];

        $extraSkillCategories = [
            'Recharts' => 'frontend',
            'Blade' => 'frontend',
        ];

        foreach ($projectsData as $pData) {
            $skills = $pData['skills'];
            unset($pData['skills']);

            $project = Project::updateOrCreate(
                ['slug' => $pData['slug']],
                $pData
            );

            $skillIds = [];
            foreach ($skills as $sName) {
                $cat = $extraSkillCategories[$sName] ?? 'backend';
                $skillIds[] = $ensureSkill($sName, $cat);
            }
            $project->skills()->sync($skillIds);
        }

        // 4. Seed Experience & Education Timeline (Amir Hassen)
        $experiencesData = [
            [
                'period' => '2025 – Present (1+ Year)',
                'role_title' => 'Full-Stack Software Developer (Independent & Academic Projects)',
                'institution' => 'Dessie, Ethiopia',
                'type' => 'career',
                'description' => implode("\n", [
                    'Architected and deployed full-stack web and mobile applications using Laravel 11, Vue 3, React, FastAPI, Flutter, and MySQL.',
                    'Built production-style features including role-based access control (RBAC), admin moderation workflows, offline-first SQLite caching, REST APIs with Sanctum/JWT auth, and Dockerized cloud deployments (Vercel, Render, TiDB Cloud).',
                    'Developed bilingual (English / Amharic) user interfaces and machine-learning-powered analytics tools aligned with formal Software Requirements Specifications (SRS).',
                ]),
                'sort_order' => 1,
            ],
            [
                'period' => '4th Year (Ongoing)',
                'role_title' => 'B.Sc. in Software Engineering (4th Year)',
                'institution' => 'Wollo University — Ethiopia',
                'type' => 'education',
                'description' => 'Focus areas: Full-Stack Web Engineering, Mobile Application Development, Database Systems, Software Requirements & Architecture, and Applied Machine Learning.',
                'sort_order' => 2,
            ],
        ];

        foreach ($experiencesData as $exp) {
            Experience::updateOrCreate(
                [
                    'role_title' => $exp['role_title'],
                    'institution' => $exp['institution'],
                ],
                $exp
            );
        }

        // 5. Seed Profile Settings & Accurate Stats (Amir Hassen)
        ProfileSetting::updateOrCreate(
            ['id' => 1],
            [
                'brand_name' => 'AMIR.DEV',
                'developer_name' => 'Amir Hassen',
                'status_badge' => 'Open to Remote & On-Site Internships / Projects',
                'tagline' => 'Full-Stack Software Engineer | 4th-Year Software Engineering Student',
                'hero_title' => 'Building Scalable Web, Mobile & AI Systems',
                'hero_subtitle' => 'Building scalable web applications, mobile platforms, and AI-powered systems with Laravel, Vue, React, FastAPI, and Flutter.',
                'about_heading' => 'About Me',
                'about_lead' => '4th-year Software Engineering student at Wollo University building clean, production-ready full-stack software.',
                'about_bio' => 'I am a 4th-year Software Engineering student at Wollo University with over 1 year of hands-on experience designing, building, and deploying full-stack software. I specialize in turning complex real-world requirements into clean, production-ready systems—from multi-branch e-commerce and IT helpdesk platforms to cross-platform Flutter apps and machine-learning analytics dashboards. I care deeply about clean RESTful architecture, reliable databases, and thoughtful user interfaces—including bilingual English and Amharic web/mobile experiences.',
                'avatar_url' => '/images/avatar.png',
                'cv_url' => '/api/v1/download-cv',
                'email' => 'amirhassen2025@gmail.com',
                'github_url' => 'https://github.com/amirhassen-dev',
                'linkedin_url' => 'https://linkedin.com/in/amir-hassen-yimer-2bb470369',
                'telegram_url' => '',
                'twitter_url' => '',
                'stats' => [
                    [
                        'value' => '1+ Year',
                        'label' => 'Hands-On Engineering Experience',
                        'accent' => 'cyan',
                    ],
                    [
                        'value' => '6+',
                        'label' => 'Full-Stack & ML Projects',
                        'accent' => 'emerald',
                    ],
                    [
                        'value' => '4th Year',
                        'label' => 'B.Sc. Software Eng. · Wollo Univ.',
                        'accent' => 'purple',
                    ],
                    [
                        'value' => 'EN / አማ',
                        'label' => 'Bilingual UI/UX Engineering',
                        'accent' => 'pink',
                    ],
                ],
            ]
        );

        // 6. Seed Sample Message (Admin inbox demo)
        Message::firstOrCreate(
            ['sender_email' => 'hiring@example.com'],
            [
                'sender_name' => 'Engineering Team',
                'project_type' => 'Full-Stack Engineering Internship',
                'budget_range' => 'Internship / Project',
                'message' => 'Hello Amir! We reviewed your Laravel, Vue 3, FastAPI, and Flutter projects and would love to discuss an engineering opportunity.',
                'is_read' => false,
                'ip_address' => '127.0.0.1',
            ]
        );

        // 7. Seed Articles (Admin-managed)
        $articlesData = [
            [
                'slug' => 'resilient-double-entry-ledgers',
                'title' => 'Designing Clean RESTful APIs with Laravel 11, Sanctum & RBAC',
                'title_am' => 'በ Laravel 11፣ Sanctum እና RBAC አስተማማኝ የ REST API መገንባት',
                'summary' => 'Structuring role-based access control, Form Request validation, and clean ownership checks across full-stack Laravel and Vue 3 apps.',
                'summary_am' => 'በ Laravel እና Vue 3 አፕሊኬሽኖች ውስጥ የ RBAC ፍቃድ አስተዳደር፣ Form Request ማረጋገጫ እና ደህንነቱ የተጠበቀ የኤፒአይ አደረጃጀት።',
                'read_time' => 6,
                'published_label' => 'Oct 2026',
                'tags' => ['Laravel', 'MySQL', 'Architecture'],
                'thumbnail_url' => null,
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'offline-first-flutter-sqlite',
                'title' => 'Offline-First Mobile Experiences with Flutter & SQLite Caching',
                'title_am' => 'በ Flutter እና SQLite አማካኝነት ያለ ኢንተርኔት የሚሰሩ ሞባይል መተግበሪያዎች',
                'summary' => 'Patterns for keeping Ethiopian e-commerce catalogs responsive on intermittent networks using local SQLite caches and Laravel REST sync.',
                'summary_am' => 'ደካማ የኔትወርክ ግንኙነት ባለበት አካባቢ ፈጣን የኢ-ኮሜርስ ተሞክሮ ለመስጠት SQLite ካሺንግን ከ Laravel ኤፒአይ ጋር ማቀናጀት።',
                'read_time' => 5,
                'published_label' => 'Sep 2026',
                'tags' => ['Flutter', 'SQLite', 'Mobile'],
                'thumbnail_url' => null,
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'applied-ml-fastapi-react',
                'title' => 'Serving scikit-learn Models with FastAPI, React 18 & Docker',
                'title_am' => 'የ scikit-learn ሞዴሎችን በ FastAPI፣ React 18 እና Docker ማቅረብ',
                'summary' => 'Bridging K-Means clustering, Random Forest propensity scoring, and interactive Recharts dashboards inside a production-ready workflow.',
                'summary_am' => 'K-Means፣ Random Forest ትንበያ እና በይነተገናኝ Recharts ዳሽቦርዶችን በዘመናዊ ሲስተም ውስጥ ማገናኘት።',
                'read_time' => 7,
                'published_label' => 'Aug 2026',
                'tags' => ['FastAPI', 'ML', 'Docker'],
                'thumbnail_url' => null,
                'is_published' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($articlesData as $art) {
            Article::updateOrCreate(['slug' => $art['slug']], $art);
        }

        // 8. Seed Testimonials (kept as drafts until real attributions are added in Admin CMS)
        $testimonialsData = [
            [
                'name' => '[Teammate Name]',
                'role' => 'Software Engineering Project Collaborator, Wollo University',
                'role_am' => 'የሶፍትዌር ኢንጂነሪንግ ፕሮጀክት ተባባሪ፣ ወሎ ዩኒቨርሲቲ',
                'company' => '',
                'avatar_url' => null,
                'rating' => 5,
                'quote' => 'Amir has a rare ability to take a complex requirements spec and turn it into a clean, working full-stack system ahead of schedule. From designing normalized MySQL schemas to wiring up fast APIs and polished interfaces, he handles both backend logic and frontend details with real ownership.',
                'quote_am' => 'አሚር ውስብስብ የሲስተም መስፈርቶችን ወስዶ ከጊዜ ሰሌዳው ቀድሞ ንጹህ እና የሚሰራ ሙሉ ሲስተም የመገንባት ብርቅዬ ችሎታ አለው። ከተደራጀ MySQL ዳታቤዝ እስከ ፈጣን ኤፒአይ እና ውብ ገጽታ ድረስ ሁሉንም በሃላፊነት ይወጣል።',
                'is_published' => false,
                'sort_order' => 1,
            ],
            [
                'name' => '[Reviewer / Senior Peer Name]',
                'role' => 'Full-Stack Peer Reviewer',
                'role_am' => 'የፉል-ስታክ አቻ ገምጋሚ',
                'company' => '',
                'avatar_url' => null,
                'rating' => 5,
                'quote' => "Working with Amir on multi-role platforms showed how thorough he is as an engineer. He doesn't just make features work—he thinks through edge cases like role permissions, admin moderation, offline mobile caching, and bilingual usability before they become problems.",
                'quote_am' => 'ከአሚር ጋር በባለብዙ-ሚና ፕላትፎርሞች ላይ መስራት ምን ያህል ጥንቃቄ የተሞላበት ኢንጂነር እንደሆነ አሳይቷል። ባህሪያትን እንዲሰሩ ከማድረግ ባለፈ የፍቃድ አስተዳደር፣ ሞደሬሽን፣ ኦፍላይን ካሺንግ እና የሁለት ቋንቋ አጠቃቀምን አስቀድሞ ያስባል።',
                'is_published' => false,
                'sort_order' => 2,
            ],
            [
                'name' => '[Instructor / Client Name]',
                'role' => 'Project Advisor / Client',
                'role_am' => 'የፕሮጀክት አማካሪ / ደንበኛ',
                'company' => '',
                'avatar_url' => null,
                'rating' => 5,
                'quote' => "Amir communicates clearly, learns new frameworks quickly, and delivers production-ready code. Whether he's troubleshooting a Docker deployment or refining a UI layout so it feels effortless to use, he brings reliability and strong engineering discipline to every build.",
                'quote_am' => 'አሚር በግልጽ ይግባባል፣ አዳዲስ ፍሬምወርኮችን በፍጥነት ይማራል፣ እንዲሁም ለፕሮዳክሽን ዝግጁ የሆነ ኮድ ያቀርባል። Docker ማስተካከልም ሆነ UI ማሻሻል በእያንዳንዱ ስራ ላይ አስተማማኝነት እና ዲሲፕሊን ያሳያል።',
                'is_published' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonialsData as $testData) {
            Testimonial::updateOrCreate(
                ['name' => $testData['name'], 'role' => $testData['role']],
                $testData
            );
        }

        // 9. Seed sample client accounts ONLY in local/testing environments (for RBAC isolation testing)
        if (app()->environment(['local', 'testing'])) {
            $marketwiseProject = Project::where('slug', 'marketwise-ai')->first();
            $artisanProject = Project::where('slug', 'artisanconnect')->first();

            if ($marketwiseProject) {
                $marketwiseProject->update([
                    'delivery_status' => 'in_progress',
                    'progress_percentage' => 80,
                    'target_launch_date' => now()->addWeeks(3)->format('Y-m-d'),
                    'deliverables_summary' => 'K-Means segmentation pipeline, propensity prediction endpoints, and bilingual campaign workspace.',
                ]);

                ProjectMilestone::firstOrCreate(
                    ['project_id' => $marketwiseProject->id, 'title' => 'Customer Feature Pipeline & Clustering'],
                    ['description' => 'Normalized MySQL feature schema and K-Means segmentation model.', 'status' => 'completed', 'completed_at' => now()->subDays(10), 'sort_order' => 1]
                );
                ProjectMilestone::firstOrCreate(
                    ['project_id' => $marketwiseProject->id, 'title' => 'Response Prediction & Guardrails'],
                    ['description' => 'Logistic Regression & Random Forest API endpoints with 30-day contact guards.', 'status' => 'in_progress', 'due_date' => now()->addDays(7)->format('Y-m-d'), 'sort_order' => 2]
                );
                ProjectMilestone::firstOrCreate(
                    ['project_id' => $marketwiseProject->id, 'title' => 'Bilingual Campaign Dashboard QA'],
                    ['description' => 'English / Amharic copy review and Recharts visual polish.', 'status' => 'pending', 'due_date' => now()->addWeeks(3)->format('Y-m-d'), 'sort_order' => 3]
                );
                ProjectUpdate::firstOrCreate(
                    ['project_id' => $marketwiseProject->id, 'sender_role' => 'admin', 'body' => 'Propensity scoring endpoints and 30-day campaign guardrails integrated into the React 18 workspace.'],
                    ['user_id' => $adminUser?->id, 'is_internal' => false]
                );
            }

            if ($artisanProject) {
                $artisanProject->update([
                    'delivery_status' => 'in_review',
                    'progress_percentage' => 90,
                    'target_launch_date' => now()->addDays(10)->format('Y-m-d'),
                    'deliverables_summary' => 'Flutter offline-first storefront, Laravel Sanctum API, and Blade admin moderation console.',
                ]);
            }

            $clientA = User::firstOrCreate(
                ['email' => 'client.a@example.com'],
                ['name' => 'Demo Client A', 'password' => Hash::make('ClientPass123!'), 'is_active' => true]
            );
            $clientA->roles()->syncWithoutDetaching([$clientRole->id]);
            ClientProfile::firstOrCreate(
                ['user_id' => $clientA->id],
                ['company_name' => 'Demo Organization A', 'job_title' => 'Product Lead', 'status' => 'active']
            );
            if ($marketwiseProject) {
                $clientA->assignedProjects()->syncWithoutDetaching([
                    $marketwiseProject->id => [
                        'access_level' => 'collaborator',
                        'can_view_documents' => true,
                        'can_comment' => true,
                        'assigned_by' => $adminUser?->id,
                        'assigned_at' => now(),
                    ],
                ]);
            }

            $clientB = User::firstOrCreate(
                ['email' => 'client.b@example.com'],
                ['name' => 'Demo Client B', 'password' => Hash::make('ClientPass123!'), 'is_active' => true]
            );
            $clientB->roles()->syncWithoutDetaching([$clientRole->id]);
            ClientProfile::firstOrCreate(
                ['user_id' => $clientB->id],
                ['company_name' => 'Demo Organization B', 'job_title' => 'Operations Lead', 'status' => 'active']
            );
            if ($artisanProject) {
                $clientB->assignedProjects()->syncWithoutDetaching([
                    $artisanProject->id => [
                        'access_level' => 'viewer',
                        'can_view_documents' => true,
                        'can_comment' => false,
                        'assigned_by' => $adminUser?->id,
                        'assigned_at' => now(),
                    ],
                ]);
            }
        }
    }
}
