
import React from 'react';
import { createRoot } from 'react-dom/client';

function OwnerApp() {
    const owner = window.ownerData || {
        name: 'Owner',
        email: '',
    };

    const menuItems = [
        { icon: '⌂', label: 'Dashboard', active: true },
        { icon: '▣', label: 'My Apartments', href: '#' },
        { icon: '＋', label: 'Add Apartment', href: '/owner/apartments/create' },
        { icon: '▤', label: 'Bookings', href: '#' },
        { icon: '☆', label: 'Reviews', href: '#' },
    ];

    return (
        <div className="min-h-screen bg-slate-50 md:flex">

            {/* Sidebar */}
            <aside className="w-full bg-white border-b border-gray-200 md:min-h-screen md:w-64 md:border-b-0 md:border-r">
                <div className="flex items-center justify-between px-6 py-5 md:block">
                    <a href="/" className="text-2xl font-extrabold text-blue-700">
                        BackHome<span className="text-cyan-500">.</span>
                    </a>
                    <span className="text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-full">
                        OWNER PANEL
                    </span>
                </div>

                <div className="hidden px-6 py-5 md:block">
                    <p className="text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Main Menu
                    </p>
                </div>

                <nav className="flex gap-2 overflow-x-auto px-4 pb-4 md:flex-col md:px-4">
                    {menuItems.map((item) => (
                        <a
                            key={item.label}
                            href={item.href || '#'}
                            className={`flex shrink-0 items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition ${
                                item.active
                                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                                    : 'text-gray-500 hover:bg-blue-50 hover:text-blue-700'
                            }`}
                        >
                            <span className="text-xl">{item.icon}</span>
                            {item.label}
                        </a>
                    ))}
                </nav>

                <div className="hidden border-t border-gray-100 p-5 md:block md:mt-8">
                    <a href="/" className="text-sm font-medium text-gray-500 hover:text-blue-600">
                        ← Back to Website
                    </a>
                </div>
            </aside>

            {/* Main Content */}
            <main className="min-w-0 flex-1">

                {/* Topbar */}
                <header className="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 bg-white px-5 py-5 sm:px-8">
                    <div>
                        <p className="text-sm text-gray-400">Owner Dashboard</p>
                        <h2 className="text-xl font-bold text-gray-800">
                            Overview
                        </h2>
                    </div>

                    <div className="flex items-center gap-3">
                        <div className="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                            {owner.name?.charAt(0).toUpperCase()}
                        </div>
                        <div>
                            <p className="text-sm font-bold text-gray-800">
                                {owner.name}
                            </p>
                            <p className="text-xs text-gray-400">Property Owner</p>
                        </div>
                    </div>
                </header>

                <div className="mx-auto max-w-7xl space-y-8 p-5 sm:p-8">

                    {/* Welcome */}
                    <section className="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 to-cyan-600 p-7 text-white sm:p-10">
                        <div className="relative z-10 max-w-xl">
                            <p className="mb-3 text-sm font-medium text-blue-100">
                                Welcome to BackHome
                            </p>
                            <h1 className="text-2xl font-extrabold sm:text-3xl">
                                Hello, {owner.name}!
                            </h1>
                            <p className="mt-3 text-sm leading-6 text-blue-100 sm:text-base">
                                Manage your properties, track your bookings
                                and welcome your next guests in Al Hoceima.
                            </p>

                            <a
                                href="/owner/apartments/create"
                                className="mt-6 inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-blue-700 shadow-lg transition hover:-translate-y-1 hover:bg-blue-50"
                            >
                                + Add New Apartment
                            </a>
                        </div>

                        <div className="pointer-events-none absolute -right-10 -top-16 h-64 w-64 rounded-full border-[35px] border-white/10" />
                        <div className="pointer-events-none absolute -bottom-28 right-32 h-64 w-64 rounded-full border-[35px] border-white/10" />
                    </section>

                    {/* Statistics */}
                    <section>
                        <div className="mb-5">
                            <h2 className="text-lg font-bold text-gray-800">
                                Your Overview
                            </h2>
                            <p className="mt-1 text-sm text-gray-400">
                                A quick look at your property activity.
                            </p>
                        </div>

                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            {[
                                { label: 'Total Apartments', value: '0', icon: '⌂', color: 'blue' },
                                { label: 'Active Bookings', value: '0', icon: '▣', color: 'cyan' },
                                { label: 'Pending Requests', value: '0', icon: '◷', color: 'amber' },
                                { label: 'Total Reviews', value: '0', icon: '☆', color: 'purple' },
                            ].map((stat) => (
                                <div key={stat.label} className="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                                    <div className="flex items-center justify-between">
                                        <p className="text-sm font-medium text-gray-500">
                                            {stat.label}
                                        </p>
                                        <span className="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">
                                            {stat.icon}
                                        </span>
                                    </div>
                                    <p className="mt-4 text-3xl font-extrabold text-gray-800">
                                        {stat.value}
                                    </p>
                                </div>
                            ))}
                        </div>
                    </section>

                    {/* Empty Apartments */}
                    <section className="rounded-2xl border border-gray-100 bg-white p-7 shadow-sm sm:p-10">
                        <div className="mx-auto max-w-md py-5 text-center">
                            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-3xl text-blue-600">
                                ⌂
                            </div>
                            <h2 className="mt-5 text-xl font-bold text-gray-800">
                                Start Listing Your Apartment
                            </h2>
                            <p className="mt-2 text-sm leading-6 text-gray-500">
                                You haven't added any apartments yet.
                                Create your first listing and welcome guests
                                to your property.
                            </p>
                            <a
                                href="/owner/apartments/create"
                                className="mt-6 inline-flex rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-blue-700"
                            >
                                Add Your First Apartment
                            </a>
                        </div>
                    </section>

                </div>
            </main>
        </div>
    );
}

createRoot(document.getElementById('root')).render(<OwnerApp />);
