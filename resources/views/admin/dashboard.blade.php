 
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">
                    Admin Dashboard
                </h1>
                <p class="text-gray-500 mt-2">
                    Manage BackHome and monitor platform performance.
                </p>
            </div>

            <!-- User Statistics -->
            <h2 class="text-xl font-bold text-gray-800 mb-4">Users Overview</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Total Users</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUsers }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Owners</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalOwners }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Clients</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalClients }}</p>
                </div>
            </div>

            <!-- Apartment Statistics -->
            <h2 class="text-xl font-bold text-gray-800 mb-4">Apartments Overview</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Total Apartments</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalApartments }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Published Apartments</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $publishedApartments }}</p>
                </div>
            </div>

            <!-- Booking Statistics -->
            <h2 class="text-xl font-bold text-gray-800 mb-4">Bookings Overview</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Total Bookings</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalBookings }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Pending</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $pendingBookings }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Confirmed</p>
                    <p class="text-3xl font-bold text-blue-600 mt-2">{{ $confirmedBookings }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Completed</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">{{ $completedBookings }}</p>
                </div>
            </div>

            <!-- Financial Overview -->
            <h2 class="text-xl font-bold text-gray-800 mb-4">Financial Overview</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Booking Value</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">
                        {{ number_format($totalBookingValue, 2) }} MAD
                    </p>
                </div>

                <div class="bg-blue-50 rounded-2xl shadow-sm p-6 border border-blue-100">
                    <p class="text-sm text-blue-700">BackHome Commission (8%)</p>
                    <p class="text-2xl font-bold text-blue-700 mt-2">
                        {{ number_format($totalCommission, 2) }} MAD
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Payments Received</p>
                    <p class="text-2xl font-bold text-green-600 mt-2">
                        {{ number_format($totalPaymentsReceived, 2) }} MAD
                    </p>
                </div>

            </div>

            <!-- Booking Status Note -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-2">
                    Platform Monitoring
                </h2>
                <p class="text-gray-600 text-sm leading-6">
                    Monitor reservations, owner activity and platform revenue.
                    BackHome earns an 8% commission on confirmed bookings.
                    Completed bookings are also included in the cumulative commission calculation.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
