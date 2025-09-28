<?php

namespace Database\Factories;
use App\Models\User;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph,
            'budget' => $this->faker->numberBetween(500, 5000),
            //'deadline' => $this->faker->dateTimeBetween('+1 week', '+3 months'),
            'company_id' => User::factory(),
        ];
    }
}

