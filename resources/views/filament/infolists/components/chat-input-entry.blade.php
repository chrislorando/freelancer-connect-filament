<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div {{ $getExtraAttributeBag() }}>
        <form wire:submit="sendMessage" class="w-full">
            <div class="flex items-center gap-2">
                <x-filament::input.wrapper class="flex-1">
                    <x-filament::input type="text" wire:model="messageText" />
                </x-filament::input.wrapper>

                <x-filament::button outlined type="submit" icon="heroicon-o-paper-airplane" class="shrink-0">

                </x-filament::button>
            </div>
        </form>
    </div>
</x-dynamic-component>