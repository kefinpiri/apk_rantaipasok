<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Stock;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        // Data stok: [sku => [kode_gudang => jumlah]]
        $stockData = [
            'ELK-001' => ['WH-001' => 25, 'WH-002' => 10, 'WH-003' => 8],
            'ELK-002' => ['WH-001' => 5,  'WH-002' => 3,  'WH-003' => 2],
            'ELK-003' => ['WH-001' => 50, 'WH-002' => 30, 'WH-003' => 20],
            'ELK-004' => ['WH-001' => 40, 'WH-002' => 25, 'WH-003' => 15],
            'ELK-005' => ['WH-001' => 15, 'WH-002' => 10, 'WH-003' => 8],
            'ELK-006' => ['WH-001' => 12, 'WH-002' => 8,  'WH-003' => 5],
        ];

        foreach ($stockData as $sku => $warehouseQtys) {
            $product = Product::where('sku', $sku)->first();
            if (!$product) continue;

            foreach ($warehouseQtys as $whCode => $qty) {
                $warehouse = Warehouse::where('code', $whCode)->first();
                if (!$warehouse) continue;

                Stock::updateOrCreate(
                    [
                        'product_id'   => $product->id,
                        'warehouse_id' => $warehouse->id,
                    ],
                    ['quantity' => $qty]
                );
            }
        }
    }
}
