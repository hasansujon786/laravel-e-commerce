<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#080d19]">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name', 'ERaufi') }}</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="min-h-screen bg-[#080d19] text-slate-200 antialiased font-sans">
    <div class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-md rounded-2xl border border-slate-800/80 bg-[#0e1424]/90 p-8 shadow-lg shadow-black/20 backdrop-blur-md">
            <div class="mb-8 text-center">
                <a href="{{ url('/') }}" class="text-2xl font-bold tracking-tight text-white">
                    {{ config('app.name', 'ERaufi') }}
                </a>
                @isset($heading)
                    <h1 class="mt-4 text-xl font-semibold text-slate-100">{{ $heading }}</h1>
                @endisset
                @isset($subheading)
                    <p class="mt-2 text-sm text-slate-400">{{ $subheading }}</p>
                @endisset
            </div>

            {{ $slot }}
        </div>
    </div>
</body>

</html>
