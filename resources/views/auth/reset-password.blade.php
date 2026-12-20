@extends('layouts.auth')

@section('title', 'Set New Password')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Set new password</h1>
            <p class="mt-1 text-sm text-slate-500">Choose a strong password for your BloodLink account.</p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Email address</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $email) }}"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">New Password</label>
                <x-password-input id="password" name="password" placeholder="Min. 8 characters" autocomplete="new-password" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Confirm Password</label>
                <x-password-input id="password_confirmation" name="password_confirmation" placeholder="Repeat password" autocomplete="new-password" />
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm shadow-brand-600/30 hover:bg-brand-700 transition">
                Reset Password
            </button>
        </form>
    </div>
@endsection
