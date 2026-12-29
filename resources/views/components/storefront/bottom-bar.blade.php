@props([
    'docked' => false,
])

<div @class([
    'fixed inset-x-0 bottom-14 z-10 border-t border-border bg-surface',
    'lg:sticky lg:bottom-0 lg:-mt-px' => $docked,
    'lg:static lg:mt-4 lg:border-0 lg:bg-transparent' => ! $docked,
])>
    <div {{ $attributes->class(['mx-auto max-w-lg px-4 py-3 lg:max-w-none', 'lg:p-0' => ! $docked]) }}>
        {{ $slot }}
    </div>
</div>
