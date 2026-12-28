<?php

use App\Http\Controllers\Api\AdminClientController;
use App\Http\Controllers\Api\AdminProjectDeliveryController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientPortalController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\SkillController;
use App\Http\Controllers\Api\TestimonialController;
use App\Http\Controllers\Api\UploadController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RESTful API Routes with Server-Side RBAC
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // ----------------------------------------------------------------------
    // 1. Public Portfolio Endpoints
    // ----------------------------------------------------------------------
    Route::get('/profile', [ProfileController::class, 'index']);
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{slug}', [ProjectController::class, 'show']);
    Route::get('/skills', [SkillController::class, 'index']);
    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/testimonials', [TestimonialController::class, 'index']);
    Route::get('/download-cv', [ProfileController::class, 'downloadCv']);

    // Secure Email OTP Verification for Public Contact Form
    Route::post('/contact/send-otp', [ContactController::class, 'sendOtp'])->middleware('throttle:6,1');
    Route::post('/contact/verify-otp', [ContactController::class, 'verifyOtp'])->middleware('throttle:10,1');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1');

    // Privacy-preserving public visitor analytics
    Route::post('/analytics/visit', [AnalyticsController::class, 'recordVisit'])->middleware('throttle:30,1');

    // ----------------------------------------------------------------------
    // 2. Authentication Endpoints (Unified Login, Automatic Role Detection)
    // ----------------------------------------------------------------------
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:5,1');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1');

        Route::middleware(['auth:sanctum', 'active'])->group(function () {
            Route::get('/user', [AuthController::class, 'user']);
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::post('/change-password', [AuthController::class, 'changePassword']);
        });
    });

    // ----------------------------------------------------------------------
    // 3. Authenticated Client Portal Endpoints (Strict Ownership Enforcement)
    // ----------------------------------------------------------------------
    Route::prefix('client')
        ->middleware(['auth:sanctum', 'active', 'role:client,admin', 'throttle:60,1'])
        ->group(function () {
            Route::get('/dashboard', [ClientPortalController::class, 'dashboard']);
            Route::get('/projects', [ClientPortalController::class, 'projects']);
            Route::get('/projects/{projectId}', [ClientPortalController::class, 'showProject']);
            Route::post('/projects/{projectId}/updates', [ClientPortalController::class, 'storeProjectUpdate']);
            Route::get('/documents/{documentId}/download', [ClientPortalController::class, 'downloadDocument']);

            Route::get('/inquiries', [ClientPortalController::class, 'inquiries']);
            Route::get('/inquiries/{id}', [ClientPortalController::class, 'showInquiry']);
            Route::put('/inquiries/{id}', [ClientPortalController::class, 'updateInquiry']);
            Route::post('/inquiries/{id}/reply', [ClientPortalController::class, 'replyInquiry']);
        });

    // ----------------------------------------------------------------------
    // 4. Protected Administrator Endpoints (Role + Permission Enforced)
    // ----------------------------------------------------------------------
    Route::prefix('admin')
        ->middleware(['auth:sanctum', 'active', 'role:admin'])
        ->group(function () {
            Route::post('/change-password', [AuthController::class, 'changePassword']);

            // File & image uploads
            Route::post('/upload', [UploadController::class, 'upload'])->middleware('permission:manage_content');

            // Projects CRUD & client delivery management
            Route::middleware('permission:manage_projects')->group(function () {
                Route::post('/projects', [ProjectController::class, 'store']);
                Route::put('/projects/{id}', [ProjectController::class, 'update']);
                Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);

                Route::get('/projects/{projectId}/details', [AdminProjectDeliveryController::class, 'show']);
                Route::post('/projects/{projectId}/milestones', [AdminProjectDeliveryController::class, 'storeMilestone']);
                Route::put('/milestones/{id}', [AdminProjectDeliveryController::class, 'updateMilestone']);
                Route::delete('/milestones/{id}', [AdminProjectDeliveryController::class, 'destroyMilestone']);

                Route::post('/projects/{projectId}/documents', [AdminProjectDeliveryController::class, 'storeDocument']);
                Route::get('/documents/{id}/download', [AdminProjectDeliveryController::class, 'downloadDocument']);
                Route::delete('/documents/{id}', [AdminProjectDeliveryController::class, 'destroyDocument']);

                Route::post('/projects/{projectId}/updates', [AdminProjectDeliveryController::class, 'storeUpdate']);
            });

            // Skills CRUD
            Route::middleware('permission:manage_content')->group(function () {
                Route::post('/skills', [SkillController::class, 'store']);
                Route::put('/skills/{id}', [SkillController::class, 'update']);
                Route::delete('/skills/{id}', [SkillController::class, 'destroy']);

                Route::post('/experiences', [ProfileController::class, 'storeExperience']);
                Route::put('/experiences/{id}', [ProfileController::class, 'updateExperience']);
                Route::delete('/experiences/{id}', [ProfileController::class, 'destroyExperience']);
            });

            // Articles CRUD
            Route::middleware('permission:manage_articles')->group(function () {
                Route::get('/articles', [ArticleController::class, 'adminIndex']);
                Route::post('/articles', [ArticleController::class, 'store']);
                Route::put('/articles/{id}', [ArticleController::class, 'update']);
                Route::delete('/articles/{id}', [ArticleController::class, 'destroy']);
            });

            // Testimonials CRUD
            Route::middleware('permission:manage_testimonials')->group(function () {
                Route::get('/testimonials', [TestimonialController::class, 'adminIndex']);
                Route::post('/testimonials', [TestimonialController::class, 'store']);
                Route::put('/testimonials/{id}', [TestimonialController::class, 'update']);
                Route::delete('/testimonials/{id}', [TestimonialController::class, 'destroy']);
            });

            // Client Account Management
            Route::middleware('permission:manage_clients')->group(function () {
                Route::get('/clients', [AdminClientController::class, 'index']);
                Route::post('/clients', [AdminClientController::class, 'store']);
                Route::put('/clients/{id}', [AdminClientController::class, 'update']);
                Route::delete('/clients/{id}', [AdminClientController::class, 'destroy']);
            });

            // Project <-> Client Assignments & Per-Project Permissions
            Route::middleware('permission:assign_projects')->group(function () {
                Route::post('/clients/{id}/projects', [AdminClientController::class, 'assignProject']);
                Route::put('/clients/{id}/projects/{projectId}', [AdminClientController::class, 'updateAssignment']);
                Route::delete('/clients/{id}/projects/{projectId}', [AdminClientController::class, 'unassignProject']);
            });

            // Role & Permission Matrix
            Route::middleware('permission:manage_permissions')->group(function () {
                Route::get('/roles', [AdminClientController::class, 'roles']);
                Route::put('/roles/{id}/permissions', [AdminClientController::class, 'updateRolePermissions']);
            });

            // Contact Messages & Inquiries
            Route::middleware('permission:view_messages')->group(function () {
                Route::get('/messages', [ContactController::class, 'index']);
                Route::get('/messages/{id}', [ContactController::class, 'show']);
                Route::post('/messages/{id}/reply', [ContactController::class, 'reply']);
                Route::put('/messages/{id}/status', [ContactController::class, 'updateStatus']);
                Route::put('/messages/{id}/read', [ContactController::class, 'markAsRead']);
                Route::post('/messages/{id}/link-client', [ContactController::class, 'linkClient']);
                Route::delete('/messages/{id}', [ContactController::class, 'destroy']);
            });

            // Analytics
            Route::get('/analytics', [AnalyticsController::class, 'stats'])->middleware('permission:view_analytics');

            // Website Settings / Profile
            Route::put('/profile', [ProfileController::class, 'update'])->middleware('permission:manage_settings');
        });
});
