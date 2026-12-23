<footer class="mt-12 bg-slate-900 py-12 text-white">

    {{-- Main Footer Content --}}
    <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">

        <div class="grid grid-cols-1 gap-10 md:grid-cols-4">

            {{-- Brand --}}
            <div class="md:col-span-2">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-1">
                        <span class="text-2xl font-extrabold tracking-tight text-blue-700 sm:text-3xl">
                            BlueNest
                        </span>
                        <span class="text-3xl font-extrabold text-cyan-500">.</span>
                </a>

                <p class="mt-4 max-w-md leading-7 text-slate-400">
                    Find your perfect stay in Al Hoceima. Discover beautiful
                    apartments and enjoy unforgettable moments by the
                    Mediterranean Sea.
                </p>
            </div>

            {{-- Quick Links --}}
            <div>
                <h3 class="mb-4 text-lg font-semibold text-white">
                    Quick Links
                </h3>

                <ul class="space-y-3 text-slate-400">
                    <li>
                        <a href="{{ url('/') }}"
                           class="transition hover:text-cyan-400">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('flats.index') }}"
                           class="transition hover:text-cyan-400">
                            Apartments
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="mb-4 text-lg font-semibold text-white">
                    Contact
                </h3>

                <ul class="space-y-3 text-slate-400">
                    <li>
                        Al Hoceima, Morocco
                    </li>

                    <li>
                        <a href="mailto:contact@bluenest.ma"
                           class="transition hover:text-cyan-400">
                            contact@bluenest.ma
                        </a>
                    </li>

                    <li>
                        <a href="tel:+212600000000"
                           class="transition hover:text-cyan-400">
                            +212 600 000 000
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        {{-- Copyright --}}
        <div class="mt-10 border-t border-slate-700 pt-6 text-center text-sm text-slate-500">
            © {{ date('Y') }} BlueNest. All rights reserved.
        </div>

    </div>

</footer>
