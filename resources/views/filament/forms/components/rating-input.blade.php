<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="{
            state: $wire.$entangle(@js($getStatePath())),
            hoverRating: 0,
            setRating(rating) {
                this.state = rating;
            },
            resetHover() {
                this.hoverRating = 0;
            },
            isFilled(i) {
                return (this.hoverRating >= i) || (this.hoverRating === 0 && this.state >= i);
            }
        }" {{ $getExtraAttributeBag()->class(['inline-flex items-center gap-0.5']) }}>
        @for($i = 1; $i <= 5; $i++)
            <div @click="setRating({{ $i }})" @mouseenter="hoverRating = {{ $i }}" @mouseleave="resetHover()"
                class="cursor-pointer inline-flex relative">
                <!-- Inactive Star (Gray) -->
                <div x-show="!isFilled({{ $i }})">
                    <x-filament::icon-button icon="heroicon-m-star" color="gray" size="sm" :tag="'div'" />
                </div>

                <!-- Active Star (Warning) -->
                <div x-show="isFilled({{ $i }})" style="display: none;">
                    <x-filament::icon-button icon="heroicon-m-star" color="warning" size="sm" :tag="'div'" />
                </div>
            </div>
        @endfor

        <!-- Display current rating value -->
        <span x-show="state > 0" x-text="state"
            class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300"></span>

        <!-- Clear button -->
        <x-filament::icon-button icon="heroicon-m-x-mark" x-show="state > 0" @click="state = null" size="xs"
            color="gray" :tag="'button'" type="button" />
    </div>
</x-dynamic-component>