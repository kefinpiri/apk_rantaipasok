<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $elektronik = Category::where('slug', 'elektronik')->first();
        $pakaian    = Category::where('slug', 'pakaian')->first();
        $makanan    = Category::where('slug', 'makanan-minuman')->first();
        $kesehatan  = Category::where('slug', 'kesehatan')->first();
        $olahraga   = Category::where('slug', 'olahraga')->first();

        $products = [
            // Elektronik
            [
                'category_id' => $elektronik->id,
                'name'        => 'Kulkas 2 Pintu LG',
                'sku'         => 'ELK-001',
                'unit'        => 'pcs',
                'buy_price'   => 3200000,
                'sell_price'  => 3800000,
                'min_stock'   => 3,
                'description' => 'Kulkas LG 2 pintu hemat listrik',
                'is_active'   => true,
            ],

            [
                'category_id' => $elektronik->id,
                'name'        => 'Mesin Cuci Samsung 8Kg',
                'sku'         => 'ELK-002',
                'unit'        => 'pcs',
                'buy_price'   => 2800000,
                'sell_price'  => 3400000,
                'min_stock'   => 2,
                'description' => 'Mesin cuci otomatis Samsung 8Kg',
                'is_active'   => true,
            ],

            [
                'category_id' => $elektronik->id,
                'name'        => 'TV LED Polytron 32 Inch',
                'sku'         => 'ELK-003',
                'unit'        => 'pcs',
                'buy_price'   => 1800000,
                'sell_price'  => 2300000,
                'min_stock'   => 4,
                'description' => 'TV LED Polytron 32 inch HD',
                'is_active'   => true,
            ],
            [
                'category_id' => $elektronik->id,
                'name'        => 'AC Panasonic 1 PK',
                'sku'         => 'ELK-004',
                'unit'        => 'pcs',
                'buy_price'   => 3500000,
                'sell_price'  => 4200000,
                'min_stock'   => 2,
                'description' => 'AC Panasonic inverter 1 PK',
                'is_active'   => true,
            ],
            [
                'category_id' => $elektronik->id,
                'name'        => 'Rice Cooker Miyako',
                'sku'         => 'ELK-005',
                'unit'        => 'pcs',
                'buy_price'   => 180000,
                'sell_price'  => 250000,
                'min_stock'   => 10,
                'description' => 'Rice cooker Miyako 1.8 liter',
                'is_active'   => true,
            ],
            [
                'category_id' => $elektronik->id,
                'name'        => 'Blender Philips',
                'sku'         => 'ELK-006',
                'unit'        => 'pcs',
                'buy_price'   => 250000,
                'sell_price'  => 340000,
                'min_stock'   => 8,
                'description' => 'Blender Philips multifungsi',
                'is_active'   => true,
            ],


        ];

        foreach ($products as $prod) {
            Product::firstOrCreate(['sku' => $prod['sku']], $prod);
        }
    }
}
