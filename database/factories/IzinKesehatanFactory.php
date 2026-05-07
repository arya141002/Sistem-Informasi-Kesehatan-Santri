<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\IzinKesehatan;
use App\Models\Santri;
use App\Models\User;

class IzinKesehatanFactory extends Factory
{
    protected $model = IzinKesehatan::class;

    public function definition(): array
    {
        $pengurus = User::where('role','pengurus')->inRandomOrder()->first();

        return [
            'santri_id' => Santri::factory(),
            'tanggal_izin' => now()->subDays(rand(0,365))->toDateString(),
            'keluhan' => $this->faker->sentence(),
            'pengurus_id' => $pengurus ? $pengurus->id : null,
        ];
    }
}
