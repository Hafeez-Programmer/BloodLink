@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Welcome back</h1>
            <p class="mt-1 text-sm text-slate-500">Sign in to your BloodLink account to continue.</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Email address</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}"
                    placeholder="you@example.com"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">Forgot password?</a>
                </div>
                <x-password-input id="password" name="password" autocomplete="current-password" />
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    Keep me signed in
                </label>
            </div>

            <button type="submit"
                class="mt-2 w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm shadow-brand-600/30 hover:bg-brand-700 transition">
                Sign In
            </button>
        </form>

        <!-- Demo Credentials Helper -->
        <div class="mt-6 border-t border-slate-100 pt-5">
            <p class="text-center text-xs font-semibold uppercase tracking-wider text-slate-400">Fill Demo Account</p>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <button type="button" onclick="document.getElementById('email').value='donor@bloodlink.test';document.getElementById('password').value='donor@123';"
                    class="rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700 transition">Donor</button>
                <button type="button" onclick="document.getElementById('email').value='recipient@bloodlink.test';document.getElementById('password').value='recipient@123';"
                    class="rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:border-sky-300 hover:bg-sky-50 hover:text-sky-700 transition">Recipient</button>
                <button type="button" onclick="document.getElementById('email').value='bank@bloodlink.test';document.getElementById('password').value='bank@123';"
                    class="rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 transition">Blood Bank</button>
                <button type="button" onclick="document.getElementById('email').value='admin@bloodlink.test';document.getElementById('password').value='admin@123';"
                    class="rounded-lg border border-slate-200 px-3 py-2 text-center text-xs font-semibold text-slate-700 hover:border-amber-300 hover:bg-amber-50 hover:text-amber-700 transition">Admin</button>
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            New to BloodLink?
            <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:text-brand-700">Create an account</a>
        </p>
    </div>
@endsection
