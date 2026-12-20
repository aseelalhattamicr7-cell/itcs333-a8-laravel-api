<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Laptop',
                'price' => 450.00,
                'stock' => 10,
            ],
            [
                'name' => 'Keyboard',
                'price' => 25.00,
                'stock' => 30,
            ],
            [
                'name' => 'Mouse',
                'price' => 15.00,
                'stock' => 40,
            ],
            [
                'name' => 'Monitor',
                'price' => 120.00,
                'stock' => 15,
            ],
            [
                'name' => 'Headphones',
                'price' => 35.00,
                'stock' => 20,
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}