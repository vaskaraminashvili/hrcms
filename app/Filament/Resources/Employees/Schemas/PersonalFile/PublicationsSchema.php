<?php

namespace App\Filament\Resources\Employees\Schemas\PersonalFile;

use App\Enums\PublicationScope;
use App\Exceptions\InvalidExcelImportStructureException;
use App\Exports\FilledExcelTemplate;
use App\Exports\PersonalFileTemplateRows;
use App\Filament\Resources\Employees\Schemas\PersonalFile\Concerns\HasTranslatableFields;
use App\Imports\ExcelImportStructureValidator;
use App\Imports\PublicationsImport;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicationsSchema
{
    use HasTranslatableFields;

    private const TEMPLATE_RELATIVE_PATH = 'templates/publications/scholar_export.xlsx';

    private const TEMPLATE_DOWNLOAD_NAME = 'scholar_export.xlsx';

    private const FILLED_TEMPLATE_DOWNLOAD_NAME = 'scholar_export_filled.xlsx';

    public static bool $fileUploadEnabled = true;

    public static function tabHeaderActions(): Actions
    {
        return Actions::make([
            // Only reorders the form; saving the page writes it to the sort column.
            Action::make('togglePublicationsDateSort')
                ->label(__('filament.personal_file.publications.sort_by_published_at'))
                ->color('success')
                ->icon(Heroicon::ArrowsUpDown)
                ->visible(fn (?Model $record): bool => $record !== null)
                ->authorize('importPersonalFile')
                ->action(function (Get $get, Set $set): void {
                    $items = collect($get('publications'));
                    $newestFirst = $items->sortByDesc(fn (array $item): int => (int) ($item['published_at'] ?? 0));

                    $set('publications', $newestFirst->keys()->all() === $items->keys()->all()
                        ? $items->sortBy(fn (array $item): int => (int) ($item['published_at'] ?? 0) ?: PHP_INT_MAX)->all()
                        : $newestFirst->all());
                }),
            Action::make('clearPublicationsSort')
                ->label(__('filament.personal_file.publications.clear_sort'))
                ->icon(Heroicon::ArrowPath)
                ->color('gray')
                ->tooltip(__('filament.personal_file.publications.clear_sort_tooltip'))
                ->requiresConfirmation()
                ->modalDescription(__('filament.personal_file.publications.clear_sort_description'))
                ->visible(fn (?Model $record): bool => $record !== null)
                ->authorize('importPersonalFile')
                ->action(function ($livewire): void {
                    $record = $livewire->getRecord();
                    $record->publications()->reorder()->update(['sort' => 0]);
                    $record->unsetRelation('publications');

                    $livewire->refreshFormData(['publications']);

                    Notification::make()
                        ->title(__('filament.personal_file.publications.clear_sort_success'))
                        ->success()
                        ->send();
                }),
            Action::make('downloadPublicationsTemplate')
                ->label(__('filament.personal_file.publications.download_template'))
                ->icon(Heroicon::ArrowDownTray)
                ->action(function (): BinaryFileResponse {
                    $path = resource_path(self::TEMPLATE_RELATIVE_PATH);

                    abort_unless(is_file($path), 404);

                    return response()->download($path, self::TEMPLATE_DOWNLOAD_NAME);
                }),
            Action::make('downloadFilledPublicationsTemplate')
                ->label(__('filament.personal_file.publications.download_filled_template'))
                ->icon(Heroicon::ArrowDownOnSquare)
                ->visible(fn (?Model $record): bool => $record !== null)
                ->authorize('downloadFilledPersonalFile')
                ->action(function ($livewire): BinaryFileResponse {
                    $record = $livewire->getRecord();

                    return FilledExcelTemplate::download(
                        resource_path(self::TEMPLATE_RELATIVE_PATH),
                        self::FILLED_TEMPLATE_DOWNLOAD_NAME,
                        $record->publications,
                        PersonalFileTemplateRows::publication(...),
                    );
                }),
            Action::make('importPublications')
                ->label(__('filament.personal_file.publications.import'))
                ->icon(Heroicon::ArrowUpTray)
                ->modalHeading(__('filament.personal_file.publications.import_modal_heading'))
                ->modalSubmitActionLabel(__('filament.personal_file.publications.import_submit'))
                ->schema([
                    FileUpload::make('file')
                        ->label(__('filament.personal_file.publications.import_file_label'))
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            // Some servers detect .xlsx as zip or octet-stream (Office files are ZIP-based).
                            'application/zip',
                            'application/octet-stream',
                        ])
                        ->required(),
                ])
                ->visible(fn (?Model $record): bool => $record !== null)
                ->authorize('importPersonalFile')
                ->action(function (array $data, $livewire): void {
                    $record = $livewire->getRecord();
                    $file = $data['file'];

                    $path = $file instanceof TemporaryUploadedFile
                        ? $file->getRealPath()
                        : $file;

                    try {
                        ExcelImportStructureValidator::validateAgainstTemplate(
                            $path,
                            resource_path(self::TEMPLATE_RELATIVE_PATH),
                            optionalTrailingColumns: 3,
                        );
                    } catch (InvalidExcelImportStructureException) {
                        Notification::make()
                            ->title(__('filament.personal_file.publications.import_invalid_structure'))
                            ->body(__('filament.personal_file.publications.import_invalid_structure_body'))
                            ->danger()
                            ->send();

                        return;
                    }

                    Excel::import(new PublicationsImport($record->getKey()), $path);

                    $record->unsetRelation('publications');

                    Notification::make()
                        ->title(__('filament.personal_file.publications.import_success'))
                        ->success()
                        ->send();

                    $livewire->refreshFormData(['publications']);
                }),
            Action::make('classifyPublications')
                ->label(__('filament.personal_file.publications.classify'))
                ->icon(Heroicon::AdjustmentsHorizontal)
                ->url(function ($livewire): string {
                    $record = $livewire->getRecord();

                    if (! $record instanceof Model || ! self::resourceHasClassifyPage($livewire)) {
                        return '#';
                    }

                    return $livewire::getResource()::getUrl('classifyPublications', [
                        'record' => $record,
                    ]);
                })
                ->visible(fn (?Model $record, $livewire): bool => $record !== null && self::resourceHasClassifyPage($livewire))
                ->authorize('importPersonalFile'),
        ])->alignBetween();
    }

    public static function resourceHasClassifyPage(object $livewire): bool
    {
        return array_key_exists('classifyPublications', $livewire::getResource()::getPages());
    }

    public static function schema(): array
    {
        return [
            static::translatableField('title', __('filament.personal_file.publications.title')),
            static::translatableField('place', __('filament.personal_file.publications.place')),
            static::translatableField('co_authors', __('filament.personal_file.publications.co_authors')),
            Select::make('published_at')
                ->options(
                    collect(range(date('Y') - 50, date('Y') + 5))
                        ->mapWithKeys(fn ($year) => [$year => $year])
                        ->toArray()
                )
                ->default(date('Y'))
                ->searchable()
                ->label(__('filament.personal_file.dates.published_at')),
            TextInput::make('page_count')
                ->label(__('filament.personal_file.page_count')),
            ...static::classificationFields(),
        ];
    }

    /**
     * @return array<int, Radio|Checkbox>
     */
    public static function classificationFields(string $prefix = 'publication_details'): array
    {
        $scope = self::fieldPath($prefix, 'scope');
        $indexed = self::fieldPath($prefix, 'indexed');
        $impactFactor = self::fieldPath($prefix, 'impact_factor');

        return [
            Radio::make($scope)
                ->label(__('filament.personal_file.publications.scope'))
                ->options(PublicationScope::class)
                ->default(PublicationScope::Local->value)
                ->inline()
                ->required()
                ->live()
                ->afterStateHydrated(function (Radio $component, mixed $state): void {
                    if (blank($state)) {
                        $component->state(PublicationScope::Local->value);
                    }
                })
                ->afterStateUpdated(function (Set $set, mixed $state) use ($indexed, $impactFactor): void {
                    if (self::publicationScope($state) === PublicationScope::International) {
                        return;
                    }

                    $set($indexed, false);
                    $set($impactFactor, false);
                }),
            Checkbox::make($indexed)
                ->label(__('filament.personal_file.publications.indexed'))
                ->live()
                ->dehydratedWhenHidden()
                ->visible(fn (Get $get): bool => self::isInternational($get, $scope))
                ->afterStateUpdated(function (Set $set, mixed $state) use ($impactFactor): void {
                    if ($state) {
                        return;
                    }

                    $set($impactFactor, false);
                }),
            Checkbox::make($impactFactor)
                ->label(__('filament.personal_file.publications.impact_factor'))
                ->dehydratedWhenHidden()
                ->visible(fn (Get $get): bool => self::isIndexed($get, $scope, $indexed)),
        ];
    }

    private static function fieldPath(string $prefix, string $field): string
    {
        if ($prefix === '') {
            return $field;
        }

        return $prefix.'.'.$field;
    }

    private static function isInternational(Get $get, string $scopePath): bool
    {
        return self::publicationScope($get($scopePath)) === PublicationScope::International;
    }

    private static function isIndexed(Get $get, string $scopePath, string $indexedPath): bool
    {
        return self::isInternational($get, $scopePath) && (bool) $get($indexedPath);
    }

    private static function publicationScope(mixed $state): ?PublicationScope
    {
        if ($state instanceof PublicationScope) {
            return $state;
        }

        if (! is_string($state)) {
            return null;
        }

        return PublicationScope::tryFrom($state);
    }

    public static function fileUploadEnabled(): bool
    {
        return self::$fileUploadEnabled;
    }
}
