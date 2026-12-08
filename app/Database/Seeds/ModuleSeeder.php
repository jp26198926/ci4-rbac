<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run()
    {
        $modules = [
            ['id' => 1, 'name' => 'dashboard',    'description' => 'Dashboard',      'parent_id' => 1],
            ['id' => 2, 'name' => 'parents',      'description' => 'Parent Module',  'parent_id' => 2],
            ['id' => 3, 'name' => 'modules',      'description' => 'Module',         'parent_id' => 2],
            ['id' => 4, 'name' => 'permissions',  'description' => 'Permission',     'parent_id' => 2],
            ['id' => 5, 'name' => 'roles',        'description' => 'Role',           'parent_id' => 2],
            ['id' => 6, 'name' => 'users',        'description' => 'User Account',   'parent_id' => 2],
            ['id' => 7, 'name' => 'app_settings', 'description' => 'Settings',       'parent_id' => 3],
        ];
        $this->db->table('modules')->insertBatch($modules);
    }
}
