<?php

namespace Database\Factories;

use App\Models\Anime;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AnimeListFactory extends Factory
{
    protected $model = Anime::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(3);
        $genres = $this->faker->randomElements(['Action', 'Adventure', 'Fantasy', 'Drama', 'Comedy', 'Romance', 'Slice of Life', 'Mystery', 'Thriller', 'Sci-Fi'], $this->faker->numberBetween(2, 4));

        return [
            'jikan_id' => $this->faker->unique()->numberBetween(10000, 99999),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 999),
            'synopsis' => $this->faker->paragraphs(3, true),
            'genres' => $genres,
            'score' => $this->faker->randomFloat(1, 6, 9.9),
            'episodes' => $this->faker->numberBetween(1, 50),
            'season' => $this->faker->randomElement(['Winter', 'Spring', 'Summer', 'Fall']),
            'year' => $this->faker->numberBetween(2010, 2025),
            'poster_url' => 'https://picsum.photos/seed/' . $this->faker->unique()->numberBetween(1000, 9999) . '/300/420',
            'background_url' => 'https://picsum.photos/seed/bg' . $this->faker->unique()->numberBetween(1000, 9999) . '/1200/600',
        ];
    }
}
