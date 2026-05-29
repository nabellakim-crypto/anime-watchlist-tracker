<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\WatchlistItem;
use App\Services\JikanService;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function index(Request $request)
    {
        $watchlistItems = $request->user()
            ->watchlistItems()
            ->with('watchable')
            ->latest()
            ->get();

        return view('watchlist.index', compact('watchlistItems'));
    }

    public function store(Request $request, JikanService $jikan)
    {
        $data = $request->validate([
            'watchable_type' => ['required', 'in:anime'],
            'watchable_id' => ['required', 'integer'],
            'status' => ['required', 'in:watching,completed,on_hold,dropped'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
        ]);

        $localAnime = $jikan->ensureLocalAnimeRecord($data['watchable_id']);
        $data['watchable_id'] = $localAnime->id;
        $modelClass = Anime::class;

        $request->user()->watchlistItems()->updateOrCreate(
            [
                'watchable_id' => $data['watchable_id'],
                'watchable_type' => $modelClass,
            ],
            [
                'status' => $data['status'],
                'rating' => $data['rating'],
            ]
        );

        return back()->with('success', 'Item added to your watchlist.');
    }

    public function update(Request $request, WatchlistItem $watchlistItem)
    {
        if ($request->user()->id !== $watchlistItem->user_id) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:watching,completed,on_hold,dropped'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
        ]);

        $watchlistItem->update($data);

        return back()->with('success', 'Watchlist item updated.');
    }

    public function destroy(Request $request, WatchlistItem $watchlistItem)
    {
        if ($request->user()->id !== $watchlistItem->user_id) {
            abort(403);
        }

        $watchlistItem->delete();

        return back()->with('success', 'Watchlist item removed.');
    }
}
