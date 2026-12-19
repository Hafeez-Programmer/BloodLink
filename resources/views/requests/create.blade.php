@extends('layouts.app', ['portalRole' => 'recipient'])

@section('title', 'Create Emergency Request')
@section('page_title', 'New Emergency Request')
@section('page_subtitle', 'Post a blood request and automatically alert eligible nearby donors.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-card>
                <form action="{{ route('requests.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="patient_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Patient Name</label>
                            <input id="patient_name" name="patient_name" type="text" required value="{{ old('patient_name') }}"
                                placeholder="e.g. Ahmed Khan"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        </div>

                        <div>
                            <label for="hospital" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Hospital</label>
                            <input id="hospital" name="hospital" type="text" required value="{{ old('hospital') }}"
                                placeholder="e.g. City Hospital"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        </div>
                    </div>

                    <!-- Interactive Blood Group Picker -->
                    <div data-blood-picker>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Blood Group Required</label>
                        <input type="hidden" name="blood_group" value="{{ old('blood_group', 'O+') }}">
                        <div class="mt-2 grid grid-cols-4 gap-2.5 sm:grid-cols-8">
                            @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
                                @php $selected = old('blood_group', 'O+') === $group; @endphp
                                <button type="button" data-blood-option="{{ $group }}"
                                    class="rounded-xl border py-3 text-sm font-extrabold transition {{ $selected ? 'bg-brand-600 text-white border-brand-600 shadow-sm ring-2 ring-brand-200' : 'bg-white text-slate-700 border-slate-200 hover:border-brand-300 hover:bg-brand-50' }}">
                                    {{ $group }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="units_needed" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Units Needed</label>
                            <input id="units_needed" name="units_needed" type="number" min="1" max="10" required value="{{ old('units_needed', 2) }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        </div>

                        <div>
                            <label for="city" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">City</label>
                            <select id="city" name="city" required
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                @foreach (['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan'] as $c)
                                    <option value="{{ $c }}" @selected(old('city') === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="urgency" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Urgency</label>
                            <select id="urgency" name="urgency" required
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                <option value="urgent">Urgent</option>
                                <option value="critical">Critical</option>
                                <option value="normal">Normal</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="needed_by" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Needed By (Optional)</label>
                        <input id="needed_by" name="needed_by" type="datetime-local" value="{{ old('needed_by') }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 sm:max-w-xs">
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
                        <p class="text-xs text-slate-500">Matching eligible donors nearby are alerted by email.</p>
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-bold text-white shadow-md shadow-brand-600/25 hover:bg-brand-700 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                            Send Emergency Request
                        </button>
                    </div>
                </form>
            </x-card>
        </div>

        <div class="space-y-4">
            <div class="rounded-2xl border border-sky-200 bg-sky-50/70 p-5">
                <h3 class="text-sm font-bold text-sky-900">How matching works</h3>
                <ol class="mt-2.5 space-y-2 text-xs text-sky-900/80 list-decimal pl-4">
                    <li>We filter donors with the exact blood group who are available and past their 90-day cooldown.</li>
                    <li>Matching donors are ranked by distance from your hospital.</li>
                    <li>Queued email alerts are dispatched immediately.</li>
                    <li>When a donor accepts, you receive their contact details.</li>
                </ol>
            </div>
        </div>
    </div>
@endsection
