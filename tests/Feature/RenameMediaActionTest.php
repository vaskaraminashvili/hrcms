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

test('new file names allow only latin characters without spaces', function (string $name, int $matches) {
    expect(preg_match(RenameMediaAction::NAME_PATTERN, $name))->toBe($matches);
})->with([
    ['diploma_2024-1', 1],
    ['დიპლომი', 0],
    ['my diploma', 0],
    ['../diploma', 0],
]);
