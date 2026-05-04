<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name'         => 'Toko Elektronik Murah',
                'code'         => 'CUS-00001',
                'email'        => 'tokoelektronik@email.com',
                'phone'        => '08111234567',
                'address'      => 'Jl. Pasar Baru No. 12, Jakarta',
                'city'         => 'Jakarta',
                'type'         => 'wholesale',
                'credit_limit' => 50000000,
                'status'       => 'active',
            ],
            [
                'name'         => 'Siti Rahayuningsih',
                'code'         => 'CUS-00002',
                'email'        => 'siti.rahayu@gmail.com',
                'phone'        => '08122345678',
                'address'      => 'Jl. Margonda Raya No. 5, Depok',
                'city'         => 'Depok',
                'type'         => 'retail',
                'credit_limit' => 5000000,
                'status'       => 'active',
            ],
            [
                'name'         => 'PT Berkah Jaya',
                'code'         => 'CUS-00003',
                'email'        => 'procurement@berkah.co.id',
                'phone'        => '02155667788',
                'address'      => 'Jl. Sudirman No. 99, Jakarta',
                'city'         => 'Jakarta',
                'type'         => 'corporate',
                'credit_limit' => 200000000,
                'status'       => 'active',
            ],
            [
                'name'         => 'Toko Serba Ada',
                'code'         => 'CUS-00004',
                'email'        => 'serba.ada@gmail.com',
                'phone'        => '08133456789',
                'address'      => 'Jl. Dago No. 77, Bandung',
                'city'         => 'Bandung',
                'type'         => 'wholesale',
                'credit_limit' => 25000000,
                'status'       => 'active',
            ],
            [
                'name'         => 'Rahmat Hidayat',
                'code'         => 'CUS-00005',
                'email'        => 'rahmat.h@gmail.com',
                'phone'        => '08144567890',
                'address'      => 'Jl. Pajajaran No. 3, Bogor',
                'city'         => 'Bogor',
                'type'         => 'retail',
                'credit_limit' => 2000000,
                'status'       => 'active',
            ],
        ];

        foreach ($customers as $cust) {
            Customer::firstOrCreate(['code' => $cust['code']], $cust);
        }
    }
}
