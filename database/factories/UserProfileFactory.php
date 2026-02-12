<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\{eye_color, hair_color, occupation, education, Political_views, enviromentality, have_children, want_children, have_pets, like_pets, frequency_of_exercise, level_of_energy, willing_to_relocate, interests};

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserProfile>
 */
class UserProfileFactory extends Factory
{
    protected $birthDate;
    protected $age;
    protected $user_id;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'is_active' => 'TRUE',
            'incognito' => 'FALSE',
            'is_visible' => 'TRUE',
            'city' => $this->faker->city(),
            'state' => $this->faker->state(),
            'zipcode' => $this->faker->postcode(),
            'country' => 'United States',
            'age' => $this->age(),
            'birth_date' => $this->birthDate->format('Y-m-d'),
            'gender' => $this->faker->randomElement(['Male', 'Female']),
            'unit' => 'imperial',
            'height_cm' => $this->faker->numberBetween(165, 200),
            'eye_color' => $this->faker->randomElement(eye_color::values()),
            'hair_color' => $this->faker->randomElement(hair_color::values()),
            'body_type' => $this->faker->randomElement(['Slim Slender', 'Average Medium']),
            'marital_status' => $this->faker->randomElement(['Single', 'Divorced', 'Seperated', 'Widowed']),
            'ethnicity' => 'White',
            'orientation' => 'Straight',
            'occupation' => $this->faker->randomElement(occupation::values()),
            'vaccination' => 'TRUE',
            'education' => $this->faker->randomElement(education::values()),
            'political_views' => $this->faker->randomElement(Political_views::values()),
            'enviromentality' => 'Green',
            'have_children' => $this->faker->randomElement(have_children::values()),
            'want_children' => $this->faker->randomElement(want_children::values()),
            'have_pets' => $this->faker->randomElement(have_pets::values()),
            'like_pets' => $this->faker->randomElement(like_pets::values()),
            'tobacco' => 'I do not smoke',
            'alcohol' => 'I rarely drink',
            'marijuana' => $this->faker->randomElement(['I am 420 friendly', 'No Marijuana for me', 'Occasionally', 'Edibles only',  'Medicinal only', 'Medicinal and recreational']),
            'dietary_preferences' => $this->faker->randomElement(['Omnivore', 'Vegetarian', 'Vegan', 'Pescatarian', 'Keto', 'Paleo']),
            'frequency_of_exercise' => $this->faker->randomElement(frequency_of_exercise::values()),
            'level_of_energy' => $this->faker->randomElement(level_of_energy::values()),
            'living_situation' => 'I live alone',
            'willing_to_relocate' => $this->faker->randomElement(willing_to_relocate::values()),
            // 'languages' => $this->faker->randomElements(['English', 'Spanish', 'French', 'German'], 2),
            'spiritual_beliefs' => $this->faker->randomElement(['Buddhism', 'Christianity', 'Hinduism', 'Islam', 'Judaism', 'Personal spiritual path', 'Agnostic', 'Atheist']),
            // 'interests' => $this->faker->randomElements(interests::values(), 3),
            'tagline' => $this->faker->sentence(),
            'describe_yourself' => $this->faker->paragraph(),
            'describe_ideal_partner' => $this->faker->paragraph(),
        ];
    }
    protected function age(): int
    {
        $this->birthDate = $this->faker->dateTimeBetween('-65 years', '-18 years');
        return abs(now()->diffInYears($this->birthDate));
    }
}
