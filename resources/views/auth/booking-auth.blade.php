
<x-guest-layout>

    <div class="min-h-screen flex items-center justify-center bg-blue-50 px-4">

        <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full text-center">

            <div class="text-4xl mb-4">🏡</div>

            <h1 class="text-2xl font-bold text-gray-900">
                Welcome to BackHome
            </h1>

            <p class="text-gray-500 mt-3 mb-8">
                Login or create an account to book your favorite apartment.
            </p>

            <div class="space-y-4">

                <a href="{{ route('login') }}"
                   class="block w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="block w-full border border-blue-600 text-blue-600 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                    Sign Up
                </a>

            </div>

            <a href="{{ route('flats.index') }}"
               class="inline-block mt-6 text-sm text-gray-500 hover:text-blue-600">
                ← Back to apartments
            </a>

        </div>

    </div>

</x-guest-layout>
