@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white p-8 shadow-sm">
        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Join BloodLink</h1>
            <p class="mt-1 text-sm text-slate-500">Register as a donor, recipient, or blood bank.</p>
        </div>

        <form action="{{ route('donor.dashboard') }}" method="GET" class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="full_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Full Name</label>
                    <input id="full_name" name="full_name" type="text" required placeholder="Ali Raza"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Phone</label>
                    <input id="phone" name="phone" type="tel" required placeholder="+92-300-1234567"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                </div>
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Email Address</label>
                <input id="email" name="email" type="email" required placeholder="ali@example.com"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Account Role</label>
                    <select id="role" name="role"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        <option value="donor">Blood Donor</option>
                        <option value="recipient">Recipient / Patient Family</option>
                        <option value="blood_bank">Blood Bank</option>
                    </select>
                </div>
                <div>
                    <label for="city" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">City</label>
                    <select id="city" name="city"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        <option>Karachi</option>
                        <option>Lahore</option>
                        <option>Islamabad</option>
                        <option>Rawalpindi</option>
                        <option>Faisalabad</option>
                        <option>Multan</option>
                    </select>
                </div>
            </div>

            <div data-blood-picker>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Blood Group (for Donors)</label>
                <input type="hidden" name="blood_group" value="O+">
                <div class="mt-1.5 grid grid-cols-4 gap-2">
                    @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
                        <button type="button" data-blood-option="{{ $group }}"
                            class="rounded-xl border py-2 text-xs font-bold transition {{ $group === 'O+' ? 'bg-brand-600 text-white border-brand-600 shadow-sm ring-2 ring-brand-200' : 'bg-white text-slate-700 border-slate-200 hover:border-brand-300 hover:bg-brand-50' }}">
                            {{ $group }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Password</label>
                    <input id="password" name="password" type="password" required placeholder="Min. 8 characters"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Confirm</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Repeat password"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                </div>
            </div>

            <button type="submit"
                class="mt-2 w-full rounded-xl bg-brand-600 px-4 py-3 text-sm font-bold text-white shadow-sm shadow-brand-600/30 hover:bg-brand-700 transition">
                Create Account
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700">Sign in</a>
        </p>
    </div>
@endsection
