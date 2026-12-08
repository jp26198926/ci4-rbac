<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = ['Add', 'Modify', 'Delete', 'Sendback', 'Audit', 'Activate', 'Print', 'Generate', 'Export'];
        $data = [];
        foreach ($permissions as $i => $p) {
            $data[] = ['id' => $i + 1, 'name' => $p];
        }
        $this->db->table('permissions')->insertBatch($data);
    }
}
