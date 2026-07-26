<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Port;
use App\Models\AnalysisArticle;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'    => User::count(),
            'total_ports'    => Port::count(),
            'total_articles' => AnalysisArticle::count(),
        ];

        $recentUsers    = User::with('role')->latest()->take(5)->get();
        $recentArticles = AnalysisArticle::with('author')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentArticles'));
    }
}
