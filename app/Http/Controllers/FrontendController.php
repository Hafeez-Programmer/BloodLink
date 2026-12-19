<?php

namespace App\Http\Controllers;

use App\Models\BloodBank;
use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\Inventory;
use App\Models\RequestResponse;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function home(): View
    {
        $stats = [
            'donors' => Donor::count(),
            'blood_banks' => BloodBank::where('is_verified', true)->count(),
            'open_requests' => BloodRequest::where('status', 'open')->count(),
        ];

        $urgentRequests = BloodRequest::where('status', 'open')
            ->latest()
            ->take(4)
            ->get();

        return view('welcome', compact('stats', 'urgentRequests'));
    }

    public function login(): View
    {
        return view('auth.login');
    }

    public function register(): View
    {
        return view('auth.register');
    }

    public function donorDashboard(): View
    {
        $donor = Donor::with(['user', 'donations', 'badges'])->first();
        $totalDonations = $donor?->donations->count() ?? 0;
        $badgesCount = $donor?->badges->count() ?? 0;

        $urgentRequests = BloodRequest::where('status', 'open')
            ->latest()
            ->take(6)
            ->get();

        return view('donor.dashboard', compact('donor', 'totalDonations', 'badgesCount', 'urgentRequests'));
    }

    public function donorHistory(): View
    {
        $donor = Donor::with(['user', 'donations' => fn ($q) => $q->latest('donation_date'), 'badges'])->first();
        $donations = $donor?->donations ?? collect();
        $earnedBadges = $donor?->badges ?? collect();

        return view('donor.history', compact('donor', 'donations', 'earnedBadges'));
    }

    public function requestsIndex(Request $request): View
    {
        $requests = BloodRequest::withCount('responses')
            ->when($request->filled('blood_group'), fn ($q) => $q->where('blood_group', $request->string('blood_group')))
            ->when($request->filled('city'), fn ($q) => $q->where('city', $request->string('city')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->get();

        return view('requests.index', compact('requests'));
    }

    public function requestsCreate(): View
    {
        return view('requests.create');
    }

    public function requestsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_name' => ['required', 'string', 'max:255'],
            'hospital' => ['required', 'string', 'max:255'],
            'blood_group' => ['required', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'units_needed' => ['required', 'integer', 'min:1', 'max:10'],
            'city' => ['required', 'string', 'max:100'],
            'urgency' => ['required', 'in:normal,urgent,critical'],
            'needed_by' => ['nullable', 'date'],
        ]);

        $requester = User::where('role', 'recipient')->first() ?? User::first();

        $bloodRequest = BloodRequest::create([
            ...$validated,
            'requester_id' => $requester->id,
            'status' => 'open',
        ]);

        return redirect()
            ->route('requests.show', $bloodRequest)
            ->with('success', 'Emergency request created! Matching eligible donors nearby have been alerted.');
    }

    public function requestsShow(BloodRequest $bloodRequest): View
    {
        $bloodRequest->load(['requester', 'responses.donor.user']);

        return view('requests.show', compact('bloodRequest'));
    }

    public function requestsRespond(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:accepted,declined'],
        ]);

        $donor = Donor::first();

        if ($donor) {
            RequestResponse::updateOrCreate(
                ['request_id' => $bloodRequest->id, 'donor_id' => $donor->id],
                ['status' => $validated['status'], 'responded_at' => now()]
            );
        }

        $message = $validated['status'] === 'accepted'
            ? 'Thank you! Your response has been recorded and your contact details are now shared with the recipient.'
            : 'Response recorded as not available.';

        return back()->with('success', $message);
    }

    public function donorsIndex(Request $request): View
    {
        $donors = Donor::with('user')
            ->when($request->filled('blood_group'), fn ($q) => $q->where('blood_group', $request->string('blood_group')))
            ->when($request->filled('city'), fn ($q) => $q->whereHas('user', fn ($uq) => $uq->where('city', $request->string('city'))))
            ->when($request->string('availability')->toString() === 'available', fn ($q) => $q->where('is_available', true))
            ->get();

        return view('donors.index', compact('donors'));
    }

    public function bloodBanksIndex(): View
    {
        $bloodBanks = BloodBank::with('inventory')
            ->where('is_verified', true)
            ->orderBy('name')
            ->get();

        return view('blood-banks.index', compact('bloodBanks'));
    }

    public function profileEdit(): View
    {
        $donor = Donor::with('user')->first();

        return view('profile.edit', compact('donor'));
    }

    public function bloodBankInventory(): View
    {
        $bloodBank = BloodBank::with('inventory')->first();
        $inventory = $bloodBank?->inventory?->sortBy('blood_group') ?? collect();

        return view('blood-bank.inventory', compact('bloodBank', 'inventory'));
    }

    public function bloodBankInventoryUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'blood_group' => ['required', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'units_available' => ['required', 'integer', 'min:0', 'max:500'],
        ]);

        $bloodBank = BloodBank::first();

        if ($bloodBank) {
            Inventory::updateOrCreate(
                ['blood_bank_id' => $bloodBank->id, 'blood_group' => $validated['blood_group']],
                ['units_available' => $validated['units_available']]
            );
        }

        return back()->with('success', "Updated {$validated['blood_group']} stock to {$validated['units_available']} units.");
    }

    public function bloodBankShortage(): View
    {
        return view('blood-bank.shortage');
    }

    public function bloodBankShortageStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'blood_group' => ['required', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'units_needed' => ['required', 'integer', 'min:1', 'max:100'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $bloodBank = BloodBank::first();
        $requester = $bloodBank?->user ?? User::first();

        BloodRequest::create([
            'requester_id' => $requester->id,
            'patient_name' => 'Blood Bank Shortage Alert',
            'blood_group' => $validated['blood_group'],
            'units_needed' => $validated['units_needed'],
            'hospital' => $bloodBank?->name ?? 'City Blood Bank',
            'city' => $bloodBank?->city ?? 'Karachi',
            'urgency' => 'critical',
            'status' => 'open',
        ]);

        return redirect()
            ->route('blood-bank.inventory')
            ->with('success', "Shortage alert for {$validated['blood_group']} published to nearby donors.");
    }

    public function adminOverview(): View
    {
        $stats = [
            'donors' => Donor::count(),
            'blood_banks' => BloodBank::count(),
            'open_requests' => BloodRequest::where('status', 'open')->count(),
            'pending_banks' => BloodBank::where('is_verified', false)->count(),
        ];

        $recentRequests = BloodRequest::latest()->take(8)->get();

        return view('admin.overview', compact('stats', 'recentRequests'));
    }

    public function adminBloodBanks(): View
    {
        $bloodBanks = BloodBank::orderBy('is_verified')->orderBy('name')->get();

        return view('admin.blood-banks', compact('bloodBanks'));
    }

    public function adminBloodBankToggle(BloodBank $bloodBank): RedirectResponse
    {
        $bloodBank->update(['is_verified' => ! $bloodBank->is_verified]);

        $status = $bloodBank->is_verified ? 'verified' : 'suspended';

        return back()->with('success', "{$bloodBank->name} has been {$status}.");
    }

    public function adminRequests(): View
    {
        $requests = BloodRequest::latest()->get();

        return view('admin.requests', compact('requests'));
    }

    public function adminRequestDestroy(BloodRequest $bloodRequest): RedirectResponse
    {
        $bloodRequest->delete();

        return back()->with('success', 'Emergency request removed.');
    }

    public function adminUsers(): View
    {
        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }
}
