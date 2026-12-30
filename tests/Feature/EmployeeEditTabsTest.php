<?php

use App\Enums\EmployeeStatusEnum;
use App\Filament\Resources\Employees\Pages\EditEmployee;
use App\Models\Employee;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

uses(LazilyRefreshDatabase::class);

test('employee tabs load on first click and preserve edits', function () {
    $this->withoutVite();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $user = User::factory()->create();
    $user->givePermissionTo(Permission::findOrCreate('Update:Employee', 'web'));
    $user->givePermissionTo(Permission::findOrCreate('ViewAny:Employee', 'web'));
    $this->actingAs($user);
    $employee = Employee::query()->create([
        'name' => 'ნინო',
        'surname' => 'თეზელაშვილი',
        'personal_number' => '12345678901',
        'birth_date' => '1990-01-01',
        'citizenship' => 'ქართველი',
        'status' => EmployeeStatusEnum::ACTIVE,
        'user_id' => $user->id,
    ]);
    $publication = $employee->publications()->create(['title' => 'Original']);
    $page = Livewire::test(EditEmployee::class, ['record' => $employee->id])
        ->assertOk()
        ->assertSeeHtml('data.name')
        ->assertSeeHtml('data-unloaded-tab="publications"')
        ->assertDontSeeHtml('data.publications.record-');

    expect($page->get('data'))->not->toHaveKeys(['publications', 'educations']);

    $page->set('data.name', 'Edited')
        ->call('save')
        ->assertHasNoErrors();

    expect($employee->publications()->count())->toBe(1);

    $field = "data.publications.record-{$publication->id}.title.".app()->getLocale();
    $page->set('employeeTab', 'publications')
        ->assertSeeHtml('data.publications.record-')
        ->assertDontSeeHtml('data-unloaded-tab="publications"')
        ->assertSeeHtml('data-unloaded-tab="education"')
        ->assertSet($field, 'Original')
        ->set($field, 'Draft')
        ->set('employeeTab', 'education')
        ->assertSet('data.educations', [])
        ->set('employeeTab', 'publications')
        ->assertSet($field, 'Draft')
        ->assertSet('data.name', 'Edited')
        ->set('employeeTab', 'basic')
        ->call('save')
        ->assertHasNoErrors();

    expect($publication->refresh()->title)->toBe('Draft');
});
