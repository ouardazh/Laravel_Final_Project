const apartments = [
    {
        id: 1,
        name: 'Luxury Sea View Apartment',
        location: 'Quemado Beach, Al Hoceima',
        price: 650,
        rating: 4.9,
        image: 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800',
        guests: 4,
        bedrooms: 2,
    },
    {
        id: 2,
        name: 'Modern Family Apartment',
        location: 'Cala Bonita, Al Hoceima',
        price: 500,
        rating: 4.8,
        image: 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=800',
        guests: 5,
        bedrooms: 3,
    },
    {
        id: 3,
        name: 'Cozy Apartment',
        location: 'City Center, Al Hoceima',
        price: 400,
        rating: 4.7,
        image: 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?w=800',
        guests: 3,
        bedrooms: 1,
    },
];

export default function FeaturedApartments() {
    return (
        <section className="bg-slate-50 px-6 py-20">
            <div className="mx-auto max-w-7xl">

                <div className="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <span className="font-semibold text-blue-600">
                            DISCOVER YOUR NEXT STAY
                        </span>

                        <h2 className="mt-2 text-3xl font-bold text-slate-900 md:text-4xl">
                            Featured Apartments
                        </h2>

                        <p className="mt-3 max-w-xl text-slate-500">
                            Explore our handpicked apartments and enjoy
                            unforgettable moments in Al Hoceima.
                        </p>
                    </div>

                    <button className="w-fit rounded-xl border border-blue-600 px-5 py-3 font-semibold text-blue-600 transition hover:bg-blue-600 hover:text-white">
                        View All Apartments
                    </button>
                </div>

                <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                    {apartments.map((apartment) => (
                        <div
                            key={apartment.id}
                            className="overflow-hidden rounded-2xl bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl"
                        >
                            <div className="relative">
                                <img
                                    src={apartment.image}
                                    alt={apartment.name}
                                    className="h-64 w-full object-cover"
                                />

                                <span className="absolute left-4 top-4 rounded-full bg-white px-3 py-1 text-sm font-semibold text-blue-600">
                                    Featured
                                </span>
                            </div>

                            <div className="p-5">
                                <div className="mb-3 flex items-center justify-between">
                                    <span className="text-sm text-slate-500">
                                        {apartment.location}
                                    </span>

                                    <span className="font-semibold text-slate-800">
                                        ⭐ {apartment.rating}
                                    </span>
                                </div>

                                <h3 className="text-xl font-bold text-slate-900">
                                    {apartment.name}
                                </h3>

                                <div className="mt-4 flex gap-4 text-sm text-slate-500">
                                    <span>👥 {apartment.guests} Guests</span>
                                    <span>🛏️ {apartment.bedrooms} Bedrooms</span>
                                </div>

                                <div className="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                    <p className="text-lg font-bold text-blue-600">
                                        {apartment.price} DH
                                        <span className="text-sm font-normal text-slate-500">
                                            {' '}/ night
                                        </span>
                                    </p>

                                    <button className="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                                        View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>

            </div>
        </section>
    );
}