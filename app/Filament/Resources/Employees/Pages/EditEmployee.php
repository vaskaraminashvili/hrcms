<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Enums\PersonalFile;
use App\Filament\Resources\Employees\Actions\ResetEmployeeUserPasswordAction;
use App\Filament\Resources\Employees\EmployeeResource;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Enums\Alignment;
use Livewire\Attributes\Locked;

class EditEmployee extends EditRecord
{
    protected static string $resource = EmployeeResource::class;

    public static string|Alignment $formActionsAlignment = Alignment::Center;

    public string $employeeTab = 'basic';

    /** @var list<string> */
    #[Locked]
    public array $loadedEmployeeTabs = [];

    public function updatedEmployeeTab(string $value): void
    {
        if (! PersonalFile::tryFrom($value) || in_array($value, $this->loadedEmployeeTabs, true)) {
            return;
        }

        $this->loadedEmployeeTabs[] = $value;
        $form = $this->cacheSchema('form');
        $tab = $form->getComponent(fn (object $component): bool => $component instanceof Tab && $component->getKey(isAbsolute: false) === $value);
        $state = null;
        $tab->getChildSchema()->hydrateState($state);
    }

    public function rendering(): void
    {
        $relationships = array_map(
            fn (PersonalFile $case) => $case->relationship(),
            PersonalFile::cases(),
        );

        $mediaCounts = [];
        foreach (PersonalFile::cases() as $case) {
            $mediaCounts[sprintf('media as %s', $case->tabBadgeMediaCountAttribute())] =
                fn ($query) => $query->where('collection_name', $case->mediaCollectionName());
        }

        $this->getRecord()->loadCount(array_merge($relationships, $mediaCounts));
    }

    /**
     * @return array<Action | ActionGroup>
     */
    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                Action::make('cvGeorgian')
                    ->label(__('cv.actions.georgian'))
                    ->url(fn (): string => route('employees.cv.show', [
                        'employee' => $this->getRecord(),
                        'locale' => 'ka',
                    ]))
                    ->openUrlInNewTab(),
                Action::make('cvEnglish')
                    ->label(__('cv.actions.english'))
                    ->url(fn (): string => route('employees.cv.show', [
                        'employee' => $this->getRecord(),
                        'locale' => 'en',
                    ]))
                    ->openUrlInNewTab(),
            ])
                ->label(__('cv.actions.generate'))
                ->color('primary')
                ->icon('heroicon-m-document-text'),
            ActionGroup::make([
                Action::make('downloadCvGeorgian')
                    ->label(__('cv.actions.download_georgian'))
                    ->url(fn (): string => route('employees.cv.show', [
                        'employee' => $this->getRecord(),
                        'locale' => 'ka',
                        'download' => 1,
                    ]))
                    ->openUrlInNewTab(),
                Action::make('downloadCvEnglish')
                    ->label(__('cv.actions.download_english'))
                    ->url(fn (): string => route('employees.cv.show', [
                        'employee' => $this->getRecord(),
                        'locale' => 'en',
                        'download' => 1,
                    ]))
                    ->openUrlInNewTab(),
            ])
                ->label(__('cv.actions.download'))
                ->color('gray')
                ->icon('heroicon-m-arrow-down-tray'),
            ResetEmployeeUserPasswordAction::make()
                ->visible(fn (): bool => ResetEmployeeUserPasswordAction::canReset($this->getRecord()))
                ->action(function (): void {
                    ResetEmployeeUserPasswordAction::reset($this->getRecord());
                }),
        ];
    }

    public function getTitle(): string
    {
        return __('filament.admin.edit_employee.title');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament.admin.edit_employee.title');
    }
}
