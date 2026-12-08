<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserStatusSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('user_statuses')->insertBatch([
            ['id' => 1, 'name' => 'ACTIVE'],
            ['id' => 2, 'name' => 'INACTIVE'],
        ]);
    }
}
