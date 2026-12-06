<?php

declare(strict_types=1);

namespace App\Filament\Resources\Combos\Pages;

use App\Filament\Resources\Combos\ComboResource;
use App\Models\Combo;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid as InfolistGrid;
use Filament\Schemas\Components\Section as InfolistSection;
use Filament\Schemas\Schema;

class ViewCombo extends ViewRecord
{
    protected static string $resource = ComboResource::class;

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                    InfolistSection::make(__('Basic Information'))
                        ->schema([
                            InfolistGrid::make(2)->schema([
                                TextEntry::make('name')
                                    ->label(__('Name (English)')),
                                TextEntry::make('name_bn')
                                    ->label(__('Name (Bangla)')),
                                TextEntry::make('slug')
                                    ->label(__('Slug')),
                            ]),
                        ]),

                    InfolistSection::make(__('Pricing'))
                        ->schema([
                            InfolistGrid::make(3)->schema([
                                TextEntry::make('combo_price')
                                    ->label(__('Combo Price'))
                                    ->formatStateUsing(fn (?int $state): string => $state !== null ? '৳'.number_format($state / 100, 2) : '—')
                                    ->weight('bold'),
                                TextEntry::make('individual_total_price')
                                    ->label(__('Individual Total'))
                                    ->formatStateUsing(fn (?int $state): string => $state !== null ? '৳'.number_format($state / 100, 2) : '—'),
                                TextEntry::make('savings_percentage')
                                    ->label(__('Savings'))
                                    ->getStateUsing(fn (Combo $record): string => $record->getSavingsPercentage() > 0 ? $record->getSavingsPercentage().'%' : '—')
                                    ->badge()
                                    ->color(fn (string $state): string => $state !== '—' ? 'success' : 'gray'),
                            ]),
                        ]),

                    InfolistSection::make(__('Status & Scheduling'))
                        ->schema([
                            InfolistGrid::make(3)->schema([
                                IconEntry::make('is_active')
                                    ->label(__('Active'))
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle'),
                                IconEntry::make('is_featured')
                                    ->label(__('Featured'))
                                    ->boolean()
                                    ->trueIcon('heroicon-o-star')
                                    ->falseIcon('heroicon-o-x-circle'),
                                TextEntry::make('published_at')
                                    ->label(__('Published At'))
                                    ->dateTime('M d, Y H:i')
                                    ->placeholder('—'),
                                TextEntry::make('promo_starts_at')
                                    ->label(__('Promo Starts'))
                                    ->dateTime('M d, Y H:i')
                                    ->placeholder('—'),
                                TextEntry::make('promo_ends_at')
                                    ->label(__('Promo Ends'))
                                    ->dateTime('M d, Y H:i')
                                    ->placeholder('—'),
                            ]),
                        ]),

                    InfolistSection::make(__('Combo Items'))
                        ->schema([
                            RepeatableEntry::make('items')
                                ->label('')
                                ->schema([
                                    InfolistGrid::make(3)->schema([
                                        TextEntry::make('product.name')
                                            ->label('Product')
                                            ->placeholder('—'),
                                        TextEntry::make('variant.sku')
                                            ->label(__('Variant'))
                                            ->placeholder(__('Default')),
                                        TextEntry::make('quantity')
                                            ->label(__('Qty')),
                                    ]),
                                ]),
                        ]),
            ]);
    }
}
