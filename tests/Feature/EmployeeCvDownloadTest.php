<?php

use App\Enums\CvLocale;
use App\Enums\EmployeeStatusEnum;
use App\Models\Employee;
use App\Models\User;
use App\Services\EmployeeCvService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the cv page can open the same layout for download', function () {
    $user = User::factory()->create();
    $employee = Employee::query()->create([
        'name' => 'ნინო',
        'surname' => 'თეზელაშვილი',
        'personal_number' => '12345678901',
        'birth_date' => '1990-01-01',
        'citizenship' => 'ქართველი',
        'status' => EmployeeStatusEnum::ACTIVE,
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->get(route('employees.cv.show', ['employee' => $employee, 'locale' => 'ka', 'download' => 1]))
        ->assertOk()
        ->assertSee('window.print()', false)
        ->assertSee(__('cv.download'));
});

test('the cv shows georgian citizenship as a translated country', function (string $stored, string $locale, string $expected) {
    $employee = new Employee(['name' => 'ნინო', 'surname' => 'თეზელაშვილი', 'citizenship' => $stored]);

    $data = app(EmployeeCvService::class)->buildViewData($employee, CvLocale::from($locale));

    expect($data['country'])->toBe($expected);
})->with([
    ['საქართველო', 'en', 'Georgia'],
    ['საქართველო', 'ka', 'საქართველო'],
    [' საქართველოს მოქალაქე', 'en', 'Georgia'],
    ['ქართველი', 'en', 'Georgia'],
    ['საქართველო / Georgia', 'en', 'Georgia'],
    ['საქართველო, კანადა.', 'en', 'საქართველო, კანადა.'],
    ['Yemen', 'en', 'Yemen'],
]);
