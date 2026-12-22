
<footer class="bg-slate-900 px-6 py-12 text-white mt-12">

    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 md:grid-cols-4">

        {{-- Brand --}}
        <div class="md:col-span-2">
            <a href="{{ url('/') }}"
               class="text-3xl font-bold text-blue-400">
                BlueNest
            </a>

            <p class="mt-4 max-w-md leading-7 text-slate-400">
                Find your perfect stay in Al Hoceima. Discover beautiful
                apartments and enjoy unforgettable moments by the
                Mediterranean Sea.
            </p>
        </div>

        {{-- Quick Links --}}
        <div>
            <h3 class="mb-4 text-lg font-semibold">Quick Links</h3>

            <ul class="space-y-3 text-slate-400">
                <li><a href="{{ url('/') }}" class="transition hover:text-blue-400">Home</a></li>
                <li><a href="{{ route('flats.index') }}" class="transition hover:text-blue-400">Apartments</a></li>
            </ul>
        </div>

        {{-- Contact --}}
        <div>
            <h3 class="mb-4 text-lg font-semibold">Contact</h3>

            <ul class="space-y-3 text-slate-400">
                <li>Al Hoceima, Morocco</li>
                <li>
                    <a href="mailto:contact@backhome.ma" class="transition hover:text-blue-400">
                        contact@bluenest.ma
                    </a>
                </li>
                <li>
                    <a href="tel:+212600000000" class="transition hover:text-blue-400">
                        +212 600 000 000
                    </a>
                </li>
            </ul>
        </div>

    </div>

    {{-- Copyright --}}
    <div class="mx-auto mt-10 max-w-7xl border-t border-slate-700 pt-6 text-center text-sm text-slate-500">
        © {{ date('Y') }} BlueNest. All rights reserved.
    </div>

</footer>
