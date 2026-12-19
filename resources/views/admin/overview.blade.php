@extends('layouts.app', ['portalRole' => 'admin'])

@section('title', 'Admin Overview')
@section('page_title', 'Platform Overview')
@section('page_subtitle', 'System-wide metrics, verification queue, and recent activity.')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Donors" :value="$stats['donors']" subtext="Registered donor profiles" accent="sky" />
        <x-stat-card label="Blood Banks" :value="$stats['blood_banks']" subtext="Active blood bank profiles" accent="emerald" />
        <x-stat-card label="Open Requests" :value="$stats['open_requests']" subtext="Currently seeking blood" accent="brand" />
        <x-stat-card label="Pending Verification" :value="$stats['pending_banks']" subtext="Blood banks awaiting review" accent="amber" />
    </div>

    <div class="mt-6">
        <x-card title="Recent Activity" subtitle="Latest emergency requests and blood bank submissions" :padding="false">
            <x-slot:actions>
                <a href="{{ route('admin.blood-banks') }}" class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700 hover:bg-amber-100 transition">
                    Review Pending Banks ({{ $stats['pending_banks'] }})
                </a>
            </x-slot:actions>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Time</th>
                            <th class="px-6 py-3.5">Event</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">City</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($recentRequests as $req)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="whitespace-nowrap px-6 py-4 text-xs font-medium text-slate-500">{{ $req->created_at->diffForHumans() }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-900">Emergency request {{ $req->blood_group }} created</span>
                                    <span class="text-slate-500"> · {{ $req->hospital }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4"><x-status-badge :status="$req->status" /></td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-xs text-slate-500">{{ $req->city }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
@endsection
