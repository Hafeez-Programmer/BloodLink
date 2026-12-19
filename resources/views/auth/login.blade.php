@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Welcome back</h1>
            <p class="mt-1 text-sm text-slate-500">Sign in to your BloodLink account to continue.</p>
        </div>

        <form action="{{ route('donor.dashboard') }}" method="GET" class="space-y-4">
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Email address</label>
                <input id="email" name="email" type="email" required value="{{ old('email', 'donor@bloodlink.test') }}"
                    placeholder="you@example.com"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Password</label>
                    <a href="#" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Forgot password?</a>
                </div>
                <input id="password" name="password" type="password" required value="password"
                    placeholder="••••••••"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    Keep me signed in
                </label>
            </div>

            <button type="submit"
                class="mt-2 w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm shadow-brand-600/30 hover:bg-brand-700 transition">
                Sign In
            </button>
        </form>

        <!-- Quick Role Portal Jump (Demo) -->
        <div class="mt-6 border-t border-slate-100 pt-5">
            <p class="text-center text-xs font-semibold uppercase tracking-wider text-slate-400">Quick Portal Preview</p>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <a href="{{ route('donor.dashboard') }}" class="rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700 transition">Donor</a>
                <a href="{{ route('requests.create') }}" class="rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:border-sky-300 hover:bg-sky-50 hover:text-sky-700 transition">Recipient</a>
                <a href="{{ route('blood-bank.inventory') }}" class="rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">Blood Bank</a>
                <a href="{{ route('admin.overview') }}" class="rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:border-amber-300 hover:bg-amber-50 hover:text-amber-700 transition">Admin</a>
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            New to BloodLink?
            <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:text-brand-700">Create an account</a>
        </p>
    </div>
@endsection
