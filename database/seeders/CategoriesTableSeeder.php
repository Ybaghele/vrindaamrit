<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            // Milk & Dairy
            [
                'name' => 'Cow Milk',
                'slug' => 'cow-milk',
                'type' => 'milk',
                'icon' => 'fas fa-wine-bottle',
                'description' => 'Fresh cow milk delivered daily',
            ],
            [
                'name' => 'Buffalo Milk',
                'slug' => 'buffalo-milk',
                'type' => 'milk',
                'icon' => 'fas fa-wine-bottle',
                'description' => 'Pure buffalo milk',
            ],
            [
                'name' => 'Curd & Yogurt',
                'slug' => 'curd-yogurt',
                'type' => 'milk',
                'icon' => 'fas fa-blender',
                'description' => 'Fresh curd and yogurt',
            ],
            // Vegetables
            [
                'name' => 'Leafy Vegetables',
                'slug' => 'leafy-vegetables',
                'type' => 'vegetable',
                'icon' => 'fas fa-leaf',
                'description' => 'Spinach, coriander, mint etc.',
            ],
            [
                'name' => 'Root Vegetables',
                'slug' => 'root-vegetables',
                'type' => 'vegetable',
                'icon' => 'fas fa-carrot',
                'description' => 'Potato, onion, carrot, beetroot',
            ],
            [
                'name' => 'Seasonal Vegetables',
                'slug' => 'seasonal-vegetables',
                'type' => 'vegetable',
                'icon' => 'fas fa-seedling',
                'description' => 'Fresh seasonal vegetables',
            ],
            // Grains
            [
                'name' => 'Rice & Wheat',
                'slug' => 'rice-wheat',
                'type' => 'grain',
                'icon' => 'fas fa-wheat-alt',
                'description' => 'Premium rice and wheat',
            ],
            [
                'name' => 'Pulses & Lentils',
                'slug' => 'pulses-lentils',
                'type' => 'grain',
                'icon' => 'fas fa-seedling',
                'description' => 'Various pulses and lentils',
            ],
            [
                'name' => 'Flour & Atta',
                'slug' => 'flour-atta',
                'type' => 'grain',
                'icon' => 'fas fa-bread-slice',
                'description' => 'Freshly ground flour',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}