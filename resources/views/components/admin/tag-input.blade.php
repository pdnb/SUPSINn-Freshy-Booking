@props([
    'tags' => [],
    'addMethod',
    'addArgs' => [],
    'removeMethod',
    'removeArgs' => [],
    'reorderMethod' => null,
    'reorderId' => null,
    'placeholder' => 'พิมพ์แล้วกด Enter',
])

@php
    $addArgList = collect($addArgs)
        ->map(fn (mixed $arg): string => is_int($arg) || is_float($arg) ? (string) $arg : \Illuminate\Support\Js::from($arg))
        ->implode(', ');
    $addCallPrefix = $addArgList === '' ? '' : $addArgList.', ';
    $removeArgList = collect($removeArgs)
        ->map(fn (mixed $arg): string => is_int($arg) || is_float($arg) ? (string) $arg : \Illuminate\Support\Js::from($arg))
        ->implode(', ');
    $removeCallPrefix = $removeArgList === '' ? '' : $removeArgList.', ';
@endphp

<div
    {{ $attributes->class(['tag-input']) }}
    x-data="{ draft: '' }"
    x-on:click="$refs.draft.focus()"
>
    {{-- Chips get their own list so Livewire's sort markers never wrap the text field. --}}
    <div class="tag-chips" @if ($reorderMethod) wire:sort="{{ $reorderMethod }}" wire:sort:group-id="{{ $reorderId }}" @endif>
        @foreach ($tags as $valueIndex => $tag)
            <span
                @class(['tag-chip', 'is-sortable' => $reorderMethod])
                wire:key="tag-{{ $valueIndex }}-{{ $tag }}"
                {{-- 1-based: Sortable ignores a key of 0, and Livewire evaluates the key as JavaScript. --}}
                @if ($reorderMethod) wire:sort:item="{{ $valueIndex + 1 }}" @endif
            >
                <span>{{ $tag }}</span>
                <button
                    type="button"
                    class="tag-chip-remove"
                    wire:click="{{ $removeMethod }}({{ $removeCallPrefix }}{{ $valueIndex }})"
                    wire:sort:ignore
                    aria-label="ลบ {{ $tag }}"
                >
                    <x-icon name="x-mark" size="sm" />
                </button>
            </span>
        @endforeach
    </div>
    <input
        x-ref="draft"
        type="text"
        class="tag-input-field"
        x-model="draft"
        placeholder="{{ $placeholder }}"
        x-on:keydown.enter.prevent="
            if (! draft.trim()) { return }
            $wire.{{ $addMethod }}({{ $addCallPrefix }}draft);
            draft = '';
        "
        x-on:keydown.comma.prevent="
            if (! draft.trim()) { return }
            $wire.{{ $addMethod }}({{ $addCallPrefix }}draft);
            draft = '';
        "
        x-on:blur="
            if (! draft.trim()) { return }
            $wire.{{ $addMethod }}({{ $addCallPrefix }}draft);
            draft = '';
        "
    >
</div>
