@extends('layouts.app', ['portalRole' => 'blood_bank'])

@section('title', 'Post a Shortage')
@section('page_title', 'Post a Blood Shortage')
@section('page_subtitle', 'Alert eligible donors nearby when your blood bank runs critically low.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-card title="Shortage Alert Details">
                <form action="{{ route('blood-bank.shortage.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="blood_group" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Blood Group</label>
                            <select id="blood_group" name="blood_group" required
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                                @foreach (['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'] as $g)
                                    <option value="{{ $g }}">{{ $g }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="units_needed" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Units Needed</label>
                            <input id="units_needed" name="units_needed" type="number" min="1" max="100" required value="10"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Shortage Notice</label>
                        <textarea id="message" name="message" rows="4" required
                            placeholder="Urgent need for O- donors this week. Walk-in donations welcome 9 AM – 8 PM."
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none"></textarea>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-brand-700 transition">
                            Publish Shortage
                        </button>
                        <a href="{{ route('blood-bank.inventory') }}" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </x-card>
        </div>

        <div>
            <div class="rounded-2xl border border-amber-200 bg-amber-50/80 p-5">
                <h3 class="text-sm font-bold text-amber-900">What happens next</h3>
                <p class="mt-2 text-xs leading-relaxed text-amber-900/80">
                    Matching eligible donors in your city are alerted by email, and the shortage is published to the public emergency board immediately.
                </p>
            </div>
        </div>
    </div>
@endsection
