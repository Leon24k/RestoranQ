<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $mainCourse = Category::create(['name' => 'Main Course']);
        $appetizer = Category::create(['name' => 'Appetizer']);
        $dessert = Category::create(['name' => 'Dessert']);
        $beverage = Category::create(['name' => 'Beverage']);

        // Create menus
        $menus = [
            [
                'category_id'  => $mainCourse->id,
                'name'         => 'Grilled Ribeye Steak',
                'description'  => 'Truffle mash, seasonal vegetables, red wine jus',
                'price'        => 450000,
                'image'        => 'menus/steak-placeholder.jpg',
                'is_available' => true,
            ],
            [
                'category_id'  => $mainCourse->id,
                'name'         => 'Seafood Linguine',
                'description'  => 'Fresh mussels, prawns, calamari, white wine sauce',
                'price'        => 320000,
                'image'        => 'menus/linguine-placeholder.jpg',
                'is_available' => true,
            ],
            [
                'category_id'  => $mainCourse->id,
                'name'         => 'Pan-Seared Salmon',
                'description'  => 'Quinoa salad, asparagus, lemon dill butter',
                'price'        => 280000,
                'image'        => 'menus/salmon-placeholder.jpg',
                'is_available' => true,
            ],
            [
                'category_id'  => $appetizer->id,
                'name'         => 'Margherita Pizza',
                'description'  => 'San Marzano tomatoes, buffalo mozzarella, fresh basil',
                'price'        => 220000,
                'image'        => 'menus/pizza-placeholder.jpg',
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
