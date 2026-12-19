@extends('layouts.app', ['portalRole' => 'donor'])

@section('title', 'Profile & Privacy')
@section('page_title', 'Profile & Privacy Settings')
@section('page_subtitle', 'Manage your account details, blood group, and contact visibility.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-card title="Personal & Donor Information">
                <form action="{{ route('profile.edit') }}" method="GET" class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Full Name</label>
                            <input type="text" value="{{ $donor?->user?->full_name ?? 'Ali Raza' }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Phone</label>
                            <input type="text" value="{{ $donor?->user?->phone ?? '+92-300-1234567' }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">City</label>
                            <input type="text" value="{{ $donor?->user?->city ?? 'Karachi' }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Blood Group</label>
                            <select class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                                @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $g)
                                    <option @selected(($donor?->blood_group ?? 'O+') === $g)>{{ $g }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Contact Visibility</label>
                        <select class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                            <option value="accepted_only" @selected(($donor?->contact_visibility ?? 'accepted_only') === 'accepted_only')>Only after I accept a request (Recommended)</option>
                            <option value="public" @selected(($donor?->contact_visibility ?? '') === 'public')>Visible to verified hospitals &amp; recipients</option>
                            <option value="hidden" @selected(($donor?->contact_visibility ?? '') === 'hidden')>Hidden (Email alerts only)</option>
                        </select>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="rounded-xl bg-brand-600 px-5 py-2.5 text-sm font-bold text-white shadow-xs hover:bg-brand-700 transition">
                            Save Changes
                        </button>
                    </div>
                </form>
            </x-card>
        </div>

        <div>
            <x-card title="Privacy Guarantee">
                <p class="text-xs leading-relaxed text-slate-600">
                    BloodLink enforces server-side privacy policies so your phone number is never exposed in public donor search results.
                </p>
            </x-card>
        </div>
    </div>
@endsection
