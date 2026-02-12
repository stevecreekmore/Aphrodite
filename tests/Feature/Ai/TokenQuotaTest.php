<?php

use App\Ai\Agents\Aphrodite;
use App\Enums\SubscriptionPlan;
use App\Exceptions\TokenQuotaExceededException;
use App\Models\AiTokenUsage;
use App\Models\User;

test('subscription plan enum returns correct monthly token limits', function () {
    expect(SubscriptionPlan::Free->monthlyTokenLimit())->toBe(50_000)
        ->and(SubscriptionPlan::Basic->monthlyTokenLimit())->toBe(500_000)
        ->and(SubscriptionPlan::Premium->monthlyTokenLimit())->toBe(2_000_000)
        ->and(SubscriptionPlan::Unlimited->monthlyTokenLimit())->toBe(PHP_INT_MAX);
});

test('user has not exceeded token quota with fresh usage', function () {
    $user = User::factory()->create(['subscription_plan' => 'free']);

    expect($user->hasExceededTokenQuota())->toBeFalse();
});

test('user has exceeded token quota when usage meets limit', function () {
    $user = User::factory()->create(['subscription_plan' => 'free']);

    AiTokenUsage::factory()
        ->exhausted()
        ->create(['user_id' => $user->id]);

    expect($user->hasExceededTokenQuota())->toBeTrue();
});

test('user under quota can prompt the agent', function () {
    $user = User::factory()->create(['subscription_plan' => 'free']);
    $this->actingAs($user);

    Aphrodite::fake(['Here is a great match for you!']);

    $response = Aphrodite::make($user)->forUser($user)->prompt('Find me a match');

    expect((string) $response)->toContain('Here is a great match for you!');
});

test('user over quota is blocked from prompting the agent', function () {
    $user = User::factory()->create(['subscription_plan' => 'free']);

    AiTokenUsage::factory()
        ->exhausted()
        ->create(['user_id' => $user->id]);

    $this->actingAs($user);

    Aphrodite::fake(['This should not be returned']);

    Aphrodite::make($user)->forUser($user)->prompt('Find me a match');
})->throws(TokenQuotaExceededException::class);

test('token usage is recorded after a successful prompt', function () {
    $user = User::factory()->create(['subscription_plan' => 'free']);
    $this->actingAs($user);

    Aphrodite::fake(['Hello!']);

    Aphrodite::make($user)->forUser($user)->prompt('Hi');

    $usage = AiTokenUsage::where('user_id', $user->id)
        ->where('period', now()->format('Y-m'))
        ->first();

    expect($usage)->not->toBeNull();
});

test('higher plan users are not blocked at free tier limit', function () {
    $user = User::factory()->create(['subscription_plan' => 'basic']);

    AiTokenUsage::factory()
        ->exhausted()
        ->create(['user_id' => $user->id]);

    expect($user->hasExceededTokenQuota())->toBeFalse();
});
