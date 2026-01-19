<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Category::create(['name' => 'Makanan', 'is_active' => true]);
        \App\Models\Category::create(['name' => 'Minuman', 'is_active' => true]);
        \App\Models\Category::create(['name' => 'Snack', 'is_active' => true]);
    }
}
