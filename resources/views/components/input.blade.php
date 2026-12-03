@props(['label', 'name'])

<div>
    <label for="{{ $name }}" class="block text-sm">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => 'mt-1 w-full rounded border px-3 py-2']) }}
    >
    <x-error :name="$name" />
</div>
