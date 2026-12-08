<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Aura Headphones', 'slug' => 'aura-headphones', 'category' => 'Electronics', 'description' => 'Immersive wireless headphones with adaptive noise cancellation and 40-hour battery life.', 'price' => 129.00, 'compare_at_price' => 159.00, 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=85', 'badge' => 'Best seller', 'rating' => 5, 'is_featured' => true],
            ['name' => 'Nomad Backpack', 'slug' => 'nomad-backpack', 'category' => 'Fashion', 'description' => 'A water-resistant everyday backpack with padded laptop storage and smart internal organization.', 'price' => 89.00, 'compare_at_price' => null, 'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', 'badge' => 'New', 'rating' => 4, 'is_featured' => true],
            ['name' => 'Luma Smart Watch', 'slug' => 'luma-smart-watch', 'category' => 'Electronics', 'description' => 'Track fitness, sleep, calls and notifications from a crisp always-on display.', 'price' => 199.00, 'compare_at_price' => 249.00, 'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=85', 'badge' => 'Sale', 'rating' => 5, 'is_featured' => true],
            ['name' => 'Form Ceramic Vase', 'slug' => 'form-ceramic-vase', 'category' => 'Home', 'description' => 'A sculptural matte ceramic vase that brings quiet texture to shelves and tables.', 'price' => 48.00, 'compare_at_price' => null, 'image' => 'https://images.unsplash.com/photo-1618220179428-22790b461013?auto=format&fit=crop&w=900&q=85', 'badge' => null, 'rating' => 4, 'is_featured' => false],
            ['name' => 'Pulse Running Shoes', 'slug' => 'pulse-running-shoes', 'category' => 'Sports', 'description' => 'Lightweight running shoes with responsive cushioning and breathable recycled mesh.', 'price' => 110.00, 'compare_at_price' => 135.00, 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=85', 'badge' => 'Popular', 'rating' => 5, 'is_featured' => true],
            ['name' => 'Studio Desk Lamp', 'slug' => 'studio-desk-lamp', 'category' => 'Home', 'description' => 'Minimal adjustable LED task lighting with warm and cool modes.', 'price' => 72.00, 'compare_at_price' => null, 'image' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=85', 'badge' => null, 'rating' => 5, 'is_featured' => false],
            ['name' => 'Arc Sunglasses', 'slug' => 'arc-sunglasses', 'category' => 'Fashion', 'description' => 'Modern polarized sunglasses with lightweight frames and full UV protection.', 'price' => 64.00, 'compare_at_price' => 80.00, 'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=85', 'badge' => 'Limited', 'rating' => 4, 'is_featured' => false],
            ['name' => 'Core Water Bottle', 'slug' => 'core-water-bottle', 'category' => 'Sports', 'description' => 'Double-wall insulated bottle that keeps drinks cold for 24 hours or hot for 12.', 'price' => 38.00, 'compare_at_price' => null, 'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=85', 'badge' => null, 'rating' => 5, 'is_featured' => false],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }

        $faker = fake();
        $categories = [
            'Electronics' => [
                'Wireless Speaker', 'Tablet Stand', 'Portable Charger', 'Mechanical Keyboard',
                'Streaming Camera', 'Desk Microphone', 'Phone Dock', 'Noise-canceling Earbuds',
            ],
            'Fashion' => [
                'Leather Wallet', 'Canvas Tote', 'Wool Beanie', 'Classic Watch',
                'Silk Scarf', 'Travel Pouch', 'Cotton Hoodie', 'Minimal Ring',
            ],
            'Home' => [
                'Linen Cushion', 'Stoneware Mug', 'Wooden Tray', 'Ambient Candle',
                'Throw Blanket', 'Wall Clock', 'Glass Carafe', 'Oak Organizer',
            ],
            'Sports' => [
                'Yoga Mat', 'Gym Duffel', 'Fitness Resistance Band', 'Trail Cap',
                'Training Gloves', 'Sports Headband', 'Cycling Bottle', 'Recovery Roller',
            ],
        ];
        $images = [
            'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1539874754764-5a96559165b0?auto=format&fit=crop&w=900&q=85',
        ];
        $adjectives = ['Nova', 'Studio', 'Luxe', 'Modern', 'Essential', 'Daily', 'Metro', 'Pure'];
        $badges = [null, null, 'New', 'Popular', 'Sale', 'Limited'];

        foreach ($categories as $category => $categoryProducts) {
            foreach ($categoryProducts as $categoryProduct) {
                $name = $faker->randomElement($adjectives).' '.$categoryProduct;
                $basePrice = $faker->randomFloat(2, 25, 220);
                $onSale = $faker->boolean(35);
                $slug = Str::slug($name);

                Product::updateOrCreate(['slug' => $slug], [
                    'name' => $name,
                    'category' => $category,
                    'description' => $faker->sentence(14).' Designed for everyday use with a clean, considered finish.',
                    'price' => $basePrice,
                    'compare_at_price' => $onSale ? round($basePrice * $faker->randomFloat(2, 1.15, 1.35), 2) : null,
                    'image' => $faker->randomElement($images),
                    'badge' => $faker->randomElement($badges),
                    'rating' => $faker->numberBetween(3, 5),
                    'is_featured' => $faker->boolean(25),
                ]);
            }
        }

        $extraNames = [
            'Alpine Travel Case',
            'Cloud Wireless Mouse',
            'Drift Sneakers',
            'Echo Bluetooth Speaker',
            'Focus Reading Lamp',
            'Glide Laptop Sleeve',
            'Halo Desk Charger',
            'Ivory Linen Shirt',
            'Juniper Picnic Set',
            'Kinetic Gym Bag',
            'Lunar Wall Mirror',
            'Mosaic Serving Bowl',
            'Nero Sunglasses',
            'Orbit Table Clock',
            'Pebble Compact Camera',
            'Quartz Phone Stand',
            'Ridge Trail Bottle',
            'Sage Kitchen Towels',
            'Terra Planter',
            'Urban Crossbody Bag',
        ];

        foreach ($extraNames as $index => $productName) {
            $category = array_keys($categories)[($index + $faker->numberBetween(0, 3)) % 4];
            $basePrice = $faker->randomFloat(2, 18, 250);
            $onSale = $faker->boolean(40);

            Product::updateOrCreate(['slug' => Str::slug($productName)], [
                'name' => $productName,
                'category' => $category,
                'description' => $faker->sentence(16).' Built with premium materials for effortless everyday use.',
                'price' => $basePrice,
                'compare_at_price' => $onSale ? round($basePrice * $faker->randomFloat(2, 1.12, 1.30), 2) : null,
                'image' => $faker->randomElement($images),
                'badge' => $faker->randomElement([null, null, 'New', 'Popular', 'Sale']),
                'rating' => $faker->numberBetween(3, 5),
                'is_featured' => $faker->boolean(35),
            ]);
        }
    }
}
