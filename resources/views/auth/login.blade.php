<x-auth-layout title="Login" heading="Welcome back" subheading="Sign in to your account">
    <x-validation-errors />

    <form method="POST" action="#" class="space-y-5">
        @csrf

        <x-input name="email" label="Email" type="email" autocomplete="email" placeholder="you@example.com" />
        <x-input name="password" label="Password" type="password" autocomplete="current-password" placeholder="••••••••" />

        <div class="flex items-center justify-between gap-3 text-sm">
            <label for="remember" class="inline-flex items-center gap-2 text-slate-400">
                <input id="remember_me" name="remember_me" type="checkbox"
                    class="rounded border-slate-700 bg-slate-900 text-slate-100 focus:ring-slate-500 focus:ring-offset-[#0e1424]">
                <span>Remember me</span>
            </label>

            <a href="#" class="text-slate-300 hover:text-white">Forgot password?</a>
        </div>

        <x-button>Sign in</x-button>

        <p class="text-center text-sm text-slate-400">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-slate-200 hover:text-white">Create one</a>
        </p>
    </form>
</x-auth-layout>
