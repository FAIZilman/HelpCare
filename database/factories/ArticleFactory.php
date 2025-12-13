<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Support\Str;
use App\Models\KategoriArticle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'slug' => Str::slug(fake()->sentence(3)),
            'path_file' => 'data/leg-day-adalah.webp',
            'views' => 10,
            'kategori_artikel_id' => KategoriArticle::factory(),
            'author_id' => User::factory(),
            'content' => fake()->paragraph(3),
            'status' => 'published',
            'published_at' => now()
        ];
    }
}