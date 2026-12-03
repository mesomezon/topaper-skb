<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'abbreviation' => fake()->lexify('????'),
            'username' => fake()->unique()->userName(),
            'password' => 'pass1234',
            'role' => 'clerk',
            'status' => User::STATUS_ENROLLMENT,
        ];
    }
}
