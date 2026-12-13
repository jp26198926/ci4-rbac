<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Register departments module under parent Data and grant admin permissions.
 */
class SeedDepartmentsModule extends Migration
{
    public function up()
    {
        $db = $this->db;

        // Parent "Data" (seeded as id 5); look up by name to be safe
        $parentId = $db->table('parents')->select('id')->where('name', 'Data')->get()->getRow()->id ?? 5;

        $exists = $db->table('modules')->where('name', 'departments')->countAllResults();
        if (! $exists) {
            $db->table('modules')->insert([
                'name'        => 'departments',
                'description' => 'Department',
                'parent_id'   => (int) $parentId,
                'status_id'   => 2,
            ]);
        }

        $moduleId = (int) $db->table('modules')->select('id')->where('name', 'departments')->get()->getRow()->id;
        $permissions = $db->table('permissions')->get()->getResult();

        foreach ($permissions as $p) {
            $has = $db->table('role_permissions')
                ->where('role_id', 1)
                ->where('module_id', $moduleId)
                ->where('permission_id', $p->id)
                ->countAllResults();
            if (! $has) {
                $db->table('role_permissions')->insert([
                    'role_id'       => 1,
                    'module_id'     => $moduleId,
                    'permission_id' => $p->id,
                    'created_by'    => 0,
                    'updated_by'    => 0,
                ]);
            }
        }
    }

    public function down()
    {
        $row = $this->db->table('modules')->select('id')->where('name', 'departments')->get()->getRow();
        if ($row) {
            $this->db->table('role_permissions')->where('module_id', $row->id)->delete();
            $this->db->table('modules')->where('id', $row->id)->delete();
        }
    }
}
