<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $menus = [
            // ========== COFFEE ==========
            [
                'name' => 'Espresso',
                'description' => 'Kopi hitam pekat dengan rasa yang kuat dan bold',
                'price' => 18000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Americano',
                'description' => 'Espresso yang diencerkan dengan air panas',
                'price' => 20000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Cappuccino',
                'description' => 'Espresso dengan susu steamed dan foam yang lembut',
                'price' => 25000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Caffe Latte',
                'description' => 'Espresso dengan susu steamed yang creamy',
                'price' => 28000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Caramel Macchiato',
                'description' => 'Latte dengan vanilla dan caramel sauce',
                'price' => 32000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Mocha',
                'description' => 'Campuran espresso, coklat, dan susu',
                'price' => 30000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Flat White',
                'description' => 'Double shot espresso dengan microfoam susu',
                'price' => 27000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Affogato',
                'description' => 'Espresso shot dituang di atas vanilla ice cream',
                'price' => 35000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Vietnamese Coffee',
                'description' => 'Kopi vietnam dengan condensed milk',
                'price' => 22000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Kopi Susu Gula Aren',
                'description' => 'Kopi lokal dengan gula aren dan susu',
                'price' => 20000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'V60 Coffee',
                'description' => 'Manual brew dengan single origin beans',
                'price' => 25000,
                'category' => 'coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Cold Brew',
                'description' => 'Kopi diseduh dengan air dingin selama 12 jam',
                'price' => 30000,
                'category' => 'coffee',
                'is_available' => true,
            ],

            // ========== NON-COFFEE ==========
            [
                'name' => 'Chocolate',
                'description' => 'Minuman coklat panas yang creamy',
                'price' => 22000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Matcha Latte',
                'description' => 'Teh hijau Jepang dengan susu',
                'price' => 28000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Taro Latte',
                'description' => 'Minuman taro dengan susu yang manis',
                'price' => 26000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Red Velvet',
                'description' => 'Minuman red velvet yang creamy',
                'price' => 30000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Thai Tea',
                'description' => 'Teh Thailand yang manis dan creamy',
                'price' => 20000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Lemon Tea',
                'description' => 'Teh segar dengan perasan lemon',
                'price' => 18000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Strawberry Smoothie',
                'description' => 'Smoothie strawberry segar dengan yogurt',
                'price' => 28000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Mango Smoothie',
                'description' => 'Smoothie mangga segar dan manis',
                'price' => 28000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Orange Juice',
                'description' => 'Jus jeruk segar 100% tanpa gula tambahan',
                'price' => 20000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],
            [
                'name' => 'Mineral Water',
                'description' => 'Air mineral kemasan 600ml',
                'price' => 8000,
                'category' => 'non-coffee',
                'is_available' => true,
            ],

            // ========== FOOD ==========
            [
                'name' => 'Nasi Goreng',
                'description' => 'Nasi goreng spesial dengan telur dan ayam',
                'price' => 25000,
                'category' => 'food',
                'is_available' => true,
            ],
            [
                'name' => 'Mie Goreng',
                'description' => 'Mie goreng pedas dengan sayuran',
                'price' => 22000,
                'category' => 'food',
                'is_available' => true,
            ],
            [
                'name' => 'Sandwich Club',
                'description' => 'Triple decker sandwich dengan chicken, bacon, dan sayur',
                'price' => 35000,
                'category' => 'food',
                'is_available' => true,
            ],
            [
                'name' => 'Croissant',
                'description' => 'Croissant butter yang renyah',
                'price' => 18000,
                'category' => 'food',
                'is_available' => true,
            ],
            [
                'name' => 'Chicken Pasta',
                'description' => 'Pasta aglio olio dengan grilled chicken',
                'price' => 38000,
                'category' => 'food',
                'is_available' => true,
            ],
            [
                'name' => 'Spaghetti Carbonara',
                'description' => 'Pasta carbonara creamy dengan beef bacon',
                'price' => 40000,
                'category' => 'food',
                'is_available' => true,
            ],
            [
                'name' => 'French Fries',
                'description' => 'Kentang goreng crispy dengan saus sambal',
                'price' => 18000,
                'category' => 'food',
                'is_available' => true,
            ],
            [
                'name' => 'Chicken Wings',
                'description' => '5 pcs sayap ayam goreng dengan saus BBQ',
                'price' => 30000,
                'category' => 'food',
                'is_available' => true,
            ],

            // ========== SNACK ==========
            [
                'name' => 'Brownie',
                'description' => 'Brownies coklat yang fudgy',
                'price' => 15000,
                'category' => 'snack',
                'is_available' => true,
            ],
            [
                'name' => 'Cheesecake',
                'description' => 'New York style cheesecake dengan berry sauce',
                'price' => 25000,
                'category' => 'snack',
                'is_available' => true,
            ],
            [
                'name' => 'Tiramisu',
                'description' => 'Dessert Italia dengan kopi dan mascarpone',
                'price' => 28000,
                'category' => 'snack',
                'is_available' => true,
            ],
            [
                'name' => 'Donut',
                'description' => 'Donut dengan berbagai topping',
                'price' => 12000,
                'category' => 'snack',
                'is_available' => true,
            ],
            [
                'name' => 'Cookies',
                'description' => '3 pcs cookies chocolate chip',
                'price' => 15000,
                'category' => 'snack',
                'is_available' => true,
            ],
            [
                'name' => 'Banana Cake',
                'description' => 'Cake pisang yang moist dan lembut',
                'price' => 18000,
                'category' => 'snack',
                'is_available' => true,
            ],
            [
                'name' => 'Muffin',
                'description' => 'Blueberry muffin yang fluffy',
                'price' => 16000,
                'category' => 'snack',
                'is_available' => true,
            ],
            [
                'name' => 'Waffle',
                'description' => 'Waffle crispy dengan ice cream dan maple syrup',
                'price' => 30000,
                'category' => 'snack',
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}