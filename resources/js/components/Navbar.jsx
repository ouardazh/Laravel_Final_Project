
import React, { useState } from 'react';

function Navbar() {
    const [isMenuOpen, setIsMenuOpen] = useState(false);

    return (
        <header className="sticky top-0 z-50 w-full border-b border-gray-100 bg-white/95 backdrop-blur-md">
            <nav className="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8 lg:px-10">

                {/* Logo */}
                <a href="/" className="flex items-center gap-1">
                    <span className="text-2xl font-extrabold tracking-tight text-blue-700 sm:text-3xl">
                        BackHome
                    </span>
                    <span className="text-3xl font-extrabold text-cyan-500">.</span>
                </a>

                {/* Desktop Navigation */}
                <div className="hidden items-center gap-8 md:flex">
                    <a href="/" className="font-semibold text-blue-700 transition hover:text-cyan-500">
                        Home
                    </a>

                    <a href="/#explore" className="font-medium text-gray-600 transition hover:text-blue-600">
                        Explore
                    </a>

                    <a href="/#about" className="font-medium text-gray-600 transition hover:text-blue-600">
                        About
                    </a>

                    <a href="/#contact" className="font-medium text-gray-600 transition hover:text-blue-600">
                        Contact
                    </a>
                </div>

                {/* Desktop Auth Buttons */}
                <div className="hidden items-center gap-3 md:flex">
                    <a
                        href="/login"
                        className="rounded-full px-5 py-2.5 font-semibold text-gray-700 transition hover:bg-blue-50 hover:text-blue-700"
                    >
                        Login
                    </a>

                    <a
                        href="/register"
                        className="rounded-full bg-blue-600 px-6 py-2.5 font-semibold text-white shadow-md shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700"
                    >
                        Sign Up
                    </a>
                </div>

                {/* Mobile Menu Button */}
                <button
                    type="button"
                    onClick={() => setIsMenuOpen(!isMenuOpen)}
                    className="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-700 transition hover:bg-blue-50 md:hidden"
                    aria-label="Toggle navigation menu"
                    aria-expanded={isMenuOpen}
                >
                    {isMenuOpen ? (
                        <svg className="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    ) : (
                        <svg className="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    )}
                </button>
            </nav>

            {/* Mobile Navigation */}
            {isMenuOpen && (
                <div className="border-t border-gray-100 bg-white px-5 py-5 shadow-lg md:hidden">
                    <div className="flex flex-col gap-4">
                        <a href="/" onClick={() => setIsMenuOpen(false)}
                            className="font-semibold text-blue-700">
                            Home
                        </a>

                        <a href="/#explore" onClick={() => setIsMenuOpen(false)}
                            className="font-medium text-gray-600 hover:text-blue-600">
                            Explore
                        </a>

                        <a href="/#about" onClick={() => setIsMenuOpen(false)}
                            className="font-medium text-gray-600 hover:text-blue-600">
                            About
                        </a>

                        <a href="/#contact" onClick={() => setIsMenuOpen(false)}
                            className="font-medium text-gray-600 hover:text-blue-600">
                            Contact
                        </a>

                        <div className="my-2 border-t border-gray-100" />

                        <a href="/login"
                            className="rounded-full border border-blue-600 py-3 text-center font-semibold text-blue-600 transition hover:bg-blue-50">
                            Login
                        </a>

                        <a href="/register"
                            className="rounded-full bg-blue-600 py-3 text-center font-semibold text-white transition hover:bg-blue-700">
                            Sign Up
                        </a>
                    </div>
                </div>
            )}
        </header>
    );
}

export default Navbar;
