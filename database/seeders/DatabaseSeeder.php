<?php

namespace Database\Seeders;

use App\Models\Obat;
use App\Models\User;
use App\Models\Article;
use App\Models\Kategoriobat;
use App\Models\KategoriArticle;
use Illuminate\Database\Seeder;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // KategoriObat::factory()
        //     ->recycle(Obat::factory(10)->create())
        //     ->create();
        // Article::factory(10)
        //     ->recycle([KategoriArticle::factory()->create(), User::factory()->create()])
        //     ->create();


        // Obat::factory()->create();
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}