<?php

declare(strict_types=1);

namespace App\Filament\Resources\Banners\Tables;

use App\Models\Banner;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class BannersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label(__('Image'))
                    ->disk('public')
                    ->imageWidth(104)
                    ->imageHeight(52)
                    ->defaultImageUrl(asset('images/placeholder.svg'))
                    ->extraImgAttributes(['class' => 'object-cover']),

                TextColumn::make('title')
                    ->label(__('Title'))
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn (Banner $record): ?string => $record->button_link ? '→ '.$record->button_link : null)
                    ->limit(36),

                TextColumn::make('placement')
                    ->label(__('Type / Placement'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'home_primary', 'hero' => 'info',
                        'home_support_1', 'home_support_2' => 'primary',
                        'popup' => 'danger',
                        'shop_top' => 'success',
                        'home_mid', 'home_bottom' => 'warning',
                        'facebook_cta' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => Banner::placementLabel($state)),

                TextColumn::make('schedule_status')
                    ->label(__('Status'))
                    ->getStateUsing(fn (Banner $record): string => match ($record->getScheduleStatus()) {
                        'live' => __('Live'),
                        'scheduled' => __('Scheduled'),
                        'expired' => __('Expired'),
                        default => __('Inactive'),
                    })
                    ->badge()
                    ->color(fn (Banner $record): string => match ($record->getScheduleStatus()) {
                        'live' => 'success',
                        'scheduled' => 'info',
                        'expired' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('sort_order')
                    ->label(__('Sort'))
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('starts_at')
                    ->label(__('Starts'))
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('ends_at')
                    ->label(__('Ends'))
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order', 'asc')
            ->striped()
            ->filters([
                SelectFilter::make('placement')
                    ->label(__('Placement'))
                    ->options(Banner::PLACEMENT_OPTIONS),

                SelectFilter::make('is_active')
                    ->label(__('Active'))
                    ->options([
                        '1' => __('Active'),
                        '0' => __('Inactive'),
                    ]),
            ])
            ->recordActions([
                Action::make('toggle_active')
                    ->label('')
                    ->tooltip(fn (Banner $record): string => $record->is_active ? __('Deactivate banner') : __('Activate banner'))
                    ->icon(fn (Banner $record) => $record->is_active ? Heroicon::OutlinedPauseCircle : Heroicon::OutlinedPlayCircle)
                    ->color(fn (Banner $record): string => $record->is_active ? 'warning' : 'success')
                    ->action(function (Banner $record): void {
                        $record->update(['is_active' => ! $record->is_active]);
                        Notification::make()
                            ->title($record->is_active ? __('Banner activated') : __('Banner deactivated'))
                            ->success()
                            ->send();
                    }),

                EditAction::make()
                    ->label('')
                    ->tooltip(__('Edit banner')),

                DeleteAction::make()
                    ->label('')
                    ->tooltip(__('Delete banner')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_activate')
                        ->label(__('Activate Selected'))
                        ->icon(Heroicon::OutlinedPlayCircle)
                        ->color('success')
                        ->action(function (Collection $records): void {
                            $records->each->update(['is_active' => true]);
                            Notification::make()->title(__(':count banners activated', ['count' => $records->count()]))->success()->send();
                        }),

                    BulkAction::make('bulk_deactivate')
                        ->label(__('Deactivate Selected'))
                        ->icon(Heroicon::OutlinedPauseCircle)
                        ->color('warning')
                        ->action(function (Collection $records): void {
                            $records->each->update(['is_active' => false]);
                            Notification::make()->title(__(':count banners deactivated', ['count' => $records->count()]))->warning()->send();
                        }),
                ]),
            ])
            ->emptyStateHeading(__('No banners yet'))
            ->emptyStateDescription(__('Create homepage hero banners, pop-up banners, shop top banners, or custom promo banners right here.'))
            ->emptyStateIcon(Heroicon::OutlinedPhoto);
    }
}
