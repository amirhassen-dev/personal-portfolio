<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Message;
use App\Models\Project;
use App\Models\Role;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\VisitorAnalytic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Record a public visit (anonymized IP hash for privacy)
     */
    public function recordVisit(Request $request): JsonResponse
    {
        $ip = $request->ip() ?: '127.0.0.1';
        $salt = config('app.key') ?: 'portfolio_salt';
        $ipHash = hash('sha256', $ip . $salt);

        VisitorAnalytic::create([
            'ip_hash' => $ipHash,
            'page_url' => substr($request->input('page_url', '/'), 0, 255),
            'user_agent' => substr($request->userAgent() ?: '', 0, 500),
            'referer' => substr($request->header('referer') ?: '', 0, 500),
            'created_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Visit recorded',
        ], 201);
    }

    /**
     * Admin: Retrieve analytics & RBAC operational statistics
     */
    public function stats(): JsonResponse
    {
        $totalVisits = VisitorAnalytic::count();
        $uniqueVisitors = VisitorAnalytic::distinct('ip_hash')->count('ip_hash');
        $todayVisits = VisitorAnalytic::where('created_at', '>=', now()->startOfDay())->count();
        $recentVisits = VisitorAnalytic::orderBy('created_at', 'desc')->limit(10)->get();

        $totalClients = User::whereHas('roles', fn ($q) => $q->where('name', Role::CLIENT))->count();
        $activeClients = User::where('is_active', true)
            ->whereHas('roles', fn ($q) => $q->where('name', Role::CLIENT))
            ->count();
        $assignedProjectsCount = DB::table('client_project')->distinct('project_id')->count('project_id');

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_visits' => $totalVisits,
                'unique_visitors' => $uniqueVisitors,
                'today_visits' => $todayVisits,
                'recent_visits' => $recentVisits,
                'total_projects' => Project::count(),
                'assigned_projects_count' => $assignedProjectsCount,
                'total_clients' => $totalClients,
                'active_clients' => $activeClients,
                'unread_messages' => Message::where('is_read', false)->count(),
                'total_messages' => Message::count(),
                'published_articles' => Article::where('is_published', true)->count(),
                'published_testimonials' => Testimonial::where('is_published', true)->count(),
            ],
        ]);
    }
}
