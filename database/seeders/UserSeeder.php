<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole     = Role::where('name', 'admin')->first();
        $gudangRole    = Role::where('name', 'staff_gudang')->first();
        $penjualanRole = Role::where('name', 'staff_penjualan')->first();

        User::firstOrCreate(['email' => 'admin@scm.com'], [
            'name'      => 'Administrator',
            'password'  => Hash::make('password'),
            'role_id'   => $adminRole->id,
            'is_active' => true,
            'phone'     => '081234567890',
        ]);

        User::firstOrCreate(['email' => 'gudang@scm.com'], [
            'name'      => 'Staff Gudang',
            'password'  => Hash::make('password'),
            'role_id'   => $gudangRole->id,
            'is_active' => true,
            'phone'     => '081234567891',
        ]);

        User::firstOrCreate(['email' => 'penjualan@scm.com'], [
            'name'      => 'Staff Penjualan',
            'password'  => Hash::make('password'),
            'role_id'   => $penjualanRole->id,
            'is_active' => true,
            'phone'     => '081234567892',
        ]);
    }   
}
