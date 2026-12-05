<?php

declare(strict_types=1);

namespace App\Filament\Resources\Offers\Pages;

use App\Filament\Resources\Offers\OfferResource;
use App\Models\Offer;
use Filament\Infolists\Components\Grid as InfolistGrid;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\Split;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;

class ViewOffer extends ViewRecord
{
    protected static string $resource = OfferResource::class;

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Split::make([
                    InfolistSection::make(__('Basic Information'))
                        ->schema([
                            InfolistGrid::make(2)->schema([
                                TextEntry::make('name')
                                    ->label(__('Name (English)')),
                                TextEntry::make('name_bn')
                                    ->label(__('Name (Bangla)')),
                                TextEntry::make('slug')
                                    ->label(__('Slug')),
                                TextEntry::make('category.name')
                                    ->label(__('Category')),
                                TextEntry::make('type')
                                    ->label(__('Type'))
                                    ->getStateUsing(fn (Offer $record) => $record->is_combo ? __('Combo') : __('Product'))
                                    ->badge()
                                    ->colors([
                                        'info' => 'Combo',
                                        'success' => 'Product',
                                    ]),
                                TextEntry::make('sort_order')
                                    ->label(__('Sort Order'))
                                    ->numeric(),
                            ]),
                        ]),

                    InfolistSection::make(__('Pricing'))
                        ->schema([
                            InfolistGrid::make(3)->schema([
                                TextEntry::make('regular_price')
                                    ->label(__('Regular Price'))
                                    ->money('BDT', locale: 'bn'),
                                TextEntry::make('offer_price')
                                    ->label(__('Offer Price'))
                                    ->money('BDT', locale: 'bn')
                                    ->weight('bold'),
                                TextEntry::make('discount_percentage')
                                    ->label(__('Discount'))
                                    ->getStateUsing(fn (Offer $record) => $record->getDiscountPercentage() > 0 ? $record->getDiscountPercentage().'%' : '—')
                                    ->badge()
                                    ->colors([
                                        'success' => fn ($state) => (int) str_replace('%', '', $state) > 0,
                                        'gray' => fn ($state) => $state === '—',
                                    ]),
                            ]),
                        ]),

                    InfolistSection::make(__('Status & Scheduling'))
                        ->schema([
                            InfolistGrid::make(3)->schema([
                                TextEntry::make('is_active')
                                    ->label(__('Active'))
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle'),
                                TextEntry::make('is_featured')
                                    ->label(__('Featured'))
                                    ->boolean()
                                    ->trueIcon('heroicon-o-star')
                                    ->falseIcon('heroicon-o-x-circle'),
                                TextEntry::make('is_combo')
                                    ->label(__('Is Combo'))
                                    ->boolean()
                                    ->trueIcon('heroicon-o-gift')
                                    ->falseIcon('heroicon-o-x-circle'),
                                TextEntry::make('is_featured')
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

                    InfolistSection::make(__('Media'))
                        ->schema([
                            ImageEntry::make('gallery')
                                ->label(__('Gallery'))
                                ->collection('gallery')
                                ->multiple()
                                ->columns(4)
                                ->size(100),
                        ]),

                    InfolistSection::make(__('SEO'))
                        ->schema([
                            InfolistGrid::make(2)->schema([
                                TextEntry::make('meta_title')
                                    ->label(__('Meta Title'))
                                    ->limit(60),
                                TextEntry::make('meta_description')
                                    ->label(__('Meta Description'))
                                    ->limit(160),
                                TextEntry::make('meta_keywords')
                                    ->label(__('Meta Keywords'))
                                    ->columnSpanFull(),
                            ]),
                        ]),
                ])
                    ->columnSpan(3),
            ]);
    }
}
