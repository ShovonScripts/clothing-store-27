<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::factory()->create()->assignRole('admin');
    }

    public function test_admin_has_all_permissions(): void
    {
        $allPermissions = Permission::all()->pluck('name')->toArray();

        foreach ($allPermissions as $permission) {
            $this->assertTrue($this->admin->can($permission), "Admin should have permission: {$permission}");
        }
    }

    public function test_admin_role_has_all_permissions(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $this->assertNotNull($adminRole);
        $this->assertEquals(Permission::count(), $adminRole->permissions->count());
    }
}