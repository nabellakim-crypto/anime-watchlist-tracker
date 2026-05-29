<?php

namespace App\Services;

use App\Models\Anime;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class JikanService
{
    private array $genreMap = [
        'Action' => 1,
        'Adventure' => 2,
        'Comedy' => 4,
        'Drama' => 8,
        'Fantasy' => 10,
        'Romance' => 22,
        'Slice of Life' => 36,
        'Mystery' => 7,
        'Sci-Fi' => 24,
        'Thriller' => 41,
    ];

    public function searchAnime(array $queryParams = [], int $page = 1): LengthAwarePaginator
    {
        $params = [
            'page' => $page,
            'limit' => 12,
            'order_by' => $this->mapSort($queryParams['sort'] ?? null),
            'sort' => 'desc',
            'sfw' => true,
        ];

        if (!empty($queryParams['q'])) {
            $params['q'] = $queryParams['q'];
        }

        if (!empty($queryParams['genre'])) {
            $genreId = $this->genreNameToId($queryParams['genre']);
            if ($genreId) {
                $params['genres'] = $genreId;
            }
        }

        $response = Http::acceptJson()->get('https://api.jikan.moe/v4/anime', array_filter($params));
        $data = $response->json('data', []);
        $pagination = $response->json('pagination', []);

        $items = collect($data)->map(fn ($anime) => (object) $this->normalizeAnime($anime));
        $paginationItems = $pagination['items'] ?? [];

        $total = is_array($paginationItems) && isset($paginationItems['total'])
            ? (int) $paginationItems['total']
            : $items->count();

        $perPage = is_array($paginationItems) && isset($paginationItems['per_page'])
            ? (int) $paginationItems['per_page']
            : 12;

        return new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $pagination['current_page'] ?? $page,
            [
                'path' => url()->current(),
                'query' => request()->query(),
            ]
        );
    }

    public function getAnime(int $malId): object
    {
        $response = Http::acceptJson()->get("https://api.jikan.moe/v4/anime/{$malId}");
        $data = $response->json('data', []);

        return (object) $this->normalizeAnime($data);
    }

    public function topAnime(int $limit = 6): array
    {
        $response = Http::acceptJson()->get('https://api.jikan.moe/v4/top/anime', [
            'page' => 1,
            'limit' => $limit,
            'sfw' => true,
        ]);

        return collect($response->json('data', []))
            ->map(fn ($anime) => (object) $this->normalizeAnime($anime))
            ->take($limit)
            ->toArray();
    }

    public function ensureLocalAnimeRecord(int $malId, ?array $animeData = null): Anime
    {
        $anime = Anime::where('jikan_id', $malId)->first();

        if ($anime) {
            return $anime;
        }

        $animeData = $animeData ?? Http::acceptJson()->get("https://api.jikan.moe/v4/anime/{$malId}")->json('data', []);

        return Anime::create($this->mapApiAnimeToAttributes($animeData));
    }

    public function mapApiAnimeToAttributes(array $data): array
    {
        $genres = $data['genres'] ?? [];
        if (!empty($genres) && is_array($genres) && is_array($genres[0] ?? null)) {
            $genres = collect($genres)->pluck('name')->toArray();
        }

        return [
            'jikan_id' => $data['mal_id'] ?? null,
            'title' => $data['title'] ?? '',
            'slug' => Str::slug($data['title'] ?? 'anime') . '-' . ($data['mal_id'] ?? uniqid()),
            'synopsis' => $data['synopsis'] ?? '',
            'genres' => $genres,
            'score' => $data['score'] ?? null,
            'episodes' => $data['episodes'] ?? null,
            'season' => $data['season'] ?? null,
            'year' => $data['year'] ?? null,
            'poster_url' => is_string($data['poster_url'] ?? null) ? $data['poster_url'] : $this->resolvePosterUrl($data),
            'background_url' => is_string($data['background_url'] ?? null) ? $data['background_url'] : $this->resolveBackgroundUrl($data),
        ];
    }

    private function normalizeAnime(array $data): array
    {
        return [
            'mal_id' => $data['mal_id'] ?? null,
            'title' => $data['title'] ?? '',
            'slug' => Str::slug($data['title'] ?? 'anime') . '-' . ($data['mal_id'] ?? uniqid()),
            'synopsis' => $data['synopsis'] ?? '',
            'genres' => collect($data['genres'] ?? [])->pluck('name')->toArray(),
            'score' => $data['score'] ?? null,
            'episodes' => $data['episodes'] ?? null,
            'season' => $data['season'] ?? null,
            'year' => $data['year'] ?? null,
            'poster_url' => $this->resolvePosterUrl($data),
            'background_url' => $this->resolveBackgroundUrl($data),
        ];
    }

    private function resolvePosterUrl(array $data): ?string
    {
        return $data['images']['jpg']['image_url'] ?? $data['images']['jpg']['large_image_url'] ?? null;
    }

    private function resolveBackgroundUrl(array $data): ?string
    {
        return $data['images']['jpg']['large_image_url'] ?? $data['images']['jpg']['image_url'] ?? null;
    }

    private function mapSort(?string $sort): string
    {
        return match ($sort) {
            'score' => 'score',
            'year' => 'year',
            default => 'score',
        };
    }

    private function genreNameToId(string $name): ?int
    {
        return $this->genreMap[$name] ?? null;
    }
}
