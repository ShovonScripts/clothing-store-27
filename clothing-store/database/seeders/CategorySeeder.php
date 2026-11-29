<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Parent categories with their subcategories
        $categories = [
            // 1. Clothing
            [
                'name' => 'Clothing',
                'slug' => 'clothing',
                'description' => 'Men\'s clothing and apparel',
                'sort_order' => 1,
                'show_on_home' => true,
                'is_active' => true,
                'children' => [
                    ['name' => 'T-Shirts', 'slug' => 't-shirts', 'description' => 'Comfortable cotton t-shirts', 'sort_order' => 1, 'show_on_home' => true],
                    ['name' => 'Polo Shirts', 'slug' => 'polo-shirts', 'description' => 'Smart casual polo shirts', 'sort_order' => 2, 'show_on_home' => true],
                    ['name' => 'Casual Shirts', 'slug' => 'casual-shirts', 'description' => 'Casual button-down shirts', 'sort_order' => 3, 'show_on_home' => true],
                    ['name' => 'Formal Shirts', 'slug' => 'formal-shirts', 'description' => 'Formal dress shirts', 'sort_order' => 4, 'show_on_home' => true],
                    ['name' => 'Jeans', 'slug' => 'jeans', 'description' => 'Denim jeans in various fits', 'sort_order' => 5, 'show_on_home' => true],
                    ['name' => 'Trousers & Chinos', 'slug' => 'trousers-chinos', 'description' => 'Formal trousers and casual chinos', 'sort_order' => 6, 'show_on_home' => true],
                    ['name' => 'Shorts', 'slug' => 'shorts', 'description' => 'Casual and sports shorts', 'sort_order' => 7, 'show_on_home' => true],
                    ['name' => 'Hoodies & Sweatshirts', 'slug' => 'hoodies-sweatshirts', 'description' => 'Warm hoodies and sweatshirts', 'sort_order' => 8, 'show_on_home' => true],
                    ['name' => 'Jackets & Coats', 'slug' => 'jackets-coats', 'description' => 'Jackets, coats and outerwear', 'sort_order' => 9, 'show_on_home' => true],
                    ['name' => 'Sweaters', 'slug' => 'sweaters', 'description' => 'Knitwear and sweaters', 'sort_order' => 10, 'show_on_home' => true],
                    ['name' => 'Blazers & Suits', 'slug' => 'blazers-suits', 'description' => 'Formal blazers and suits', 'sort_order' => 11, 'show_on_home' => true],
                ],
            ],
            // 2. Shoes
            [
                'name' => 'Shoes',
                'slug' => 'shoes',
                'description' => 'Men\'s footwear',
                'sort_order' => 2,
                'show_on_home' => true,
                'is_active' => true,
                'children' => [
                    ['name' => 'Sneakers', 'slug' => 'sneakers', 'description' => 'Casual and sports sneakers', 'sort_order' => 1, 'show_on_home' => true],
                    ['name' => 'Formal Shoes', 'slug' => 'formal-shoes', 'description' => 'Dress shoes and oxfords', 'sort_order' => 2, 'show_on_home' => true],
                    ['name' => 'Loafers', 'slug' => 'loafers', 'description' => 'Slip-on loafers and moccasins', 'sort_order' => 3, 'show_on_home' => false],
                    ['name' => 'Casual Shoes', 'slug' => 'casual-shoes', 'description' => 'Everyday casual footwear', 'sort_order' => 4, 'show_on_home' => false],
                    ['name' => 'Boots', 'slug' => 'boots', 'description' => 'Ankle boots, Chelsea boots, work boots', 'sort_order' => 5, 'show_on_home' => false],
                    ['name' => 'Sandals', 'slug' => 'sandals', 'description' => 'Open sandals for casual wear', 'sort_order' => 6, 'show_on_home' => false],
                    ['name' => 'Slippers', 'slug' => 'slippers', 'description' => 'Comfortable slippers for everyday wear', 'sort_order' => 7, 'show_on_home' => false],
                    ['name' => 'Sports Shoes', 'slug' => 'sports-shoes', 'description' => 'Running, training and gym shoes', 'sort_order' => 8, 'show_on_home' => false],
                ],
            ],
            // 3. Accessories
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Men\'s accessories',
                'sort_order' => 3,
                'show_on_home' => true,
                'is_active' => true,
                'children' => [
                    ['name' => 'Watches', 'slug' => 'watches', 'description' => 'Wrist watches for men', 'sort_order' => 1, 'show_on_home' => false],
                    ['name' => 'Belts', 'slug' => 'belts', 'description' => 'Leather and fabric belts', 'sort_order' => 2, 'show_on_home' => false],
                    ['name' => 'Wallets', 'slug' => 'wallets', 'description' => 'Leather wallets and card holders', 'sort_order' => 3, 'show_on_home' => false],
                    ['name' => 'Sunglasses', 'slug' => 'sunglasses', 'description' => 'UV protection sunglasses', 'sort_order' => 4, 'show_on_home' => false],
                    ['name' => 'Caps & Hats', 'slug' => 'caps-hats', 'description' => 'Baseball caps, beanies, fedoras', 'sort_order' => 5, 'show_on_home' => false],
                    ['name' => 'Bags & Backpacks', 'slug' => 'bags-backpacks', 'description' => 'Messenger bags, backpacks, duffels', 'sort_order' => 6, 'show_on_home' => false],
                    ['name' => 'Ties & Bow Ties', 'slug' => 'ties-bow-ties', 'description' => 'Formal neckwear', 'sort_order' => 7, 'show_on_home' => false],
                    ['name' => 'Bracelets', 'slug' => 'bracelets', 'description' => 'Wrist bracelets and bands', 'sort_order' => 8, 'show_on_home' => false],
                    ['name' => 'Keychains', 'slug' => 'keychains', 'description' => 'Keychains and key rings', 'sort_order' => 9, 'show_on_home' => false],
                ],
            ],
            // 4. Innerwear & Sleepwear
            [
                'name' => 'Innerwear & Sleepwear',
                'slug' => 'innerwear-sleepwear',
                'description' => 'Men\'s innerwear and sleepwear',
                'sort_order' => 4,
                'show_on_home' => true,
                'is_active' => true,
                'children' => [
                    ['name' => 'Boxers', 'slug' => 'boxers', 'description' => 'Men\'s boxers', 'sort_order' => 1, 'show_on_home' => false],
                    ['name' => 'Briefs', 'slug' => 'briefs', 'description' => 'Men\'s briefs', 'sort_order' => 2, 'show_on_home' => false],
                    ['name' => 'Vests', 'slug' => 'vests', 'description' => 'Men\'s innerwear vests', 'sort_order' => 3, 'show_on_home' => false],
                    ['name' => 'Undershirts', 'slug' => 'undershirts', 'description' => 'Men\'s undershirts', 'sort_order' => 4, 'show_on_home' => false],
                    ['name' => 'Socks', 'slug' => 'socks', 'description' => 'Cotton, wool and dress socks', 'sort_order' => 5, 'show_on_home' => false],
                    ['name' => 'Pajamas', 'slug' => 'pajamas', 'description' => 'Men\'s pajamas', 'sort_order' => 6, 'show_on_home' => false],
                    ['name' => 'Nightwear', 'slug' => 'nightwear', 'description' => 'Men\'s sleepwear and nightwear', 'sort_order' => 7, 'show_on_home' => false],
                ],
            ],
            // 5. Grooming & Fragrance
            [
                'name' => 'Grooming & Fragrance',
                'slug' => 'grooming-fragrance',
                'description' => 'Men\'s grooming and fragrance products',
                'sort_order' => 5,
                'show_on_home' => true,
                'is_active' => true,
                'children' => [
                    ['name' => 'Perfumes', 'slug' => 'perfumes', 'description' => 'Men\'s fragrances and colognes', 'sort_order' => 1, 'show_on_home' => false],
                    ['name' => 'Deodorants', 'slug' => 'deodorants', 'description' => 'Body sprays and roll-ons', 'sort_order' => 2, 'show_on_home' => false],
                    ['name' => 'Face Wash', 'slug' => 'face-wash', 'description' => 'Face washes and facial cleansers', 'sort_order' => 3, 'show_on_home' => false],
                    ['name' => 'Beard Care', 'slug' => 'beard-care', 'description' => 'Beard oils, balms, trimmers', 'sort_order' => 4, 'show_on_home' => false],
                    ['name' => 'Hair Styling', 'slug' => 'hair-styling', 'description' => 'Gels, waxes, pomades, sprays', 'sort_order' => 5, 'show_on_home' => false],
                    ['name' => 'Skincare', 'slug' => 'skincare', 'description' => 'Body lotions, sunscreen, treatments', 'sort_order' => 6, 'show_on_home' => false],
                    ['name' => 'Grooming Kits', 'slug' => 'grooming-kits', 'description' => 'Complete grooming sets', 'sort_order' => 7, 'show_on_home' => false],
                ],
            ],
            // 6. Sportswear & Activewear
            [
                'name' => 'Sportswear & Activewear',
                'slug' => 'sportswear-activewear',
                'description' => 'Sports and activewear for men',
                'sort_order' => 6,
                'show_on_home' => true,
                'is_active' => true,
                'children' => [
                    ['name' => 'Gym T-Shirts', 'slug' => 'gym-t-shirts', 'description' => 'Performance workout t-shirts', 'sort_order' => 1, 'show_on_home' => false],
                    ['name' => 'Track Pants', 'slug' => 'track-pants', 'description' => 'Athletic track pants', 'sort_order' => 2, 'show_on_home' => false],
                    ['name' => 'Joggers', 'slug' => 'joggers', 'description' => 'Tapered jogger pants', 'sort_order' => 3, 'show_on_home' => false],
                    ['name' => 'Sports Shorts', 'slug' => 'sports-shorts', 'description' => 'Running and training shorts', 'sort_order' => 4, 'show_on_home' => false],
                    ['name' => 'Tracksuits', 'slug' => 'tracksuits', 'description' => 'Matching jacket and pants sets', 'sort_order' => 5, 'show_on_home' => false],
                    ['name' => 'Compression Wear', 'slug' => 'compression-wear', 'description' => 'Base layers and compression gear', 'sort_order' => 6, 'show_on_home' => false],
                    ['name' => 'Sports Jerseys', 'slug' => 'sports-jerseys', 'description' => 'Team and athletic jerseys', 'sort_order' => 7, 'show_on_home' => false],
                ],
            ],
            // 7. Traditional Wear
            [
                'name' => 'Traditional Wear',
                'slug' => 'traditional-wear',
                'description' => 'Traditional men\'s wear',
                'sort_order' => 7,
                'show_on_home' => true,
                'is_active' => true,
                'children' => [
                    ['name' => 'Panjabi', 'slug' => 'panjabi', 'description' => 'Traditional and modern panjabis', 'sort_order' => 1, 'show_on_home' => true],
                    ['name' => 'Kurta', 'slug' => 'kurta', 'description' => 'Traditional kurtas', 'sort_order' => 2, 'show_on_home' => true],
                    ['name' => 'Pajama', 'slug' => 'pajama', 'description' => 'Traditional pajamas', 'sort_order' => 3, 'show_on_home' => true],
                    ['name' => 'Sherwani', 'slug' => 'sherwani', 'description' => 'Formal sherwanis for occasions', 'sort_order' => 4, 'show_on_home' => false],
                    ['name' => 'Waistcoats', 'slug' => 'waistcoats', 'description' => 'Traditional waistcoats', 'sort_order' => 5, 'show_on_home' => false],
                    ['name' => 'Ethnic Sets', 'slug' => 'ethnic-sets', 'description' => 'Complete traditional outfits', 'sort_order' => 6, 'show_on_home' => false],
                ],
            ],
        ];

        foreach ($categories as $parentCategory) {
            $children = $parentCategory['children'] ?? [];
            unset($parentCategory['children']);

            $parent = Category::updateOrCreate(
                ['slug' => $parentCategory['slug']],
                $parentCategory
            );

            foreach ($children as $index => $child) {
                Category::updateOrCreate(
                    ['slug' => $child['slug']],
                    array_merge($child, [
                        'parent_id' => $parent->id,
                        'is_active' => true,
                    ])
                );
            }
        }

        $totalCount = Category::count();
        $this->command?->info("Seeded {$totalCount} categories (including subcategories).");
    }
}
