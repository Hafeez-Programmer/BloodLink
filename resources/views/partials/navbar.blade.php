<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-sm shadow-brand-600/30">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2.25c-1.5 2.4-6.75 8.55-6.75 12.75a6.75 6.75 0 1013.5 0C18.75 10.8 13.5 4.65 12 2.25z" />
                </svg>
            </span>
            <span class="text-lg font-extrabold tracking-tight text-slate-900">Blood<span class="text-brand-600">Link</span></span>
        </a>

        <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
            <a href="{{ route('blood-banks.index') }}" class="hover:text-brand-600 transition">Verified Blood Banks</a>
            @auth
                <a href="{{ route('requests.index') }}" class="hover:text-brand-600 transition">Emergency Requests</a>
                <a href="{{ route('donors.index') }}" class="hover:text-brand-600 transition">Find Donors</a>
            @endauth
        </nav>

        <div class="flex items-center gap-2.5">
            @auth
                <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-brand-600/25 hover:bg-brand-700 transition">
                    Open Dashboard
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 transition">
                        Sign Out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-brand-600/25 hover:bg-brand-700 transition">
                    Become a Donor
                </a>
            @endauth
        </div>
    </div>
</header>
