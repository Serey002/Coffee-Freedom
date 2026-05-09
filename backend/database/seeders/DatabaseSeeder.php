<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@coffeefreedom.test'],
            [
                'name' => 'Coffee Freedom Admin',
                'password' => 'password',
                'role' => 'admin',
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'customer@coffeefreedom.test'],
            [
                'name' => 'Coffee Freedom Customer',
                'password' => 'password',
                'role' => 'customer',
            ],
        );

        $categories = collect([
            ['name' => 'Coffee Beans', 'description' => 'Whole-bean blends for espresso, filter, and cold brew.'],
            ['name' => 'Hot Coffee', 'description' => 'Freshly brewed classics with rich aroma.'],
            ['name' => 'Cold Coffee', 'description' => 'Chilled coffee drinks built for slow afternoons.'],
            ['name' => 'Equipment', 'description' => 'Brewers, grinders, and tools for better home coffee.'],
            ['name' => 'Accessories', 'description' => 'Cups, filters, storage, and coffee bar essentials.'],
        ])->mapWithKeys(fn (array $category) => [
            $category['name'] => Category::query()->updateOrCreate(['name' => $category['name']], $category),
        ]);

        $products = [
            ['Coffee Beans', 'Freedom House Blend Beans', 'Chocolate, roasted almond, and a clean caramel finish.', 14.50, 40],
            ['Coffee Beans', 'Single Origin Espresso Beans', 'Bold espresso roast with berry sweetness and cocoa depth.', 18.00, 28],
            ['Hot Coffee', 'Classic Americano', 'Double espresso with hot water for a smooth daily cup.', 3.75, 100],
            ['Hot Coffee', 'Velvet Cappuccino', 'Espresso, steamed milk, and dense microfoam.', 4.50, 100],
            ['Cold Coffee', 'Cold Brew Bottle', 'Slow-steeped cold brew with low acidity and natural sweetness.', 5.25, 60],
            ['Cold Coffee', 'Iced Caramel Latte', 'Espresso over ice with milk and caramel notes.', 5.75, 75],
            ['Equipment', 'Freedom Ceramic Dripper', 'A precise pour-over dripper for clean home brewing.', 24.00, 16],
            ['Equipment', 'Manual Burr Grinder', 'Portable grinder with consistent burr adjustment.', 49.00, 10],
            ['Accessories', 'Insulated Coffee Tumbler', 'Keeps coffee hot or cold during the commute.', 22.00, 25],
            ['Accessories', 'Reusable Cotton Filters', 'Washable filters for a softer, sustainable brew.', 12.00, 35],
        ];

        foreach ($products as [$categoryName, $name, $description, $price, $stock]) {
            Product::query()->updateOrCreate(
                ['name' => $name],
                [
                    'category_id' => $categories[$categoryName]->id,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                ],
            );
        }
    }
}
