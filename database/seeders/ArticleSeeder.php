<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $articles = [
            [
                'title' => 'Manfaat Olahraga Pagi untuk Kesehatan Tubuh',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 1,
                'author_id' => 1,
                'content' => 'Olahraga pagi memiliki banyak manfaat seperti meningkatkan metabolisme, memperkuat otot, dan menjaga kesehatan jantung.',
                'status' => 'published',
            ],
            [
                'title' => 'Pentingnya Asupan Gizi untuk Remaja',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 2,
                'author_id' => 1,
                'content' => 'Gizi seimbang penting untuk pertumbuhan, kesehatan otak, dan daya tahan tubuh pada usia remaja.',
                'status' => 'published',
            ],
            [
                'title' => 'Cara Mengelola Stress Agar Tetap Sehat Mental',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 4,
                'author_id' => 2,
                'content' => 'Stress yang berlebihan bisa mengganggu kesehatan mental. Latihan pernapasan dan manajemen waktu bisa membantu mengatasinya.',
                'status' => 'draft',
            ],
            [
                'title' => 'Gejala dan Pencegahan Penyakit Diabetes',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 3,
                'author_id' => 2,
                'content' => 'Diabetes adalah penyakit kronis yang ditandai dengan kadar gula darah tinggi. Pencegahan dapat dilakukan dengan pola makan sehat.',
                'status' => 'published',
            ],
            [
                'title' => 'Tips Hidup Sehat untuk Lansia',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 8,
                'author_id' => 1,
                'content' => 'Lansia perlu menjaga aktivitas fisik ringan, konsumsi makanan seimbang, dan cek kesehatan rutin.',
                'status' => 'published',
            ],
            [
                'title' => 'Cara Merawat Kesehatan Kulit Secara Alami',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 7,
                'author_id' => 2,
                'content' => 'Kulit sehat bisa dijaga dengan hidrasi cukup, perlindungan sinar UV, dan perawatan rutin.',
                'status' => 'published',
            ],
            [
                'title' => 'Pentingnya Imunisasi pada Anak',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 1,
                'author_id' => 2,
                'content' => 'Imunisasi melindungi anak dari berbagai penyakit berbahaya seperti campak dan polio.',
                'status' => 'published',
            ],
            [
                'title' => 'Panduan Diet Seimbang untuk Pemula',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 2,
                'author_id' => 1,
                'content' => 'Diet seimbang meliputi konsumsi protein, karbohidrat kompleks, vitamin, mineral, dan air yang cukup.',
                'status' => 'draft',
            ],
            [
                'title' => 'Dampak Polusi Udara bagi Kesehatan',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 9,
                'author_id' => 1,
                'content' => 'Polusi udara meningkatkan risiko penyakit pernapasan dan gangguan kesehatan lainnya.',
                'status' => 'published',
            ],
            [
                'title' => 'Langkah Mudah Memulai Gaya Hidup Sehat',
                'path_file' => 'data/leg-day-adalah.webp',
                'kategori_artikel_id' => 10,
                'author_id' => 1,
                'content' => 'Memulai hidup sehat dapat dilakukan dengan tidur cukup, olahraga teratur, dan mengurangi konsumsi gula.',
                'status' => 'published',
            ],
        ];

        foreach ($articles as $article) {
            DB::table('articles')->insert([
                'title' => $article['title'],
                'slug' => Str::slug($article['title']),
                'path_file' => $article['path_file'],
                'views' => rand(10, 500), // random view
                'kategori_artikel_id' => $article['kategori_artikel_id'],
                'author_id' => $article['author_id'],
                'content' => $article['content'],
                'status' => $article['status'],
                'published_at' => $article['status'] === 'published'
                    ? Carbon::now()->subDays(rand(1, 30))
                    : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}