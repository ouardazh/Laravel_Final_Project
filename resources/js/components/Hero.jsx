
import React from 'react';

function Hero() {
    return (
        <section className="max-w-7xl mx-auto px-8 py-16 grid md:grid-cols-2 gap-12 items-center">

            <div>
                <span className="bg-blue-50 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">
                    Discover Al Hoceima
                </span>

                <h2 className="text-5xl md:text-6xl font-bold text-slate-900 leading-tight mt-6">
                    Find your
                    <span className="text-blue-600"> perfect </span>
                    place to stay.
                </h2>

                <p className="text-gray-500 text-lg mt-6 leading-relaxed">
                    Discover beautiful apartments and unforgettable
                    stays in Al Hoceima. Your next home away from home
                    is waiting for you.
                </p>

                <button className="mt-8 bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
                    Explore Apartments →
                </button>
            </div>

            <div className="relative">
                <img
                    src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=1000"
                    alt="Mediterranean coastal destination"
                    className="w-full h-[420px] object-cover rounded-3xl shadow-xl"
                />

                <div className="absolute bottom-6 left-6 bg-white p-4 rounded-2xl shadow-lg">
                    <p className="text-gray-500 text-sm">Your destination</p>
                    <p className="font-bold text-slate-900 text-lg">
                        Al Hoceima, Morocco
                    </p>
                </div>
            </div>

        </section>
    );
}

export default Hero;
