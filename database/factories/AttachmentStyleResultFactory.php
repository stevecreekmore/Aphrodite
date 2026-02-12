<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\attachment_style;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AttachmentStyleResult>
 */
class AttachmentStyleResultFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'is_visible' => 'TRUE',
            'attachment_type' => $this->faker->randomElement(attachment_style::values()),
        ];
    }
}
