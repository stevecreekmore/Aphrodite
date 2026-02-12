<?php

namespace Database\Factories;

use App\Models\AiTokenUsage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AiTokenUsage>
 */
class AiTokenUsageFactory extends Factory
{
    protected $model = AiTokenUsage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'period' => now()->format('Y-m'),
            'prompt_tokens' => fake()->numberBetween(0, 10000),
            'completion_tokens' => fake()->numberBetween(0, 5000),
            'cache_write_tokens' => 0,
            'cache_read_tokens' => 0,
            'reasoning_tokens' => 0,
        ];
    }

    public function exhausted(): static
    {
        return $this->state(fn (array $attributes) => [
            'prompt_tokens' => 30_000,
            'completion_tokens' => 25_000,
        ]);
    }

    public function fresh(): static
    {
        return $this->state(fn (array $attributes) => [
            'prompt_tokens' => 0,
            'completion_tokens' => 0,
            'cache_write_tokens' => 0,
            'cache_read_tokens' => 0,
            'reasoning_tokens' => 0,
        ]);
    }
}
