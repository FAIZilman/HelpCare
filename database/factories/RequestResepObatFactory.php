<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RequestResepObat>
 */
class RequestResepObatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "id_pasien" => User::factory()->create(),
            "keluhan" => fake()->sentence(2),
            "alasan_permintaan" => fake()->sentence(6),
            'status' => 'menunggu',
            'catatan_dokter' => 'JAGA DIRI BAIK-BAIK'
        ];
    }
}