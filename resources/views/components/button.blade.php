@props([
    'type' => 'submit',
])

<button
    type="{{ $type }}"
    {{ $attributes->class([
        'inline-flex w-full items-center justify-center rounded-md bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-900 transition hover:bg-white focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 focus:ring-offset-[#0e1424]',
    ]) }}
>
    {{ $slot }}
</button>
