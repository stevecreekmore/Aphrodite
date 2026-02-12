<?php

use App\Models\User;

test('it returns users within 5 years of age range', function () {
    $currentUser = User::factory()->create();
    $currentUser->profile->update(['age' => 30]);

    $matchInRange = User::factory()->create();
    $matchInRange->profile->update(['age' => 33]);

    $matchAtLowerBound = User::factory()->create();
    $matchAtLowerBound->profile->update(['age' => 25]);

    $matchAtUpperBound = User::factory()->create();
    $matchAtUpperBound->profile->update(['age' => 35]);

    $tooOld = User::factory()->create();
    $tooOld->profile->update(['age' => 36]);

    $tooYoung = User::factory()->create();
    $tooYoung->profile->update(['age' => 24]);

    $this->actingAs($currentUser->fresh());

    $tool = new \App\Ai\Tools\ListAgeAppropriateMatches;
    $result = $tool->handle(new \Laravel\Ai\Tools\Request([]));

    $matchedIds = collect(json_decode($result, true))->pluck('id');

    expect($matchedIds)
        ->toContain($matchInRange->id)
        ->toContain($matchAtLowerBound->id)
        ->toContain($matchAtUpperBound->id)
        ->not->toContain($tooOld->id)
        ->not->toContain($tooYoung->id)
        ->not->toContain($currentUser->id);
});
