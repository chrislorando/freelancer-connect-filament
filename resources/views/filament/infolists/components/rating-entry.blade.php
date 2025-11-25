<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div {{ $getExtraAttributeBag()->class(['inline-flex items-center gap-0.5']) }}>
        @php
            $state = $getState();
            $rating = $state ? $state : $record->rating ?? 0;
        @endphp

        @for($i = 1; $i <= 5; $i++)
            <x-filament::icon-button icon="heroicon-m-star" :color="$i <= $rating ? 'warning' : 'gray'" size="sm"
                :tag="'div'" />
        @endfor

        @if($rating > 0)
            <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ $rating }}
            </span>
        @endif
    </div>
</x-dynamic-component>