<div x-data="{ open: false }" class="fixed bottom-4 right-4 z-50">
    {{-- Chat Panel --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        x-cloak
        class="mb-3 flex h-[28rem] w-80 flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-xl dark:border-zinc-700 dark:bg-zinc-900"
    >
        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-zinc-200 px-4 py-3 dark:border-zinc-700">
            <div class="flex items-center gap-2">
                <flux:icon name="heart" variant="solid" class="size-5 text-pink-500" />
                <flux:heading size="sm">Aphrodite</flux:heading>
            </div>
            <div class="flex items-center gap-1">
                @if (count($messages))
                    <flux:button variant="ghost" size="sm" icon="trash" wire:click="clearChat" />
                @endif
                <flux:button variant="ghost" size="sm" icon="x-mark" x-on:click="open = false" />
            </div>
        </div>

        {{-- Messages --}}
        <div
            class="flex flex-1 flex-col gap-3 overflow-y-auto p-4"
            x-ref="messageContainer"
            x-effect="$nextTick(() => $refs.messageContainer.scrollTop = $refs.messageContainer.scrollHeight)"
        >
            @forelse ($messages as $message)
                <div @class([
                    'max-w-[85%] rounded-lg px-3 py-2 text-sm',
                    'self-end bg-pink-500 text-white' => $message['role'] === 'user',
                    'self-start bg-zinc-100 text-zinc-900 dark:bg-zinc-800 dark:text-zinc-100' => $message['role'] === 'assistant',
                ])>
                    {{ $message['content'] }}
                </div>
            @empty
                <div class="flex flex-1 flex-col items-center justify-center text-center">
                    <flux:icon name="heart" variant="outline" class="mb-2 size-8 text-zinc-300 dark:text-zinc-600" />
                    <flux:text size="sm" class="text-zinc-400 dark:text-zinc-500">
                        Ask Aphrodite to help you find your perfect match.
                    </flux:text>
                </div>
            @endforelse

            {{-- Streaming target --}}
            @if ($isStreaming)
                <div class="max-w-[85%] self-start rounded-lg bg-zinc-100 px-3 py-2 text-sm text-zinc-900 dark:bg-zinc-800 dark:text-zinc-100"
                    wire:stream="answer"
                ></div>
            @endif
        </div>

        {{-- Input --}}
        <form wire:submit="sendMessage" class="border-t border-zinc-200 p-3 dark:border-zinc-700">
            <div class="flex gap-2">
                <flux:input
                    wire:model="prompt"
                    placeholder="Ask Aphrodite..."
                    size="sm"
                    class="flex-1"
                    :disabled="$isStreaming"
                    autocomplete="off"
                />
                <flux:button type="submit" variant="primary" size="sm" icon="paper-airplane" :disabled="$isStreaming" />
            </div>
            @error('prompt')
                <flux:text size="xs" class="mt-1 text-red-500">{{ $message }}</flux:text>
            @enderror
        </form>
    </div>

    {{-- Floating Trigger Button --}}
    <flux:button
        variant="primary"
        icon="chat-bubble-left-right"
        x-on:click="open = !open"
        class="!rounded-full !p-3 shadow-lg"
    />
</div>
