
import React from 'react';
import { createRoot } from 'react-dom/client';

function App() {
    return (
        <div className="min-h-screen bg-white">

            {/* Navbar */}
            <nav className="flex items-center justify-between px-8 py-5 max-w-7xl mx-auto">
                <h1 className="text-3xl font-bold text-blue-700">
                    BackHome<span className="text-cyan-500">.</span>
                </h1>

                <div className="hidden md:flex items-center gap-8 text-gray-600 font-medium">
                    <a href="#" className="hover:text-blue-600">Home</a>
                    <a href="#" className="hover:text-blue-600">Explore</a>
                    <a href="#" className="hover:text-blue-600">About</a>
                    <a href="#" className="hover:text-blue-600">Contact</a>
                </div>

                <div className="flex items-center gap-3">
                    <button className="text-gray-700 font-semibold hover:text-blue-600">
                        Login
                    </button>
                    <button className="bg-blue-600 text-white px-5 py-2.5 rounded-full hover:bg-blue-700 transition">
                        Sign Up
                    </button>
                </div>
            </nav>

            {/* Hero */}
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
                        alt="Beautiful Mediterranean coastal destination"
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




{/* Search Bar */}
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
       


{/* Featured Apartments */}
<section className="max-w-7xl mx-auto px-8 py-20">

    <div className="flex justify-between items-end mb-10">
        <div>
            <span className="text-blue-600 font-semibold text-sm">
                EXPLORE OUR COLLECTION
            </span>
            <h2 className="text-3xl font-bold text-slate-900 mt-2">
                Featured Apartments
            </h2>
            <p className="text-gray-500 mt-2">
                Discover beautiful places for your next stay.
            </p>
        </div>

        <button className="hidden md:block text-blue-600 font-semibold hover:text-blue-800">
            View all →
        </button>
    </div>

    <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

        {/* Apartment 1 */}
        <div className="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">
            <img
                src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800"
                alt="Luxury apartment"
                className="w-full h-64 object-cover"
            />
            <div className="p-5">
                <div className="flex justify-between items-center">
                    <span className="text-blue-600 text-sm font-semibold">Al Hoceima</span>
                    <span className="text-amber-500">★ 4.9</span>
                </div>
                <h3 className="text-xl font-bold mt-3">Modern Sea View Apartment</h3>
                <p className="text-gray-500 text-sm mt-2">2 Bedrooms · 1 Bathroom · 4 Guests</p>
                <div className="border-t mt-5 pt-4 flex justify-between items-center">
                    <p><strong className="text-xl text-slate-900">650 DH</strong> <span className="text-gray-500 text-sm">/ night</span></p>
                    <button className="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">View</button>
                </div>
            </div>
        </div>

        {/* Apartment 2 */}
        <div className="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">
            <img
                src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800"
                alt="Modern apartment"
                className="w-full h-64 object-cover"
            />
            <div className="p-5">
                <div className="flex justify-between items-center">
                    <span className="text-blue-600 text-sm font-semibold">Al Hoceima</span>
                    <span className="text-amber-500">★ 4.8</span>
                </div>
                <h3 className="text-xl font-bold mt-3">Elegant Family Residence</h3>
                <p className="text-gray-500 text-sm mt-2">3 Bedrooms · 2 Bathrooms · 6 Guests</p>
                <div className="border-t mt-5 pt-4 flex justify-between items-center">
                    <p><strong className="text-xl text-slate-900">850 DH</strong> <span className="text-gray-500 text-sm">/ night</span></p>
                    <button className="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">View</button>
                </div>
            </div>
        </div>

        {/* Apartment 3 */}
        <div className="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition">
            <img
                src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=800"
                alt="Cozy apartment"
                className="w-full h-64 object-cover"
            />
            <div className="p-5">
                <div className="flex justify-between items-center">
                    <span className="text-blue-600 text-sm font-semibold">Al Hoceima</span>
                    <span className="text-amber-500">★ 4.7</span>
                </div>
                <h3 className="text-xl font-bold mt-3">Cozy Mediterranean Stay</h3>
                <p className="text-gray-500 text-sm mt-2">2 Bedrooms · 1 Bathroom · 4 Guests</p>
                <div className="border-t mt-5 pt-4 flex justify-between items-center">
                    <p><strong className="text-xl text-slate-900">550 DH</strong> <span className="text-gray-500 text-sm">/ night</span></p>
                    <button className="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">View</button>
                </div>
            </div>
        </div>

    </div>
</section>
      


{/* Footer */}
<footer className="bg-slate-950 text-white mt-16">

    <div className="max-w-7xl mx-auto px-8 py-14 grid md:grid-cols-4 gap-10">

        <div className="md:col-span-2">
            <h2 className="text-3xl font-bold">
                BackHome<span className="text-cyan-400">.</span>
            </h2>

            <p className="text-slate-400 mt-4 max-w-sm leading-relaxed">
                Discover your perfect stay in Al Hoceima.
                Experience comfort, beautiful places and unforgettable moments.
            </p>
        </div>

        <div>
            <h3 className="font-bold text-lg mb-4">Explore</h3>
            <ul className="space-y-3 text-slate-400">
                <li><a href="#" className="hover:text-cyan-400">Home</a></li>
                <li><a href="#" className="hover:text-cyan-400">Apartments</a></li>
                <li><a href="#" className="hover:text-cyan-400">About Us</a></li>
                <li><a href="#" className="hover:text-cyan-400">Contact</a></li>
            </ul>
        </div>

        <div>
            <h3 className="font-bold text-lg mb-4">Support</h3>
            <ul className="space-y-3 text-slate-400">
                <li>Help Center</li>
                <li>Privacy Policy</li>
                <li>Terms & Conditions</li>
                <li>FAQ</li>
            </ul>
        </div>

    </div>

    <div className="border-t border-slate-800 py-6 text-center text-slate-500 text-sm">
        © 2026 BackHome. All rights reserved.
    </div>

</footer>


        </div>
    );
}

createRoot(document.getElementById('root')).render(<App />);
