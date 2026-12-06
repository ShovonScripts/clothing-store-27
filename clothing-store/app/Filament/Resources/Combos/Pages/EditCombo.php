<?php

declare(strict_types=1);

namespace App\Filament\Resources\Combos\Pages;

use App\Filament\Resources\Combos\ComboResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCombo extends EditRecord
{
    protected static string $resource = ComboResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['combo_price'] = filled($data['combo_price'] ?? null)
            ? round((float) $data['combo_price'] / 100, 2)
            : 0;
        $data['individual_total_price'] = filled($data['individual_total_price'] ?? null)
            ? round((float) $data['individual_total_price'] / 100, 2)
            : 0;
        $data['savings_amount'] = filled($data['savings_amount'] ?? null)
            ? round((float) $data['savings_amount'] / 100, 2)
            : 0;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $comboPrice = (int) round((float) ($data['combo_price'] ?? 0) * 100);
        $individualTotal = (int) round((float) ($data['individual_total_price'] ?? 0) * 100);

        $data['combo_price'] = $comboPrice;
        $data['individual_total_price'] = $individualTotal;
        $data['savings_amount'] = max(0, $individualTotal - $comboPrice);

        if (($data['is_active'] ?? false) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
