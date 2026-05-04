<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'admin',           'label' => 'Administrator'],
            ['name' => 'staff_gudang',    'label' => 'Staff Gudang'],
            ['name' => 'staff_penjualan', 'label' => 'Staff Penjualan'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
