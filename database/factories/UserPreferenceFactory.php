<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserPreference>
 */
class UserPreferenceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'with_photos' => $this->faker->boolean(),
            'gender' => null,
            'orientation' => null,
            'seeking' => null,
            'city' => null,
            'state' => null,
            'country' => null,
            'zipcode' => null,
            'marital_status' => $this->faker->randomElements(['single', 'divorced', 'widowed', 'separated'], 2),
            'spiritual_beliefs' => null,
            'ethnicity' => null,
            'vaccination' => null,
            'willing_to_relocate' => $this->faker->boolean(),
            'education' => null,
            'has_children' => null,
            'want_children' => null,
            'exercise_frequency' => null,
            'energy_level' => null,
            'body_type' => null,
            'political_views' => null,
            'eye_color' => null,
            'hair_color' => null,
            'alcohol' => $this->faker->randomElements(['I do not drink', 'I drink socially', 'I rarely drink'], 2),
            'tobacco' => 'I do not smoke',
            'languages' => $this->faker->randomElements(['English', 'Spanish', 'French', 'German', 'Chinese', 'Japanese'], 2),
            'interests' => null,
            'age_range_low' => $this->faker->numberBetween(18, 30),
            'age_range_high' => $this->faker->numberBetween(31, 65),
            'height_range_low' => null,
            'height_range_high' => null,
            'big_five' => null,
            'enneagram' => null,
            'myers_briggs' => null,
            'attachment_style' => null,
            'disc' => null,
            'love_language' => null,
            'sun_sign' => null,
            'moon_sign' => null,
            'rising_sign' => null,
            'chinese_zodiac' => null,
            'ayurveda' => null,
            'starseed' => null,
        ];
    }
}
