@extends('layouts.guest')

@section('title', 'BloodLink — Emergency Blood Donation Network')

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-slate-950 text-white">
        <div class="pointer-events-none absolute -right-32 -top-32 h-[28rem] w-[28rem] rounded-full bg-brand-600/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-32 h-[24rem] w-[24rem] rounded-full bg-rose-500/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full bg-brand-500/15 px-3.5 py-1.5 text-xs font-semibold text-brand-300 ring-1 ring-brand-500/30">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-500"></span>
                        </span>
                        Real-Time Emergency Blood Matching
                    </span>

                    <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Find matching blood donors <span class="text-brand-500">in minutes</span>, not hours.
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        BloodLink replaces chaotic social media chains with a verified network of eligible donors, instant distance-based alerts, and live blood bank stock levels — while keeping donor phone numbers private until accepted.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('requests.create') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-brand-600/30 hover:bg-brand-700 transition">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                            Create Emergency Request
                        </a>
                        <a href="{{ route('donors.index') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-6 py-3.5 text-sm font-semibold text-white ring-1 ring-white/20 hover:bg-white/15 transition">
                            Find Matching Donors
                        </a>
                    </div>

                    <!-- Live Stats Strip -->
                    <div class="mt-10 grid grid-cols-3 gap-6 border-t border-slate-800 pt-8 sm:max-w-lg">
                        <div>
                            <p class="text-2xl font-extrabold text-white sm:text-3xl">{{ $stats['donors'] }}</p>
                            <p class="mt-0.5 text-xs text-slate-400">Registered Donors</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-white sm:text-3xl">{{ $stats['blood_banks'] }}</p>
                            <p class="mt-0.5 text-xs text-slate-400">Verified Banks</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-brand-400 sm:text-3xl">{{ $stats['open_requests'] }}</p>
                            <p class="mt-0.5 text-xs text-slate-400">Open Emergencies</p>
                        </div>
                    </div>
                </div>

                <!-- Right Live Emergency Preview Card -->
                <div class="lg:col-span-5">
                    <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-2xl backdrop-blur-sm">
                        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-brand-400">Live Board</p>
                                <h2 class="mt-0.5 text-base font-bold text-white">Urgent Requests Nearby</h2>
                            </div>
                            <a href="{{ route('requests.index') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition">View all &rarr;</a>
                        </div>

                        <div class="mt-4 space-y-3">
                            @forelse ($urgentRequests as $req)
                                <a href="{{ route('requests.show', $req) }}"
                                    class="flex items-center justify-between gap-3 rounded-2xl border border-slate-800 bg-slate-950/70 p-3.5 hover:border-brand-500/50 transition">
                                    <div class="flex items-center gap-3">
                                        <x-blood-badge :group="$req->blood_group" />
                                        <div>
                                            <p class="text-sm font-semibold text-white">{{ $req->hospital }}</p>
                                            <p class="text-xs text-slate-400">{{ $req->city }} · {{ $req->units_needed }} {{ Str::plural('unit', $req->units_needed) }}</p>
                                        </div>
                                    </div>
                                    <x-status-badge :status="$req->urgency" />
                                </a>
                            @empty
                                <p class="py-6 text-center text-xs text-slate-400">No urgent requests right now.</p>
                            @endforelse
                        </div>

                        <div class="mt-5 rounded-xl bg-slate-800/70 px-4 py-3 text-xs text-slate-300">
                            <span class="font-semibold text-emerald-400">Privacy guaranteed:</span> Donor phone numbers stay hidden until the donor accepts a request.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Role Portals Section -->
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Role-Based Platform</span>
            <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Built for every stakeholder in the chain</h2>
            <p class="mx-auto mt-2 max-w-2xl text-sm text-slate-600">Explore any portal directly to see the complete BloodLink experience powered by live PostgreSQL data.</p>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('donor.dashboard') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 group-hover:bg-brand-600 group-hover:text-white transition">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                </div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Donor Portal</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600">90-day eligibility tracker, one-click availability toggle, nearby alerts, and donation badges.</p>
                <span class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-brand-600">Open Donor Portal &rarr;</span>
            </a>

            <a href="{{ route('requests.create') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-sky-300 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600 group-hover:bg-sky-600 group-hover:text-white transition">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                </div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Recipient &amp; Search</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600">Post emergency blood requests in seconds, search eligible donors by distance, and send alerts.</p>
                <span class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-sky-600">Create Request &rarr;</span>
            </a>

            <a href="{{ route('blood-bank.inventory') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3" /></svg>
                </div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Blood Bank Portal</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600">Manage real-time stock by blood group, highlight critical lows, and publish urgent shortages.</p>
                <span class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-emerald-600">Manage Inventory &rarr;</span>
            </a>

            <a href="{{ route('admin.overview') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                </div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Admin Console</h3>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-600">Verify blood banks, moderate flagged requests, and monitor platform-wide activity.</p>
                <span class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-amber-600">Open Admin Console &rarr;</span>
            </a>
        </div>
    </section>
@endsection
