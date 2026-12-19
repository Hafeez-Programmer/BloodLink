@extends('layouts.app', ['portalRole' => 'admin'])

@section('title', 'Moderate Requests')
@section('page_title', 'Moderate Emergency Requests')
@section('page_subtitle', 'Review open and flagged requests to keep the platform trustworthy.')

@section('content')
    <x-card title="All Emergency Requests ({{ $requests->count() }})" :padding="false">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Patient</th>
                        <th class="px-6 py-3.5">Group</th>
                        <th class="px-6 py-3.5">Hospital</th>
                        <th class="px-6 py-3.5">Posted</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($requests as $req)
                        <tr class="hover:bg-slate-50/70 transition {{ $req->status === 'flagged' ? 'bg-rose-50/40' : '' }}">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $req->patient_name ?? 'Unknown' }}</td>
                            <td class="whitespace-nowrap px-6 py-4"><x-blood-badge :group="$req->blood_group" /></td>
                            <td class="px-6 py-4 text-slate-700">{{ $req->hospital }} <span class="text-xs text-slate-400">· {{ $req->city }}</span></td>
                            <td class="whitespace-nowrap px-6 py-4 text-xs text-slate-500">{{ $req->created_at->diffForHumans() }}</td>
                            <td class="whitespace-nowrap px-6 py-4"><x-status-badge :status="$req->status" /></td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('requests.show', $req) }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200 transition">Review</a>
                                    <form action="{{ route('admin.requests.destroy', $req) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-600 hover:text-white transition">Remove</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    @if ($requests->where('status', 'flagged')->count() > 0)
        <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 p-5">
            <h3 class="text-sm font-bold text-rose-800">Flagged Request Policy</h3>
            <p class="mt-1 text-xs leading-relaxed text-rose-700">
                Missing hospital details or repeated posts from the same phone number are automatically highlighted for review. Admins can remove fraudulent requests immediately.
            </p>
        </div>
    @endif
@endsection
