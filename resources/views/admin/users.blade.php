@extends('layouts.app', ['portalRole' => 'admin'])

@section('title', 'Users Directory')
@section('page_title', 'Users Directory')
@section('page_subtitle', 'All registered accounts across Donor, Recipient, Blood Bank, and Admin roles.')

@section('content')
    <x-card title="Registered Users ({{ $users->count() }})" :padding="false">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Full Name</th>
                        <th class="px-6 py-3.5">Email</th>
                        <th class="px-6 py-3.5">Role</th>
                        <th class="px-6 py-3.5">City</th>
                        <th class="px-6 py-3.5 text-right">Joined</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($users as $user)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $user->full_name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <x-status-badge :status="match($user->role) { 'admin' => 'critical', 'blood_bank' => 'verified', 'recipient' => 'open', default => 'available' }" :label="ucfirst(str_replace('_', ' ', $user->role))" />
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">{{ $user->city ?? '—' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-xs text-slate-500">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
@endsection
