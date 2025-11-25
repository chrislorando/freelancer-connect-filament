<x-filament-panels::page>
    {{-- Project Info using Filament Section --}}
    <x-filament::section>
        <x-slot name="heading">
            {{ $this->record->project->title }}
        </x-slot>

        <x-slot name="description">
            Project information and participants
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <x-filament::badge icon="heroicon-o-user" color="info">
                    Posted by: {{ $this->record->project->postedBy->name }}
                </x-filament::badge>
            </div>
            <div>
                <x-filament::badge icon="heroicon-o-user-circle" color="success">
                    Assigned to: {{ $this->record->project->assignedTo->name }}
                </x-filament::badge>
            </div>
            <div>
                <x-filament::badge :color="$this->record->project->status->getColor()">
                    {{ $this->record->project->status->getLabel() }}
                </x-filament::badge>
            </div>
        </div>
    </x-filament::section>

    {{-- Messages Section --}}
    <x-filament::section class="">
        <x-slot name="heading">
            Conversation
        </x-slot>

        <x-slot name="description">
            {{ $this->record->messages->count() }} {{ Str::plural('message', $this->record->messages->count()) }}
        </x-slot>

        {{-- Messages Container --}}
        <div class="space-y-4 max-h-[600px] overflow-y-auto p-4 bg-gray-50 dark:bg-gray-900 rounded-lg"
            id="messages-container">
            @forelse($this->record->messages as $message)
                <div class="flex {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[75%]">
                        {{-- Message Header --}}
                        <div
                            class="flex items-center gap-2 mb-1 {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                                    {{ $message->user->name }}
                                </span>
                            </div>
                            <span class="text-xs text-gray-500">
                                {{ $message->created_at->format('M d, H:i') }}
                            </span>
                        </div>

                        {{-- Message Bubble --}}
                        <div
                            class="rounded-2xl px-4 py-3 shadow-sm {{ $message->user_id === auth()->id() ? 'bg-primary-600 text-white rounded-tr-none' : 'bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 rounded-tl-none border border-gray-200 dark:border-gray-700' }}">
                            <p class="text-sm leading-relaxed whitespace-pre-wrap wrap-break-words">{{ $message->message }}
                            </p>
                        </div>

                        {{-- Read Status --}}
                        @if($message->user_id === auth()->id() && $message->is_read)
                            <div class="text-xs text-gray-500 mt-1 text-right flex items-center justify-end gap-1">
                                <x-filament::icon icon="heroicon-o-check" class="w-3 h-3" />
                                Read
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <x-filament::icon icon="heroicon-o-chat-bubble-left-right"
                        class="w-16 h-16 mx-auto text-gray-400 mb-4" />
                    <p class="text-gray-500 dark:text-gray-400 font-medium">No messages yet</p>
                    <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Start the conversation by sending a message
                        below</p>
                </div>
            @endforelse
        </div>
    </x-filament::section>

    {{-- Send Message Section --}}
    <x-filament::section class="w-full max-w-full px-0">
        <form wire:submit="sendMessage" class="w-full">
            <div class="flex items-center gap-2">
                <x-filament::input.wrapper class="w-full">
                    <x-filament::input type="text" wire:model="messageText" class="flex-1 border w-full" />
                </x-filament::input.wrapper>

                <x-filament::button outlined type="submit" icon="heroicon-o-paper-airplane" class="shrink-0">

                </x-filament::button>
            </div>
        </form>
    </x-filament::section>


    {{-- Auto-scroll and Polling Scripts --}}
    <script>
        document.addEventListener('livewire:init', function () {
            const scrollToBottom = () => {
                const container = document.getElementById('messages-container');
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            };

            scrollToBottom();

            Livewire.hook('morph.updated', () => {
                setTimeout(scrollToBottom, 100);
            });

            // setInterval(() => {
            //     @this.$refresh();
            // }, 5000);
        });
    </script>
</x-filament-panels::page>