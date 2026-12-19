@extends('layouts.app', ['portalRole' => 'donor'])

@section('title', 'Blood Bank Stock Levels')
@section('page_title', 'Verified Blood Bank Stock Levels')
@section('page_subtitle', 'Live stock availability across verified blood banks.')

@section('content')
    <x-card title="Verified Blood Banks" subtitle="Only admin-verified blood banks are listed publicly" :padding="false">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Blood Bank</th>
                        <th class="px-4 py-3.5">City</th>
                        @foreach (['A+', 'B+', 'O+', 'O-', 'AB+', 'A-'] as $g)
                            <th class="px-3 py-3.5 text-center">{{ $g }}</th>
                        @endforeach
                        <th class="px-6 py-3.5 text-right">Overall</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($bloodBanks as $bank)
                        @php
                            $stock = $bank->inventory->keyBy('blood_group');
                            $totalUnits = $bank->inventory->sum('units_available');
                            $overall = $totalUnits >= 60 ? 'good' : ($totalUnits >= 25 ? 'low' : 'critical');
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $bank->name }}</p>
                                <p class="text-xs text-slate-400">{{ $bank->contact }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $bank->city }}</td>
                            @foreach (['A+', 'B+', 'O+', 'O-', 'AB+', 'A-'] as $g)
                                @php $units = $stock[$g]->units_available ?? 0; @endphp
                                <td class="whitespace-nowrap px-3 py-4 text-center">
                                    <span class="inline-flex min-w-[2rem] justify-center rounded-lg px-2 py-0.5 text-xs font-bold {{ $units <= 2 ? 'bg-rose-50 text-rose-700' : ($units <= 7 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">
                                        {{ $units }}
                                    </span>
                                </td>
                            @endforeach
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <x-status-badge :status="$overall" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <x-empty-state title="No verified blood banks yet" description="Verified blood banks will appear here once approved by an admin." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
