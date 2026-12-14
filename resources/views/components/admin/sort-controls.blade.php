@props([
    'label',
    'method',
    'args' => [],
    'index',
    'count',
])

@php
    $call = fn (int $to): string => $method.'('.implode(', ', [...$args, $index, $to]).')';
@endphp

<div class="sort-controls">
    <span class="field-caption">{{ $label }}</span>
    <div class="row row-tight">
        <button type="button" class="icon-btn" wire:click="{{ $call($index - 1) }}" aria-label="เลื่อน{{ $label }} ขึ้น" @disabled($index === 0)>
            <x-icon name="chevron-up" size="sm" />
        </button>
        <button type="button" class="icon-btn" wire:click="{{ $call($index + 1) }}" aria-label="เลื่อน{{ $label }} ลง" @disabled($index === $count - 1)>
            <x-icon name="chevron-down" size="sm" />
        </button>
    </div>
</div>
