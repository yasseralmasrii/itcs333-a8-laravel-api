<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Mechanical Keyboard', 'price' => 89.99, 'stock' => 25],
            ['name' => 'Wireless Mouse', 'price' => 39.50, 'stock' => 40],
            ['name' => 'USB-C Hub', 'price' => 49.00, 'stock' => 30],
            ['name' => '27-inch Monitor', 'price' => 299.99, 'stock' => 12],
            ['name' => 'Laptop Stand', 'price' => 29.95, 'stock' => 50],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
