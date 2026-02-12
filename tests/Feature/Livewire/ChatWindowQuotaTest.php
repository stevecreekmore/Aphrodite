<?php

use App\Ai\Agents\Aphrodite;
use App\Livewire\ChatWindow;
use App\Models\AiTokenUsage;
use App\Models\User;
use Livewire\Livewire;

test('chat window shows upgrade message when token quota is exceeded', function () {
    $user = User::factory()->create(['subscription_plan' => 'free']);

    AiTokenUsage::factory()
        ->exhausted()
        ->create(['user_id' => $user->id]);

    $this->actingAs($user);

    Aphrodite::fake(['This should not be returned']);

    Livewire::test(ChatWindow::class)
        ->set('prompt', 'Find me a match')
        ->call('sendMessage')
        ->call('ask')
        ->assertSet('isStreaming', false)
        ->assertSet('messages', function (array $messages): bool {
            $lastMessage = end($messages);

            return $lastMessage['role'] === 'assistant'
                && str_contains($lastMessage['content'], 'monthly token limit');
        });
});

test('chat window works normally when user is under quota', function () {
    $user = User::factory()->create(['subscription_plan' => 'free']);
    $this->actingAs($user);

    Aphrodite::fake(['Great match found!']);

    Livewire::test(ChatWindow::class)
        ->set('prompt', 'Find me a match')
        ->call('sendMessage')
        ->call('ask')
        ->assertSet('isStreaming', false)
        ->assertSet('messages', function (array $messages): bool {
            return count($messages) === 2
                && $messages[0]['role'] === 'user'
                && $messages[1]['role'] === 'assistant';
        });
});
