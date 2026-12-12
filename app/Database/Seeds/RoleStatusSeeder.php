<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleStatusSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('role_statuses')->insertBatch([
            ['id' => 1, 'name' => 'INACTIVE'],
            ['id' => 2, 'name' => 'ACTIVE'],
        ]);
    }
}
