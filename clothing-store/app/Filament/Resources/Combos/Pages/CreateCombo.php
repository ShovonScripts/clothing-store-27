<?php

declare(strict_types=1);

namespace App\Filament\Resources\Combos\Pages;

use App\Filament\Resources\Combos\ComboResource;
use App\Models\Offer;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateCombo extends CreateRecord
{
    protected static string $resource = ComboResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('Create Another'))
                ->icon('heroicon-o-plus'),
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $comboPrice = (int) round((float) ($data['combo_price'] ?? 0) * 100);
        $individualTotal = (int) round((float) ($data['individual_total_price'] ?? 0) * 100);

        $data['combo_price'] = $comboPrice;
        $data['individual_total_price'] = $individualTotal;
        $data['savings_amount'] = max(0, $individualTotal - $comboPrice);

        if (($data['is_active'] ?? false) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if (empty($data['offer_id'])) {
            $offerSlug = Str::slug((string) ($data['slug'] ?? $data['name'] ?? 'combo')).'-offer-'.Str::lower(Str::random(4));

            $offer = Offer::create([
                'name' => $data['name'],
                'name_bn' => $data['name_bn'] ?? null,
                'slug' => $offerSlug,
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'regular_price' => $individualTotal > 0 ? $individualTotal : $comboPrice,
                'offer_price' => $comboPrice,
                'is_active' => (bool) ($data['is_active'] ?? false),
                'is_featured' => (bool) ($data['is_featured'] ?? false),
                'is_combo' => true,
                'published_at' => $data['published_at'] ?? null,
                'promo_starts_at' => $data['promo_starts_at'] ?? null,
                'promo_ends_at' => $data['promo_ends_at'] ?? null,
                'sort_order' => (int) ($data['sort_order'] ?? 0),
            ]);

            $data['offer_id'] = $offer->id;
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
