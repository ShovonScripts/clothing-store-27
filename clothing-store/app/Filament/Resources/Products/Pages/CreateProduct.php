<?php

declare(strict_types=1);

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\ImageOptimizer;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $variantsData = $data['variants'] ?? [];
        $galleryPaths = $data['gallery'] ?? [];
        unset($data['variants'], $data['gallery']);

        $data['price'] = (int) round((float) ($data['price'] ?? 0) * 100);
        $data['compare_at_price'] = filled($data['compare_at_price'] ?? null)
            ? (int) round((float) $data['compare_at_price'] * 100)
            : null;
        $data['cost_price'] = filled($data['cost_price'] ?? null)
            ? (int) round((float) $data['cost_price'] * 100)
            : null;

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

        return DB::transaction(function () use ($data, $variantsData, $galleryPaths): Product {
            $product = Product::create($data);

            foreach ($variantsData as $variantData) {
                $variantSku = trim((string) ($variantData['sku'] ?? ''));
                if ($variantSku !== '' && ProductVariant::query()->where('sku', $variantSku)->exists()) {
                    throw ValidationException::withMessages([
                        'data.variants' => __('That variant SKU is already in use. Enter a unique SKU or leave it blank to generate one.'),
                    ]);
                }

                $variantSku = $variantSku !== ''
                    ? $variantSku
                    : $this->generateVariantSku($product, $variantData);

                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $variantData['size'],
                    'color_id' => $variantData['color_id'],
                    'stock' => (int) ($variantData['stock'] ?? 0),
                    'price' => filled($variantData['price'] ?? null)
                        ? (int) round((float) $variantData['price'] * 100)
                        : null,
                    'sku' => $variantSku,
                    'low_stock_threshold' => $variantData['low_stock_threshold'] ?? 5,
                    'is_active' => $variantData['is_active'] ?? true,
                    'sort_order' => $variantData['sort_order'] ?? 0,
                ]);
            }

            $optimizer = app(ImageOptimizer::class);

            foreach ($galleryPaths as $galleryPath) {
                if (! Storage::disk('public')->exists($galleryPath)) {
                    throw ValidationException::withMessages([
                        'data.gallery' => __('One of the selected product images could not be found. Please upload it again.'),
                    ]);
                }

                $optimizedPath = $optimizer->optimizeToJpeg($galleryPath, 'public', 1600, 358400);

                $product
                    ->addMediaFromDisk($optimizedPath, 'public')
                    ->toMediaCollection('gallery');
            }

            return $product;
        });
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
