@extends('layouts.app')

@section('title', 'Profile & Privacy')
@section('page_title', 'Profile & Privacy Settings')
@section('page_subtitle', 'Manage your account details, blood group, and contact visibility.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-card title="Personal &amp; Account Information">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Full Name</label>
                            <input name="full_name" type="text" required value="{{ old('full_name', $user->full_name) }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Phone</label>
                            <input name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">City</label>
                            <input name="city" type="text" value="{{ old('city', $user->city) }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                        </div>

                        @if ($donor)
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Blood Group</label>
                                <select name="blood_group" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                                    @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $g)
                                        <option value="{{ $g }}" @selected(old('blood_group', $donor->blood_group) === $g)>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>

                    @if ($donor)
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Contact Visibility</label>
                            <select name="contact_visibility" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                                <option value="accepted_only" @selected(old('contact_visibility', $donor->contact_visibility) === 'accepted_only')>Only after I accept a request (Recommended)</option>
                                <option value="public" @selected(old('contact_visibility', $donor->contact_visibility) === 'public')>Visible to verified hospitals &amp; recipients</option>
                                <option value="hidden" @selected(old('contact_visibility', $donor->contact_visibility) === 'hidden')>Hidden (Email alerts only)</option>
                            </select>
                        </div>
                    @endif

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
                    BloodLink enforces server-side RBAC and privacy policies so your phone number is never exposed in public donor search results.
                </p>
            </x-card>
        </div>
    </div>
@endsection
