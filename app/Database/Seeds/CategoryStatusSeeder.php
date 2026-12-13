<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategoryStatusSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('category_statuses')->insertBatch([
            ['id' => 1, 'name' => 'INACTIVE'],
            ['id' => 2, 'name' => 'ACTIVE'],
        ]);
    }
}
