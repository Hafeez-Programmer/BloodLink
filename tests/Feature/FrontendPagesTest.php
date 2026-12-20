<?php

namespace Tests\Feature;

use App\Models\BloodRequest;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_frontend_pages_render_successfully_for_authorized_roles(): void
    {
        $this->seed(DatabaseSeeder::class);
        $request = BloodRequest::firstOrFail();

        // Public & Guest routes
        foreach (['/', '/blood-banks', '/login', '/register', '/forgot-password'] as $url) {
            $this->get($url)->assertStatus(200);
        }

        // Donor routes
        $donor = User::where('email', 'donor@bloodlink.test')->firstOrFail();
        foreach (['/dashboard', '/history', '/profile', '/requests', "/requests/{$request->id}", '/donors'] as $url) {
            $this->actingAs($donor)->get($url)->assertStatus(200);
        }

        // Recipient routes
        $recipient = User::where('email', 'recipient@bloodlink.test')->firstOrFail();
        $this->actingAs($recipient)->get('/requests/create')->assertStatus(200);

        // Blood bank routes
        $bank = User::where('email', 'bank@bloodlink.test')->firstOrFail();
        foreach (['/blood-bank/inventory', '/blood-bank/shortage'] as $url) {
            $this->actingAs($bank)->get($url)->assertStatus(200);
        }

        // Admin routes
        $admin = User::where('email', 'admin@bloodlink.test')->firstOrFail();
        foreach (['/admin', '/admin/blood-banks', '/admin/requests', '/admin/users'] as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }
    }
}
