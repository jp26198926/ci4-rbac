<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = $this->db->table('permissions')->get()->getResult();
        $modules     = $this->db->table('modules')->get()->getResult();

        $data = [];
        foreach ($modules as $m) {
            foreach ($permissions as $p) {
                $data[] = [
                    'role_id'       => 1, // Administrator
                    'module_id'     => $m->id,
                    'permission_id' => $p->id,
                ];
            }
        }
        $this->db->table('role_permissions')->insertBatch($data);
    }
}
