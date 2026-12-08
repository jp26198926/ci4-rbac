<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['id' => 1, 'name' => 'Administrator'],
            ['id' => 2, 'name' => 'Warehouse Staff'],
            ['id' => 3, 'name' => 'VIP'],
            ['id' => 4, 'name' => 'Warehouse Manager'],
            ['id' => 5, 'name' => 'Store Manager'],
            ['id' => 6, 'name' => 'Cashier'],
            ['id' => 7, 'name' => 'Kitchen Staff'],
            ['id' => 8, 'name' => 'Kitchen Manager'],
            ['id' => 9, 'name' => 'General Manager'],
        ];
        $this->db->table('roles')->insertBatch($roles);
    }
}
