<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Lampiran;
use App\Models\IzinKesehatan;

class LampiranFactory extends Factory
{
    protected $model = Lampiran::class;

    public function definition(): array
    {
        return [
            'izin_id' => IzinKesehatan::factory(),
            'jenis_lampiran' => $this->faker->randomElement(['bukti_pembayaran','dokumentasi_lain']),
            'file_lampiran' => 'uploads/' . $this->faker->lexify('file_????.jpg'),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
