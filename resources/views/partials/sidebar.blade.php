@php
    $portalRole = $portalRole ?? 'donor';

    $navItems = match ($portalRole) {
        'blood_bank' => [
            ['label' => 'Inventory', 'route' => 'blood-bank.inventory', 'icon' => 'beaker'],
            ['label' => 'Post Shortage', 'route' => 'blood-bank.shortage', 'icon' => 'megaphone'],
            ['label' => 'Emergency Requests', 'route' => 'requests.index', 'icon' => 'bolt'],
            ['label' => 'Public Stock Board', 'route' => 'blood-banks.index', 'icon' => 'building'],
            ['label' => 'Profile', 'route' => 'profile.edit', 'icon' => 'user'],
        ],
        'admin' => [
            ['label' => 'Overview', 'route' => 'admin.overview', 'icon' => 'chart'],
            ['label' => 'Verify Blood Banks', 'route' => 'admin.blood-banks', 'icon' => 'shield'],
            ['label' => 'Moderate Requests', 'route' => 'admin.requests', 'icon' => 'flag'],
            ['label' => 'Users Directory', 'route' => 'admin.users', 'icon' => 'users'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'donor.dashboard', 'icon' => 'home'],
            ['label' => 'Emergency Requests', 'route' => 'requests.index', 'icon' => 'bolt'],
            ['label' => 'Create Request', 'route' => 'requests.create', 'icon' => 'plus'],
            ['label' => 'Find Donors', 'route' => 'donors.index', 'icon' => 'search'],
            ['label' => 'Blood Banks', 'route' => 'blood-banks.index', 'icon' => 'building'],
            ['label' => 'History & Badges', 'route' => 'donor.history', 'icon' => 'award'],
            ['label' => 'Profile & Privacy', 'route' => 'profile.edit', 'icon' => 'user'],
        ],
    };

    $roleMeta = match ($portalRole) {
        'blood_bank' => ['title' => 'Blood Bank Portal', 'name' => 'City Blood Bank', 'email' => 'bank@bloodlink.test', 'initials' => 'CB'],
        'admin' => ['title' => 'Admin Console', 'name' => 'Admin User', 'email' => 'admin@bloodlink.test', 'initials' => 'AU'],
        'recipient' => ['title' => 'Recipient Portal', 'name' => 'Sara Khan', 'email' => 'recipient@bloodlink.test', 'initials' => 'SK'],
        default => ['title' => 'Donor Portal', 'name' => 'Ali Raza', 'email' => 'donor@bloodlink.test', 'initials' => 'AR'],
    };
@endphp

<!-- Mobile Backdrop -->
<div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-xs lg:hidden"></div>

<!-- Sidebar -->
<aside id="app-sidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-slate-950 text-slate-300 transition-transform duration-200 ease-out lg:static lg:translate-x-0">
    <!-- Brand -->
    <div class="flex h-16 items-center justify-between border-b border-slate-800/80 px-5">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-md shadow-brand-600/30">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2.25c-1.5 2.4-6.75 8.55-6.75 12.75a6.75 6.75 0 1013.5 0C18.75 10.8 13.5 4.65 12 2.25z" />
                </svg>
            </span>
            <div>
                <span class="block text-base font-extrabold leading-none tracking-tight text-white">Blood<span class="text-brand-500">Link</span></span>
                <span class="mt-0.5 block text-[11px] font-medium text-slate-400">{{ $roleMeta['title'] }}</span>
            </div>
        </a>
        <button id="sidebar-close-btn" type="button" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden" aria-label="Close menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
        <p class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Navigation</p>
        @foreach ($navItems as $item)
            @php $isActive = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-brand-600 text-white shadow-sm shadow-brand-600/30' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                <span class="{{ $isActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}">
                    @switch($item['icon'])
                        @case('home')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" /></svg>
                            @break
                        @case('bolt')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                            @break
                        @case('plus')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            @break
                        @case('search')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                            @break
                        @case('building')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" /></svg>
                            @break
                        @case('award')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0" /></svg>
                            @break
                        @case('beaker')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" /></svg>
                            @break
                        @case('megaphone')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 01-1.44-4.282m3.102.069a18.03 18.03 0 01-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 018.835 2.535M10.34 6.66a23.847 23.847 0 008.835-2.535m0 0A23.74 23.74 0 0018.795 3m.38 1.125a23.91 23.91 0 011.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 001.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 010 3.46" /></svg>
                            @break
                        @case('chart')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                            @break
                        @case('shield')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                            @break
                        @case('flag')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5" /></svg>
                            @break
                        @case('users')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                            @break
                        @default
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                    @endswitch
                </span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        <!-- Quick Portal Switcher inside sidebar -->
        <div class="pt-5">
            <p class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Switch Portal</p>
            <div class="space-y-1">
                <a href="{{ route('donor.dashboard') }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-xs font-medium {{ in_array($portalRole, ['donor', 'recipient']) ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                    <span>Donor &amp; Recipient</span>
                    @if (in_array($portalRole, ['donor', 'recipient']))
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                    @endif
                </a>
                <a href="{{ route('blood-bank.inventory') }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-xs font-medium {{ $portalRole === 'blood_bank' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                    <span>Blood Bank</span>
                    @if ($portalRole === 'blood_bank')
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                    @endif
                </a>
                <a href="{{ route('admin.overview') }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-xs font-medium {{ $portalRole === 'admin' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-900 hover:text-slate-200' }}">
                    <span>Admin Console</span>
                    @if ($portalRole === 'admin')
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    <!-- User Profile Footer -->
    <div class="border-t border-slate-800/80 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-slate-900/90 p-2.5">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-600/20 text-xs font-bold text-brand-400 ring-1 ring-brand-500/30">
                {{ $roleMeta['initials'] }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-semibold text-white">{{ $roleMeta['name'] }}</p>
                <p class="truncate text-[11px] text-slate-400">{{ $roleMeta['email'] }}</p>
            </div>
            <a href="{{ route('login') }}" title="Sign out" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                </svg>
            </a>
        </div>
    </div>
</aside>
