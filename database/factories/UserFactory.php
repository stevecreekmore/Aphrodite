<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserPreference;
use App\Models\AstrologyResult;
use App\Models\AttachmentStyleResult;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{

    protected static ?string $password;
    public $userName;
    public $email;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'is_test' => true,
            'last_seen' => now(),
            'is_active' => true,
            'is_visible' => true,
            'is_admin' => false,
            'subscription_plan' => 'free',
            'profile_completed' => false,
            'remember_token' => Str::random(10),
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (User $user) {
            UserProfile::factory()->create(['user_id' => $user->id]);
            UserPreference::factory()->create(['user_id' => $user->id]);
            AstrologyResult::factory()->create(['user_id' => $user->id]);
            AttachmentStyleResult::factory()->create(['user_id' => $user->id]);
            // AyurvedicResult::factory()->create(['user_id' => $user->id]);
            // BigFiveResult::factory()->create(['user_id' => $user->id]);
            // ChineseAstrologyResult::factory()->create(['user_id' => $user->id]);
            // DISCResult::factory()->create(['user_id' => $user->id]);
            // EnneagramResult::factory()->create(['user_id' => $user->id]);
            // LoveLanguageResult::factory()->create(['user_id' => $user->id]);
            // MyersBriggsResult::factory()->create(['user_id' => $user->id]);
            // StarseedResult::factory()->create(['user_id' => $user->id]);
        });
    }

    protected function userName(): string
    {
        return  $this->userName = $this->faker->unique()->userName();
    }

    protected function email(): string
    {
        return $this->email = $this->userName . '@SmartLoveAI.com';
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the model has two-factor authentication configured.
     */
    public function withTwoFactor(): static
    {
        return $this->state(fn(array $attributes) => [
            'two_factor_secret' => encrypt('secret'),
            'two_factor_recovery_codes' => encrypt(json_encode(['recovery-code-1'])),
            'two_factor_confirmed_at' => now(),
        ]);
    }
}
