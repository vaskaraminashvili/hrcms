<?php

namespace App\Filament\Review\Resources\Employees\Pages;

use App\Filament\Resources\Employees\Pages\EditEmployee as AdminEditEmployee;
use App\Filament\Review\Resources\Employees\EmployeeResource;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;

class ViewEmployee extends AdminEditEmployee
{
    protected static string $resource = EmployeeResource::class;

    protected function authorizeAccess(): void
    {
        abort_unless(static::getResource()::canView($this->getRecord()), 403);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return parent::defaultForm($schema)
            ->disabled()
            ->operation('view');
    }

    protected function getFormActions(): array
    {
        return [];
    }

    public function save(bool $shouldRedirect = true, bool $shouldSendSavedNotification = true): void
    {
        abort(403);
    }

    public function saveFormComponentOnly(Component $component): void
    {
        abort(403);
    }

    public function getBreadcrumb(): string
    {
        return __('filament-panels::resources/pages/view-record.breadcrumb');
    }

    public function getTitle(): string
    {
        return __('filament.admin.view_employee.title');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament.admin.view_employee.title');
    }
}
