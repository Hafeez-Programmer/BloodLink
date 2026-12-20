<header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-md sm:px-6 lg:px-8">
    <div class="flex items-center gap-3">
        <button id="sidebar-open-btn" type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 lg:hidden" aria-label="Open sidebar">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        <div>
            <h1 class="text-base font-bold text-slate-900 sm:text-lg">@yield('page_title', 'Dashboard')</h1>
            @hasSection('page_subtitle')
                <p class="hidden text-xs text-slate-500 sm:block">@yield('page_subtitle')</p>
            @endif
        </div>
    </div>

    <div class="flex items-center gap-2.5 sm:gap-3">
        @auth
            @if (auth()->user()->hasRole(['recipient', 'blood_bank', 'admin']))
                <a href="{{ route('requests.create') }}"
                    class="hidden items-center gap-1.5 rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white shadow-xs shadow-brand-600/25 hover:bg-brand-700 transition sm:inline-flex">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Emergency Request
                </a>
            @endif

            <!-- Notifications Dropdown -->
            @php
                $recentAlerts = auth()->user()->alertNotifications()->with('bloodRequest')->latest()->take(4)->get();
            @endphp
            <div class="relative">
                <button type="button" data-dropdown-toggle="notif-menu"
                    class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition" aria-label="Notifications">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    @if ($recentAlerts->isNotEmpty())
                        <span class="absolute right-1.5 top-1.5 flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-600"></span>
                        </span>
                    @endif
                </button>

                <div id="notif-menu" data-dropdown-menu
                    class="absolute right-0 mt-2 hidden w-80 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Recent Alerts</span>
                        <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[11px] font-semibold text-brand-700">{{ $recentAlerts->count() }}</span>
                    </div>
                    <div class="divide-y divide-slate-100 text-xs">
                        @forelse ($recentAlerts as $alert)
                            <a href="{{ $alert->bloodRequest ? route('requests.show', $alert->bloodRequest) : route('donor.dashboard') }}"
                                class="block px-4 py-3 hover:bg-slate-50 transition">
                                <p class="font-semibold text-slate-800">
                                    {{ $alert->bloodRequest ? "Urgent {$alert->bloodRequest->blood_group} needed at {$alert->bloodRequest->hospital}" : 'Eligibility reminder' }}
                                </p>
                                <p class="mt-0.5 text-slate-500">{{ ucfirst($alert->channel) }} · {{ $alert->sent_at?->diffForHumans() ?? $alert->created_at->diffForHumans() }}</p>
                            </a>
                        @empty
                            <p class="px-4 py-6 text-center text-slate-400">No notifications yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endauth
    </div>
</header>
