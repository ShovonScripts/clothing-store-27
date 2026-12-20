<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SizeChart;
use Illuminate\Database\Seeder;

class RMFashionCatalogueSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure core taxonomy exists first
        $this->call([
            CategorySeeder::class,
            ColorSeeder::class,
            SizeChartSeeder::class,
        ]);

        // Add denim & winter shade colors idempotently
        $extraColors = [
            ['name' => 'Dark Blue', 'name_bn' => 'ডার্ক ব্লু', 'hex' => '#1F3A5F', 'sort_order' => 12],
            ['name' => 'Medium Blue', 'name_bn' => 'মিডিয়াম ব্লু', 'hex' => '#4A77A8', 'sort_order' => 13],
            ['name' => 'Light Camel', 'name_bn' => 'লাইট ক্যামেল', 'hex' => '#C9A982', 'sort_order' => 14],
        ];

        foreach ($extraColors as $color) {
            Color::updateOrInsert(['name' => $color['name']], $color);
        }

        $colors = Color::query()->pluck('id', 'name');
        $categories = Category::query()->pluck('id', 'slug');
        $fallbackCategoryId = Category::query()->value('id');
        $sizeCharts = SizeChart::query()->pluck('id', 'name');

        $findChart = function (array $keywords) use ($sizeCharts): ?int {
            foreach ($sizeCharts as $name => $id) {
                $lower = strtolower($name);
                foreach ($keywords as $keyword) {
                    if (str_contains($lower, $keyword)) {
                        return (int) $id;
                    }
                }
            }

            return null;
        };

        $jeansChartId = $findChart(['jean', 'pant', 'trouser', 'bottom', 'chino']);
        $topChartId = $findChart(['shirt', 't-shirt', 'hoodie', 'jacket', 'top']);

        $products = [
            // --- A. Denim & Bottoms Collection ---
            [
                'name' => 'American Eagle Denim Jeans',
                'name_bn' => 'আমেরিকান ঈগল ডেনিম জিন্স',
                'slug' => 'american-eagle-denim-jeans',
                'sku' => 'RM-AE-DNM',
                'category_slug' => 'jeans',
                'brand' => 'American Eagle',
                'price' => 100000,
                'compare_at_price' => 155000,
                'fabric' => 'Denim Cotton (2% Stretch — subject to final confirmation)',
                'fit' => 'Slim-Straight Everyday Fit',
                'care' => 'Wash inside out with mild detergent in cold water. Do not bleach. Dry in shade.',
                'sizes' => ['30', '32', '34', '36', '38', '40'],
                'colors' => ['Dark Blue', 'Black'],
                'stock_range' => [8, 16],
                'low_stock_threshold' => 5,
                'is_featured' => true,
                'is_new' => true,
                'size_chart_id' => $jeansChartId,
                'short_description' => 'Popular casual American Eagle denim crafted from durable denim cotton with 100% colour guarantee and 6-month guarantee.',
                'guarantee' => [
                    '100% Colour Guarantee',
                    '6-Month Money-back Guarantee (terms apply)',
                ],
                'meta_title' => 'American Eagle Denim Jeans — R M Fashion House',
                'meta_description' => 'Shop American Eagle Denim Jeans (Waist 30–40) in Bangladesh at ৳1,000. Denim cotton, 100% colour guarantee, 6-month guarantee.',
            ],
            [
                'name' => 'Woodland Denim Jeans',
                'name_bn' => 'উডল্যান্ড ডেনিম জিন্স',
                'slug' => 'woodland-denim-jeans',
                'sku' => 'RM-WL-DNM',
                'category_slug' => 'jeans',
                'brand' => 'Woodland',
                'price' => 149000,
                'compare_at_price' => 329000,
                'fabric' => 'Premium Denim Cotton (2% Stretch — subject to final confirmation)',
                'fit' => 'Regular Straight Fit',
                'care' => 'Wash inside out in cold water. Avoid tumble drying. Iron on medium heat if needed.',
                'sizes' => ['30', '32', '34', '36', '38', '40'],
                'colors' => ['Dark Blue', 'Charcoal'],
                'stock_range' => [7, 14],
                'low_stock_threshold' => 5,
                'is_featured' => true,
                'is_new' => true,
                'size_chart_id' => $jeansChartId,
                'short_description' => 'Premium Woodland denim jeans in Waist 30–40. Regular retail ৳3,290 — now ৳1,490 with 100% colour guarantee.',
                'guarantee' => [
                    '100% Colour Guarantee',
                    '6-Month Money-back Guarantee (terms apply)',
                ],
                'meta_title' => 'Woodland Denim Jeans — R M Fashion House',
                'meta_description' => 'Premium Woodland Denim Jeans (Waist 30–40) at ৳1,490 (Regular ৳3,290). 100% colour guarantee & 6-month guarantee.',
            ],
            [
                'name' => 'Nostrum Denim Jeans',
                'name_bn' => 'নস্ট্রাম ডেনিম জিন্স',
                'slug' => 'nostrum-denim-jeans',
                'sku' => 'RM-NS-DNM',
                'category_slug' => 'jeans',
                'brand' => 'Nostrum',
                'price' => 169000,
                'compare_at_price' => 369000,
                'fabric' => 'Heavyweight Denim Cotton (2% Stretch — subject to final confirmation)',
                'fit' => 'Tailored Straight Fit',
                'care' => 'Cold gentle wash inside out. Wash dark colours separately. Line dry in shade.',
                'sizes' => ['30', '32', '34', '36', '38', '40'],
                'colors' => ['Medium Blue', 'Black'],
                'stock_range' => [6, 12],
                'low_stock_threshold' => 5,
                'is_featured' => true,
                'is_new' => true,
                'size_chart_id' => $jeansChartId,
                'short_description' => 'Top-tier Nostrum Denim Jeans with refined finish and lasting colour. Waist 30–40, offer price ৳1,690 (Regular ৳3,690).',
                'guarantee' => [
                    '100% Colour Guarantee',
                    '6-Month Money-back Guarantee (terms apply)',
                ],
                'meta_title' => 'Nostrum Denim Jeans — R M Fashion House',
                'meta_description' => 'Buy Nostrum Denim Jeans (Waist 30–40) in Bangladesh at ৳1,690 (Regular ৳3,690). 100% colour guarantee & 6-month guarantee.',
            ],
            [
                'name' => 'Kingfisher Denim Jeans',
                'name_bn' => 'কিংফিশার ডেনিম জিন্স',
                'slug' => 'kingfisher-denim-jeans',
                'sku' => 'RM-KF-DNM',
                'category_slug' => 'jeans',
                'brand' => 'Kingfisher',
                'price' => 99000,
                'compare_at_price' => 169000,
                'fabric' => 'Denim Cotton (2% Stretch — subject to final confirmation)',
                'fit' => 'Comfortable Everyday Fit',
                'care' => 'Machine wash cold inside out. Do not use harsh bleach. Dry naturally in shade.',
                'sizes' => ['30', '32', '34', '36', '38', '40'],
                'colors' => ['Medium Blue', 'Navy'],
                'stock_range' => [10, 18],
                'low_stock_threshold' => 5,
                'is_featured' => false,
                'is_new' => true,
                'size_chart_id' => $jeansChartId,
                'short_description' => 'Value-packed Kingfisher denim jeans built for daily comfort. Waist 30–40 at just ৳990 with 100% colour guarantee.',
                'guarantee' => [
                    '100% Colour Guarantee',
                    '6-Month Money-back Guarantee (terms apply)',
                ],
                'meta_title' => 'Kingfisher Denim Jeans — R M Fashion House',
                'meta_description' => 'Budget-friendly Kingfisher Denim Jeans (Waist 30–40) at ৳990. Denim cotton with 100% colour guarantee & 6-month guarantee.',
            ],
            [
                'name' => 'Tommy Jeans Medium Wash',
                'name_bn' => 'টমি জিন্স মিডিয়াম ওয়াশ',
                'slug' => 'tommy-jeans-medium-wash',
                'sku' => 'RM-TJ-MW',
                'category_slug' => 'jeans',
                'brand' => 'Tommy Jeans',
                'price' => 100000,
                'compare_at_price' => 150000,
                'fabric' => 'Medium Wash Denim Cotton',
                'fit' => 'Classic Straight Fit',
                'care' => 'Cold wash inside out. Do not bleach. Hang dry away from direct sunlight.',
                'sizes' => ['30', '32', '34', '36', '38', '40'],
                'colors' => ['Medium Blue'],
                'stock_range' => [8, 15],
                'low_stock_threshold' => 5,
                'is_featured' => false,
                'is_new' => false,
                'size_chart_id' => $jeansChartId,
                'short_description' => 'Timeless medium-wash Tommy Jeans denim suited for casual outings, office Fridays, and everyday wear.',
                'guarantee' => [],
                'meta_title' => 'Tommy Jeans Medium Wash — R M Fashion House',
                'meta_description' => 'Shop Tommy Jeans Medium Wash (Waist 30–40) at ৳1,000. Nationwide delivery with COD & bKash.',
            ],
            [
                'name' => "Levi's Gabardine Twill Chino",
                'name_bn' => 'লিভাইস গ্যাবার্ডিন টুইল চিনো',
                'slug' => 'levis-gabardine-twill-chino',
                'sku' => 'RM-LV-CHINO',
                'category_slug' => 'trousers-chinos',
                'brand' => "Levi's",
                'price' => 125000,
                'compare_at_price' => 155000,
                'fabric' => 'Gabardine Twill Cotton',
                'fit' => 'Smart Tapered Fit',
                'care' => 'Machine wash cold with similar colours. Low heat iron.',
                'sizes' => ['30', '32', '34', '36', '38', '40'],
                'colors' => ['Beige', 'Olive', 'Navy'],
                'stock_range' => [7, 14],
                'low_stock_threshold' => 5,
                'is_featured' => false,
                'is_new' => false,
                'size_chart_id' => $jeansChartId,
                'short_description' => 'Clean gabardine twill chino trousers ideal for smart-casual styling. Pairs effortlessly with shirts and polos.',
                'guarantee' => [],
                'meta_title' => "Levi's Gabardine Twill Chino — R M Fashion House",
                'meta_description' => "Smart Levi's Gabardine Twill Chino in Bangladesh at ৳1,250. Confirm waist sizes before ordering.",
            ],
            [
                'name' => 'Classic Straight-Fit Stretch Denim',
                'name_bn' => 'ক্লাসিক স্ট্রেট-ফিট স্ট্রেচ ডেনিম',
                'slug' => 'classic-straight-fit-stretch-denim',
                'sku' => 'RM-CL-STR',
                'category_slug' => 'jeans',
                'brand' => 'R M Fashion House',
                'price' => 100000,
                'compare_at_price' => 155000,
                'fabric' => 'Stretch Denim Cotton',
                'fit' => 'Classic Straight Fit',
                'care' => 'Wash inside out in cold water. Line dry in shade.',
                'sizes' => ['30', '32', '34', '36', '38', '40'],
                'colors' => ['Dark Blue', 'Black'],
                'stock_range' => [8, 15],
                'low_stock_threshold' => 5,
                'is_featured' => false,
                'is_new' => false,
                'size_chart_id' => $jeansChartId,
                'short_description' => 'Comfortable straight-fit stretch denim designed for effortless all-day movement and clean styling.',
                'guarantee' => [],
                'meta_title' => 'Classic Straight-Fit Stretch Denim — R M Fashion House',
                'meta_description' => 'Shop Classic Straight-Fit Stretch Denim at ৳1,000 (Regular ৳1,550). Cash on Delivery across Bangladesh.',
            ],
            [
                'name' => 'Jack & Jones Beige Knit Jogger',
                'name_bn' => 'জ্যাক অ্যান্ড জোন্স বেজ নিট জগার',
                'slug' => 'jack-jones-beige-knit-jogger',
                'sku' => 'RM-JJ-JGR',
                'category_slug' => 'joggers',
                'brand' => 'Jack & Jones',
                'price' => 60000,
                'compare_at_price' => 100000,
                'fabric' => 'Soft Knit Cotton Blend',
                'fit' => 'Relaxed Tapered Jogger Fit',
                'care' => 'Machine wash cold. Do not bleach. Tumble dry low or dry flat.',
                'sizes' => ['M', 'L', 'XL', 'XXL'],
                'colors' => ['Beige'],
                'stock_range' => [8, 15],
                'low_stock_threshold' => 5,
                'is_featured' => false,
                'is_new' => false,
                'size_chart_id' => $jeansChartId,
                'short_description' => 'Soft beige knit jogger from Jack & Jones — relaxed everyday comfort at ৳600 (40% off).',
                'guarantee' => [],
                'meta_title' => 'Jack & Jones Beige Knit Jogger — R M Fashion House',
                'meta_description' => 'Buy Jack & Jones Beige Knit Jogger at ৳600 (Regular ৳1,000) with nationwide delivery in Bangladesh.',
            ],

            // --- B. Jackets & Winter Collection ---
            [
                'name' => 'Minimalist Hooded Windbreaker Jacket',
                'name_bn' => 'মিনিমালিস্ট হুডেড উইন্ডব্রেকার জ্যাকেট',
                'slug' => 'minimalist-hooded-windbreaker-jacket',
                'sku' => 'RM-WB-JKT',
                'category_slug' => 'jackets-coats',
                'brand' => 'R M Fashion House',
                'price' => 155000,
                'compare_at_price' => 205000,
                'fabric' => 'Lightweight Weather-Resistant Shell',
                'fit' => 'Regular Layering Fit',
                'care' => 'Gentle cold wash or wipe clean with a damp cloth. Do not iron directly on outer shell.',
                'sizes' => ['M', 'L', 'XL', 'XXL'],
                'colors' => ['Black', 'Olive'],
                'stock_range' => [2, 4], // Intentionally low stock matching website info
                'low_stock_threshold' => 5,
                'is_featured' => true,
                'is_new' => true,
                'size_chart_id' => $topChartId,
                'short_description' => 'Sleek hooded windbreaker jacket with elastic hem for wind protection and clean streetwear style. 24% off — limited stock.',
                'guarantee' => [],
                'meta_title' => 'Minimalist Hooded Windbreaker Jacket — R M Fashion House',
                'meta_description' => 'Shop Minimalist Hooded Windbreaker Jacket at ৳1,550 (24% off). Limited stock available with nationwide delivery.',
            ],
            [
                'name' => 'Heavyweight Fleece-Lined Winter T-Shirt',
                'name_bn' => 'হেভিওয়েট ফ্লিস-লাইন্ড উইন্টার টি-শার্ট',
                'slug' => 'heavyweight-fleece-lined-winter-t-shirt',
                'sku' => 'RM-FW-TSH',
                'category_slug' => 't-shirts',
                'brand' => 'R M Fashion House',
                'price' => 55000,
                'compare_at_price' => 65000,
                'fabric' => 'Heavyweight Cotton with Soft Fleece Lining',
                'fit' => 'Regular Warm Fit',
                'care' => 'Machine wash cold with similar colours. Do not bleach. Dry in shade.',
                'sizes' => ['M', 'L', 'XL', 'XXL'],
                'colors' => ['Black', 'Charcoal', 'Navy'],
                'stock_range' => [8, 16],
                'low_stock_threshold' => 5,
                'is_featured' => false,
                'is_new' => true,
                'size_chart_id' => $topChartId,
                'short_description' => 'Warm heavyweight winter tee with soft fleece lining for cold-weather comfort. Wear solo or layer under jackets.',
                'guarantee' => [],
                'meta_title' => 'Heavyweight Fleece-Lined Winter T-Shirt — R M Fashion House',
                'meta_description' => 'Cozy heavyweight fleece-lined winter t-shirt at ৳550 (15% off). Fast delivery across Bangladesh.',
            ],
            [
                'name' => 'Premium Quality Hoodie',
                'name_bn' => 'প্রিমিয়াম কোয়ালিটি হুডি',
                'slug' => 'premium-quality-hoodie',
                'sku' => 'RM-PQ-HDY',
                'category_slug' => 'hoodies-sweatshirts',
                'brand' => 'R M Fashion House',
                'price' => 60000,
                'compare_at_price' => 125000,
                'fabric' => 'Soft Cotton Fleece Blend',
                'fit' => 'Relaxed Comfort Fit',
                'care' => 'Wash cold inside out. Do not bleach. Lay flat or hang to dry.',
                'sizes' => ['M', 'L', 'XL', 'XXL'],
                'colors' => ['Light Camel', 'Black', 'Grey'],
                'stock_range' => [9, 18],
                'low_stock_threshold' => 5,
                'is_featured' => true,
                'is_new' => true,
                'size_chart_id' => $topChartId,
                'short_description' => 'Cozy everyday hoodie at 52% off — regular ৳1,250, now just ৳600. Soft feel, clean silhouette, built for winter.',
                'guarantee' => [],
                'meta_title' => 'Premium Quality Hoodie — R M Fashion House',
                'meta_description' => 'Grab the Premium Quality Hoodie at ৳600 (52% off, Regular ৳1,250). Cash on Delivery & bKash available.',
            ],
        ];

        $productCount = 0;
        $variantCount = 0;

        foreach ($products as $item) {
            $categoryId = $categories[$item['category_slug']]
                ?? $categories['jeans']
                ?? $fallbackCategoryId;

            $discountPct = $item['compare_at_price'] > $item['price']
                ? (int) round((($item['compare_at_price'] - $item['price']) / $item['compare_at_price']) * 100)
                : 0;

            $guaranteeHtml = '';
            if (! empty($item['guarantee'])) {
                $li = implode('', array_map(fn (string $g): string => "<li><strong>{$g}</strong></li>", $item['guarantee']));
                $guaranteeHtml = "<h3>Guarantees</h3><ul>{$li}</ul>";
            }

            $sizesList = implode(', ', $item['sizes']);
            $regularFormatted = number_format($item['compare_at_price'] / 100);
            $offerFormatted = number_format($item['price'] / 100);

            $description = <<<HTML
<p>{$item['short_description']}</p>
<h3>Product Specifications</h3>
<ul>
    <li><strong>Brand:</strong> {$item['brand']}</li>
    <li><strong>Fabric:</strong> {$item['fabric']}</li>
    <li><strong>Fit:</strong> {$item['fit']}</li>
    <li><strong>Available Sizes:</strong> {$sizesList}</li>
    <li><strong>Regular Price:</strong> ৳{$regularFormatted}</li>
    <li><strong>Offer Price:</strong> ৳{$offerFormatted} ({$discountPct}% off)</li>
</ul>
{$guaranteeHtml}
<h3>Delivery &amp; Payment</h3>
<p>Nationwide delivery across Bangladesh with <strong>Cash on Delivery</strong> and <strong>bKash</strong> support. Direct dispatch from R M Fashion House, Pother Bazar, Dighalia, Khulna-9220.</p>
HTML;

            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'name_bn' => $item['name_bn'],
                    'sku' => $item['sku'],
                    'short_description' => $item['short_description'],
                    'description' => $description,
                    'fabric' => $item['fabric'],
                    'fit' => $item['fit'],
                    'care' => $item['care'],
                    'price' => $item['price'],
                    'compare_at_price' => $item['compare_at_price'],
                    'is_active' => true,
                    'is_featured' => $item['is_featured'],
                    'is_new' => $item['is_new'],
                    'size_chart_id' => $item['size_chart_id'],
                    'meta_title' => $item['meta_title'],
                    'meta_description' => $item['meta_description'],
                    'published_at' => now(),
                ],
            );

            $productCount++;
            $sortOrder = 1;
            [$minStock, $maxStock] = $item['stock_range'];

            foreach ($item['colors'] as $colorName) {
                $colorId = $colors[$colorName] ?? null;
                if (! $colorId) {
                    continue;
                }

                $colorCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $colorName) ?: 'CLR', 0, 3));

                foreach ($item['sizes'] as $size) {
                    $variantSku = "{$item['sku']}-{$colorCode}-{$size}";
                    $stock = $minStock + (($sortOrder * 3) % max(1, ($maxStock - $minStock + 1)));

                    ProductVariant::updateOrCreate(
                        ['sku' => $variantSku],
                        [
                            'product_id' => $product->id,
                            'size' => $size,
                            'color_id' => $colorId,
                            'price' => null,
                            'stock' => $stock,
                            'low_stock_threshold' => $item['low_stock_threshold'],
                            'is_active' => true,
                            'sort_order' => $sortOrder++,
                        ],
                    );

                    $variantCount++;
                }
            }
        }

        $this->command?->info("Seeded {$productCount} R M Fashion House products with {$variantCount} variants.");
    }
}
