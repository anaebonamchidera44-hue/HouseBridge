{{--
    resources/views/auth/register.blade.php

    Overwrites the Jetstream/Fortify register view.

    NOTE: the role toggle adds a `role` field Fortify doesn't know about by
    default. Add it to app/Actions/Fortify/CreateNewUser.php:

        'role' => ['required', 'in:owner,tenant'],   // in the validator

        return User::create([
            'name'     => $input['name'],
            'email'    => $input['email'],
            'phone'    => $input['phone'],
            'role'     => $input['role'],
            'password' => Hash::make($input['password']),
        ]);

    Never accept 'admin' here — admins are seeded/promoted manually, never
    self-registered.
--}}
<x-guest-layout>
    <x-slot name="title">Create Account</x-slot>

    <div class="min-h-[80vh] flex items-center justify-center px-5 py-16">
        <div class="w-full max-w-sm" x-data="{ role: '{{ old('role', 'owner') }}' }">

            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                    <x-application-mark />
                    <span class="font-extrabold text-navy text-xl">HouseBridge</span>
                </a>
                <h1 class="text-xl font-bold text-navy mt-6">Create your account</h1>
                <p class="text-sm text-ink/50 mt-1">Tell us which one you are — you can't be both.</p>
            </div>

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="hidden" name="role" :value="role">

                {{-- Role toggle --}}
                <div class="grid grid-cols-2 gap-3 mb-5">
                    <button type="button" @click="role = 'owner'"
                            class="rounded-xl p-4 text-left transition-colors"
                            :class="role === 'owner' ? 'border-2 border-navy bg-navy-50' : 'border border-navy-100'">
                        <p class="font-semibold text-sm" :class="role === 'owner' ? 'text-navy' : 'text-ink/70'">I'm an owner</p>
                        <p class="text-xs text-ink/50 mt-0.5">I want to list a property</p>
                    </button>

                    <button type="button" @click="role = 'tenant'"
                            class="rounded-xl p-4 text-left transition-colors"
                            :class="role === 'tenant' ? 'border-2 border-navy bg-navy-50' : 'border border-navy-100'">
                        <p class="font-semibold text-sm" :class="role === 'tenant' ? 'text-navy' : 'text-ink/70'">I'm a tenant</p>
                        <p class="text-xs text-ink/50 mt-0.5">I'm looking for a home</p>
                    </button>
                </div>

                <x-panel class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <x-label for="name" value="Full name" />
                            <x-input id="name" class="block mt-1.5 w-full" type="text" name="name"
                                         :value="old('name')" required autofocus autocomplete="name" />
                        </div>
                        <div>
                            <x-label for="phone" value="Phone number" />
                            <x-input id="phone" class="block mt-1.5 w-full" type="tel" name="phone"
                                         :value="old('phone')" required />
                        </div>
                    </div>

                    <div>
                        <x-label for="email" value="Email" />
                        <x-input id="email" class="block mt-1.5 w-full" type="email" name="email"
                                     :value="old('email')" required autocomplete="username" />
                    </div>

                    <div>
                        <x-label for="password" value="Password" />
                        <x-input id="password" class="block mt-1.5 w-full" type="password" name="password"
                                     required autocomplete="new-password" />
                    </div>

                    <div>
                        <x-label for="password_confirmation" value="Confirm password" />
                        <x-input id="password_confirmation" class="block mt-1.5 w-full" type="password"
                                     name="password_confirmation" required autocomplete="new-password" />
                    </div>

                    @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                        <div>
                            <x-label for="terms">
                                <div class="flex items-center">
                                    <x-checkbox name="terms" id="terms" required />
                                    <div class="ml-2 text-xs text-ink/50">
                                        I agree to the
                                        <a target="_blank" href="{{ route('terms.show') }}" class="text-brandblue hover:underline">Terms of Service</a>
                                        and
                                        <a target="_blank" href="{{ route('policy.show') }}" class="text-brandblue hover:underline">Privacy Policy</a>
                                    </div>
                                </div>
                            </x-label>
                        </div>
                    @endif

                    <x-button class="w-full justify-center !py-3">Create account</x-button>
                </x-panel>
            </form>

            <p class="text-center text-sm text-ink/50 mt-6">
                Already have an account?
                <a href="{{ route('login') }}" class="text-brandblue font-semibold hover:underline">Log in</a>
            </p>
        </div>
    </div>
</x-guest-layout>
