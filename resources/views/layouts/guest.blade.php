
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'BlueNest') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="m-0 font-sans antialiased text-slate-900">

    <main class="grid min-h-screen w-full grid-cols-1 lg:grid-cols-2">

        {{-- LEFT SIDE: AL HOCEIMA IMAGE --}}
        <section class="relative hidden min-h-screen overflow-hidden lg:block">

            <img
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQN_jJXSNzzsZTv7fI9N4wCUOpCkAGuCOkXkoiWd1mnnr-OhZfbpOrbnME&s=10"
                alt="Al Hoceima Beach"
                class="absolute inset-0 h-full w-full object-cover object-center"
            >

            {{-- Light blue overlay --}}
            <div class="absolute inset-0 bg-gradient-to-br from-blue-950/40 via-blue-900/20 to-transparent"></div>

            {{-- Image content --}}
            <div class="relative z-10 flex min-h-screen flex-col justify-between p-10 xl:p-16">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="w-fit text-3xl font-bold tracking-tight text-white">
                    BlueNest<span class="text-blue-300">.</span>
                </a>

                {{-- Main text --}}
                <div class="max-w-lg text-white">

                    <span class="inline-block rounded-full border border-white/30 bg-white/10 px-4 py-2 text-sm font-semibold backdrop-blur-sm">
                        WELCOME TO AL HOCEIMA
                    </span>

                    <h1 class="mt-6 text-5xl font-bold leading-tight xl:text-6xl">
                        Find Your
                        <span class="text-blue-300">Blue Escape.</span>
                    </h1>

                    <p class="mt-6 max-w-md text-base leading-relaxed text-blue-50 xl:text-lg">
                        Discover beautiful places, experience unforgettable moments,
                        and find your perfect stay in Al Hoceima.
                    </p>

                </div>

                {{-- Copyright --}}
                <p class="text-sm text-white/80">
                    © {{ date('Y') }} BlueNest. All rights reserved.
                </p>

            </div>
        </section>


        {{-- RIGHT SIDE: LOGIN / REGISTER --}}
        <section class="flex min-h-screen items-center justify-center bg-slate-50 px-5 py-8 sm:px-10">

            <div class="w-full max-w-md">
                {{ $slot }}
            </div>

        </section>

    </main>

</body>
</html>
