
import React from 'react';

function Navbar() {
    return (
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
    );
}

export default Navbar;
