<?php

namespace App\Http\Controllers;

use App\Jobs\DispatchEmergencyRequestAlerts;
use App\Models\BloodBank;
use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\Inventory;
use App\Models\RequestResponse;
use App\Models\User;
use App\Notifications\DonorAcceptedRequestNotification;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    use AuthorizesRequests;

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

    public function donorDashboard(Request $request): View
    {
        $user = $request->user();
        $donor = $user->donor()->with(['user', 'donations', 'badges'])->first();
        $totalDonations = $donor?->donations->count() ?? 0;
        $badgesCount = $donor?->badges->count() ?? 0;

        $urgentRequests = BloodRequest::where('status', 'open')
            ->when($donor, fn ($q) => $q->orderByRaw('CASE WHEN blood_group = ? THEN 0 ELSE 1 END', [$donor->blood_group]))
            ->latest()
            ->take(6)
            ->get();

        return view('donor.dashboard', compact('donor', 'totalDonations', 'badgesCount', 'urgentRequests'));
    }

    public function toggleAvailability(Request $request): RedirectResponse
    {
        $donor = $request->user()->donor;
        abort_unless($donor, 404);
        $this->authorize('update', $donor);

        $donor->update([
            'is_available' => $request->boolean('is_available'),
        ]);

        return back()->with('success', $donor->is_available
            ? 'You are now marked as available to donate.'
            : 'Availability paused. You will not receive emergency alerts.');
    }

    public function donorHistory(Request $request): View
    {
        $donor = $request->user()->donor()
            ->with(['user', 'donations' => fn ($q) => $q->latest('donation_date'), 'badges'])
            ->first();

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
        $this->authorize('create', BloodRequest::class);

        return view('requests.create');
    }

    public function requestsStore(Request $request): RedirectResponse
    {
        $this->authorize('create', BloodRequest::class);

        $validated = $request->validate([
            'patient_name' => ['required', 'string', 'max:255'],
            'hospital' => ['required', 'string', 'max:255'],
            'blood_group' => ['required', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'units_needed' => ['required', 'integer', 'min:1', 'max:10'],
            'city' => ['required', 'string', 'max:100'],
            'urgency' => ['required', 'in:normal,urgent,critical'],
            'needed_by' => ['nullable', 'date'],
        ]);

        $bloodRequest = BloodRequest::create([
            ...$validated,
            'requester_id' => $request->user()->id,
            'status' => 'open',
        ]);

        DispatchEmergencyRequestAlerts::dispatch($bloodRequest);

        return redirect()
            ->route('requests.show', $bloodRequest)
            ->with('success', 'Emergency request created! Queued email alerts are being dispatched to matching eligible donors nearby.');
    }

    public function requestsShow(BloodRequest $bloodRequest): View
    {
        $bloodRequest->load(['requester', 'responses.donor.user']);

        return view('requests.show', compact('bloodRequest'));
    }

    public function requestsRespond(Request $request, BloodRequest $bloodRequest): RedirectResponse
    {
        $this->authorize('respond', $bloodRequest);

        $validated = $request->validate([
            'status' => ['required', 'in:accepted,declined'],
        ]);

        $donor = $request->user()->donor;
        abort_unless($donor, 403, 'Donor profile required to respond.');

        RequestResponse::updateOrCreate(
            ['request_id' => $bloodRequest->id, 'donor_id' => $donor->id],
            ['status' => $validated['status'], 'responded_at' => now()]
        );

        if ($validated['status'] === 'accepted' && $bloodRequest->requester) {
            $donor->loadMissing('user');
            $bloodRequest->requester->notify(new DonorAcceptedRequestNotification($bloodRequest, $donor));
        }

        $message = $validated['status'] === 'accepted'
            ? 'Thank you! Your response has been recorded and the recipient has been notified by email.'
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

    public function profileEdit(Request $request): View
    {
        $user = $request->user();
        $donor = $user->donor()->with('user')->first();

        return view('profile.edit', compact('user', 'donor'));
    }

    public function profileUpdate(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:100'],
            'blood_group' => ['nullable', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'contact_visibility' => ['nullable', 'in:accepted_only,public,hidden'],
        ]);

        $user->update([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? $user->phone,
            'city' => $validated['city'] ?? $user->city,
        ]);

        if ($user->donor) {
            $this->authorize('update', $user->donor);
            $user->donor->update([
                'blood_group' => $validated['blood_group'] ?? $user->donor->blood_group,
                'contact_visibility' => $validated['contact_visibility'] ?? $user->donor->contact_visibility,
            ]);
        }

        return back()->with('success', 'Profile settings updated.');
    }

    public function bloodBankInventory(Request $request): View
    {
        $user = $request->user();
        $bloodBank = $user->isAdmin()
            ? BloodBank::with('inventory')->first()
            : $user->bloodBank()->with('inventory')->first();

        $inventory = $bloodBank?->inventory?->sortBy('blood_group') ?? collect();

        return view('blood-bank.inventory', compact('bloodBank', 'inventory'));
    }

    public function bloodBankInventoryUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'blood_group' => ['required', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'units_available' => ['required', 'integer', 'min:0', 'max:500'],
        ]);

        $user = $request->user();
        $bloodBank = $user->isAdmin() ? BloodBank::first() : $user->bloodBank;
        abort_unless($bloodBank, 404, 'Blood bank profile not found.');

        $this->authorize('manageInventory', $bloodBank);

        Inventory::updateOrCreate(
            ['blood_bank_id' => $bloodBank->id, 'blood_group' => $validated['blood_group']],
            ['units_available' => $validated['units_available']]
        );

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

        $user = $request->user();
        $bloodBank = $user->isAdmin() ? BloodBank::first() : $user->bloodBank;
        abort_unless($bloodBank, 404, 'Blood bank profile not found.');

        $this->authorize('manageInventory', $bloodBank);

        $bloodRequest = BloodRequest::create([
            'requester_id' => $user->id,
            'patient_name' => 'Blood Bank Shortage Alert',
            'blood_group' => $validated['blood_group'],
            'units_needed' => $validated['units_needed'],
            'hospital' => $bloodBank->name,
            'city' => $bloodBank->city,
            'urgency' => 'critical',
            'status' => 'open',
        ]);

        DispatchEmergencyRequestAlerts::dispatch($bloodRequest);

        return redirect()
            ->route('blood-bank.inventory')
            ->with('success', "Shortage alert for {$validated['blood_group']} published and queued for nearby donors.");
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
        $this->authorize('verify', BloodBank::class);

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
        $this->authorize('delete', $bloodRequest);
        $bloodRequest->delete();

        return back()->with('success', 'Emergency request removed.');
    }

    public function adminUsers(): View
    {
        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }
}
