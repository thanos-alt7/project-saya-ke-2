<?php

namespace App\Http\Controllers;

use App\Models\{Category, Project, Skill, Technology, Contact};
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('post.dashboard', [
            // Total project
            'totalProjects' => Project::count(),

            // Jumlah project berdasarkan status
            'totalPublished' => Project::where('status', 'published')->count(),
            'totalDraft' => Project::where('status', 'draft')->count(),

            // Total data lainnya
            'totalCategories' => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills' => Skill::count(),

            // Total pesan masuk
            'totalContacts' => Contact::count(),

            // Jumlah pesan yang belum dibaca
            'unreadContacts' => Contact::where('is_read', false)->count(),

            // Lima project terbaru
            'latestProjects' => Project::with('category')
                ->latest()
                ->take(5)
                ->get(),

            // Lima skill dengan jumlah project terbanyak
            'topSkills' => Skill::withCount('projects')
                ->orderByDesc('projects_count')
                ->take(5)
                ->get(),

            // Jumlah project pada setiap kategori
            'categories' => Category::withCount('projects')->get(),

            // Status Cache Experience dan Education
            'experienceCacheStatus' => Cache::has('portfolio.experiences'),
            'educationCacheStatus' => Cache::has('portfolio.educations'),

            // Statistik Queue
            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
        ]);
    }

    public function clearCache()
    {
        Cache::forget('portfolio.experiences');
        Cache::forget('portfolio.educations');
        Cache::forget('portfolio.featured');
        Cache::forget('portfolio.skills');

        return redirect()->route('post.dashboard.index')
            ->with('success', 'Cache berhasil dibersihkan!');
    }
}
