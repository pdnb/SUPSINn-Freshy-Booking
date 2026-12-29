@php
    $links = [
        ['label' => 'หน้าหลัก', 'route' => 'home', 'active' => ['home']],
        ['label' => 'คำสั่งซื้อ', 'route' => 'orders.index', 'active' => ['orders.index', 'orders.confirmation']],
    ];
@endphp

<nav {{ $attributes->class('hidden shrink-0 items-center gap-1 lg:flex') }} aria-label="เมนูหลัก">
    @foreach ($links as $link)
        @php
            $isActive = request()->routeIs(...$link['active']);
        @endphp
        <a
            href="{{ route($link['route']) }}"
            wire:navigate
            @class([
                'relative inline-flex min-h-11 cursor-pointer items-center px-3 transition-colors duration-200 hover:text-fg',
                'text-muted' => ! $isActive,
                'font-semibold text-brand after:absolute after:inset-x-3 after:bottom-1 after:h-0.5 after:rounded-full after:bg-highlight' => $isActive,
            ])
            @if ($isActive) aria-current="page" @endif
        >
            {{ $link['label'] }}
        </a>
    @endforeach
</nav>
