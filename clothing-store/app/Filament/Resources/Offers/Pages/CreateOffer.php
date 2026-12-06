<?php

declare(strict_types=1);

namespace App\Filament\Resources\Offers\Pages;

use App\Filament\Resources\Offers\OfferResource;
use App\Models\Offer;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CreateOffer extends CreateRecord
{
    protected static string $resource = OfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('Create Another'))
                ->icon('heroicon-o-plus'),
        ];
    }

    protected function handleRecordCreation(array $data): Model
    {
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

        return DB::transaction(function () use ($data, $galleryPaths): Offer {
            $offer = Offer::create($data);

            foreach ($galleryPaths as $path) {
                if (is_string($path) && Storage::disk('public')->exists($path)) {
                    $offer->addMediaFromDisk($path, 'public')->toMediaCollection('gallery');
                }
            }

            return $offer;
        });
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
