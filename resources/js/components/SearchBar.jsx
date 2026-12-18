
import React, { useState } from 'react';

function SearchBar() {
    const [location, setLocation] = useState('Quemado');
    const [checkIn, setCheckIn] = useState('');
    const [checkOut, setCheckOut] = useState('');
    const [guests, setGuests] = useState(1);

    const [apartments, setApartments] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [searched, setSearched] = useState(false);

    const handleSearch = async () => {
        if (!checkIn || !checkOut) {
            setError('Please select your check-in and check-out dates.');
            return;
        }

        if (new Date(checkOut) <= new Date(checkIn)) {
            setError('Check-out must be after check-in.');
            return;
        }

        setLoading(true);
        setError('');
        setSearched(false);
        setApartments([]);

        try {
            const params = new URLSearchParams({
                location,
                checkIn,
                checkOut,
                guests: String(guests),
            });

            const response = await fetch(
                `/api/apartments/search?${params.toString()}`
            );

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Something went wrong.');
            }

            setApartments(data.apartments || []);
            setSearched(true);

        } catch (err) {
            setError(err.message || 'Unable to search apartments.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <section className="relative z-10 mx-auto -mt-8 max-w-7xl px-5 pb-20">

            {/* Search Form */}
            <div className="rounded-2xl border border-slate-100 bg-white p-6 shadow-xl md:p-8">

                <div className="mb-6">
                    <h2 className="text-xl font-bold text-slate-900">
                        Find your perfect stay
                    </h2>
                    <p className="mt-1 text-sm text-slate-500">
                        Search for apartments in Al Hoceima.
                    </p>
                </div>

                <div className="grid gap-5 md:grid-cols-2 lg:grid-cols-5">

                    <div>
                        <label className="mb-2 block text-sm font-semibold text-slate-700">
                            Location
                        </label>
                        <input
                            type="text"
                            value={location}
                            onChange={(e) => setLocation(e.target.value)}
                            placeholder="e.g. Quemado"
                            className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        />
                    </div>

                    <div>
                        <label className="mb-2 block text-sm font-semibold text-slate-700">
                            Check-in
                        </label>
                        <input
                            type="date"
                            value={checkIn}
                            min={new Date().toISOString().split('T')[0]}
                            onChange={(e) => setCheckIn(e.target.value)}
                            className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        />
                    </div>

                    <div>
                        <label className="mb-2 block text-sm font-semibold text-slate-700">
                            Check-out
                        </label>
                        <input
                            type="date"
                            value={checkOut}
                            min={checkIn || new Date().toISOString().split('T')[0]}
                            onChange={(e) => setCheckOut(e.target.value)}
                            className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        />
                    </div>

                    <div>
                        <label className="mb-2 block text-sm font-semibold text-slate-700">
                            Guests
                        </label>
                        <select
                            value={guests}
                            onChange={(e) => setGuests(Number(e.target.value))}
                            className="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        >
                            {[1, 2, 3, 4, 5, 6, 7, 8].map((number) => (
                                <option key={number} value={number}>
                                    {number} {number === 1 ? 'Guest' : 'Guests'}
                                </option>
                            ))}
                        </select>
                    </div>

                    <div className="flex items-end">
                        <button
                            onClick={handleSearch}
                            disabled={loading}
                            className="w-full rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white shadow-md transition duration-300 hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {loading ? 'Searching...' : 'Search Apartments'}
                        </button>
                    </div>

                </div>
            </div>

            {/* Error */}
            {error && (
                <div className="mt-6 rounded-xl border border-red-100 bg-red-50 p-4 text-sm text-red-600">
                    {error}
                </div>
            )}

            {/* Loading */}
            {loading && (
                <p className="mt-10 text-center font-medium text-blue-600">
                    Finding the best apartments for you...
                </p>
            )}

            {/* Search Results */}
            {searched && !loading && (
                <div className="mt-14">

                    <div className="mb-8 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p className="mb-2 text-sm font-semibold uppercase tracking-wider text-blue-600">
                                Explore our stays
                            </p>
                            <h2 className="text-3xl font-bold text-slate-900">
                                Search Results
                            </h2>
                            <p className="mt-2 text-slate-500">
                                Find the perfect apartment for your next stay.
                            </p>
                        </div>

                        <span className="rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                            {apartments.length} Apartments Found
                        </span>
                    </div>

                    {apartments.length === 0 ? (
                        <div className="rounded-2xl border border-slate-100 bg-slate-50 px-6 py-16 text-center">
                            <h3 className="text-xl font-bold text-slate-800">
                                No apartments found
                            </h3>
                            <p className="mt-2 text-slate-500">
                                Try another location or different dates.
                            </p>
                        </div>
                    ) : (
                        <div className="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">

                            {apartments.map((apartment) => (
                                <article
                                    key={apartment.id}
                                    className="group overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl"
                                >
                                    {/* Apartment Image */}
                                    <div className="relative h-56 overflow-hidden bg-slate-100">

                                        {apartment.photos?.length > 0 ? (
                                            <img
                                                src={`/storage/${apartment.photos[0].path}`}
                                                alt={apartment.title}
                                                className="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                                            />
                                        ) : (
                                            <div className="flex h-full items-center justify-center bg-gradient-to-br from-blue-100 to-slate-200">
                                                <span className="text-sm font-medium text-slate-500">
                                                    No photo available
                                                </span>
                                            </div>
                                        )}

                                        <span className="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-blue-700 shadow-sm">
                                            Available
                                        </span>
                                    </div>

                                    {/* Apartment Information */}
                                    <div className="p-5">

                                        <div className="mb-3">
                                            <p className="mb-2 flex items-center gap-2 text-sm font-medium text-blue-600">
                                                <span>📍</span>
                                                {apartment.neighborhood?.name || apartment.address}
                                            </p>

                                            <h3 className="line-clamp-1 text-lg font-bold text-slate-900 transition group-hover:text-blue-600">
                                                {apartment.title}
                                            </h3>
                                        </div>

                                        <div className="flex flex-wrap gap-3 border-b border-slate-100 py-4 text-sm text-slate-500">
                                            <span>🛏 {apartment.beds} Beds</span>
                                            <span>🚪 {apartment.rooms} Rooms</span>
                                            <span>👥 {apartment.max_guests} Guests</span>
                                            <span>🛁 {apartment.bathrooms} Baths</span>
                                        </div>

                                        <div className="flex items-center justify-between pt-4">
                                            <div>
                                                <p className="text-xs text-slate-400">
                                                    Price per night
                                                </p>
                                                <p className="mt-1 text-xl font-bold text-slate-900">
                                                    {Number(apartment.price_per_night).toLocaleString()} DH
                                                </p>
                                            </div>

                                            <span className="rounded-lg bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                                                View Stay
                                            </span>
                                        </div>

                                    </div>
                                </article>
                            ))}

                        </div>
                    )}
                </div>
            )}

        </section>
    );
}

export default SearchBar;
