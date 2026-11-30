@props([
    'href',
    'label',
    'icon',
    'active' => false,
])

<a href="{{ $href }}" @if ($active) aria-current="page" @endif
    {{ $attributes->merge([
        'class' => 'flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 '
            .($active
                ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30'
                : 'text-slate-400 hover:text-white hover:bg-slate-800/50'),
    ]) }}>
    <div class="w-5 h-5 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $icon }}" />
        </svg>
    </div>
    <span>{{ $label }}</span>
</a>
