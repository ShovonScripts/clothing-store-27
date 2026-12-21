<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\ImageOptimizer;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (Product $record): bool => OrderItem::where('product_id', $record->id)->exists())
                ->tooltip(fn (Product $record): ?string => OrderItem::where('product_id', $record->id)->exists()
                    ? __('Products with existing orders cannot be deleted. Deactivate it instead.')
                    : null),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var Product $product */
        $product = $this->record;

        $data['price'] = isset($data['price']) ? round((float) $data['price'] / 100, 2) : 0;
        $data['compare_at_price'] = filled($data['compare_at_price'] ?? null)
            ? round((float) $data['compare_at_price'] / 100, 2)
            : null;
        $data['cost_price'] = filled($data['cost_price'] ?? null)
            ? round((float) $data['cost_price'] / 100, 2)
            : null;

        $data['variants'] = $product->variants()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (ProductVariant $variant): array => [
                'id' => $variant->id,
                'size' => $variant->size,
                'color_id' => $variant->color_id,
                'price' => $variant->price !== null ? round((float) $variant->price / 100, 2) : null,
                'stock' => $variant->stock,
                'sku' => $variant->sku,
                'is_active' => $variant->is_active,
            ])
            ->all();

        $galleryMedia = $product->getMedia('gallery')
            ->filter(fn (Media $media): bool => $media->getPathRelativeToRoot() !== '' && Storage::disk('public')->exists($media->getPathRelativeToRoot()))
            ->values();

        $data['gallery'] = $galleryMedia
            ->map(fn (Media $media): string => $media->getPathRelativeToRoot())
            ->all();

        $data['gallery_tags'] = $galleryMedia
            ->map(fn (Media $media): array => [
                'media_id' => $media->id,
                'preview_url' => $media->getUrl('thumb') ?: $media->getUrl(),
                'color_id' => $media->getCustomProperty('color_id'),
                'size' => $media->getCustomProperty('size'),
            ])
            ->all();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        /** @var Product $record */
        $variantsData = $data['variants'] ?? [];
        $galleryPaths = $data['gallery'] ?? [];
        $galleryTags = $data['gallery_tags'] ?? [];
        unset($data['variants'], $data['gallery'], $data['gallery_tags']);

        $combinations = [];
        foreach ($variantsData as $variantData) {
            if (blank($variantData['size'] ?? null) || blank($variantData['color_id'] ?? null)) {
                throw ValidationException::withMessages([
                    'data.variants' => __('Each variant needs both a size and a color.'),
                ]);
            }

            $combination = $variantData['color_id'].':'.$variantData['size'];
            if (isset($combinations[$combination])) {
                throw ValidationException::withMessages([
                    'data.variants' => __('Each size and color combination can only be added once.'),
                ]);
            }
            $combinations[$combination] = true;
        }

        $data['price'] = (int) round((float) ($data['price'] ?? 0) * 100);
        $data['compare_at_price'] = filled($data['compare_at_price'] ?? null)
            ? (int) round((float) $data['compare_at_price'] * 100)
            : null;
        $data['cost_price'] = filled($data['cost_price'] ?? null)
            ? (int) round((float) $data['cost_price'] * 100)
            : null;

        return DB::transaction(function () use ($record, $data, $variantsData, $galleryPaths, $galleryTags): Product {
            $record->update($data);

            $keptVariantIds = [];

            foreach ($variantsData as $index => $variantData) {
                $variantId = isset($variantData['id']) ? (int) $variantData['id'] : null;
                $variantSku = trim((string) ($variantData['sku'] ?? ''));

                $skuExists = ProductVariant::query()
                    ->where('sku', $variantSku)
                    ->when($variantId, fn ($q) => $q->whereKeyNot($variantId))
                    ->exists();

                if ($variantSku !== '' && $skuExists) {
                    throw ValidationException::withMessages([
                        'data.variants' => __('That variant SKU is already in use. Enter a unique SKU or leave it blank to generate one.'),
                    ]);
                }

                $payload = [
                    'product_id' => $record->id,
                    'size' => $variantData['size'],
                    'color_id' => $variantData['color_id'],
                    'stock' => (int) ($variantData['stock'] ?? 0),
                    'price' => filled($variantData['price'] ?? null)
                        ? (int) round((float) $variantData['price'] * 100)
                        : null,
                    'is_active' => (bool) ($variantData['is_active'] ?? true),
                    'sort_order' => $index,
                ];

                if ($variantId) {
                    $existing = ProductVariant::where('product_id', $record->id)->find($variantId);
                    if ($existing) {
                        $payload['sku'] = $variantSku !== '' ? $variantSku : $existing->sku;
                        $existing->update($payload);
                        $keptVariantIds[] = $existing->id;

                        continue;
                    }
                }

                $payload['sku'] = $variantSku !== ''
                    ? $variantSku
                    : $this->generateVariantSku($record, $variantData);
                $payload['low_stock_threshold'] = $variantData['low_stock_threshold'] ?? 5;

                $created = ProductVariant::create($payload);
                $keptVariantIds[] = $created->id;
            }

            // Safely remove or deactivate omitted variants
            $removedVariants = ProductVariant::where('product_id', $record->id)
                ->when(! empty($keptVariantIds), fn ($q) => $q->whereNotIn('id', $keptVariantIds))
                ->get();

            foreach ($removedVariants as $removed) {
                if (OrderItem::where('variant_id', $removed->id)->exists()) {
                    $removed->update(['is_active' => false, 'stock' => 0]);
                } else {
                    $removed->delete();
                }
            }

            $existingMedia = $record->getMedia('gallery');
            $existingMediaByPath = $existingMedia->keyBy(
                fn (Media $media): string => $media->getPathRelativeToRoot()
            );

            $keptPaths = array_values(array_filter(
                array_map(static fn (mixed $path): string => is_string($path) ? $path : '', $galleryPaths),
                static fn (string $path): bool => $path !== ''
            ));

            // Validate every new image exists BEFORE deleting any existing media on disk.
            foreach ($keptPaths as $galleryPath) {
                if ($existingMediaByPath->has($galleryPath)) {
                    continue;
                }

                if (! Storage::disk('public')->exists($galleryPath)) {
                    throw ValidationException::withMessages([
                        'data.gallery' => __('One of the selected product images could not be found. Please upload it again.'),
                    ]);
                }
            }

            $orderedMediaIds = [];
            $optimizer = app(ImageOptimizer::class);

            foreach ($keptPaths as $galleryPath) {
                if ($existingMediaByPath->has($galleryPath)) {
                    $orderedMediaIds[] = $existingMediaByPath->get($galleryPath)->id;

                    continue;
                }

                $optimizedPath = $optimizer->optimizeToJpeg($galleryPath, 'public', 1600, 358400);

                $added = $record
                    ->addMediaFromDisk($optimizedPath, 'public')
                    ->toMediaCollection('gallery');

                $orderedMediaIds[] = $added->id;
            }

            foreach ($existingMedia as $media) {
                if (! in_array($media->getPathRelativeToRoot(), $keptPaths, true)) {
                    $media->delete();
                }
            }

            if (! empty($orderedMediaIds)) {
                Media::setNewOrder($orderedMediaIds);
            }

            $tagsByMediaId = collect($galleryTags)
                ->filter(fn (mixed $item): bool => is_array($item) && filled($item['media_id'] ?? null))
                ->keyBy(fn (array $item): int => (int) $item['media_id']);

            if ($tagsByMediaId->isNotEmpty()) {
                $record->unsetRelation('media');
                $record->getMedia('gallery')->each(function (Media $media) use ($tagsByMediaId): void {
                    $tag = $tagsByMediaId->get($media->id);
                    if (! $tag) {
                        return;
                    }

                    $colorId = filled($tag['color_id'] ?? null) ? (int) $tag['color_id'] : null;
                    $size = filled($tag['size'] ?? null) ? (string) $tag['size'] : null;

                    $media->setCustomProperty('color_id', $colorId);
                    $media->setCustomProperty('size', $size);
                    $media->save();
                });
            }

            return $record->refresh();
        });
    }

    protected function afterSave(): void
    {
        /** @var Product $product */
        $product = $this->record->refresh();
        $galleryMedia = $product->getMedia('gallery')
            ->filter(fn (Media $media): bool => $media->getPathRelativeToRoot() !== '' && Storage::disk('public')->exists($media->getPathRelativeToRoot()))
            ->values();

        // Sync both gallery paths and tags so a subsequent Save doesn't reference
        // the old pre-move upload path and accidentally delete the saved media.
        $this->data['gallery'] = $galleryMedia
            ->map(fn (Media $media): string => $media->getPathRelativeToRoot())
            ->all();

        $this->data['gallery_tags'] = $galleryMedia
            ->map(fn (Media $media): array => [
                'media_id' => $media->id,
                'preview_url' => $media->getUrl('thumb') ?: $media->getUrl(),
                'color_id' => $media->getCustomProperty('color_id'),
                'size' => $media->getCustomProperty('size'),
            ])
            ->all();
    }

    private function generateVariantSku(Product $product, array $variantData): string
    {
        $productCode = Str::upper(Str::slug($product->sku ?: $product->slug));
        $productCode = $productCode !== '' ? $productCode : 'PRODUCT-'.$product->getKey();
        $sizeCode = Str::upper(Str::slug((string) $variantData['size']));
        $baseSku = $productCode.'-C'.$variantData['color_id'].'-'.$sizeCode;
        $sku = $baseSku;
        $suffix = 2;

        while (ProductVariant::query()->where('sku', $sku)->exists()) {
            $sku = $baseSku.'-'.$suffix++;
        }

        return $sku;
    }
}
