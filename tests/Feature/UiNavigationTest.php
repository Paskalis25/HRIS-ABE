<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_employee_sees_service_menu_only(): void
    {
        $user = User::factory()->create();
        $user->assignRole('employee');

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Layanan Karyawan')
            ->assertSee('Pengajuan Cuti')
            ->assertDontSee('Pengguna & Role')
            ->assertDontSee('Audit Log');
    }

    public function test_hr_admin_sees_operational_menu_but_not_platform_menu(): void
    {
        $user = User::factory()->create();
        $user->assignRole('hr_admin');

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Operasional HR')
            ->assertSee('Karyawan')
            ->assertDontSee('Pengguna & Role');
    }

    public function test_superadmin_sees_platform_menu(): void
    {
        $user = User::factory()->create();
        $user->assignRole('superadmin');

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Platform')
            ->assertSee('Pengguna & Role')
            ->assertSee('Audit Log')
            ->assertSee('Monitoring');
    }
}
