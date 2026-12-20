<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/blood-bank/inventory')->assertRedirect('/login');
    }

    public function test_donor_registration_creates_donor_profile_and_logs_in(): void
    {
        $response = $this->post('/register', [
            'full_name' => 'Zain Ahmed',
            'phone' => '+92-300-5551234',
            'email' => 'zain@example.com',
            'role' => 'donor',
            'city' => 'Lahore',
            'blood_group' => 'B+',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('donor.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'zain@example.com', 'role' => 'donor']);
        $this->assertDatabaseHas('donors', ['blood_group' => 'B+']);
    }

    public function test_blood_bank_registration_creates_unverified_bank_and_inventory(): void
    {
        $response = $this->post('/register', [
            'full_name' => 'Hope Blood Bank',
            'phone' => '+92-42-11122233',
            'email' => 'hope@bloodbank.test',
            'role' => 'blood_bank',
            'city' => 'Lahore',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('blood-bank.inventory'));
        $this->assertDatabaseHas('blood_banks', ['name' => 'Hope Blood Bank', 'is_verified' => false]);
        $this->assertDatabaseCount('inventory', 8);
    }

    public function test_self_registration_rejects_admin_role(): void
    {
        $response = $this->post('/register', [
            'full_name' => 'Hacker',
            'phone' => '+92-300-0000000',
            'email' => 'hacker@example.com',
            'role' => 'admin',
            'city' => 'Karachi',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
    }

    public function test_login_and_logout_redirect_by_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/login', [
            'email' => 'admin@bloodlink.test',
            'password' => 'admin@123',
        ])->assertRedirect(route('admin.overview'));

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_rbac_blocks_unauthorized_roles_with_403(): void
    {
        $this->seed(DatabaseSeeder::class);

        $donor = User::where('email', 'donor@bloodlink.test')->firstOrFail();
        $recipient = User::where('email', 'recipient@bloodlink.test')->firstOrFail();
        $bank = User::where('email', 'bank@bloodlink.test')->firstOrFail();

        $this->actingAs($donor)->get('/admin')->assertStatus(403);
        $this->actingAs($donor)->get('/blood-bank/inventory')->assertStatus(403);
        $this->actingAs($donor)->get('/requests/create')->assertStatus(403);

        $this->actingAs($recipient)->get('/dashboard')->assertStatus(403);
        $this->actingAs($recipient)->get('/admin')->assertStatus(403);

        $this->actingAs($bank)->get('/admin')->assertStatus(403);
        $this->actingAs($bank)->get('/dashboard')->assertStatus(403);
    }
}
