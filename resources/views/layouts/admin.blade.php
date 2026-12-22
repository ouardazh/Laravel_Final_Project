
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') | BackHome</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 font-sans antialiased">

    <div class="min-h-screen flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-blue-950 text-white flex flex-col">

            <div class="px-6 py-7 border-b border-blue-900">
                <a href="{{ route('admin.dashboard') }}"
                   class="text-2xl font-bold tracking-wide">
                    BackHome<span class="text-blue-400">.</span>
                </a>

                <p class="text-xs text-blue-300 mt-2">
                    Administration Panel
                </p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">

                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-800 transition">
                    Dashboard
                </a>

                <a href="{{ route('admin.owners.index') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-800 transition">
                    Manage Owners
                </a>

                <a href="{{ route('admin.neighborhoods.index') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-800 transition">
                    Neighborhoods
                </a>

                <a href="{{ route('admin.amenities.index') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-800 transition">
                    Amenities
                </a>

                <a href="{{ route('admin.bookings.index') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-800 transition">
                    Manage Bookings
                </a>

            </nav>

            <div class="px-4 py-5 border-t border-blue-900">

                <a href="{{ route('profile.edit') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-blue-800 transition">
                    My Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="w-full text-left px-4 py-3 rounded-xl text-red-300 hover:bg-blue-800 transition">
                        Logout
                    </button>
                </form>

            </div>

        </aside>


        <!-- Main Content -->
        <div class="flex-1 min-w-0">

            <header class="bg-white border-b border-gray-200 px-8 py-5">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">
                            @yield('page-heading', 'Administration')
                        </h2>

                        <p class="text-sm text-gray-500">
                            BackHome Management System
                        </p>
                    </div>

                    <div class="text-sm text-gray-600">
                        {{ auth()->user()->name }}
                    </div>
                </div>
            </header>

            <main class="p-6 lg:p-8">
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
