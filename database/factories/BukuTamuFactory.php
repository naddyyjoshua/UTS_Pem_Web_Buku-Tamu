<?php

namespace Database\Factories;

use App\Models\BukuTamu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BukuTamu>
 */
class BukuTamuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pengunjung' => fake()->name(),
            'instansi_asal' => fake()->company(),
            'tanggal_kunjungan' => fake()->date(),
            'keperluan' => fake()->sentence(),
            'nomor_kontak' => fake()->phoneNumber(),
        ];
    }
}
