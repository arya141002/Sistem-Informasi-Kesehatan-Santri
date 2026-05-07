<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\LogActivity;
use App\Models\User;
use App\Models\IzinKesehatan;

class LogActivityFactory extends Factory
{
    protected $model = LogActivity::class;

    public function definition(): array
    {
        $user = User::inRandomOrder()->first();

        return [
            'izin_id' => IzinKesehatan::factory(),
            'user_id' => $user ? $user->id : null,
            'aksi' => $this->faker->randomElement(['create','update','approve','reject','attach_document']),
        ];
    }
}
