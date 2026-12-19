<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <div class="grid min-h-screen lg:grid-cols-2">
        <!-- Left Brand Showcase Panel -->
        <div class="relative hidden flex-col justify-between overflow-hidden bg-slate-950 p-12 text-white lg:flex">
            <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-brand-600/25 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-rose-500/20 blur-3xl"></div>

            <a href="{{ route('home') }}" class="relative z-10 inline-flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-lg shadow-brand-600/30">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.25c-1.5 2.4-6.75 8.55-6.75 12.75a6.75 6.75 0 1013.5 0C18.75 10.8 13.5 4.65 12 2.25z" />
                    </svg>
                </span>
                <span class="text-2xl font-extrabold tracking-tight">Blood<span class="text-brand-500">Link</span></span>
            </a>

            <div class="relative z-10 max-w-md">
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-500/15 px-3 py-1 text-xs font-semibold text-brand-300 ring-1 ring-brand-500/30">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                    Emergency Blood Network
                </span>
                <h2 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight">
                    Every drop counts when seconds matter.
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-300">
                    Connect with eligible donors nearby, track your 90-day donation eligibility, and view verified blood bank inventory in real time — with strict privacy for donor contact details.
                </p>

                <div class="mt-8 grid grid-cols-3 gap-4 border-t border-slate-800 pt-8">
                    <div>
                        <p class="text-2xl font-extrabold text-white">90-Day</p>
                        <p class="mt-0.5 text-xs text-slate-400">Safety Tracker</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold text-white">100%</p>
                        <p class="mt-0.5 text-xs text-slate-400">Contact Privacy</p>
                    </div>
                    <div>
                        <p class="text-2xl font-extrabold text-white">24/7</p>
                        <p class="mt-0.5 text-xs text-slate-400">Verified Stock</p>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs text-slate-500">&copy; {{ date('Y') }} BloodLink Platform. All rights reserved.</p>
        </div>

        <!-- Right Form Container -->
        <div class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-8 flex items-center justify-between lg:hidden">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.25c-1.5 2.4-6.75 8.55-6.75 12.75a6.75 6.75 0 1013.5 0C18.75 10.8 13.5 4.65 12 2.25z" />
                            </svg>
                        </span>
                        <span class="text-lg font-extrabold text-slate-900">Blood<span class="text-brand-600">Link</span></span>
                    </a>
                </div>

                @include('partials.alerts')
                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
