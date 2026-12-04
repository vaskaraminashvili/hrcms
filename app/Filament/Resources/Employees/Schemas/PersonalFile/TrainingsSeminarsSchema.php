<?php

namespace App\Filament\Resources\Employees\Schemas\PersonalFile;

use App\Exports\FilledExcelTemplate;
use App\Exports\PersonalFileTemplateRows;
use App\Filament\Resources\Employees\Schemas\PersonalFile\Concerns\HasTranslatableFields;
use App\Filament\Resources\Employees\Schemas\PersonalFile\Concerns\HasYearMonthFields;
use App\Imports\TrainingsSeminarsImport;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TrainingsSeminarsSchema
{
    use HasTranslatableFields;
    use HasYearMonthFields;

    private const TEMPLATE_RELATIVE_PATH = 'templates/trainings_seminars/trainings_seminars.xlsx';

    private const TEMPLATE_DOWNLOAD_NAME = 'trainings_seminars.xlsx';

    private const FILLED_TEMPLATE_DOWNLOAD_NAME = 'trainings_seminars_filled.xlsx';

    public static bool $fileUploadEnabled = true;

    public static function tabHeaderActions(): Actions
    {
        return Actions::make([
            Action::make('downloadTrainingsSeminarsTemplate')
                ->label(__('filament.personal_file.trainings_seminars.download_template'))
                ->icon(Heroicon::ArrowDownTray)
                ->action(function (): BinaryFileResponse {
                    $path = resource_path(self::TEMPLATE_RELATIVE_PATH);

                    abort_unless(is_file($path), 404);

                    return response()->download($path, self::TEMPLATE_DOWNLOAD_NAME);
                }),
            Action::make('downloadFilledTrainingsSeminarsTemplate')
                ->label(__('filament.personal_file.trainings_seminars.download_filled_template'))
                ->icon(Heroicon::ArrowDownOnSquare)
                ->visible(fn (?Model $record): bool => $record !== null)
                ->authorize('downloadFilledPersonalFile')
                ->action(function ($livewire): BinaryFileResponse {
                    $record = $livewire->getRecord();

                    return FilledExcelTemplate::download(
                        resource_path(self::TEMPLATE_RELATIVE_PATH),
                        self::FILLED_TEMPLATE_DOWNLOAD_NAME,
                        $record->trainingsSeminars,
                        PersonalFileTemplateRows::trainingSeminar(...),
                    );
                }),
            Action::make('importTrainingsSeminars')
                ->label(__('filament.personal_file.trainings_seminars.import'))
                ->icon(Heroicon::ArrowUpTray)
                ->modalHeading(__('filament.personal_file.trainings_seminars.import_modal_heading'))
                ->modalSubmitActionLabel(__('filament.personal_file.trainings_seminars.import_submit'))
                ->schema([
                    FileUpload::make('file')
                        ->label(__('filament.personal_file.trainings_seminars.import_file_label'))
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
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

                    Excel::import(new TrainingsSeminarsImport($record->getKey()), $path);

                    $record->unsetRelation('trainingsSeminars');

                    Notification::make()
                        ->title(__('filament.personal_file.trainings_seminars.import_success'))
                        ->success()
                        ->send();

                    $livewire->refreshFormData(['trainingsSeminars']);
                }),
        ])->alignBetween();
    }

    public static function schema(): array
    {
        return [
            static::translatableField('institution', __('filament.personal_file.trainings_seminars.institution')),
            static::translatableField('topic', __('filament.personal_file.trainings_seminars.topic')),
            static::yearMonthField('started_at', __('filament.personal_file.dates.started_at')),
            static::yearMonthField('ended_at', __('filament.personal_file.dates.ended_at')),
        ];
    }

    public static function fileUploadEnabled(): bool
    {
        return self::$fileUploadEnabled;
    }
}
