
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">
                    Manage Owners
                </h1>
                <p class="text-gray-500 mt-2">
                    Review owner applications and manage account approvals.
                </p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Total Owners</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $totalOwners }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Pending Approval</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-2">
                        {{ $pendingOwners }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Approved Owners</p>
                    <p class="text-3xl font-bold text-green-600 mt-2">
                        {{ $approvedOwners }}
                    </p>
                </div>

            </div>

            <!-- Filters -->
            <div class="flex flex-wrap gap-3 mb-6">

                <a href="{{ route('admin.owners.index') }}"
                   class="px-5 py-2 rounded-lg text-sm font-semibold
                   {{ !$status ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 border' }}">
                    All Owners
                </a>

                <a href="{{ route('admin.owners.index', ['status' => 'pending']) }}"
                   class="px-5 py-2 rounded-lg text-sm font-semibold
                   {{ $status === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-gray-600 border' }}">
                    Pending
                </a>

                <a href="{{ route('admin.owners.index', ['status' => 'approved']) }}"
                   class="px-5 py-2 rounded-lg text-sm font-semibold
                   {{ $status === 'approved' ? 'bg-green-600 text-white' : 'bg-white text-gray-600 border' }}">
                    Approved
                </a>

            </div>

            <!-- Owners Table -->
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                <div class="p-6 border-b">
                    <h2 class="text-lg font-bold text-gray-900">
                        Owners List
                    </h2>
                </div>

                @forelse($owners as $owner)

                    <div class="p-6 border-b last:border-0">

                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                            <!-- Owner Information -->
                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-lg">
                                    {{ strtoupper(substr($owner->name, 0, 1)) }}
                                </div>

                                <div>
                                    <h3 class="font-bold text-gray-900">
                                        {{ $owner->name }}
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        {{ $owner->email }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-1">
                                        Registered: {{ $owner->created_at->format('d M Y') }}
                                    </p>
                                </div>

                            </div>

                            <!-- Status and Document -->
                            <div class="flex flex-wrap items-center gap-3">

                                @if($owner->is_approved)
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        Approved
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                                        Pending
                                    </span>
                                @endif

                                @if($owner->proof_document)
                                    <a href="{{ asset('storage/' . $owner->proof_document) }}"
                                       target="_blank"
                                       class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200">
                                        View Document
                                    </a>
                                @else
                                    <span class="text-xs text-red-500">
                                        No document uploaded
                                    </span>
                                @endif

                            </div>

                            <!-- Actions -->
                            <div class="flex gap-2">

                                @if(!$owner->is_approved)

                                    <form method="POST"
                                          action="{{ route('admin.owners.approve', $owner) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700">
                                            Approve
                                        </button>
                                    </form>

                                @else

                                    <form method="POST"
                                          action="{{ route('admin.owners.reject', $owner) }}"
                                          onsubmit="return confirm('Are you sure you want to revoke this owner approval?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="px-4 py-2 rounded-lg bg-red-100 text-red-700 text-sm font-semibold hover:bg-red-200">
                                            Revoke Approval
                                        </button>
                                    </form>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="p-12 text-center">
                        <h3 class="text-lg font-semibold text-gray-700">
                            No owners found
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            There are no owners matching this filter.
                        </p>
                    </div>

                @endforelse

                <!-- Pagination -->
                <div class="p-6">
                    {{ $owners->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
