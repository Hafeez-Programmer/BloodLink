@extends('layouts.app', ['portalRole' => 'donor'])

@section('title', 'Donation History & Badges')
@section('page_title', 'My Donations & Badges')
@section('page_subtitle', 'Your lifesaving history, earned milestones, and next eligible date.')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Total Donations" :value="$donations->count()" subtext="Recorded donations" accent="sky" />
        <x-stat-card label="Badges Earned" :value="$earnedBadges->count()" subtext="Keep donating to unlock more" accent="amber" />
        <x-stat-card label="Next Eligible Date"
            :value="($donor && $donor->isEligible()) ? 'Eligible Now' : ($donor?->last_donation_date?->addDays(90)->format('d M Y') ?? 'Eligible Now')"
            subtext="90-day medical cooldown"
            accent="emerald" />
    </div>

    <!-- Badges Showcase -->
    <div class="mt-6">
        <x-card title="Donor Badges" subtitle="Recognition for consistent, lifesaving contributions">
            @php
                $allBadges = [
                    'first_drop' => ['label' => 'First Drop', 'desc' => 'Completed 1st donation', 'color' => 'from-amber-400 to-amber-600'],
                    'life_saver' => ['label' => 'Life Saver', 'desc' => 'Responded to emergency', 'color' => 'from-sky-500 to-blue-700'],
                    '5x_hero' => ['label' => '5x Hero', 'desc' => '5 verified donations', 'color' => 'from-emerald-500 to-teal-700'],
                    'streak_3' => ['label' => '3x Streak', 'desc' => '3 consecutive cycles', 'color' => 'from-brand-500 to-rose-700'],
                    'rapid_responder' => ['label' => 'Rapid Responder', 'desc' => 'Accepted within 15 min', 'color' => 'from-violet-500 to-purple-700'],
                ];
                $earnedKeys = $earnedBadges->pluck('badge_type')->all();
            @endphp

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($allBadges as $key => $meta)
                    @php $unlocked = in_array($key, $earnedKeys, true); @endphp
                    <div class="flex flex-col items-center rounded-2xl border p-4 text-center {{ $unlocked ? 'border-slate-200 bg-white shadow-2xs' : 'border-dashed border-slate-200 bg-slate-50/70 opacity-60' }}">
                        <div class="flex h-14 w-14 items-center justify-center rounded-full {{ $unlocked ? 'bg-gradient-to-br ' . $meta['color'] . ' text-white shadow-md' : 'bg-slate-200 text-slate-400' }}">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172" />
                            </svg>
                        </div>
                        <p class="mt-3 text-xs font-bold text-slate-900">{{ $meta['label'] }}</p>
                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $meta['desc'] }}</p>
                        <span class="mt-2 text-[10px] font-semibold uppercase tracking-wider {{ $unlocked ? 'text-emerald-600' : 'text-slate-400' }}">
                            {{ $unlocked ? 'Unlocked' : 'Locked' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>

    <!-- History Table -->
    <div class="mt-6">
        <x-card title="Donation History" :padding="false">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Date</th>
                            <th class="px-6 py-3.5">Location</th>
                            <th class="px-6 py-3.5">Type</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($donations as $donation)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">{{ $donation->donation_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-slate-700">{{ $donation->location }}</td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($donation->request_id)
                                        <x-status-badge status="urgent" label="Emergency" />
                                    @else
                                        <x-status-badge status="open" label="Walk-in" />
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <x-empty-state title="No donations recorded yet" description="Once you complete a donation, it will appear in your history." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
@endsection
