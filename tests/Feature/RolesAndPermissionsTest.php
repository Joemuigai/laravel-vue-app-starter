<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Support\Facades\Gate;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('system roles are created by the seeder', function () {
    foreach (Role::SYSTEM_ROLES as $roleName) {
        expect(Role::where('name', $roleName)->exists())->toBeTrue();
    }
});

test('system roles use UUIDs', function () {
    $role = Role::where('name', 'super-admin')->first();
    expect($role->id)->toBeString()->toHaveLength(36);
});

test('system roles cannot be deleted', function () {
    $role = Role::where('name', 'super-admin')->first();
    
    expect(fn() => $role->delete())->toThrow(\Exception::class, "System role [super-admin] cannot be deleted.");
});

test('role cannot be deleted if assigned to users', function () {
    $role = Role::create(['name' => 'manager']);
    $user = User::factory()->create();
    $user->assignRole($role);

    expect(fn() => $role->delete())->toThrow(\Exception::class, "Role [manager] cannot be deleted because it is assigned to users.");
});

test('custom roles can be soft deleted if not assigned', function () {
    $role = Role::create(['name' => 'obsolete-role']);
    
    $role->delete();

    expect(Role::where('name', 'obsolete-role')->exists())->toBeFalse();
    expect(Role::withTrashed()->where('name', 'obsolete-role')->exists())->toBeTrue();
});

test('super admin bypasses all permission checks', function () {
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole('super-admin');

    // Create a random permission that isn't assigned to anyone
    $permission = Permission::create(['name' => 'secret-action', 'guard_name' => 'web']);

    expect($superAdmin->can('secret-action'))->toBeTrue();
    expect(Gate::forUser($superAdmin)->allows('secret-action'))->toBeTrue();
});

test('regular users follow standard permission rules', function () {
    $user = User::factory()->create();
    $user->assignRole('user');

    $permission = Permission::create(['name' => 'edit-articles', 'guard_name' => 'web']);
    
    // Should not have permission initially
    expect($user->can('edit-articles'))->toBeFalse();

    // Assign permission
    $user->givePermissionTo($permission);
    expect($user->can('edit-articles'))->toBeTrue();
});

test('tracking created_by and updated_by works', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    $role = Role::create(['name' => 'editor']);
    
    expect($role->created_by)->toBe($admin->id);
    expect($role->creator->id)->toBe($admin->id);

    $role->update(['name' => 'content-editor']);
    expect($role->updated_by)->toBe($admin->id);
    expect($role->updater->id)->toBe($admin->id);
});

test('tracking deleted_by works with soft deletes', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    $user = User::factory()->create();
    $user->delete();

    $deletedUser = User::withTrashed()->find($user->id);
    expect($deletedUser->deleted_by)->toBe($admin->id);
    expect($deletedUser->deleter->id)->toBe($admin->id);
});

test('activity logging works for roles', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);

    $role = Role::create(['name' => 'moderator']);
    
    $activity = \Spatie\Activitylog\Models\Activity::all()->last();
    expect($activity->description)->toBe('created');
    expect($activity->subject_id)->toBe($role->id);
    expect($activity->causer_id)->toBe($admin->id);
});
