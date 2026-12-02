<?php

namespace App\Filament\Resources\Employees\Schemas\PersonalFile;

use App\Exports\FilledExcelTemplate;
use App\Exports\PersonalFileTemplateRows;
use App\Filament\Resources\Employees\Schemas\PersonalFile\Concerns\HasTranslatableFields;
use App\Imports\ScholarshipsAwardsImport;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ScholarshipsAwardsSchema
{
    use HasTranslatableFields;

    private const TEMPLATE_RELATIVE_PATH = 'templates/scholarships_awards/scholarships_awards.xlsx';

    private const TEMPLATE_DOWNLOAD_NAME = 'scholarships_awards.xlsx';

    private const FILLED_TEMPLATE_DOWNLOAD_NAME = 'scholarships_awards_filled.xlsx';

    public static bool $fileUploadEnabled = true;

    public static function tabHeaderActions(): Actions
    {
        return Actions::make([
            Action::make('downloadScholarshipsAwardsTemplate')
                ->label(__('filament.personal_file.scholarships_awards.download_template'))
                ->icon(Heroicon::ArrowDownTray)
                ->action(function (): BinaryFileResponse {
                    $path = resource_path(self::TEMPLATE_RELATIVE_PATH);

                    abort_unless(is_file($path), 404);

                    return response()->download($path, self::TEMPLATE_DOWNLOAD_NAME);
                }),
            Action::make('downloadFilledScholarshipsAwardsTemplate')
                ->label(__('filament.personal_file.scholarships_awards.download_filled_template'))
                ->icon(Heroicon::ArrowDownOnSquare)
                ->visible(fn (?Model $record): bool => $record !== null)
                ->authorize('downloadFilledPersonalFile')
                ->action(function ($livewire): BinaryFileResponse {
                    $record = $livewire->getRecord();

                    return FilledExcelTemplate::download(
                        resource_path(self::TEMPLATE_RELATIVE_PATH),
                        self::FILLED_TEMPLATE_DOWNLOAD_NAME,
                        $record->scholarshipsAwards,
                        PersonalFileTemplateRows::scholarshipAward(...),
                    );
                }),
            Action::make('importScholarshipsAwards')
                ->label(__('filament.personal_file.scholarships_awards.import'))
                ->icon(Heroicon::ArrowUpTray)
                ->modalHeading(__('filament.personal_file.scholarships_awards.import_modal_heading'))
                ->modalSubmitActionLabel(__('filament.personal_file.scholarships_awards.import_submit'))
                ->schema([
                    FileUpload::make('file')
                        ->label(__('filament.personal_file.scholarships_awards.import_file_label'))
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

                    Excel::import(new ScholarshipsAwardsImport($record->getKey()), $path);

                    $record->unsetRelation('scholarshipsAwards');

                    Notification::make()
                        ->title(__('filament.personal_file.scholarships_awards.import_success'))
                        ->success()
                        ->send();

                    $livewire->refreshFormData(['scholarshipsAwards']);
                }),
        ])->alignBetween();
    }

    public static function schema(): array
    {
        return [
            static::translatableField('title', __('filament.personal_file.scholarships_awards.title')),
            static::translatableField('issuer', __('filament.personal_file.scholarships_awards.issuer')),
            static::translatableField('grant_details', __('filament.personal_file.scholarships_awards.grant_details')),
            TextInput::make('issued_at')->label(__('filament.personal_file.dates.issued_at')),
        ];
    }

    public static function fileUploadEnabled(): bool
    {
        return self::$fileUploadEnabled;
    }
}
