<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\HasilPemeriksaan;
use App\Models\IzinKesehatan;

class HasilPemeriksaanFactory extends Factory
{
    protected $model = HasilPemeriksaan::class;

    public function definition(): array
    {
        return [
            'izin_id' => IzinKesehatan::factory(),
            'diagnosa' => $this->faker->sentence(),
            'tindakan' => $this->faker->sentence(),
            'obat' => $this->faker->word(),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
