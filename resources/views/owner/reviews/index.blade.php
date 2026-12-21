
<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Guest Reviews
                    </h1>
                    <p class="text-gray-500 mt-2">
                        Read your guests' feedback and respond to their reviews.
                    </p>
                </div>

                <a href="{{ route('owner.dashboard') }}"
                   class="mt-4 sm:mt-0 inline-flex items-center rounded-xl border border-gray-200 bg-white px-5 py-3 text-gray-700 font-semibold hover:bg-gray-100 transition">
                    ← Back to Dashboard
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Reviews -->
            <div class="space-y-6">

                @forelse($reviews as $review)

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

                        <!-- Apartment and Guest -->
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">

                            <div>
                                <h2 class="text-lg font-bold text-gray-900">
                                    {{ $review->booking->flat->title ?? 'Apartment' }}
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    Review by
                                    <span class="font-semibold text-gray-700">
                                        {{ $review->user->name ?? 'Guest' }}
                                    </span>
                                </p>
                            </div>

                            <div class="text-yellow-400 text-xl">
                                @for($i = 1; $i <= 5; $i++)
                                    {{ $i <= $review->rating ? '★' : '☆' }}
                                @endfor
                                <span class="text-sm text-gray-500 ml-1">
                                    {{ $review->rating }}/5
                                </span>
                            </div>

                        </div>

                        <!-- Comment -->
                        <div class="mt-5 rounded-xl bg-gray-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">
                                Guest Comment
                            </p>

                            <p class="text-gray-700 leading-relaxed">
                                {{ $review->comment ?: 'No comment provided.' }}
                            </p>
                        </div>

                        <!-- Owner Reply -->
                        <div class="mt-6">
                            <h3 class="font-semibold text-gray-900 mb-3">
                                Your Reply
                            </h3>

                            <form action="{{ route('owner.reviews.reply', $review) }}"
                                  method="POST">

                                @csrf
                                @method('PUT')

                                <textarea
                                    name="owner_reply"
                                    rows="3"
                                    maxlength="1000"
                                    required
                                    placeholder="Write a reply to your guest..."
                                    class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                >{{ old('owner_reply', $review->owner_reply) }}</textarea>

                                @error('owner_reply')
                                    <p class="text-sm text-red-600 mt-2">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <div class="flex justify-end mt-3">
                                    <button
                                        type="submit"
                                        class="rounded-xl bg-blue-600 px-5 py-3 text-white font-semibold hover:bg-blue-700 transition">
                                        {{ $review->owner_reply ? 'Update Reply' : 'Send Reply' }}
                                    </button>
                                </div>

                            </form>
                        </div>

                    </div>

                @empty

                    <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
                        <div class="text-5xl mb-4">💬</div>

                        <h2 class="text-xl font-bold text-gray-900">
                            No Reviews Yet
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Guest reviews for your apartments will appear here.
                        </p>
                    </div>

                @endforelse

            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $reviews->links() }}
            </div>

        </div>
    </div>

</x-app-layout>
