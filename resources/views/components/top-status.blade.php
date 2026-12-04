@php($status = session('status') ?? session('success'))

@if ($status)
    <div class="rounded-md border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
        {{ $status }}
    </div>
@endif
