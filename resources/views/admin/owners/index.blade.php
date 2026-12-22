
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-10">
                <span class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                    BlueNest Administration
                </span>

                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                    Manage Owners
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Review owner applications and manage account approvals.
                </p>
            </div>


            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif


            {{-- Statistics --}}
            <div class="mb-10 grid grid-cols-1 gap-5 sm:grid-cols-3">

                {{-- Total Owners --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Total Owners</p>

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.4M15 20v-2a4 4 0 00-6 0v2m6-11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="mt-5 text-3xl font-bold text-slate-900">
                        {{ $totalOwners }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">Registered property owners</p>
                </div>


                {{-- Pending Owners --}}
                <div class="rounded-2xl border border-yellow-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Pending Approval</p>

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-yellow-50 text-yellow-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="mt-5 text-3xl font-bold text-yellow-600">
                        {{ $pendingOwners }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">Waiting for admin review</p>
                </div>


                {{-- Approved Owners --}}
                <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Approved Owners</p>

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>

                    <p class="mt-5 text-3xl font-bold text-green-600">
                        {{ $approvedOwners }}
                    </p>

                    <p class="mt-2 text-xs text-slate-400">Verified property owners</p>
                </div>

            </div>


            {{-- Filters --}}
            <div class="mb-6 flex flex-wrap items-center gap-3">

                <a href="{{ route('admin.owners.index') }}"
                   class="rounded-xl px-5 py-2.5 text-sm font-semibold transition
                   {{ !$status ? 'bg-blue-600 text-white shadow-sm hover:bg-blue-700' : 'border border-slate-200 bg-white text-slate-600 hover:border-blue-200 hover:text-blue-600' }}">
                    All Owners
                </a>

                <a href="{{ route('admin.owners.index', ['status' => 'pending']) }}"
                   class="rounded-xl px-5 py-2.5 text-sm font-semibold transition
                   {{ $status === 'pending' ? 'bg-yellow-500 text-white shadow-sm hover:bg-yellow-600' : 'border border-slate-200 bg-white text-slate-600 hover:border-yellow-200 hover:text-yellow-600' }}">
                    Pending
                </a>

                <a href="{{ route('admin.owners.index', ['status' => 'approved']) }}"
                   class="rounded-xl px-5 py-2.5 text-sm font-semibold transition
                   {{ $status === 'approved' ? 'bg-green-600 text-white shadow-sm hover:bg-green-700' : 'border border-slate-200 bg-white text-slate-600 hover:border-green-200 hover:text-green-600' }}">
                    Approved
                </a>

            </div>


            {{-- Owners List --}}
            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-bold text-slate-900">
                        Owners List
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Review owner details and manage their account status.
                    </p>
                </div>


                @forelse($owners as $owner)

                    <div class="border-b border-slate-100 p-6 last:border-0 transition hover:bg-slate-50/70">

                        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                            {{-- Owner Information --}}
                            <div class="flex items-center gap-4">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-50 text-lg font-bold text-blue-600 ring-4 ring-blue-50/70">
                                    {{ strtoupper(substr($owner->name, 0, 1)) }}
                                </div>

                                <div class="min-w-0">
                                    <h3 class="font-bold text-slate-900">
                                        {{ $owner->name }}
                                    </h3>

                                    <p class="mt-1 break-all text-sm text-slate-500">
                                        {{ $owner->email }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Registered: {{ $owner->created_at->format('d M Y') }}
                                    </p>
                                </div>

                            </div>


                            {{-- Status and Document --}}
                            <div class="flex flex-wrap items-center gap-3">

                                @if($owner->is_approved)
                                    <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                        Approved
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 rounded-full bg-yellow-50 px-3 py-1.5 text-xs font-semibold text-yellow-700">
                                        <span class="h-2 w-2 rounded-full bg-yellow-500"></span>
                                        Pending
                                    </span>
                                @endif


                                @if($owner->proof_document)

                                    <a href="{{ asset('storage/' . $owner->proof_document) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12C4.2 7.5 7.5 5 12 5s7.8 2.5 9.5 7c-1.7 4.5-5 7-9.5 7s-7.8-2.5-9.5-7z"/>
                                        </svg>

                                        View Document
                                    </a>

                                @else

                                    <span class="text-xs font-medium text-red-500">
                                        No document uploaded
                                    </span>

                                @endif

                            </div>


                            {{-- Actions --}}
                            <div class="flex flex-wrap gap-2">

                                @if(!$owner->is_approved)

                                    <form method="POST"
                                          action="{{ route('admin.owners.approve', $owner) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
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
                                                class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                            Revoke Approval
                                        </button>
                                    </form>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    {{-- Empty State --}}
                    <div class="px-6 py-16 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.4M15 20v-2a4 4 0 00-6 0v2m6-11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-slate-800">
                            No owners found
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            There are no owners matching this filter.
                        </p>

                    </div>

                @endforelse


                {{-- Pagination --}}
                <div class="border-t border-slate-100 p-6">
                    {{ $owners->links() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
