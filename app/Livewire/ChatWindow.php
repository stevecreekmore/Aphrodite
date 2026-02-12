<?php

namespace App\Livewire;

use App\Ai\Agents\Aphrodite;
use App\Exceptions\TokenQuotaExceededException;
use Laravel\Ai\Streaming\Events\TextDelta;
use Livewire\Component;

class ChatWindow extends Component
{
    /** @var array<int, array{role: string, content: string}> */
    public array $messages = [];

    public string $prompt = '';

    public bool $isStreaming = false;

    public function sendMessage(): void
    {
        $this->validate([
            'prompt' => ['required', 'string', 'max:1000'],
        ]);

        $this->messages[] = ['role' => 'user', 'content' => $this->prompt];

        $this->prompt = '';

        $this->js('$wire.ask()');
    }

    public function ask(): void
    {
        $lastMessage = collect($this->messages)->last(fn(array $message): bool => $message['role'] === 'user');

        if (! $lastMessage) {
            return;
        }

        try {
            $this->isStreaming = true;

            $fullResponse = '';

            $response = Aphrodite::make(auth()->user())->forUser(auth()->user())->stream($lastMessage['content']);

            foreach ($response as $event) {
                if ($event instanceof TextDelta) {
                    $fullResponse .= $event->delta;
                    $this->stream(content: $event->delta, to: 'answer');
                }
            }

            $this->isStreaming = false;

            $this->messages[] = ['role' => 'assistant', 'content' => $fullResponse];
        } catch (TokenQuotaExceededException) {
            $this->isStreaming = false;

            $this->messages[] = [
                'role' => 'assistant',
                'content' => 'You\'ve reached your monthly token limit. Please upgrade your plan to continue chatting.',
            ];
        }
    }

    public function clearChat(): void
    {
        $this->messages = [];
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.chat-window');
    }
}
