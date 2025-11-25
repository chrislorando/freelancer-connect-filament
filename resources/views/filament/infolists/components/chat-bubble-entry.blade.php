<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry" wire:poll.10s>
    <div x-data="{
        scrollToBottom() {
            $nextTick(() => {
                this.$refs.chatContainer.scrollTop = this.$refs.chatContainer.scrollHeight;
            });
        }
    }" x-init="scrollToBottom()" x-on:livewire:poll.window="scrollToBottom()" x-ref="chatContainer"
        class="w-full space-y-4 h-[600px] overflow-y-auto p-4 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700">
        @php
            $messages = $getState() ?? [];
        @endphp

        @forelse ($messages as $message)
            @php
                // Ensure we handle both array and object (just in case)
                $msgUserId = is_array($message) ? $message['user_id'] : $message->user_id;
                $msgUserName = is_array($message) ? $message['user']['name'] : $message->user->name;
                $msgContent = is_array($message) ? $message['message'] : $message->message;
                $msgDate = is_array($message) ? \Carbon\Carbon::parse($message['created_at']) : $message->created_at;

                $isCurrentUser = $msgUserId == auth()->id();
            @endphp

            <div class="flex {{ $isCurrentUser ? 'justify-end' : 'justify-start' }} w-full">
                <div class="justify-end max-w-[75%] flex flex-col {{ $isCurrentUser ? 'items-end' : 'items-start' }}">
                    <div
                        class="rounded-2xl px-4 py-2 shadow-sm {{ $isCurrentUser ? 'bg-primary-600 text-white rounded-tr-none' : 'bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 rounded-tl-none border border-gray-200 dark:border-gray-700' }}">
                        <p class="text-sm leading-relaxed wrap-break-words">
                            {{ $msgContent }}
                        </p>
                    </div>
                    <div class="text-xs mt-1 text-gray-500 dark:text-gray-400">
                        {{ $msgUserName }} • {{ $msgDate->format('M d, H:i') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="flex items-center justify-center py-8">
                <div class="text-center text-gray-500 dark:text-gray-400">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <p class="mt-2 text-sm">No messages yet</p>
                    <p class="text-xs mt-1">Start a conversation below</p>
                </div>
            </div>
        @endforelse
    </div>
</x-dynamic-component>