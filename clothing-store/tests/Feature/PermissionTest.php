<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->owner = User::factory()->create()->assignRole('owner');
    }

    public function test_owner_has_all_permissions(): void
    {
        $allPermissions = Permission::all()->pluck('name')->toArray();

        foreach ($allPermissions as $permission) {
            $this->assertTrue($this->owner->can($permission), "Owner should have permission: {$permission}");
        }
    }

    public function test_owner_role_has_all_permissions(): void
    {
        $ownerRole = Role::where('name', 'owner')->first();
        $this->assertNotNull($ownerRole);
        $this->assertEquals(Permission::count(), $ownerRole->permissions->count());
    }
}
