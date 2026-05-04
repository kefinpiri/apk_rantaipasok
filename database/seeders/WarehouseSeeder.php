<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = [
            [
                'name'      => 'Gudang Utama Jakarta',
                'code'      => 'WH-001',
                'city'      => 'Jakarta',
                'address'   => 'Jl. Industri Raya No. 1, Jakarta Utara',
                'phone'     => '02112345678',
                'pic_name'  => 'Budi Santoso',
                'is_active' => true,
            ],
            [
                'name'      => 'Gudang Bandung',
                'code'      => 'WH-002',
                'city'      => 'Bandung',
                'address'   => 'Jl. Soekarno Hatta No. 22, Bandung',
                'phone'     => '02298765432',
                'pic_name'  => 'Sari Dewi',
                'is_active' => true,
            ],
            [
                'name'      => 'Gudang Surabaya',
                'code'      => 'WH-003',
                'city'      => 'Surabaya',
                'address'   => 'Jl. Rungkut Industri No. 5, Surabaya',
                'phone'     => '03155544333',
                'pic_name'  => 'Ahmad Rizki',
                'is_active' => true,
            ],
        ];

        foreach ($warehouses as $wh) {
            Warehouse::firstOrCreate(['code' => $wh['code']], $wh);
        }
    }
}
