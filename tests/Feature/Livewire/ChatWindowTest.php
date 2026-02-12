<?php

use App\Ai\Agents\Aphrodite;
use App\Livewire\ChatWindow;
use App\Models\User;
use Livewire\Livewire;

test('chat window component can be rendered', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(ChatWindow::class)
        ->assertSuccessful()
        ->assertSee('Ask Aphrodite');
});

test('user can send a message', function () {
    $this->actingAs(User::factory()->create());

    Aphrodite::fake(['You are a great match!']);

    Livewire::test(ChatWindow::class)
        ->set('prompt', 'Find me a match')
        ->call('sendMessage')
        ->assertSet('messages', [
            ['role' => 'user', 'content' => 'Find me a match'],
        ])
        ->assertSet('prompt', '')
        ->call('ask')
        ->assertSet('isStreaming', false);
});

test('sending an empty prompt fails validation', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(ChatWindow::class)
        ->set('prompt', '')
        ->call('sendMessage')
        ->assertHasErrors('prompt');
});

test('chat can be cleared', function () {
    $this->actingAs(User::factory()->create());

    Aphrodite::fake(['Hello!']);

    Livewire::test(ChatWindow::class)
        ->set('prompt', 'Hi')
        ->call('sendMessage')
        ->call('ask')
        ->call('clearChat')
        ->assertSet('messages', []);
});
