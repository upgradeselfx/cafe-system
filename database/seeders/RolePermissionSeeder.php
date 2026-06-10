<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Definisi permissions
        $permissions = [
            // Menu
            'view menus', 'create menus', 'edit menus', 'delete menus',
            // Pesanan
            'view orders', 'create orders', 'edit orders', 'cancel orders',
            'update order status',
            // Customer
            'view customers', 'edit customers',
            // Laporan
            'view reports', 'export reports',
            // Pengaturan
            'view settings', 'edit settings',
            // Role
            'manage roles',
            // Promo
            'manage promotions',
            // Reservasi
            'view reservations', 'manage reservations',
            // Dapur
            'view kitchen',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Buat roles & assign permissions
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->givePermissionTo([
            'view menus', 'create menus', 'edit menus',
            'view orders', 'update order status',
            'view customers',
            'view reports', 'export reports',
            'manage promotions',
            'view reservations', 'manage reservations',
        ]);

        $cashier = Role::firstOrCreate(['name' => 'cashier']);
        $cashier->givePermissionTo([
            'view menus',
            'view orders', 'create orders', 'update order status',
            'view customers', 'edit customers',
            'view reservations',
        ]);

        $kitchen = Role::firstOrCreate(['name' => 'kitchen']);
        $kitchen->givePermissionTo([
            'view kitchen', 'view orders', 'update order status',
        ]);

        // Buat user admin pertama
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@cafe.com'],
            [
                'name'     => 'Administrator',
                'password' => bcrypt('password123'),
            ]
        );
        $adminUser->assignRole('admin');

        // Buat user kasir contoh
        $cashierUser = User::firstOrCreate(
            ['email' => 'kasir@cafe.com'],
            [
                'name'     => 'Kasir Utama',
                'password' => bcrypt('password123'),
            ]
        );
        $cashierUser->assignRole('cashier');

        $this->command->info('✓ Roles, permissions & users berhasil dibuat');
        $this->command->info('  Admin: admin@cafe.com / password123');
        $this->command->info('  Kasir: kasir@cafe.com / password123');
    }
}
