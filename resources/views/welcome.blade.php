<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BackHome</title>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body>
    <div id="root"></div>
</body>
</html> -->



<x-app-layout>
    <section class="bg-blue-600 text-white py-24">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Find Your Perfect Summer Stay
            </h1>

            <p class="text-lg mb-8">
                Discover beautiful apartments in Al Hoceima.
            </p>

            <a href="#apartments"
               class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
                Explore Apartments
            </a>
        </div>
    </section>

    <section id="apartments" class="max-w-7xl mx-auto px-6 py-16">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">
            Welcome to BackHome.
        </h2>

        <p class="text-gray-600">
            Your summer starts here.
        </p>
    </section>
</x-app-layout>
