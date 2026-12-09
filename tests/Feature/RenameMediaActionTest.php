<?php

use App\Filament\Resources\Employees\Actions\RenameMediaAction;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Role;

uses(LazilyRefreshDatabase::class);

test('only super admins can rename uploaded files', function () {
    $role = Role::findOrCreate(config('filament-shield.super_admin.name'), 'web');

    $this->actingAs(User::factory()->create());
    expect(RenameMediaAction::canRename())->toBeFalse();

    $admin = User::factory()->create();
    $admin->assignRole($role);
    $this->actingAs($admin);
    expect(RenameMediaAction::canRename())->toBeTrue();
});
