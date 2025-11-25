<div {{ $getExtraAttributeBag()->class(['inline-flex items-center gap-0.5']) }}>
    @php
        $state = $getState();
        $rating = $state ? $state : $record->rating ?? 0;
    @endphp

    @if($record->role->value == 'freelancer')
        @for($i = 1; $i <= 5; $i++)
            <x-filament::icon-button icon="heroicon-m-star" :color="$i <= $rating ? 'warning' : 'gray'" size="sm" :tag="'div'" />
        @endfor
    @else
        <i>No rating</i>
    @endif


</div>