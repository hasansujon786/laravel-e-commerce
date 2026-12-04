@props([
    'name',
    'label',
    'id' => null,
    'type' => 'text',
    'value' => null,
    'wrapperClass' => '',
])

@php
    $id ??= $name;
@endphp

<div @class(['space-y-1', $wrapperClass])>
    <label for="{{ $id }}" class="block text-sm font-medium text-slate-300">{{ $label }}</label>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->class([
            'w-full rounded-md border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-slate-100 placeholder:text-slate-500 focus:border-slate-500 focus:outline-none focus:ring-1 focus:ring-slate-500',
            'border-red-400!' => $errors->has($name),
        ]) }}
    >
    @error($name)
        <p class="text-sm text-red-400">{{ $message }}</p>
    @enderror
</div>
