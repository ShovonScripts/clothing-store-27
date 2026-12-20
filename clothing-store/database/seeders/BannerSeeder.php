<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'placement' => 'home_primary',
                'title' => "Multi-Brand Men's Denim & Winter Edit",
                'subtitle' => 'American Eagle, Woodland, Nostrum & Kingfisher denim alongside winter layers — delivered nationwide across Bangladesh.',
                'button_text' => 'Shop the collection',
                'button_link' => '/shop',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'placement' => 'home_support_1',
                'title' => 'Signature denim collection',
                'subtitle' => 'Waist 30–40 · 100% colour guarantee · 6-month guarantee.',
                'button_text' => 'Shop jeans',
                'button_link' => '/shop?category=jeans',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'placement' => 'home_support_2',
                'title' => 'Winter essentials',
                'subtitle' => 'Windbreakers, hoodies & fleece tees — up to 52% off.',
                'button_text' => 'See new arrivals',
                'button_link' => '/shop?sort=newest',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'placement' => 'shop_top',
                'title' => 'Denim from ৳990 · Winter Hoodies up to 52% Off',
                'subtitle' => 'Nationwide Cash on Delivery & bKash dispatch from Khulna.',
                'button_text' => 'Shop Jeans',
                'button_link' => '/shop?category=jeans',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'placement' => 'home_mid',
                'title' => 'Limited Stock: Hooded Windbreaker Jacket',
                'subtitle' => '24% off — now ৳1,550. Limited pieces remaining.',
                'button_text' => 'View Jacket',
                'button_link' => '/product/minimalist-hooded-windbreaker-jacket',
                'sort_order' => 5,
                'is_active' => false,
            ],
            [
                'placement' => 'popup',
                'title' => 'Welcome to R M Fashion House',
                'subtitle' => 'Explore multi-brand denim (Waist 30–40) & winter essentials with nationwide COD & bKash.',
                'button_text' => 'Shop Now',
                'button_link' => '/shop',
                'sort_order' => 6,
                'is_active' => false,
            ],
            [
                'placement' => 'home_bottom',
                'title' => 'Upgrade Your Everyday Wardrobe',
                'subtitle' => 'Quality men\'s denim, chinos, joggers & winter essentials — delivered nationwide with COD & bKash.',
                'button_text' => 'Browse All Products',
                'button_link' => '/shop',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'placement' => 'facebook_cta',
                'title' => 'Visit Our Facebook Page',
                'subtitle' => 'Follow R M Fashion House for live drops, new arrivals, customer reviews & instant inbox support.',
                'button_text' => 'Visit Facebook',
                'button_link' => 'https://www.facebook.com/',
                'sort_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($banners as $data) {
            Banner::updateOrCreate(
                ['placement' => $data['placement'], 'title' => $data['title']],
                $data,
            );
        }

        $this->command?->info('Seeded '.count($banners).' banners.');
    }
}
