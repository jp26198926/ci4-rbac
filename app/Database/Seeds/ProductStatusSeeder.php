<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductStatusSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('product_statuses')->insertBatch([
            ['id' => 1, 'name' => 'INACTIVE'],
            ['id' => 2, 'name' => 'ACTIVE'],
        ]);
    }
}
