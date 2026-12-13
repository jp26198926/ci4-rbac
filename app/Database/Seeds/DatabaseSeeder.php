<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(UserStatusSeeder::class);
        $this->call(ParentStatusSeeder::class);
        $this->call(ModuleStatusSeeder::class);
        $this->call(PermissionStatusSeeder::class);
        $this->call(RoleStatusSeeder::class);
        $this->call(DepartmentStatusSeeder::class);
        $this->call(AppTimezoneSeeder::class);
        $this->call(AppCurrencySeeder::class);
        $this->call(UomStatusSeeder::class);
        $this->call(UomSeeder::class);
        $this->call(GstTypeStatusSeeder::class);
        $this->call(GstTypeSeeder::class);
        $this->call(PaymentTermStatusSeeder::class);
        $this->call(PaymentTermSeeder::class);
        $this->call(PaymentMethodStatusSeeder::class);
        $this->call(PaymentMethodSeeder::class);
        $this->call(CategoryStatusSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(ParentSeeder::class);
        $this->call(ModuleSeeder::class);
        $this->call(RolePermissionSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(AppSettingsSeeder::class);
    }
}
