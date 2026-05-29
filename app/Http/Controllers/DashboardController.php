<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $completedCount = $user->watchlistItems()->where('status', 'completed')->count();
        $watchingCount = $user->watchlistItems()->where('status', 'watching')->count();
        $totalCount = $user->watchlistItems()->count();

        $genreDistribution = $user->watchlistItems()
            ->where('status', 'completed')
            ->with('watchable')
            ->get()
            ->pluck('watchable.genres')
            ->flatten()
            ->filter()
            ->countBy()
            ->toArray();

        $recentItems = $user->viewHistory()
            ->latest('viewed_at')
            ->with('viewable')
            ->take(8)
            ->get();

        return view('dashboard.index', compact('completedCount', 'watchingCount', 'totalCount', 'genreDistribution', 'recentItems'));
    }
}
