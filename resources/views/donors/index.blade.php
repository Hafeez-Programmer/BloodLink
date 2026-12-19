@extends('layouts.app', ['portalRole' => 'recipient'])

@section('title', 'Find Donors')
@section('page_title', 'Find Matching Donors')
@section('page_subtitle', 'Search eligible blood donors by blood group, city, and availability.')

@section('content')
    <!-- Search Filters -->
    <form method="GET" action="{{ route('donors.index') }}" class="mb-6 grid gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:grid-cols-4">
        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Blood Group</label>
            <select name="blood_group" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-brand-500 focus:bg-white focus:outline-none">
                <option value="">All Groups</option>
                @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $g)
                    <option value="{{ $g }}" @selected(request('blood_group') === $g)>{{ $g }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">City</label>
            <select name="city" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-brand-500 focus:bg-white focus:outline-none">
                <option value="">All Cities</option>
                @foreach (['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan'] as $c)
                    <option value="{{ $c }}" @selected(request('city') === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Availability</label>
            <select name="availability" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-brand-500 focus:bg-white focus:outline-none">
                <option value="">Any</option>
                <option value="available" @selected(request('availability') === 'available')>Available Only</option>
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-brand-600 px-4 py-2 text-sm font-bold text-white hover:bg-brand-700 transition">Search</button>
            <a href="{{ route('donors.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    <x-card title="Donor Directory ({{ $donors->count() }})" subtitle="Contact numbers remain hidden until a donor accepts your request" :padding="false">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Donor</th>
                        <th class="px-6 py-3.5">Blood Group</th>
                        <th class="px-6 py-3.5">City</th>
                        <th class="px-6 py-3.5">Eligibility</th>
                        <th class="px-6 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($donors as $donor)
                        @php $eligible = $donor->isEligible() && $donor->is_available; @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $donor->user?->full_name }}</p>
                                <p class="text-xs text-slate-400">
                                    {{ $donor->last_donation_date ? 'Last donated ' . $donor->last_donation_date->format('d M Y') : 'Ready for first donation' }}
                                </p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <x-blood-badge :group="$donor->blood_group" />
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $donor->user?->city ?? '—' }}</td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if ($eligible)
                                    <x-status-badge status="available" label="Available" />
                                @elseif (! $donor->isEligible())
                                    <x-status-badge status="cooldown" label="In 90-day cooldown" />
                                @else
                                    <x-status-badge status="closed" label="Paused" />
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                @if ($eligible)
                                    <a href="{{ route('requests.create') }}"
                                        class="inline-flex items-center gap-1 rounded-lg bg-brand-50 px-3 py-1.5 text-xs font-bold text-brand-700 hover:bg-brand-600 hover:text-white transition">
                                        Send Alert
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <x-empty-state title="No donors matched" description="Try widening your search city or blood group filter." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
