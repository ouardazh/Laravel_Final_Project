
<x-guest-layout>
    <div class="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-12">

        <div class="w-full max-w-md">

            {{-- Register Card --}}
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-8 sm:p-10">

                {{-- Logo & Heading --}}
                <div class="text-center mb-8">
                    <a href="{{ url('/') }}"
                       class="text-3xl font-bold tracking-tight text-blue-600">
                        BlueNest<span class="text-slate-900">.</span>
                    </a>

                    <h1 class="mt-6 text-2xl font-bold text-slate-900">
                        Create Your Account
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Join BlueNest and discover your next stay.
                    </p>
                </div>

                {{-- Register Form --}}
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Name --}}
                    <div>
                        <x-input-label
                            for="name"
                            :value="__('Full Name')"
                            class="font-semibold text-slate-700"
                        />

                        <x-text-input
                            id="name"
                            class="block mt-2 w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Enter your full name"
                        />

                        <x-input-error
                            :messages="$errors->get('name')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Email --}}
                    <div class="mt-5">
                        <x-input-label
                            for="email"
                            :value="__('Email Address')"
                            class="font-semibold text-slate-700"
                        />

                        <x-text-input
                            id="email"
                            class="block mt-2 w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autocomplete="username"
                            placeholder="Enter your email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Password --}}
                    <div class="mt-5">
                        <x-input-label
                            for="password"
                            :value="__('Password')"
                            class="font-semibold text-slate-700"
                        />

                        <x-text-input
                            id="password"
                            class="block mt-2 w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Create a password"
                        />

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mt-5">
                        <x-input-label
                            for="password_confirmation"
                            :value="__('Confirm Password')"
                            class="font-semibold text-slate-700"
                        />

                        <x-text-input
                            id="password_confirmation"
                            class="block mt-2 w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Confirm your password"
                        />

                        <x-input-error
                            :messages="$errors->get('password_confirmation')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Register Button --}}
                    <div class="mt-7">
                        <x-primary-button class="w-full justify-center rounded-xl bg-blue-600 py-3 text-sm font-semibold hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800">
                            {{ __('Create Account') }}
                        </x-primary-button>
                    </div>
                </form>

                {{-- Login Link --}}
                <div class="mt-8 border-t border-slate-100 pt-6 text-center">
                    <p class="text-sm text-slate-500">
                        Already have an account?

                        <a
                            href="{{ route('login') }}"
                            class="font-semibold text-blue-600 hover:text-blue-700 transition"
                        >
                            Sign In
                        </a>
                    </p>
                </div>

            </div>

            {{-- Footer --}}
            <p class="mt-6 text-center text-xs text-slate-400">
                © {{ date('Y') }} BlueNest. All rights reserved.
            </p>

        </div>
    </div>
</x-guest-layout>
