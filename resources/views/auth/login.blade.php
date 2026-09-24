{{--
    resources/views/auth/login.blade.php

    Overwrites the Jetstream/Fortify login view. Route + POST handling are
    already wired by Fortify — only the markup changes here.
--}}
<x-guest-layout>
    <x-slot name="title">Log In</x-slot>

    <div class="min-h-[80vh] flex items-center justify-center px-5 py-16">
        <div class="w-full max-w-sm">

            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                    <x-application-mark />
                    <span class="font-extrabold text-navy text-xl">HouseBridge</span>
                </a>
                <h1 class="text-xl font-bold text-navy mt-6">Welcome back</h1>
                <p class="text-sm text-ink/50 mt-1">Log in to message owners or manage your listings.</p>
            </div>

            <x-validation-errors class="mb-4" />

            @session('status')
                <div class="mb-4 text-sm font-medium text-success">{{ $value }}</div>
            @endsession

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <x-panel class="p-6 space-y-4">
                    <div>
                        <x-label for="email" value="Email or phone number" />
                        <x-input id="email" class="block mt-1.5 w-full" type="text" name="email"
                                     :value="old('email')" required autofocus autocomplete="username" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <x-label for="password" value="Password" />
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs text-brandblue font-medium hover:underline">
                                    Forgot?
                                </a>
                            @endif
                        </div>
                        <x-input id="password" class="block mt-1.5 w-full" type="password" name="password"
                                     required autocomplete="current-password" />
                    </div>

                    <label for="remember_me" class="flex items-center">
                        <x-checkbox id="remember_me" name="remember" />
                        <span class="ml-2 text-sm text-ink/60">Remember me</span>
                    </label>

                    <x-button class="w-full justify-center !py-3">Log in</x-button>
                </x-panel>
            </form>

            <p class="text-center text-sm text-ink/50 mt-6">
                New to HouseBridge?
                <a href="{{ route('register') }}" class="text-brandblue font-semibold hover:underline">Create an account</a>
            </p>
        </div>
    </div>
</x-guest-layout>
