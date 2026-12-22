
<x-guest-layout>

    <div class="flex min-h-[100dvh] w-full items-center justify-center px-4 py-4 sm:px-8">

        <div class="w-full max-w-md">

            {{-- Login Card --}}
            <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-lg sm:p-8">

                {{-- Logo --}}
                <div class="mb-6 text-center">
                    <a href="{{ url('/') }}"
                       class="text-3xl font-bold tracking-tight text-blue-600">
                        BlueNest<span class="text-slate-900">.</span>
                    </a>

                    <h1 class="mt-4 text-2xl font-bold text-slate-900">
                        Welcome Back!
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Sign in to continue your journey with BlueNest.
                    </p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <x-input-label
                            for="email"
                            :value="__('Email Address')"
                            class="font-semibold text-slate-700"
                        />

                        <x-text-input
                            id="email"
                            class="mt-2 block w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Enter your email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-1"
                        />
                    </div>

                    {{-- Password --}}
                    <div class="mt-4">
                        <x-input-label
                            for="password"
                            :value="__('Password')"
                            class="font-semibold text-slate-700"
                        />

                        <x-text-input
                            id="password"
                            class="mt-2 block w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                        />

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-1"
                        />
                    </div>

                    {{-- Remember Me --}}
                    <div class="mt-4 flex items-center">
                        <label for="remember_me" class="inline-flex cursor-pointer items-center">
                            <input
                                id="remember_me"
                                type="checkbox"
                                class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500"
                                name="remember"
                            >

                            <span class="ms-2 text-sm text-slate-600">
                                {{ __('Remember me') }}
                            </span>
                        </label>
                    </div>

                    {{-- Login Button --}}
                    <div class="mt-5">
                        <x-primary-button class="w-full justify-center rounded-xl bg-blue-600 py-3 text-sm font-semibold hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800">
                            {{ __('Sign In') }}
                        </x-primary-button>

                        @if (Route::has('password.request'))
                            <div class="mt-4 text-center">
                                <a
                                    class="text-sm font-medium text-blue-600 transition hover:text-blue-700"
                                    href="{{ route('password.request') }}"
                                >
                                    {{ __('Forgot your password?') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </form>

                {{-- Register Link --}}
                <div class="mt-6 border-t border-slate-100 pt-5 text-center">
                    <p class="text-sm text-slate-500">
                        Don't have an account?

                        <a
                            href="{{ route('register') }}"
                            class="font-semibold text-blue-600 transition hover:text-blue-700"
                        >
                            Create an account
                        </a>
                    </p>
                </div>

            </div>

            {{-- Footer --}}
            <p class="mt-4 text-center text-xs text-slate-400">
                © {{ date('Y') }} BlueNest. All rights reserved.
            </p>

        </div>
    </div>

</x-guest-layout>
