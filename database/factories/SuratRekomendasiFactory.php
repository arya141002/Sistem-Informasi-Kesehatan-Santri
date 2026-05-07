<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\SuratRekomendasi;
use App\Models\IzinKesehatan;

class SuratRekomendasiFactory extends Factory
{
    protected $model = SuratRekomendasi::class;

    public function definition(): array
    {
        return [
            'izin_id' => IzinKesehatan::factory(),
            'nomor_surat' => strtoupper($this->faker->bothify('SR-####-2026')),
            'nama_faskes' => $this->faker->company(),
            'tanggal_surat' => now()->subDays(rand(0,365))->toDateString(),
            'catatan' => $this->faker->sentence(),
        ];
    }
}
