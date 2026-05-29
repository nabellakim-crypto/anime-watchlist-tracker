<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Review;
use App\Services\JikanService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, JikanService $jikan)
    {
        $data = $request->validate([
            'reviewable_type' => ['required', 'in:anime'],
            'reviewable_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['nullable', 'string', 'max:2000'],
        ]);

        $localAnime = $jikan->ensureLocalAnimeRecord($data['reviewable_id']);
        $data['reviewable_id'] = $localAnime->id;
        $modelClass = Anime::class;

        Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'reviewable_id' => $data['reviewable_id'],
                'reviewable_type' => $modelClass,
            ],
            [
                'rating' => $data['rating'],
                'body' => $data['body'],
            ]
        );

        return back()->with('success', 'Your review has been saved.');
    }
}
