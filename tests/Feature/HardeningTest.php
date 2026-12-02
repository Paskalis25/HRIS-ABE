<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class HardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_secure_headers_are_applied(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_audit_log_requires_permission(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('audit-logs.index'))->assertForbidden();

        Permission::findOrCreate('audit.view', 'web');
        $user->givePermissionTo('audit.view');
        $this->actingAs($user)->get(route('audit-logs.index'))->assertOk();
    }

    public function test_guides_are_whitelisted(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('guides.index'))->assertOk();
        $this->actingAs($user)->get(route('guides.show', 'memulai-hris'))->assertOk();
        $this->actingAs($user)->get(route('guides.show', 'tidak-ada'))->assertNotFound();
    }

    public function test_health_check_command_runs(): void
    {
        $this->artisan('app:system-health-check')->assertSuccessful();
    }
}
