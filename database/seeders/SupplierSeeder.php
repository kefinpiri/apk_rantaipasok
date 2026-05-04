<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name'           => 'PT Maju Bersama',
                'code'           => 'SUP-00001',
                'contact_person' => 'Kefin',
                'email'          => 'kefin@majubersama.com',
                'phone'          => '02112345678',
                'address'        => 'Jl. Gatot Subroto No. 10, Jakarta',
                'city'           => 'Jakarta',
                'status'         => 'active',
            ],
            [
                'name'           => 'CV Jaya Makmur',
                'code'           => 'SUP-00002',
                'contact_person' => 'Rina Kusuma',
                'email'          => 'rina@jayamakmur.com',
                'phone'          => '02298765432',
                'address'        => 'Jl. Asia Afrika No. 5, Bandung',
                'city'           => 'Bandung',
                'status'         => 'active',
            ],
            [
                'name'           => 'UD Sinar Harapan',
                'code'           => 'SUP-00003',
                'contact_person' => 'Komang Wahyu',
                'email'          => 'Komang@sinarharapan.com',
                'phone'          => '03155544333',
                'address'        => 'Jl. Pemuda No. 33, Surabaya',
                'city'           => 'Surabaya',
                'status'         => 'active',
            ],
            [
                'name'           => 'PT Global Distribusi',
                'code'           => 'SUP-00004',
                'contact_person' => 'Moh Syaril',
                'email'          => 'syaril@globaldist.co.id',
                'phone'          => '02133221100',
                'address'        => 'Jl. TB Simatupang No. 88, Jakarta',
                'city'           => 'Jakarta',
                'status'         => 'active',
            ],
        ];

        foreach ($suppliers as $sup) {
            Supplier::firstOrCreate(['code' => $sup['code']], $sup);
        }
    }
}
