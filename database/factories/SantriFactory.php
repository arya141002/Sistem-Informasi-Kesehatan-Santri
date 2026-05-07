<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Santri;
use App\Models\User;

class SantriFactory extends Factory
{
    protected $model = Santri::class;

    public function definition(): array
    {
        $ortu = User::where('role','ortu')->inRandomOrder()->first();

        return [
            'nis' => $this->faker->unique()->numerify('SNR####'),
            'nama' => $this->faker->name(),
            'kelas' => $this->faker->randomElement(['X IPA','X IPS','XI IPA','XI IPS','XII IPA','XII IPS']),
            'asrama' => $this->faker->randomElement(['Putra A','Putra B','Putri A','Putri B']),
            'jenis_kelamin' => $this->faker->randomElement(['L','P']),
            'orangtua_id' => $ortu ? $ortu->id : null,
        ];
    }
}
