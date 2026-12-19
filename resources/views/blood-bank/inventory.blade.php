@extends('layouts.app', ['portalRole' => 'blood_bank'])

@section('title', 'Blood Bank Inventory')
@section('page_title', ($bloodBank?->name ?? 'City Blood Bank') . ' — Stock Levels')
@section('page_subtitle', 'Monitor and update blood unit availability by blood group.')

@section('content')
    <!-- Stock Summary Cards -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <x-status-badge :status="($bloodBank?->is_verified ?? true) ? 'verified' : 'pending'" />
            <span class="text-xs text-slate-500">{{ $bloodBank?->city ?? 'Karachi' }} · {{ $bloodBank?->contact ?? '+92-21-11122233' }}</span>
        </div>
        <button type="button" data-modal-open="update-stock-modal"
            class="inline-flex items-center gap-1.5 rounded-xl bg-brand-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-brand-600/25 hover:bg-brand-700 transition">
            + Update Stock
        </button>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-8">
        @foreach ($inventory as $item)
            @php
                $level = $item->units_available >= 10 ? 'good' : ($item->units_available >= 4 ? 'low' : 'critical');
                $cardBorder = match ($level) {
                    'good' => 'border-emerald-200 bg-emerald-50/40',
                    'low' => 'border-amber-200 bg-amber-50/50',
                    default => 'border-rose-200 bg-rose-50/60',
                };
                $numColor = match ($level) {
                    'good' => 'text-emerald-700',
                    'low' => 'text-amber-700',
                    default => 'text-rose-700',
                };
            @endphp
            <div class="rounded-2xl border p-4 text-center shadow-2xs {{ $cardBorder }}">
                <p class="text-xs font-bold text-slate-500">{{ $item->blood_group }}</p>
                <p class="mt-1.5 text-2xl font-extrabold {{ $numColor }}">{{ $item->units_available }}</p>
                <p class="text-[11px] font-medium text-slate-500">units</p>
            </div>
        @endforeach
    </div>

    <!-- Inventory Table -->
    <div class="mt-6">
        <x-card title="Inventory Breakdown" subtitle="Keep stock updated regularly so patients and hospitals see accurate levels" :padding="false">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Blood Group</th>
                            <th class="px-6 py-3.5">Units Available</th>
                            <th class="px-6 py-3.5">Level</th>
                            <th class="px-6 py-3.5">Last Updated</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($inventory as $item)
                            @php $level = $item->units_available >= 10 ? 'good' : ($item->units_available >= 4 ? 'low' : 'critical'); @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="whitespace-nowrap px-6 py-4"><x-blood-badge :group="$item->blood_group" /></td>
                                <td class="whitespace-nowrap px-6 py-4 font-bold text-slate-900">{{ $item->units_available }} units</td>
                                <td class="whitespace-nowrap px-6 py-4"><x-status-badge :status="$level" /></td>
                                <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-500">{{ $item->updated_at->diffForHumans() }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <button type="button" data-modal-open="update-stock-modal"
                                        class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-900 hover:text-white transition">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <!-- Update Stock Modal -->
    <x-modal id="update-stock-modal" title="Update Blood Stock">
        <form action="{{ route('blood-bank.inventory.update') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Blood Group</label>
                <select name="blood_group" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                    @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $g)
                        <option value="{{ $g }}">{{ $g }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Units Available</label>
                <input name="units_available" type="number" min="0" max="500" required value="12"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-modal-close class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
                <button type="submit" class="rounded-xl bg-brand-600 px-5 py-2 text-xs font-bold text-white hover:bg-brand-700">Save Stock</button>
            </div>
        </form>
    </x-modal>
@endsection
