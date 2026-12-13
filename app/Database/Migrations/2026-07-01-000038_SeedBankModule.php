<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SeedBankModule extends Migration
{
    public function up()
    {
        $db = $this->db;
        $parentId = $db->table('parents')->select('id')->where('name', 'Data')->get()->getRow()->id ?? 5;

        if (! $db->table('modules')->where('name', 'banks')->countAllResults()) {
            $db->table('modules')->insert([
                'name' => 'banks', 'description' => 'Bank',
                'parent_id' => (int) $parentId, 'status_id' => 2,
            ]);
        }
        $moduleId = (int) $db->table('modules')->select('id')->where('name', 'banks')->get()->getRow()->id;
        foreach ($db->table('permissions')->get()->getResult() as $p) {
            $has = $db->table('role_permissions')
                ->where('role_id', 1)->where('module_id', $moduleId)->where('permission_id', $p->id)
                ->countAllResults();
            if (! $has) {
                $db->table('role_permissions')->insert([
                    'role_id' => 1, 'module_id' => $moduleId, 'permission_id' => $p->id,
                    'created_by' => 0, 'updated_by' => 0,
                ]);
            }
        }
    }

    public function down()
    {
        $row = $this->db->table('modules')->select('id')->where('name', 'banks')->get()->getRow();
        if ($row) {
            $this->db->table('role_permissions')->where('module_id', $row->id)->delete();
            $this->db->table('modules')->where('id', $row->id)->delete();
        }
    }
}
