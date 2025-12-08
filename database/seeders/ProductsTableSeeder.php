<?php
// database/seeders/ProductsTableSeeder.php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        // Get a farmer user (create if doesn't exist)
        $farmer = User::firstOrCreate(
            ['email' => 'farmer@example.com'],
            [
                'name' => 'Farm Owner',
                'password' => bcrypt('password'),
                'user_type' => 'farmer',
                'phone' => '9876543210',
                'address' => 'Farm address',
                'farm_name' => 'Green Valley Farm',
                'farm_location' => 'Punjab'
            ]
        );

        $categories = Category::all();

        $products = [
            // Milk Products
            [
                'name' => 'Fresh Cow Milk',
                'slug' => 'fresh-cow-milk',
                'category_id' => $categories->where('slug', 'cow-milk')->first()->id,
                'description' => 'Pure fresh cow milk from grass-fed cows. Boiled and pasteurized.',
                'price' => 60.00,
                'compare_price' => 70.00,
                'unit' => 'liter',
                'stock_quantity' => 100,
                'min_order_qty' => 0.5,
                'max_order_qty' => 5,
                'is_daily' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Buffalo Milk',
                'slug' => 'buffalo-milk',
                'category_id' => $categories->where('slug', 'buffalo-milk')->first()->id,
                'description' => 'Rich and creamy buffalo milk.',
                'price' => 70.00,
                'compare_price' => 80.00,
                'unit' => 'liter',
                'stock_quantity' => 50,
                'min_order_qty' => 0.5,
                'is_featured' => true,
            ],
            [
                'name' => 'Fresh Curd',
                'slug' => 'fresh-curd',
                'category_id' => $categories->where('slug', 'curd-yogurt')->first()->id,
                'description' => 'Homemade fresh curd.',
                'price' => 40.00,
                'unit' => '250g',
                'stock_quantity' => 30,
                'min_order_qty' => 1,
            ],
            
            // Vegetable Products
            [
                'name' => 'Fresh Tomatoes',
                'slug' => 'fresh-tomatoes',
                'category_id' => $categories->where('slug', 'seasonal-vegetables')->first()->id,
                'description' => 'Organic fresh tomatoes.',
                'price' => 25.00,
                'compare_price' => 30.00,
                'unit' => 'kg',
                'stock_quantity' => 50,
                'min_order_qty' => 0.5,
                'is_featured' => true,
            ],
            [
                'name' => 'Spinach',
                'slug' => 'spinach',
                'category_id' => $categories->where('slug', 'leafy-vegetables')->first()->id,
                'description' => 'Fresh green spinach.',
                'price' => 20.00,
                'unit' => 'bunch',
                'stock_quantity' => 40,
                'min_order_qty' => 1,
            ],
            [
                'name' => 'Potatoes',
                'slug' => 'potatoes',
                'category_id' => $categories->where('slug', 'root-vegetables')->first()->id,
                'description' => 'Fresh farm potatoes.',
                'price' => 30.00,
                'unit' => 'kg',
                'stock_quantity' => 100,
                'min_order_qty' => 1,
            ],
            
            // Grain Products
            [
                'name' => 'Basmati Rice',
                'slug' => 'basmati-rice',
                'category_id' => $categories->where('slug', 'rice-wheat')->first()->id,
                'description' => 'Premium quality basmati rice.',
                'price' => 120.00,
                'compare_price' => 140.00,
                'unit' => 'kg',
                'stock_quantity' => 200,
                'min_order_qty' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'Whole Wheat Flour',
                'slug' => 'whole-wheat-flour',
                'category_id' => $categories->where('slug', 'flour-atta')->first()->id,
                'description' => 'Freshly ground whole wheat flour.',
                'price' => 45.00,
                'unit' => 'kg',
                'stock_quantity' => 150,
                'min_order_qty' => 1,
            ],
        ];

        foreach ($products as $productData) {
            Product::create(array_merge($productData, [
                'farmer_id' => $farmer->id,
                'is_active' => true,
            ]));
        }
    }
}