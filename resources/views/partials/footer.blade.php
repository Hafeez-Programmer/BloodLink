@props(['compact' => false])

@if ($compact)
    <footer class="mt-auto border-t border-slate-200/80 bg-white/70 px-6 py-4">
        <div class="flex flex-col items-center justify-between gap-2 text-xs text-slate-500 sm:flex-row">
            <p>&copy; {{ date('Y') }} <span class="font-semibold text-slate-700">BloodLink</span>. Blood Donation &amp; Emergency Request Platform.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('blood-banks.index') }}" class="hover:text-brand-600 transition">Blood Banks</a>
                <a href="{{ route('requests.index') }}" class="hover:text-brand-600 transition">Emergency Board</a>
                <span class="text-slate-300">|</span>
                <span class="inline-flex items-center gap-1 text-emerald-600 font-medium">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> All systems operational
                </span>
            </div>
        </div>
    </footer>
@else
    <footer class="border-t border-slate-200 bg-slate-950 text-slate-400">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-4">
                <div class="md:col-span-2">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white shadow-md shadow-brand-600/30">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.25c-1.5 2.4-6.75 8.55-6.75 12.75a6.75 6.75 0 1013.5 0C18.75 10.8 13.5 4.65 12 2.25z" />
                            </svg>
                        </span>
                        <span class="text-lg font-extrabold tracking-tight text-white">Blood<span class="text-brand-500">Link</span></span>
                    </a>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-slate-400">
                        Connecting verified blood donors, patients' families, and blood banks in real time — making emergency blood discovery fast, private, and reliable.
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-200">Portals</h4>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('donor.dashboard') }}" class="hover:text-white transition">Donor Dashboard</a></li>
                        <li><a href="{{ route('requests.create') }}" class="hover:text-white transition">Create Emergency Request</a></li>
                        <li><a href="{{ route('donors.index') }}" class="hover:text-white transition">Find Donors</a></li>
                        <li><a href="{{ route('blood-banks.index') }}" class="hover:text-white transition">Verified Blood Banks</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-200">Management</h4>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('blood-bank.inventory') }}" class="hover:text-white transition">Blood Bank Inventory</a></li>
                        <li><a href="{{ route('blood-bank.shortage') }}" class="hover:text-white transition">Post a Shortage</a></li>
                        <li><a href="{{ route('admin.overview') }}" class="hover:text-white transition">Admin Console</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Sign In</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-slate-800 pt-6 text-xs text-slate-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} BloodLink Platform. Built with Laravel &amp; Tailwind CSS.</p>
                <p>Donor contact numbers remain private until a request is accepted.</p>
            </div>
        </div>
    </footer>
@endif
