@props([
    'url',
    'title' => 'ตารางไซส์',
])

<div x-data {{ $attributes }}>
    <x-storefront.button
        variant="secondary"
        class="gap-1 pr-2 pl-2 text-sm text-accent"
        x-on:click="$refs.sizeChart.showModal()"
        aria-haspopup="dialog"
    >
        <x-icon name="table-cells" size="sm" />
        ดูตารางไซส์
        <x-icon name="chevron-right" size="sm" class="text-muted" />
    </x-storefront.button>
    <dialog
        x-ref="sizeChart"
        class="m-auto w-[min(100%,32rem)] max-w-[calc(100%-2rem)] rounded-brand border border-border bg-surface p-4 text-fg backdrop:bg-fg/50"
    >
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-sm font-medium">{{ $title }}</h2>
            <x-storefront.button
                variant="ghost"
                x-on:click="$refs.sizeChart.close()"
                aria-label="ปิดตารางไซส์"
            >
                <x-icon name="x-mark" size="md" />
            </x-storefront.button>
        </div>
        <img
            src="{{ $url }}"
            alt="{{ $title }}"
            loading="lazy"
            class="mt-3 max-h-[70vh] w-full object-contain"
        >
    </dialog>
</div>
