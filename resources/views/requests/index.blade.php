@extends('layouts.app', ['portalRole' => 'donor'])

@section('title', 'Emergency Requests')
@section('page_title', 'Emergency Blood Requests')
@section('page_subtitle', 'Browse active requests and respond to help patients in need.')

@section('content')
    <!-- Filters -->
    <form method="GET" action="{{ route('requests.index') }}" class="mb-6 grid gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs sm:grid-cols-4">
        <div>
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Blood Group</label>
            <select name="blood_group" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-brand-500 focus:bg-white focus:outline-none">
                <option value="">All Blood Groups</option>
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
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</label>
            <select name="status" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-brand-500 focus:bg-white focus:outline-none">
                <option value="">All Statuses</option>
                @foreach (['open', 'fulfilled', 'closed'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition">Filter</button>
            <a href="{{ route('requests.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    <!-- Cards Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($requests as $req)
            <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs transition hover:border-brand-300 hover:shadow-md">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <x-blood-badge :group="$req->blood_group" size="lg" />
                            <div>
                                <x-status-badge :status="$req->urgency" />
                                <p class="mt-1 text-xs font-medium text-slate-500">{{ $req->units_needed }} {{ Str::plural('unit', $req->units_needed) }} needed</p>
                            </div>
                        </div>
                        <x-status-badge :status="$req->status" />
                    </div>

                    <div class="mt-4 space-y-1.5 border-t border-slate-100 pt-4 text-xs text-slate-600">
                        <p class="text-sm font-bold text-slate-900">{{ $req->hospital }}</p>
                        <p class="flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                            {{ $req->city }}
                        </p>
                        <p class="text-slate-400">Posted {{ $req->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between gap-2 border-t border-slate-100 pt-4">
                    <span class="text-xs text-slate-500">{{ $req->responses_count ?? 0 }} {{ Str::plural('response', $req->responses_count ?? 0) }}</span>
                    <a href="{{ route('requests.show', $req) }}"
                        class="inline-flex items-center gap-1 rounded-xl bg-brand-600 px-3.5 py-2 text-xs font-bold text-white shadow-xs hover:bg-brand-700 transition">
                        View &amp; Respond &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 lg:col-span-3">
                <x-card>
                    <x-empty-state title="No matching requests" description="Try clearing your filters or create a new emergency request.">
                        <a href="{{ route('requests.create') }}" class="inline-flex rounded-xl bg-brand-600 px-4 py-2 text-xs font-bold text-white hover:bg-brand-700">Create Request</a>
                    </x-empty-state>
                </x-card>
            </div>
        @endforelse
    </div>
@endsection
