<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class DemoProductSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a few categories if they don't exist
        $smartHome = Category::firstOrCreate(['name' => 'Smart Home'], ['slug' => 'smart-home']);
        $kitchen = Category::firstOrCreate(['name' => 'Kitchen Gear'], ['slug' => 'kitchen-gear']);
        $tech = Category::firstOrCreate(['name' => 'Home Office'], ['slug' => 'home-office']);

        // 2. Clear existing products (optional but clean for demo)
        // Product::truncate();

        $products = [
            [
                'name' => 'LumiLink Smart Ambient Lighting System',
                'brand' => 'LumiLink',
                'rating' => 9.8,
                'is_fba' => true,
                'short_description' => 'Adaptive RGBIC lighting with deep Alexa & HomeKit integration.',
                'description' => 'The LumiLink Ambient Lighting system transforms your modern home with adaptive colors that sync with your screen and music. Trusted by over 50,000 users worldwide.',
                'key_features' => ['16M colors', 'WiFi/Bluetooth', 'Voice control', 'Scene modes'],
                'pros' => ['Vivid colors', 'Easy app setup'],
                'cons' => ['Slightly pricey', 'Adhesive needs care'],
                'featured_image_url' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&q=80&w=800',
                'amazon_url' => 'https://www.amazon.com/dp/B08M9J5Y8Y',
            ],
            [
                'name' => 'Vertex Pro Ergonomic Mesh Chair',
                'brand' => 'Vertex',
                'rating' => 9.5,
                'is_fba' => false,
                'short_description' => 'Full 4D lumbar support and breathable Italian mesh.',
                'description' => 'Engineered for the modern professional, the Vertex Pro offers unprecedented lumbar support and full adjustability for 12+ hours of comfort.',
                'key_features' => ['4D Armrests', 'Mesh back', 'Aluminum base', 'Adjustable depth'],
                'pros' => ['Solid build', 'Breathable'],
                'cons' => ['Heavy package', 'Setup takes 20m'],
                'featured_image_url' => 'https://images.unsplash.com/photo-1505797149-43b00fe162e0?auto=format&fit=crop&q=80&w=800',
                'amazon_url' => 'https://www.amazon.com/dp/B0B7Z5V6Y9',
            ],
            [
                'name' => 'AeroPure Carbon HEPA H13 Air Purifier',
                'brand' => 'AeroPure',
                'rating' => 9.2,
                'is_fba' => true,
                'short_description' => 'Pure air for spaces up to 1,500 sq ft with smart PM2.5 monitor.',
                'description' => 'The AeroPure H13 is an international best-seller, removing 99.97% of airborne particles while maintaining a whisper-quiet sleep mode.',
                'key_features' => ['H13 Filter', 'True HEPA', 'CADR 400', 'App control'],
                'pros' => ['Extremely quiet', 'Sleek design'],
                'cons' => ['Filters are $40', 'No remote (app only)'],
                'featured_image_url' => 'https://images.unsplash.com/photo-1585336139118-b31b74205a5a?auto=format&fit=crop&q=80&w=800',
                'amazon_url' => 'https://www.amazon.com/dp/B0CB1X9Y2Z',
            ],
            [
                'name' => 'Hydra Brew Precision Coffee Maker',
                'brand' => 'Hydra',
                'rating' => 8.9,
                'is_fba' => true,
                'short_description' => 'Brew at the perfect 200°F with SCA certified precision.',
                'description' => 'Hydra Brew brings cafe-quality coffee to your kitchen with precision temperature control and a gold-tone filter system.',
                'key_features' => ['Auto-bloom', 'Thermal carafe', 'Touch display'],
                'pros' => ['Hot coffee', 'Fast brewing'],
                'cons' => ['Large footprint', 'Loud finish beep'],
                'featured_image_url' => 'https://images.unsplash.com/photo-1544145945-f904253db0ad?auto=format&fit=crop&q=80&w=800',
                'amazon_url' => 'https://www.amazon.com/dp/B0CF8X5M2Y',
            ],
            [
                'name' => 'NovaStream 4K Ultra Short Throw Projector',
                'brand' => 'NovaStream',
                'rating' => 9.7,
                'is_fba' => false,
                'short_description' => '150-inch cinema experience from just 10 inches away.',
                'description' => 'The ultimate home theater upgrade. NovaStream 4K offers stunning brightness and HDR10 support for a true cinematic experience.',
                'key_features' => ['4K UHD', '2500 ANSI Lumens', 'Built-in soundbar'],
                'pros' => ['Huge screen', 'Compact'],
                'cons' => ['Expensive', 'Needs screen for best results'],
                'featured_image_url' => 'https://images.unsplash.com/photo-1535016120720-40c646bebbbb?auto=format&fit=crop&q=80&w=800',
                'amazon_url' => 'https://www.amazon.com/dp/B0DB9X7Y1P',
            ],
        ];

        foreach ($products as $pData) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($pData['name'])],
                $pData
            );
            
            // Assign to categories
            if (str_contains($pData['brand'], 'Lumi') || str_contains($pData['name'], 'Projector')) {
                $product->categories()->syncWithoutDetaching([$smartHome->id]);
            } elseif (str_contains($pData['name'], 'Chair')) {
                $product->categories()->syncWithoutDetaching([$tech->id]);
            } else {
                $product->categories()->syncWithoutDetaching([$kitchen->id]);
            }
        }
    }
}
