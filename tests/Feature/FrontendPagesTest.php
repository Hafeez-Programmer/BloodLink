<?php

namespace Tests\Feature;

use App\Models\BloodRequest;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_frontend_pages_render_successfully(): void
    {
        $this->seed(DatabaseSeeder::class);
        $request = BloodRequest::firstOrFail();

        $urls = [
            '/',
            '/login',
            '/register',
            '/dashboard',
            '/history',
            '/profile',
            '/requests',
            '/requests/create',
            "/requests/{$request->id}",
            '/donors',
            '/blood-banks',
            '/blood-bank/inventory',
            '/blood-bank/shortage',
            '/admin',
            '/admin/blood-banks',
            '/admin/requests',
            '/admin/users',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }
}
