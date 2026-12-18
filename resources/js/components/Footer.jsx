export default function Footer() {
    return (
        <footer className="bg-slate-900 px-6 py-12 text-white">
            <div className="mx-auto grid max-w-7xl grid-cols-1 gap-10 md:grid-cols-4">

                <div className="md:col-span-2">
                    <h2 className="text-3xl font-bold text-blue-400">
                        BackHome
                    </h2>

                    <p className="mt-4 max-w-md leading-7 text-slate-400">
                        Find your perfect stay in Al Hoceima.
                        Discover beautiful apartments and enjoy
                        unforgettable moments by the Mediterranean Sea.
                    </p>
                </div>

                <div>
                    <h3 className="mb-4 text-lg font-semibold">
                        Quick Links
                    </h3>

                    <ul className="space-y-3 text-slate-400">
                        <li><a href="#" className="transition hover:text-blue-400">Home</a></li>
                        <li><a href="#" className="transition hover:text-blue-400">Apartments</a></li>
                        <li><a href="#" className="transition hover:text-blue-400">About Us</a></li>
                        <li><a href="#" className="transition hover:text-blue-400">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 className="mb-4 text-lg font-semibold">
                        Contact
                    </h3>

                    <ul className="space-y-3 text-slate-400">
                        <li>Al Hoceima, Morocco</li>
                        <li>contact@backhome.ma</li>
                        <li>+212 600 000 000</li>
                    </ul>
                </div>

            </div>

            <div className="mx-auto mt-10 max-w-7xl border-t border-slate-700 pt-6 text-center text-sm text-slate-500">
                © {new Date().getFullYear()} BackHome. All rights reserved.
            </div>
        </footer>
    );
}