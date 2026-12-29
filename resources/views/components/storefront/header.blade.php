<a
    href="#content"
    class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:min-h-11 focus:rounded-brand focus:bg-surface focus:px-4 focus:py-3 focus:text-fg"
>
    ข้ามไปเนื้อหา
</a>
@php
    $logoUrl = app(\App\Services\Storefront\StorefrontLogoService::class)->url();
    $brandName = config('app.name');
@endphp
<header class="bg-linear-to-br from-brand to-highlight text-brand-fg lg:sticky lg:top-0 lg:z-20 lg:border-b lg:border-border lg:bg-none lg:bg-surface/95 lg:text-fg lg:backdrop-blur">
    <div class="mx-auto flex min-h-[58px] max-w-lg items-center justify-between gap-3 px-4 lg:min-h-16 lg:max-w-6xl lg:justify-start lg:gap-8">
        <a href="{{ route('home') }}" wire:navigate class="inline-flex min-h-11 items-center gap-2 text-base font-semibold hover:opacity-90 lg:text-lg lg:text-brand">
            @if ($logoUrl)
                <img
                    src="{{ $logoUrl }}"
                    alt="{{ $brandName }}"
                    class="h-8 w-auto max-w-[180px] object-contain"
                >
                <span>{{ $brandName }}</span>
            @else
                {{ $brandName }}
            @endif
        </a>
        <x-storefront.desktop-nav />
        <a
            href="{{ route('cart') }}"
            wire:navigate
            class="relative inline-flex min-h-11 min-w-11 cursor-pointer items-center justify-center gap-2 rounded-brand text-brand-fg transition-colors duration-200 lg:ml-auto lg:rounded-full lg:border lg:border-border lg:px-4 lg:text-fg lg:hover:border-accent lg:hover:text-accent"
            aria-label="ตะกร้า{{ $cartCount > 0 ? ' มี '.$cartCount.' รายการ' : '' }}"
        >
            <x-icon name="shopping-cart" size="md" />
            <span class="hidden font-medium lg:inline" aria-hidden="true">ตะกร้า</span>
            @if ($cartCount > 0)
                <span class="absolute right-0 top-1 min-w-5 rounded-full bg-brand-fg px-1 text-center text-xs font-medium text-brand lg:static lg:bg-accent lg:text-accent-fg">{{ $cartCount }}</span>
            @endif
        </a>
    </div>
</header>
