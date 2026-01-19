<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $foodCategory = \App\Models\Category::where('name', 'Makanan')->first();
        $drinkCategory = \App\Models\Category::where('name', 'Minuman')->first();
        $snackCategory = \App\Models\Category::where('name', 'Snack')->first();

        $items = [
            [$foodCategory, 'Nasi Goreng', 25000],
            [$foodCategory, 'Mie Ayam', 20000],
            [$foodCategory, 'Ayam Geprek', 28000],
            [$foodCategory, 'Sate Ayam', 30000],
            [$drinkCategory, 'Es Teh', 8000],
            [$drinkCategory, 'Kopi Susu', 15000],
            [$drinkCategory, 'Jus Alpukat', 20000],
            [$snackCategory, 'Pisang Goreng', 12000],
            [$snackCategory, 'Kentang Goreng', 18000],
            [$snackCategory, 'Bakwan Jagung', 10000],
        ];

        foreach ($items as [$category, $name, $price]) {
            if (!$category) {
                continue;
            }

            \App\Models\Product::create([
                'category_id' => $category->id,
                'name' => $name,
                'sku' => null,
                'price' => $price,
                'cost' => null,
                'stock_tracked' => true,
                'stock' => 50,
                'min_stock' => 5,
                'is_active' => true,
                'image_path' => null,
            ]);
        }
    }
}
