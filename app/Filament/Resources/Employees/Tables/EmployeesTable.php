<?php

namespace App\Filament\Resources\Employees\Tables;

use App\Enums\DepartmentStatus;
use App\Enums\EmployeeStatusEnum;
use App\Filament\Resources\Employees\Actions\CreateEmployeeUserAction;
use App\Filament\Resources\Employees\Actions\ResetEmployeeUserPasswordAction;
use App\Models\Employee;
use App\Models\Position;
use App\Support\DepartmentBadgeColors;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Support\Enums\IconSize;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;

use function Filament\Support\generate_icon_html;

class EmployeesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with([
                'appointmentPositions.department.parent',
                'appointmentPositions.place',
            ]))
            ->columns([
                ImageColumn::make('employee_image')
                    ->getStateUsing(fn (Employee $record) => $record->employeeImageUrl())
                    ->circular()
                    ->label(''),
                TextColumn::make('name')
                    ->label(__('filament.name'))
                    ->formatStateUsing(function (string $state, Employee $record): string {
                        return $record->name.' '.$record->surname;
                    })
                    ->searchable(['name', 'surname']),

                TextColumn::make('name_eng')
                    ->label(__('filament.name_eng'))
                    ->formatStateUsing(function (string $state, Employee $record): string {
                        return $record->name_eng.' '.$record->surrname_eng;
                    })
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(['name_eng', 'surrname_eng']),
                TextColumn::make('mobile_number')
                    ->label(__('filament.mobile_number_placeholder'))
                    ->formatStateUsing(function (string $state, Employee $record): string {
                        return $record->mobile_number;
                    })
                    ->color('info')
                    ->copyable()
                    ->copyMessage(__('filament.copied'))
                    ->copyMessageDuration(1500)
                    ->searchable(),
                TextColumn::make('personal_number')
                    ->badge()
                    ->label(__('filament.personal_number_short'))
                    ->formatStateUsing(function (string $state, Employee $record): string {
                        return $record->personal_number;
                    })
                    ->color('success')
                    ->copyable()
                    ->copyMessage(__('filament.copied'))
                    ->copyMessageDuration(1500)
                    ->searchable(),
                TextColumn::make('birth_date')
                    ->label(__('filament.birth_date_placeholder'))
                    ->date()
                    ->sortable(),
                TextColumn::make('appointment_positions_department_summary')
                    ->label(__('filament.department_id'))
                    ->width('400px')
                    ->wrap()
                    ->html()
                    ->state(fn (Employee $record): HtmlString => self::appointmentPositionsBadgesHtml($record, 'department', asBadge: false, col_width: 330)),
                TextColumn::make('appointment_positions_type_summary')
                    ->label(__('filament.position_type'))
                    ->html()
                    ->state(fn (Employee $record): HtmlString => self::appointmentPositionsBadgesHtml($record, 'type')),
                TextColumn::make('appointment_positions_place_summary')
                    ->label(__('filament.place_id'))
                    ->html()
                    ->state(fn (Employee $record): HtmlString => self::appointmentPositionsBadgesHtml($record, 'place'))
                    ->description(fn (Employee $record): string => self::appointmentPositionsDateEndDescription($record)),
                TextColumn::make('appointment_positions_status_summary')
                    ->label(__('filament.status'))
                    ->html()
                    ->state(fn (Employee $record): HtmlString => self::appointmentPositionsBadgesHtml($record, 'status')),

                TextColumn::make('positions_count')
                    ->label(__('filament.positions_count'))
                    ->alignCenter()
                    ->icon('heroicon-o-briefcase')
                    ->counts(['appointmentPositions as positions_count'])
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                // TextColumn::make('email')
                //     ->label(__('filament.email'))
                //     ->searchable(),

                TextColumn::make('status')
                    ->label(__('filament.status'))
                    ->badge()
                    ->color(fn (Employee $record): string => $record->status->getColor())
                    ->icon(fn (Employee $record): string => $record->status->getIcon())
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('gender')
                    ->label(__('filament.gender'))
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('citizenship')
                    ->label(__('filament.citizenship'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('education')
                    ->label(__('filament.education'))
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('degree')
                    ->label(__('filament.degree'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('address_details')
                    ->label(__('filament.address'))
                    ->formatStateUsing(function (?array $state): string {
                        if (! is_array($state)) {
                            return '';
                        }

                        $parts = array_filter([
                            $state['address_physical'] ?? null,
                            $state['address_jurisdiction'] ?? null,
                            $state['en_address_physical'] ?? null,
                            $state['en_address_jurisdiction'] ?? null,
                        ]);

                        return implode(' · ', $parts);
                    })
                    ->searchable(query: function (Builder $query, string $search): void {
                        $query->where('address_details', 'like', '%'.$search.'%');
                    })
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->wrap(),
                TextColumn::make('created_at')
                    ->label(__('filament.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('filament.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label(__('filament.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('filament.status'))
                    ->options(EmployeeStatusEnum::class)
                    ->default(EmployeeStatusEnum::ACTIVE->value),
                SelectFilter::make('employee_image')
                    ->label(__('filament.employee_image'))
                    ->options([
                        'with' => __('filament.with_image'),
                        'without' => __('filament.without_image'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'with' => $query->whereHas('media', function (Builder $mediaQuery): void {
                                $mediaQuery->where('collection_name', 'employee_image');
                            }),
                            'without' => $query->whereDoesntHave('media', function (Builder $mediaQuery): void {
                                $mediaQuery->where('collection_name', 'employee_image');
                            }),
                            default => $query,
                        };
                    }),
                ...self::reviewDepartmentFilter(),
            ])
            ->recordActions([
                CreateEmployeeUserAction::make()
                    ->visible(fn (Employee $record): bool => CreateEmployeeUserAction::canCreate($record)),
                ResetEmployeeUserPasswordAction::make()
                    ->visible(fn (Employee $record): bool => ResetEmployeeUserPasswordAction::canReset($record)),
                Filament::getCurrentPanel()?->getId() === 'review'
                    ? ViewAction::make()->label('')
                    : EditAction::make()->label(''),
                RestoreAction::make()
                    ->visible(fn (Employee $record): bool => Filament::getCurrentPanel()?->getId() !== 'review' && $record->trashed()),
            ], RecordActionsPosition::BeforeColumns)
            ->toolbarActions(Filament::getCurrentPanel()?->getId() === 'review' ? [] : [
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc')
            ->filtersFormColumns(2);
    }

    /**
     * Renders each appointment position as a list item (badge or plain text per column).
     */
    private static function appointmentPositionsBadgesHtml(Employee $record, string $column, bool $asBadge = true, int $col_width = 0): HtmlString
    {
        $positions = self::visibleAppointmentPositions($record);

        if ($positions->isEmpty()) {
            return new HtmlString('');
        }

        $listLimit = 1;
        $total = $positions->count();
        $hiddenCount = max(0, $total - $listLimit);

        $items = [];
        foreach ($positions->take($listLimit) as $position) {
            // if department -> show_parent is 1 then show parent name else show department name
            if ($position->department?->show_parent == 1) {
                $parentName = $position->department?->parent?->name;
                $departmentName = $position->department?->name;
                $departmentLabel = $parentName.' &#8594; '.$departmentName;
                $departmentLabelIsHtml = true;
            } else {
                $departmentLabel = $position->department?->name ?? '—';
                $departmentLabelIsHtml = false;
            }
            $placeLabel = $position->place?->name ?? '—';
            $typeLabel = $position->position_type?->getLabel() ?? '';
            $statusLabel = $position->status?->getLabel() ?? '';

            $typeColor = self::filamentBadgeColorKey($position->position_type?->getColor());
            $statusColor = self::filamentBadgeColorKey($position->status?->getColor());
            $contentHtml = match ($column) {
                'department' => $asBadge
                    ? self::filamentBadgeHtml($departmentLabel, 'gray', raw: $departmentLabelIsHtml)
                    : self::filamentTextHtml($departmentLabel, raw: $departmentLabelIsHtml),
                'type' => $asBadge
                    ? self::filamentBadgeHtml($typeLabel, $typeColor)
                    : self::filamentTextHtml($typeLabel),
                'status' => $asBadge
                    ? self::filamentBadgeHtml($statusLabel, $statusColor)
                    : self::filamentTextHtml($statusLabel),
                'place' => $asBadge
                    ? self::filamentBadgeHtml($placeLabel, 'gray')
                    : self::filamentTextHtml($placeLabel),
                default => '',
            };

            $items[] = '<li class="fi-ta-text-item">'.$contentHtml.'</li>';
        }
        $width = $col_width > 0 ? ' style="width: '.$col_width.'px !important;"' : '';
        $html = '<ul class="list-none space-y-1"'.$width.'>'.implode('', $items).'</ul>';

        if ($hiddenCount > 0) {
            $html .= '<p class="fi-ta-text-description mt-1 text-xs">'
                .e(trans_choice('filament-tables::table.columns.text.more_list_items', $hiddenCount))
                .'</p>';
        }

        return new HtmlString($html);
    }

    private static function appointmentPositionsDateEndDescription(Employee $record): string
    {
        $positions = self::visibleAppointmentPositions($record);

        if ($positions->isEmpty()) {
            return '';
        }

        return $positions
            ->take(3)
            ->map(fn ($position): string => $position->date_end?->format('d.m.Y') ?? 'N/A')
            ->implode(' · ');
    }

    /**
     * @return array<int, SelectFilter>
     */
    private static function reviewDepartmentFilter(): array
    {
        if (Filament::getCurrentPanel()?->getId() !== 'review') {
            return [];
        }

        return [
            SelectFilter::make('department')
                ->label(__('filament.department_id'))
                ->relationship(
                    name: 'appointmentPositions.department',
                    titleAttribute: 'name',
                    modifyQueryUsing: fn (Builder $query): Builder => $query
                        ->where('status', DepartmentStatus::ACTIVE->value)
                        ->orderBy('name'),
                )
                ->searchable()
                ->preload(),
        ];
    }

    /**
     * @return Collection<int, Position>
     */
    private static function visibleAppointmentPositions(Employee $record): Collection
    {
        return $record->appointmentPositions;
    }

    /**
     * @param  string|array<string, mixed>|null  $color
     */
    private static function filamentBadgeColorKey(mixed $color): string
    {
        if (is_string($color) && array_key_exists($color, DepartmentBadgeColors::BADGE_COLOR_CLASSES)) {
            return $color;
        }

        return 'gray';
    }

    private static function departmentHierarchyHtml(mixed $position): string
    {
        $parentName = $position->department?->parent?->name;
        $departmentName = $position->department?->name;

        if (! filled($parentName) || ! filled($departmentName)) {
            return e($departmentName ?? $parentName ?? '—');
        }

        $iconHtml = generate_icon_html('heroicon-m-chevron-right', size: IconSize::Small)->toHtml();

        return e($parentName)
            .'<span class="inline-flex shrink-0 items-center mx-0.5 text-gray-400 dark:text-gray-500">'.$iconHtml.'</span>'
            .e($departmentName);
    }

    private static function filamentBadgeHtml(string $label, string $colorKey, bool $raw = false): string
    {
        $classes = DepartmentBadgeColors::BADGE_COLOR_CLASSES[$colorKey]
            ?? DepartmentBadgeColors::BADGE_COLOR_CLASSES['gray'];

        $content = $raw ? $label : e($label);

        return '<span class="fi-badge rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset '.$classes.'">'.$content.'</span>';
    }

    private static function filamentTextHtml(string $label, bool $raw = false): string
    {
        $content = $raw ? $label : e($label);

        return '<span class="text-xs whitespace-normal break-words">'.$content.'</span>';
    }
}
