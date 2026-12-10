<?php

use App\Filament\Resources\Employees\Pages\EditEmployee;
use App\Models\Employee;
use App\Models\Publication;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(LazilyRefreshDatabase::class);

test('publications sort by year, can be toggled, and the manual order can be cleared', function () {
    $this->withoutVite();
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    $admin = User::factory()->create();
    $admin->assignRole(Role::findOrCreate('super_admin', 'web'));
    foreach (['ViewAny:Employee', 'View:Employee', 'Update:Employee'] as $permission) {
        $admin->givePermissionTo(Permission::findOrCreate($permission, 'web'));
    }
    $this->actingAs($admin);

    $employee = Employee::query()->create([
        'name' => 'Nino',
        'surname' => 'Beridze',
        'personal_number' => '01001000002',
        'birth_date' => '1990-01-01',
    ]);

    [$old, $new, $middle] = collect([2001, 2020, 2010])
        ->map(fn (int $year): int => Publication::query()->create([
            'employee_id' => $employee->id,
            'sort' => 0,
            'title' => ['ka' => "Publication {$year}"],
            'published_at' => $year,
            'publication_details' => Publication::defaultPublicationDetails(),
        ])->id)
        ->all();

    $order = fn (): array => $employee->publications()->pluck('id')->all();
    $toggle = TestAction::make('togglePublicationsDateSort')->schemaComponent();

    expect($order())->toBe([$new, $middle, $old]);

    $page = Livewire::test(EditEmployee::class, ['record' => $employee->id])
        ->callAction($toggle)
        ->call('save')
        ->assertHasNoFormErrors();

    expect($order())->toBe([$old, $middle, $new]);

    $page->callAction($toggle)->call('save')->assertHasNoFormErrors();

    expect($order())->toBe([$new, $middle, $old]);

    $page->callAction($toggle)
        ->call('save')
        ->callAction(TestAction::make('clearPublicationsSort')->schemaComponent());

    expect($order())->toBe([$new, $middle, $old])
        ->and($employee->publications()->pluck('sort')->unique()->all())->toBe([0]);

    // The form must show the reset order too, or the next save would restore the old one.
    $page->call('save')->assertHasNoFormErrors();

    expect($order())->toBe([$new, $middle, $old]);
});
