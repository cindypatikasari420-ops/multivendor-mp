<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $vendorRole = Role::firstOrCreate(['name' => 'vendor']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@marketplace.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('040726'),
            ]
        );
        $admin->assignRole($adminRole);

        $vendor = User::firstOrCreate(
            ['email' => 'vendor@marketplace.com'],
            [
                'name' => 'Juragan Gadget',
                'password' => Hash::make('123345678'),
            ]
        );
        $vendor->assignRole([$customerRole, $vendorRole]);

        Shop::firstOrCreate(
            ['user_id' => $vendor->id],
            [
                'name' => 'Medan Tech Store',
                'slug' => 'medan-tech-store',
                'description' => 'Pusat gadget dan aksesoris original terpercaya.',
                'city' => 'Medan',
                'phone' => '081234567890',
                'status' => 'active',
            ]
        );

        $customer = User::firstOrCreate(
            ['email' => 'ferdy@gmail.com'],
            [
                'name' => 'Ferdy Yahya',
                'password' => Hash::make('210206'),
            ]
        );
        $customer->assignRole($customerRole);
    }
}