<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\{sun_sign, moon_sign, rising_sign};

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AstrologyResult>
 */
class AstrologyResultFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sun_sign' => $this->faker->randomElement(sun_sign::values()),
            'moon_sign' => $this->faker->randomElement(moon_sign::values()),
            'rising_sign' => $this->faker->randomElement(rising_sign::values()),
            'is_visible' => 'TRUE',
        ];
    }
}
