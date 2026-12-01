<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'firstname' => fake()->firstName(),
            'email' => fake()->unique()->safeEmail(),
            'lastname' => fake()->lastName(),
            'age' => fake()->numberBetween(25, 50),
            'position_id' => Position::factory(),
        ];
    }
}
