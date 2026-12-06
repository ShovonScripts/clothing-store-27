<?php

declare(strict_types=1);

namespace App\Filament\Resources\Offers\Pages;

use App\Filament\Resources\Offers\OfferResource;
use App\Models\Offer;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EditOffer extends EditRecord
{
    protected static string $resource = OfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['regular_price'] = filled($data['regular_price'] ?? null)
            ? round((float) $data['regular_price'] / 100, 2)
            : null;
        $data['offer_price'] = filled($data['offer_price'] ?? null)
            ? round((float) $data['offer_price'] / 100, 2)
            : null;
        $data['cost_price'] = filled($data['cost_price'] ?? null)
            ? round((float) $data['cost_price'] / 100, 2)
            : null;
        $data['gallery'] = [];

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var Offer $record */
        $galleryPaths = $data['gallery'] ?? [];
        unset($data['gallery']);

        $data['regular_price'] = filled($data['regular_price'] ?? null)
            ? (int) round((float) $data['regular_price'] * 100)
            : null;
        $data['offer_price'] = filled($data['offer_price'] ?? null)
            ? (int) round((float) $data['offer_price'] * 100)
            : null;
        $data['cost_price'] = filled($data['cost_price'] ?? null)
            ? (int) round((float) $data['cost_price'] * 100)
            : null;

        if (($data['is_active'] ?? false) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return DB::transaction(function () use ($record, $data, $galleryPaths): Offer {
            $record->update($data);

            foreach ($galleryPaths as $path) {
                if (is_string($path) && Storage::disk('public')->exists($path)) {
                    $record->addMediaFromDisk($path, 'public')->toMediaCollection('gallery');
                }
            }

            return $record->refresh();
        });
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
