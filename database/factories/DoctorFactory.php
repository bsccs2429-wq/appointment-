<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'doctor']),
            'department_id' => Department::inRandomOrder()->first()->id ?? Department::factory(),
            'specialization' => $this->faker->jobTitle,
            'bio' => $this->faker->paragraph,
            'experience_years' => $this->faker->numberBetween(1, 40),
        ];
    }
}
