<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Models\Kategoriobat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Obat>
 */
class ObatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_kategori' => Kategoriobat::factory(),
            'nama_obat' => fake()->name(),
            'slug' => Str::Slug(fake()->name()),
            'stok_obat' => fake()->numberBetween(0, 100),
            'path_obat' => fake()->name(),
            'description_obat' => fake()->paragraph(10),
            'harga_obat' => fake()->numberBetween(1000, 50000),
            'tanggal_expired' => fake()->date('Y-m-d'),
            'indikasi_sakit' => 'sakit kepala',
            'kandungan_zat_aktif' => fake()->sentence(),
            'produksi' => 'PT. Selamat Kamuu',
            'dosis' => 'Anak anak : 2x Sehari, Dewasa 4x Setahun dan Remaja +Etanol 2x Sehari',
        ];
    }
}