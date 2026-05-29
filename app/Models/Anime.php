<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Anime extends Model
{
    use HasFactory;

    protected $table = 'anime';

    protected $fillable = [
        'jikan_id',
        'title',
        'slug',
        'synopsis',
        'genres',
        'score',
        'episodes',
        'season',
        'year',
        'poster_url',
        'background_url',
    ];

    protected $casts = [
        'genres' => 'array',
        'score' => 'float',
    ];

    public function watchlistItems(): MorphMany
    {
        return $this->morphMany(WatchlistItem::class, 'watchable');
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function viewHistory(): MorphMany
    {
        return $this->morphMany(ViewHistory::class, 'viewable');
    }
}
