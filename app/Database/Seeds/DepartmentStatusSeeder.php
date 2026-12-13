<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DepartmentStatusSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('department_statuses')->insertBatch([
            ['id' => 1, 'name' => 'INACTIVE'],
            ['id' => 2, 'name' => 'ACTIVE'],
        ]);
    }
}
