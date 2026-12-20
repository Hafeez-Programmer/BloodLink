@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Reset your password</h1>
            <p class="mt-1 text-sm text-slate-500">Enter your account email and we will send you a password reset link.</p>
        </div>

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Email address</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="you@example.com"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm shadow-brand-600/30 hover:bg-brand-700 transition">
                Send Password Reset Link
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            Remembered your password?
            <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700">Back to sign in</a>
        </p>
    </div>
@endsection
