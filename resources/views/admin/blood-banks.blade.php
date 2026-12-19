@extends('layouts.app', ['portalRole' => 'admin'])

@section('title', 'Verify Blood Banks')
@section('page_title', 'Verify Blood Banks')
@section('page_subtitle', 'Approve pending blood bank registrations or suspend existing accounts.')

@section('content')
    <x-card title="Blood Banks ({{ $bloodBanks->count() }})" :padding="false">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Name</th>
                        <th class="px-6 py-3.5">City</th>
                        <th class="px-6 py-3.5">Contact</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($bloodBanks as $bank)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $bank->name }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $bank->city }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-500">{{ $bank->contact }}</td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <x-status-badge :status="$bank->is_verified ? 'verified' : 'pending'" />
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <form action="{{ route('admin.blood-banks.toggle', $bank) }}" method="POST" class="inline">
                                    @csrf
                                    @if ($bank->is_verified)
                                        <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white transition">
                                            Suspend
                                        </button>
                                    @else
                                        <button type="submit" class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-600 hover:text-white transition">
                                            Approve
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
