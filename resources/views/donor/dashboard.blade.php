@extends('layouts.app', ['portalRole' => 'donor'])

@section('title', 'Donor Dashboard')
@section('page_title', 'Welcome back, ' . ($donor?->user?->full_name ?? 'Ali Raza'))
@section('page_subtitle', 'Track your eligibility, manage availability, and respond to nearby emergencies.')

@section('content')
    <!-- KPI Row -->
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card
            label="Next Donation"
            :value="($donor && $donor->isEligible()) ? 'Eligible now' : 'In cooldown'"
            :subtext="($donor && $donor->last_donation_date) ? 'Last donated ' . $donor->last_donation_date->format('d M Y') : '90-day rule satisfied'"
            :accent="($donor && $donor->isEligible()) ? 'emerald' : 'amber'">
            <x-slot:icon>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Total Donations"
            :value="$totalDonations"
            subtext="Verified lifesaving donations"
            accent="sky">
            <x-slot:icon>
                <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.25c-1.5 2.4-6.75 8.55-6.75 12.75a6.75 6.75 0 1013.5 0C18.75 10.8 13.5 4.65 12 2.25z" /></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card
            label="Donation Streak"
            :value="$badgesCount . ' Badges'"
            subtext="Blood Group: {{ $donor?->blood_group ?? 'O+' }}"
            accent="amber">
            <x-slot:icon>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" /></svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <!-- Availability Toggle Bar -->
    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white px-6 py-4 shadow-xs">
        <div class="flex items-center gap-4">
            <x-blood-badge :group="$donor?->blood_group ?? 'O+'" size="lg" />
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="text-sm font-bold text-slate-900">Available to donate</h2>
                    <span id="availability-status-pill"
                        class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                        Active
                    </span>
                </div>
                <p id="availability-status-text" class="mt-0.5 text-xs text-slate-500">
                    You are visible to nearby emergency requests
                </p>
            </div>
        </div>

        <form action="{{ route('donor.availability') }}" method="POST">
            @csrf
            <input type="hidden" name="is_available" value="0">
            <label class="relative inline-flex cursor-pointer items-center">
                <input id="availability-toggle" name="is_available" value="1" type="checkbox" class="peer sr-only"
                    onchange="this.form.submit()" @checked($donor?->is_available ?? true)>
                <div class="peer h-7 w-13 rounded-full bg-slate-200 after:absolute after:left-0.5 after:top-0.5 after:h-6 after:w-6 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:bg-emerald-500 peer-checked:after:translate-x-6 peer-focus:ring-2 peer-focus:ring-emerald-300"></div>
            </label>
        </form>
    </div>

    <!-- Urgent Requests Near You -->
    <div class="mt-6">
        <x-card title="Urgent requests near you" subtitle="Matching open requests ranked by urgency and location" :padding="false">
            <x-slot:actions>
                <a href="{{ route('requests.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">View all requests &rarr;</a>
            </x-slot:actions>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Group</th>
                            <th class="px-6 py-3.5">Hospital &amp; City</th>
                            <th class="px-6 py-3.5">Units</th>
                            <th class="px-6 py-3.5">Urgency</th>
                            <th class="px-6 py-3.5">Posted</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($urgentRequests as $req)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <x-blood-badge :group="$req->blood_group" />
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $req->hospital }}</p>
                                    <p class="text-xs text-slate-500">{{ $req->city }}</p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-700">
                                    {{ $req->units_needed }} {{ Str::plural('unit', $req->units_needed) }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <x-status-badge :status="$req->urgency" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-500">
                                    {{ $req->created_at->diffForHumans() }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <a href="{{ route('requests.show', $req) }}"
                                        class="inline-flex items-center gap-1 rounded-lg bg-brand-50 px-3 py-1.5 text-xs font-bold text-brand-700 hover:bg-brand-600 hover:text-white transition">
                                        Respond
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <x-empty-state title="No urgent requests right now" description="You will be alerted by email when a matching emergency request is posted nearby." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
@endsection
