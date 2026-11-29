<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class MensFashionDemoProductSeeder extends Seeder
{
    /** @var array<int, array{0: string, 1: string, 2: int}> */
    private const PRODUCTS = [
            ["t-shirts", "Classic Cotton Crew Neck Tee", 650],
            ["t-shirts", "Oversized Graphic T-Shirt", 950],
            ["polo-shirts", "Premium Pique Polo", 1050],
            ["polo-shirts", "Striped Casual Polo", 1250],
            ["casual-shirts", "Oxford Casual Shirt", 1450],
            ["casual-shirts", "Checked Cotton Shirt", 1650],
            ["formal-shirts", "Slim Fit White Shirt", 1550],
            ["formal-shirts", "Classic Blue Formal Shirt", 1750],
            ["jeans", "Slim Fit Denim Jeans", 1850],
            ["jeans", "Relaxed Fit Blue Jeans", 2100],
            ["trousers-chinos", "Classic Beige Chinos", 1650],
            ["trousers-chinos", "Formal Black Trousers", 1850],
            ["shorts", "Casual Cotton Shorts", 750],
            ["shorts", "Cargo Shorts", 950],
            ["hoodies-sweatshirts", "Essential Pullover Hoodie", 1650],
            ["hoodies-sweatshirts", "Minimal Crewneck Sweatshirt", 1850],
            ["jackets-coats", "Lightweight Bomber Jacket", 2450],
            ["jackets-coats", "Classic Denim Jacket", 2850],
            ["sweaters", "Knitted Round Neck Sweater", 1750],
            ["sweaters", "Half-Zip Sweater", 2050],
            ["blazers-suits", "Slim Fit Casual Blazer", 4500],
            ["blazers-suits", "Two-Piece Formal Suit", 8500],
            ["sneakers", "Urban White Sneakers", 2250],
            ["sneakers", "Retro Street Sneakers", 2750],
            ["formal-shoes", "Classic Oxford Shoes", 3200],
            ["formal-shoes", "Leather Derby Shoes", 3500],
            ["loafers", "Penny Leather Loafers", 2850],
            ["loafers", "Suede Casual Loafers", 3100],
            ["casual-shoes", "Everyday Canvas Shoes", 1850],
            ["casual-shoes", "Minimal Casual Shoes", 2150],
            ["boots", "Chelsea Leather Boots", 3850],
            ["boots", "Casual Ankle Boots", 4200],
            ["sandals", "Comfort Strap Sandals", 950],
            ["sandals", "Premium Leather Sandals", 1450],
            ["slippers", "Everyday Slides", 450],
            ["slippers", "Cushioned Home Slippers", 650],
            ["sports-shoes", "Running Performance Shoes", 2650],
            ["sports-shoes", "Training Sneakers", 3250],
            ["watches", "Classic Analog Watch", 2500],
            ["watches", "Minimalist Steel Watch", 3500],
            ["belts", "Genuine Leather Belt", 850],
            ["belts", "Reversible Casual Belt", 1050],
            ["wallets", "Slim Leather Wallet", 750],
            ["wallets", "Bifold Classic Wallet", 950],
            ["sunglasses", "Aviator Sunglasses", 950],
            ["sunglasses", "Classic Wayfarer Sunglasses", 1250],
            ["caps-hats", "Classic Baseball Cap", 450],
            ["caps-hats", "Minimal Cotton Bucket Hat", 650],
            ["bags-backpacks", "Urban Laptop Backpack", 1850],
            ["bags-backpacks", "Casual Travel Bag", 2450],
            ["ties-bow-ties", "Classic Silk Tie", 650],
            ["ties-bow-ties", "Formal Bow Tie Set", 850],
            ["bracelets", "Stainless Steel Bracelet", 550],
            ["bracelets", "Minimal Beaded Bracelet", 750],
            ["keychains", "Leather Keychain", 250],
            ["keychains", "Metal Keychain", 350],
            ["boxers", "Cotton Boxer Shorts", 350],
            ["boxers", "Stretch Fit Boxer", 450],
            ["briefs", "Classic Cotton Brief", 250],
            ["briefs", "Comfort Stretch Brief", 350],
            ["vests", "Sleeveless Cotton Vest", 350],
            ["vests", "Premium Ribbed Vest", 450],
            ["undershirts", "Classic White Undershirt", 350],
            ["undershirts", "Black Everyday Undershirt", 400],
            ["socks", "Cotton Ankle Socks", 150],
            ["socks", "Formal Crew Socks", 200],
            ["pajamas", "Cotton Pajama Set", 950],
            ["pajamas", "Relaxed Lounge Pants", 750],
            ["nightwear", "Comfortable Night Suit", 1250],
            ["nightwear", "Soft Cotton Nightwear Set", 1450],
            ["perfumes", "Urban Oud Eau de Parfum", 1850],
            ["perfumes", "Fresh Aqua Perfume", 2250],
            ["deodorants", "Fresh Active Deodorant", 450],
            ["deodorants", "Sport Energy Body Spray", 550],
            ["face-wash", "Deep Clean Face Wash", 350],
            ["face-wash", "Oil Control Face Wash", 450],
            ["beard-care", "Nourishing Beard Oil", 550],
            ["beard-care", "Beard Softening Balm", 650],
            ["hair-styling", "Matte Hair Clay", 450],
            ["hair-styling", "Strong Hold Hair Wax", 550],
            ["skincare", "Daily Moisturizer", 650],
            ["skincare", "Hydrating Face Serum", 850],
            ["grooming-kits", "Beard Grooming Kit", 1250],
            ["grooming-kits", "Complete Men's Grooming Set", 1850],
            ["gym-t-shirts", "Quick Dry Gym Tee", 650],
            ["gym-t-shirts", "Muscle Fit Training Shirt", 850],
            ["track-pants", "Essential Track Pants", 950],
            ["track-pants", "Slim Fit Training Pants", 1150],
            ["joggers", "Everyday Cotton Joggers", 1050],
            ["joggers", "Tapered Fit Joggers", 1250],
            ["sports-shorts", "Lightweight Running Shorts", 550],
            ["sports-shorts", "Training Shorts", 750],
            ["tracksuits", "Two-Piece Sports Tracksuit", 2250],
            ["tracksuits", "Premium Training Tracksuit", 2850],
            ["compression-wear", "Compression Training Shirt", 850],
            ["compression-wear", "Performance Compression Leggings", 1050],
            ["sports-jerseys", "Football Club Jersey", 750],
            ["sports-jerseys", "Classic Sports Jersey", 950],
            ["panjabi", "Classic White Cotton Panjabi", 1450],
            ["panjabi", "Embroidered Festive Panjabi", 2250],
            ["kurta", "Casual Cotton Kurta", 1250],
            ["kurta", "Premium Designer Kurta", 1850],
            ["pajama", "Regular Fit White Pajama", 650],
            ["pajama", "Premium Cotton Pajama", 850],
            ["sherwani", "Classic Wedding Sherwani", 6500],
            ["sherwani", "Embroidered Royal Sherwani", 9500],
            ["waistcoats", "Classic Black Waistcoat", 1850],
            ["waistcoats", "Designer Festive Waistcoat", 2450],
            ["ethnic-sets", "Panjabi & Pajama Set", 2250],
            ["ethnic-sets", "Premium Festive Ethnic Set", 3450],
    ];

    public function run(): void
    {
        $categories = Category::query()
            ->whereNotNull('parent_id')
            ->with('parent')
            ->get()
            ->keyBy('slug');

        DB::transaction(function () use ($categories): void {
            foreach (self::PRODUCTS as [$categorySlug, $name, $price]) {
                $category = $categories->get($categorySlug);

                if (! $category) {
                    throw new RuntimeException("Missing demo product subcategory: {$categorySlug}. Run CategorySeeder first.");
                }

                $slug = 'demo-' . Str::slug($name);
                $sku = 'DEMO-' . strtoupper(substr(hash('sha256', $slug), 0, 12));
                $description = "{$name} is a sample men's fashion product in the {$category->name} category. Replace this demo description and add product photos before launch.";

                $product = Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'sku' => $sku,
                        'short_description' => "Demo product in {$category->name}.",
                        'description' => $description,
                        'price' => $price,
                        'cost_price' => (int) round($price * 0.45),
                        'is_active' => true,
                        'is_featured' => false,
                        'is_new' => true,
                        'published_at' => now(),
                    ],
                );

                foreach ($this->sizesFor($category->slug, $category->parent?->slug) as $index => $size) {
                    ProductVariant::updateOrCreate(
                        ['sku' => "{$sku}-{$size}"],
                        [
                            'product_id' => $product->id,
                            'size' => $size,
                            'color_id' => null,
                            'price' => null,
                            'stock' => 25,
                            'low_stock_threshold' => 5,
                            'is_active' => true,
                            'sort_order' => $index,
                        ],
                    );
                }
            }
        });

        $this->command?->info("Seeded or updated " . count(self::PRODUCTS) . " men's fashion demo products.");
    }

    /** @return list<string> */
    private function sizesFor(string $categorySlug, ?string $parentSlug): array
    {
        if ($parentSlug === 'shoes') {
            return ['40', '41', '42', '43', '44'];
        }

        if (in_array($categorySlug, ['jeans', 'trousers-chinos', 'shorts', 'track-pants', 'joggers', 'sports-shorts', 'pajama', 'pajamas'], true)) {
            return ['30', '32', '34', '36', '38'];
        }

        if (in_array($parentSlug, ['clothing', 'innerwear-sleepwear', 'sportswear-activewear', 'traditional-wear'], true)) {
            return ['S', 'M', 'L', 'XL'];
        }

        return ['One'];
    }
}
