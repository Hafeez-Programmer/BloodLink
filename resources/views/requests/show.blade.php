@extends('layouts.app', ['portalRole' => 'donor'])

@section('title', 'Request Details')
@section('page_title', 'Emergency Request Details')
@section('page_subtitle', 'Review request details and respond if you are able to donate.')

@section('content')
    <div class="mb-4">
        <a href="{{ route('requests.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-brand-600 transition">
            &larr; Back to Emergency Requests
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Main Request Card -->
        <div class="lg:col-span-2">
            <x-card>
                <div class="flex flex-wrap items-center gap-5 border-b border-slate-100 pb-6">
                    <div class="flex h-20 w-24 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-3xl font-extrabold text-white shadow-lg shadow-brand-600/25">
                        {{ $bloodRequest->blood_group }}
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$bloodRequest->urgency" />
                            <x-status-badge :status="$bloodRequest->status" />
                        </div>
                        <h2 class="mt-2 text-2xl font-extrabold text-slate-900">
                            {{ $bloodRequest->units_needed }} {{ Str::plural('unit', $bloodRequest->units_needed) }} needed
                        </h2>
                        <p class="mt-0.5 text-xs text-slate-500">Posted {{ $bloodRequest->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <!-- Details List -->
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between py-3.5">
                        <dt class="text-slate-500">Patient</dt>
                        <dd class="font-semibold text-slate-900">{{ $bloodRequest->patient_name ?? 'Confidential' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3.5">
                        <dt class="text-slate-500">Hospital</dt>
                        <dd class="font-semibold text-slate-900">{{ $bloodRequest->hospital }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3.5">
                        <dt class="text-slate-500">Location</dt>
                        <dd class="font-semibold text-slate-900">{{ $bloodRequest->city }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3.5">
                        <dt class="text-slate-500">Needed By</dt>
                        <dd class="font-semibold text-slate-900">{{ $bloodRequest->needed_by?->format('d M Y, h:i A') ?? 'As soon as possible' }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3.5">
                        <dt class="text-slate-500">Recipient Contact</dt>
                        <dd class="font-semibold text-emerald-700">Shown immediately after you accept</dd>
                    </div>
                </dl>

                <!-- Action Buttons (Donors only) -->
                @if (auth()->user()?->isDonor() && $bloodRequest->status === 'open')
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        <form action="{{ route('requests.respond', $bloodRequest) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="accepted">
                            <button type="submit"
                                class="w-full rounded-xl bg-emerald-600 px-5 py-3.5 text-sm font-bold text-white shadow-sm shadow-emerald-600/25 hover:bg-emerald-700 transition">
                                I Can Donate
                            </button>
                        </form>

                        <form action="{{ route('requests.respond', $bloodRequest) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="declined">
                            <button type="submit"
                                class="w-full rounded-xl border border-slate-300 bg-white px-5 py-3.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                                Not Available
                            </button>
                        </form>
                    </div>
                @endif
            </x-card>
        </div>

        <!-- Privacy & Info Sidebar -->
        <div class="space-y-5">
            <div class="rounded-2xl border border-amber-200 bg-amber-50/80 p-5">
                <div class="flex items-center gap-2 text-amber-800">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    <h3 class="text-sm font-bold">Donor Privacy Protected</h3>
                </div>
                <p class="mt-2 text-xs leading-relaxed text-amber-900/80">
                    Your phone number is never shown publicly. It is shared with the recipient only after you click <strong>"I Can Donate"</strong>.
                </p>
            </div>

            <x-card title="Donor Responses ({{ $bloodRequest->responses->count() }})">
                <div class="space-y-3">
                    @forelse ($bloodRequest->responses as $resp)
                        <div class="flex items-center justify-between text-xs">
                            <div>
                                <p class="font-semibold text-slate-800">{{ $resp->donor?->user?->full_name ?? 'Donor' }}</p>
                                <p class="text-slate-400">{{ $resp->responded_at?->diffForHumans() ?? 'Pending' }}</p>
                            </div>
                            <x-status-badge :status="$resp->status" />
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Be the first eligible donor to respond.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>
@endsection
