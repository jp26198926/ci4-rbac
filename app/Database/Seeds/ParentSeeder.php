<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ParentSeeder extends Seeder
{
    public function run()
    {
        $parents = [
            ['id' => 1, 'name' => 'Dashboard',     'description' => 'Dashboard',     'icon' => 'fa-home',        'sort_order' => 1],
            ['id' => 2, 'name' => 'Administration','description' => 'Administration','icon' => 'fa-gear',        'sort_order' => 100],
            ['id' => 3, 'name' => 'Maintenance',   'description' => 'Maintenance',   'icon' => 'fa-wrench',      'sort_order' => 99],
            ['id' => 4, 'name' => 'Setup',         'description' => 'Setup',         'icon' => 'fa-thumbs-up',   'sort_order' => 95],
            ['id' => 5, 'name' => 'Data',          'description' => 'Data',          'icon' => 'fa-tags',        'sort_order' => 94],
        ];
        $this->db->table('parents')->insertBatch($parents);
    }
}
