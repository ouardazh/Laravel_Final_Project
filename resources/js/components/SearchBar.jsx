
import React from 'react';

function SearchBar() {
    return (
        <section className="max-w-5xl mx-auto px-8 -mt-4 relative z-10">

            <div className="bg-white p-6 rounded-2xl shadow-xl border border-gray-100 grid md:grid-cols-4 gap-4">

                <div>
                    <label className="block text-sm font-semibold text-gray-700 mb-2">
                        Location
                    </label>
                    <input
                        type="text"
                        placeholder="Al Hoceima"
                        className="w-full border border-gray-200 rounded-lg px-3 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>

                <div>
                    <label className="block text-sm font-semibold text-gray-700 mb-2">
                        Check-in
                    </label>
                    <input
                        type="date"
                        className="w-full border border-gray-200 rounded-lg px-3 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>

                <div>
                    <label className="block text-sm font-semibold text-gray-700 mb-2">
                        Check-out
                    </label>
                    <input
                        type="date"
                        className="w-full border border-gray-200 rounded-lg px-3 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>

                <div className="flex items-end">
                    <button className="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        Search Apartments
                    </button>
                </div>

            </div>
        </section>
    );
}

export default SearchBar;
