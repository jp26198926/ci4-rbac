<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LocationStatusSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('location_statuses')->insertBatch([
            ['id' => 1, 'name' => 'INACTIVE'],
            ['id' => 2, 'name' => 'ACTIVE'],
        ]);
    }
}
