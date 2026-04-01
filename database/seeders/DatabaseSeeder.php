<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Categories
        $categoriesData = [
            ['name' => 'Smart Home', 'icon' => 'fa-house-signal', 'slug' => 'smart-home'],
            ['name' => 'Kitchen Gear', 'icon' => 'fa-kitchen-set', 'slug' => 'kitchen-gear'],
            ['name' => 'Home Office', 'icon' => 'fa-briefcase', 'slug' => 'home-office'],
            ['name' => 'Outdoor Tech', 'icon' => 'fa-mountain-sun', 'slug' => 'outdoor-tech'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name'], 'icon' => $cat['icon'], 'status' => 'active']
            );
        }

        // 2. Featured Product (Hero Section)
        $featured = Product::updateOrCreate(
            ['slug' => Str::slug('Sony WH-1000XM5 Wireless Headphones')],
            [
                'name' => 'Sony WH-1000XM5 Wireless Headphones',
                'brand' => 'Sony',
                'status' => 'published',
                'is_featured' => true,
                'is_fba' => true,
                'rating' => 9.8,
                'performance_score' => 9.9,
                'value_score' => 8.5,
                'design_score' => 9.5,
                'short_description' => 'Industry-leading noise cancellation with two processors and 8 microphones.',
                'description' => 'The Sony WH-1000XM5 headphones rewrite the rules of distraction-free listening. With industry-leading noise cancellation and exceptional audio quality, these headphones are the ultimate travel and office companion.',
                'pros' => ['Industry-leading ANC', 'Exceptional sound quality', 'Comfortable for long wear'],
                'cons' => ['Expensive', 'Case is slightly bulky', 'No water resistance'],
                'key_features' => ['30-hour battery life', 'Multi-point connection', 'Quick charging'],
                'featured_image_url' => 'https://images.unsplash.com/photo-1644737554462-89966bfdf06f?auto=format&fit=crop&q=80&w=800',
                'image_prompt' => 'A cinematic close-up of Sony WH-1000XM5 headphones on a minimalist wooden desk, soft ambient lighting, high resolution.',
                'verdict' => 'The best noise-canceling headphones on the market for most people.',
                'amazon_url' => 'https://www.amazon.com/dp/B09XS7JWHH',
            ]
        );
        $featured->categories()->sync([$categories['Home Office']->id]);

        // 3. Comparison Products (3 Air Fryers for Kitchen Gear)
        $comparisonData = [
            [
                'name' => 'Ninja AF101 Air Fryer',
                'brand' => 'Ninja',
                'rating' => 8.8,
                'performance_score' => 9.0,
                'value_score' => 8.5,
                'design_score' => 8.0,
                'featured_image_url' => 'https://images.unsplash.com/photo-1621360841013-c7683c659ec6?auto=format&fit=crop&q=80&w=800',
                'short_description' => '4 Quart capacity with wide temperature range for crispy results.',
                'key_features' => ['4-Qt capacity', 'Ceramic coated basket', 'Compact design'],
                'pros' => ['Very easy to clean', 'Consistent results'],
                'cons' => ['Small for families', 'Fan can be loud'],
            ],
            [
                'name' => 'Cosori Pro II Air Fryer',
                'brand' => 'Cosori',
                'rating' => 8.5,
                'performance_score' => 8.2,
                'value_score' => 9.0,
                'design_score' => 8.5,
                'featured_image_url' => 'https://images.unsplash.com/photo-1594179047519-f347310d3322?auto=format&fit=crop&q=80&w=800',
                'short_description' => '5.8 Quart square basket with 12 one-touch presets.',
                'key_features' => ['5.8-Qt capacity', '12 presets', 'Shake reminder'],
                'pros' => ['Square basket fits more', 'Intuitive touch screen'],
                'cons' => ['Outer shell gets hot', 'Bulky footprint'],
            ],
            [
                'name' => 'Instant Vortex Plus 6-in-1',
                'brand' => 'Instant Pot',
                'rating' => 8.2,
                'performance_score' => 8.0,
                'value_score' => 8.0,
                'design_score' => 8.8,
                'featured_image_url' => 'https://images.unsplash.com/photo-1585238342024-78d387f4a707?auto=format&fit=crop&q=80&w=800',
                'short_description' => 'Stainless steel finish with OdorErase technology.',
                'key_features' => ['6-in-1 functionality', 'OdorErase filters', 'ClearCook window'],
                'pros' => ['View window is useful', 'Durable build'],
                'cons' => ['Pricey', 'Needs filter replacements'],
            ],
        ];

        foreach ($comparisonData as $cData) {
            $p = Product::updateOrCreate(
                ['slug' => Str::slug($cData['name'])],
                array_merge($cData, [
                    'status' => 'published', 
                    'is_fba' => true, 
                    'verdict' => 'Highly recommended for home kitchens.'
                ])
            );
            $p->categories()->sync([$categories['Kitchen Gear']->id]);
        }

        // 4. Recent Reports (6 more products)
        $recentData = [
             [
                'name' => 'Logitech MX Master 3S',
                'brand' => 'Logitech',
                'cat' => 'Home Office',
                'rating' => 9.5,
                'performance' => 9.8,
                'value' => 8.8,
                'design' => 9.5,
                'img' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&q=80&w=800',
                'desc' => 'Precision and silence for creative workflows.',
            ],
            [
                'name' => 'Garmin Fenix 7 Solar',
                'brand' => 'Garmin',
                'cat' => 'Outdoor Tech',
                'rating' => 9.2,
                'performance' => 9.5,
                'value' => 8.2,
                'design' => 9.0,
                'img' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&q=80&w=800',
                'desc' => 'Ultimate solar-powered multisport GPS watch.',
            ],
        ];

        foreach($recentData as $r) {
             Product::updateOrCreate(
                ['slug' => Str::slug($r['name'])],
                [
                    'name' => $r['name'],
                    'brand' => $r['brand'],
                    'rating' => $r['rating'],
                    'performance_score' => $r['performance'] ?? 0,
                    'value_score' => $r['value'] ?? 0,
                    'design_score' => $r['design'] ?? 0,
                    'featured_image_url' => $r['img'],
                    'short_description' => $r['desc'],
                    'status' => 'published',
                    'pros' => ['High quality'],
                    'cons' => ['Expensive']
                ]
            )->categories()->sync([$categories[$r['cat']]->id]);
        }
    }
}
