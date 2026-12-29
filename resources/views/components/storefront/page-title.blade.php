@props([
    'title',
    'back',
    'backLabel',
])

<div {{ $attributes->class('lg:flex lg:items-end lg:justify-between lg:gap-8') }}>
    <div class="flex items-center gap-2">
        <x-storefront.button variant="ghost" :href="$back" aria-label="{{ $backLabel }}">
            <x-icon name="chevron-left" size="lg" />
        </x-storefront.button>
        <h1 class="text-xl font-semibold lg:text-2xl">{{ $title }}</h1>
    </div>

    @if ($slot->isNotEmpty())
        <div class="lg:w-md lg:shrink-0 lg:[&>ol]:mt-0">
            {{ $slot }}
        </div>
    @endif
</div>
