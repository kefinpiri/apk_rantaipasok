<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik',        'description' => 'Produk elektronik dan gadget'],
            ['name' => 'Pakaian',           'description' => 'Pakaian dan aksesoris'],
            ['name' => 'Makanan Minuman',   'description' => 'Produk konsumsi'],
            ['name' => 'Peralatan Rumah',   'description' => 'Peralatan dan furnitur rumah'],
            ['name' => 'Kesehatan',         'description' => 'Produk kesehatan dan kecantikan'],
            ['name' => 'Olahraga',          'description' => 'Perlengkapan olahraga'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name'        => $cat['name'],
                    'slug'        => Str::slug($cat['name']),
                    'description' => $cat['description'],
                    'is_active'   => true,
                ]
            );
        }
    }
}
