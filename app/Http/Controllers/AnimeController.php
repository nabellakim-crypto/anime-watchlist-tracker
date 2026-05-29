<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Services\JikanService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnimeController extends Controller
{
    public function index(Request $request, JikanService $jikan)
    {
        $anime = $jikan->searchAnime($request->only(['q', 'genre', 'sort']), $request->input('page', 1));

        return view('anime.search', compact('anime'));
    }

    public function show(Request $request, JikanService $jikan, $anime)
    {
        $animeData = $jikan->getAnime((int) $anime);
        $localAnime = $jikan->ensureLocalAnimeRecord($animeData->mal_id, (array) $animeData);

        if ($request->user()) {
            $request->user()->viewHistory()->updateOrCreate(
                [
                    'viewable_id' => $localAnime->id,
                    'viewable_type' => Anime::class,
                ],
                ['viewed_at' => now()]
            );
        }

        $reviews = $localAnime->reviews()->latest()->with('user')->get();

        return view('anime.show', [
            'anime' => $animeData,
            'localAnime' => $localAnime,
            'reviews' => $reviews,
        ]);
    }
}
