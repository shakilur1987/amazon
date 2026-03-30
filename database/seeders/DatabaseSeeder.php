<?php

namespace Database\Seeders;

use App\Models\AffiliateLink;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a permanent Admin User
        $admin = User::create([
            'name' => 'Shakil',
            'email' => 'shakilur1987@gmail.com',
            'password' => bcrypt('admin3727'),
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        // 2. Create Categories
        $smartHome = Category::create([
            'name' => 'Smart Home',
            'slug' => Str::slug('Smart Home'),
            'description' => 'Top-rated smart home devices and systems for the modern American household.',
        ]);

        $kitchen = Category::create([
            'name' => 'Kitchen Appliances',
            'slug' => Str::slug('Kitchen Appliances'),
            'description' => 'The best tech for your kitchen, from coffee makers to microwaves.',
        ]);

        // 3. Create Products with Imperial Settings
        $product1 = Product::create([
            'name' => 'EcoBee Smart Thermostat Premium',
            'slug' => Str::slug('EcoBee Smart Thermostat Premium'),
            'description' => 'A smart thermostat that helps you save up to 26% on heating and cooling costs while enhancing comfort. Includes a SmartSensor.',
            'is_fba' => false,
            'specifications' => [
                'weight' => '1.2 lbs',
                'dimensions' => '4.09 x 4.09 x 1.02 inches',
                'temperature_scale' => 'Fahrenheit (°F) default, supports Celsius',
                'voltage' => '24V'
            ]
        ]);

        $product2 = Product::create([
            'name' => 'Ninja Air Fryer Pro 4-in-1',
            'slug' => Str::slug('Ninja Air Fryer Pro 4-in-1'),
            'description' => 'Perfect for quick meals with 4 pre-set functions: Air Fry, Roast, Reheat, and Dehydrate. Easily fits 2 lbs of french fries.',
            'is_fba' => false,
            'specifications' => [
                'weight' => '10.58 lbs',
                'dimensions' => '13.3 x 11 x 13.1 inches',
                'capacity' => '5 Quarts',
                'wattage' => '1550W'
            ]
        ]);

        // 4. Attach Categories to Products
        $product1->categories()->attach($smartHome);
        $product2->categories()->attach($kitchen);

        // 5. Create Affiliate Links
        AffiliateLink::create([
            'product_id' => $product1->id,
            'store_name' => 'Amazon US',
            'url' => 'https://amazon.com/dp/B09XXSUT_MOCK?tag=clicbits-20',
            'cta_text' => 'Check Price on Amazon'
        ]);

        AffiliateLink::create([
            'product_id' => $product1->id,
            'store_name' => 'Best Buy',
            'url' => 'https://bestbuy.com/site/ecobee-mock/650_MOCK.p',
            'cta_text' => 'View at Best Buy'
        ]);

        AffiliateLink::create([
            'product_id' => $product2->id,
            'store_name' => 'Amazon US',
            'url' => 'https://amazon.com/dp/B08XYZ_MOCK?tag=clicbits-20',
            'cta_text' => 'Check Price on Amazon'
        ]);

        // 6. Create a Review Post
        $post = Post::create([
            'user_id' => $admin->id,
            'title' => 'Top 5 Smart Thermostats of 2026: Stay Warm, Save Money',
            'slug' => Str::slug('Top 5 Smart Thermostats of 2026'),
            'content' => '<p>Winter in the Midwest can be brutal, and keeping your house at a comfortable 72°F shouldn\'t cost a fortune. Today we are reviewing the best smart thermostats on the market...</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $post->categories()->attach($smartHome);
        
        // Attach the product with a sort order
        $post->products()->attach($product1->id, ['sort_order' => 1]);

        $post->seoMeta()->create([
            'title' => 'Best Smart Thermostats 2026 | ClicBits Review',
            'description' => 'Looking for the best smart thermostat this year? Check out our in-depth review covering EcoBee, Nest, and more for your American home.',
            'keywords' => 'smart thermostat, ecobee, nest, home automation USA'
        ]);
        
        // Create an FBA placeholder
        $fbaProduct = Product::create([
            'name' => 'ClicBits Ultimate Cable Organizer',
            'slug' => Str::slug('ClicBits Ultimate Cable Organizer'),
            'description' => 'Our proprietary, heavy-duty cable management sleeve. Route up to 10 thick HDMI cords through this flexible sleeve.',
            'is_fba' => true,
            'specifications' => [
                'length' => '120 inches (10 ft)',
                'weight' => '0.8 lbs',
                'material' => 'Neoprene'
            ]
        ]);
        
        $fbaProduct->categories()->attach($smartHome);
        
        AffiliateLink::create([
            'product_id' => $fbaProduct->id,
            'store_name' => 'Amazon FBA',
            'url' => 'https://amazon.com/dp/OUR_FBA_ASIN?tag=clicbits-20',
            'cta_text' => 'Buy Now from Amazon'
        ]);
    }
}
