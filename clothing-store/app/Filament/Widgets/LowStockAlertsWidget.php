<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\ProductVariant;
use App\Services\SettingsService;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockAlertsWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected static ?string $heading = 'Low Stock Alerts';

    protected static ?string $subheading = 'Variants at or below threshold';

    protected int|string|array $columnSpan = ['lg' => 2];

    public function table(Table $table): Table
    {
        $threshold = app(SettingsService::class)->lowStockThreshold();

        return $table
            ->query(
                ProductVariant::query()
                    ->where('is_active', true)
                    ->where('stock', '<=', $threshold)
                    ->where('stock', '>', 0)
                    ->with('product:id,name,slug', 'color:id,name')
                    ->orderBy('stock')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->weight('medium')
                    ->url(fn ($record): string => route('filament.admin.resources.products.edit', $record->product_id))
                    ->limit(30),

                TextColumn::make('variant_label')
                    ->label('Variant')
                    ->formatStateUsing(fn ($state, $record): string => "Size: {$record->size}".($record->color ? ", Color: {$record->color->name}" : '')),

                TextColumn::make('stock')
                    ->label('Stock')
                    ->badge()
                    ->color(fn (int $state): string => $state <= 2 ? 'danger' : 'warning')
                    ->formatStateUsing(fn (int $state): string => "{$state} left")
                    ->alignCenter(),

                TextColumn::make('price')
                    ->label('Price')
                    ->formatStateUsing(fn (int $state): string => "\u{09F3} ".number_format($state / 100, 2))
                    ->alignEnd(),
            ])
            ->defaultSort('stock', 'asc')
            ->paginated(false)
            ->emptyStateHeading('Stock looks good!')
            ->emptyStateDescription('All variants have healthy stock levels.')
            ->emptyStateIcon('heroicon-o-check-circle')
            ->headerActions([
                Action::make('view_all_products')
                    ->label('Manage Products')
                    ->url(route('filament.admin.resources.products.index'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('primary'),
            ]);
    }
}
