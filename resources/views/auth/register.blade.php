<x-auth-layout title="Register" heading="Create an account" subheading="Start managing your store">
    <x-validation-errors />

    <form method="POST" action="#" class="space-y-5">
        @csrf

        <x-input name="name" label="Name" autocomplete="name" placeholder="Your name" />
        <x-input name="email" label="Email" type="email" autocomplete="email" placeholder="you@example.com" />
        <x-input name="password" label="Password" type="password" autocomplete="new-password" placeholder="••••••••" />
        <x-input name="password_confirmation" label="Confirm Password" type="password" autocomplete="new-password" placeholder="••••••••" />

        <x-button>Create account</x-button>

        <p class="text-center text-sm text-slate-400">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-slate-200 hover:text-white">Sign in</a>
        </p>
    </form>
</x-auth-layout>
