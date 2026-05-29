<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $topGenres = $user->watchlistItems()
            ->where('status', 'completed')
            ->with('watchable')
            ->get()
            ->pluck('watchable.genres')
            ->flatten()
            ->filter()
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take(5)
            ->toArray();

        $watchedAnimeIds = $user->watchlistItems()
            ->where('watchable_type', Anime::class)
            ->pluck('watchable_id')
            ->toArray();

        $animeRecommendations = collect();

        if (!empty($topGenres)) {
            $animeRecommendations = Anime::where(function ($query) use ($topGenres) {
                foreach ($topGenres as $genre) {
                    $query->orWhereJsonContains('genres', $genre);
                }
            })
                ->whereNotIn('id', $watchedAnimeIds)
                ->orderBy('score', 'desc')
                ->take(4)
                ->get();
        }

        if ($animeRecommendations->isEmpty()) {
            $animeRecommendations = Anime::orderBy('score', 'desc')->take(4)->get();
        }

        return view('recommendations.index', compact('animeRecommendations', 'topGenres'));
    }
}
