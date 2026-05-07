<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\PermissionRequest;
use App\Models\User;

class PermissionRequestFactory extends Factory
{
    protected $model = PermissionRequest::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => 'izin',
            'reason' => fake()->sentence(),
            'status' => 'pending',
        ];
    }
}
