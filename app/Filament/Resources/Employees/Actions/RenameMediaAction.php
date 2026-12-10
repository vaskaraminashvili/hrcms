<?php

namespace App\Filament\Resources\Employees\Actions;

use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class RenameMediaAction
{
    public const NAME_PATTERN = '/^[A-Za-z0-9_-]+$/D';

    public static function canRename(): bool
    {
        return auth()->user()?->hasRole(config('filament-shield.super_admin.name')) ?? false;
    }

    public static function make(): Action
    {
        return Action::make('renameMedia')
            ->label(__('filament.rename_files'))
            ->icon('heroicon-o-pencil-square')
            ->link()
            ->visible(fn (): bool => static::canRename())
            ->modalWidth('lg')
            ->schema(fn (SpatieMediaLibraryFileUpload $component): array => [
                Select::make('media_id')
                    ->label(__('filament.file'))
                    ->options(fn (): array => static::mediaFor($component)->pluck('file_name', 'id')->all())
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set, ?string $state) use ($component): void {
                        $media = static::mediaFor($component)->firstWhere('id', (int) $state);
                        $set('name', $media ? pathinfo($media->file_name, PATHINFO_FILENAME) : null);
                    }),
                TextInput::make('name')
                    ->label(__('filament.new_file_name'))
                    ->required()
                    ->maxLength(150)
                    ->regex(static::NAME_PATTERN)
                    ->helperText(new HtmlString('<span style="color: var(--danger-600)">'.e(__('filament.file_name_hint')).'</span>'))
                    ->validationMessages(['regex' => __('filament.file_name_hint')])
                    ->suffix(fn (Get $get): ?string => ($media = static::mediaFor($component)->firstWhere('id', (int) $get('media_id')))
                        ? ($media->extension ? '.'.$media->extension : null)
                        : null),
            ])
            ->action(function (array $data, SpatieMediaLibraryFileUpload $component): void {
                abort_unless(static::canRename(), 403);

                $media = static::mediaFor($component)->firstWhere('id', (int) $data['media_id']);
                abort_if($media === null, 404);

                $name = trim($data['name']);
                $media->name = $name;
                $media->file_name = $media->extension ? $name.'.'.$media->extension : $name;
                $media->save(); // Spatie's observer moves the file on disk when file_name changes.

                Notification::make()->title(__('filament.file_renamed'))->success()->send();

                $component->getLivewire()->js('window.location.reload()');
            });
    }

    /**
     * @return Collection<int, Media>
     */
    protected static function mediaFor(SpatieMediaLibraryFileUpload $component)
    {
        return $component->getRecord()?->getMedia($component->getCollection()) ?? collect();
    }
}
