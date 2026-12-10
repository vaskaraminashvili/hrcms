<?php

use App\Filament\Resources\Employees\Pages\EditEmployee;
use App\Models\Employee;
use App\Models\User;
use App\Models\WorkExperience;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(LazilyRefreshDatabase::class);

/**
 * @return array{Employee, WorkExperience, WorkExperience, WorkExperience}
 */
function employeeWithJobs(): array
{
    $employee = Employee::query()->create([
        'name' => 'Nino',
        'surname' => 'Beridze',
        'personal_number' => '01001000001',
        'birth_date' => '1990-01-01',
    ]);

    $jobs = collect([['2000-01-01', '2010-01-01'], ['2005-01-01', null], ['2015-01-01', '2020-01-01']])
        ->map(fn (array $dates): WorkExperience => WorkExperience::factory()->create([
            'employee_id' => $employee->id,
            'sort' => 0,
            'started_at' => $dates[0],
            'ended_at' => $dates[1],
        ]));

    return [$employee, ...$jobs];
}

test('work experience follows the manual order and falls back to end dates', function () {
    [$employee, $old, $current, $recent] = employeeWithJobs();

    expect($employee->workExperiences()->pluck('id')->all())
        ->toBe([$current->id, $recent->id, $old->id]);

    $old->update(['sort' => 1]);
    $current->update(['sort' => 2]);
    $recent->update(['sort' => 3]);

    expect($employee->workExperiences()->pluck('id')->all())
        ->toBe([$old->id, $current->id, $recent->id]);
});

test('the sort buttons order work experience and saving keeps it', function () {
    $this->withoutVite();
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    $admin = User::factory()->create();
    $admin->assignRole(Role::findOrCreate('super_admin', 'web'));
    foreach (['ViewAny:Employee', 'View:Employee', 'Update:Employee'] as $permission) {
        $admin->givePermissionTo(Permission::findOrCreate($permission, 'web'));
    }
    $this->actingAs($admin);

    [$employee, $old, $current, $recent] = employeeWithJobs();

    $page = Livewire::test(EditEmployee::class, ['record' => $employee->id])
        ->callAction(TestAction::make('sortWorkExperienceByStartDate')->schemaComponent())
        ->call('save')
        ->assertHasNoFormErrors();

    expect($employee->workExperiences()->pluck('id')->all())
        ->toBe([$old->id, $current->id, $recent->id]);

    $page->callAction(TestAction::make('sortWorkExperienceByEndDate')->schemaComponent())
        ->call('save')
        ->assertHasNoFormErrors();

    expect($employee->workExperiences()->pluck('id')->all())
        ->toBe([$current->id, $recent->id, $old->id]);
});
