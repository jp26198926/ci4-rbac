<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SeedSetupModules extends Migration
{
    private const MODULES = [
        ['name' => 'uoms', 'description' => 'UOM'],
        ['name' => 'gst_types', 'description' => 'GST Type'],
        ['name' => 'payment_terms', 'description' => 'Payment Term'],
        ['name' => 'payment_methods', 'description' => 'Payment Method'],
        ['name' => 'categories', 'description' => 'Category'],
    ];

    public function up()
    {
        $db = $this->db;
        $parentId = $db->table('parents')->select('id')->where('name', 'Data')->get()->getRow()->id ?? 5;
        $permissions = $db->table('permissions')->get()->getResult();

        foreach (self::MODULES as $m) {
            if (! $db->table('modules')->where('name', $m['name'])->countAllResults()) {
                $db->table('modules')->insert([
                    'name' => $m['name'],
                    'description' => $m['description'],
                    'parent_id' => (int) $parentId,
                    'status_id' => 2,
                ]);
            }
            $moduleId = (int) $db->table('modules')->select('id')->where('name', $m['name'])->get()->getRow()->id;
            foreach ($permissions as $p) {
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
    }

    public function down()
    {
        foreach (self::MODULES as $m) {
            $row = $this->db->table('modules')->select('id')->where('name', $m['name'])->get()->getRow();
            if ($row) {
                $this->db->table('role_permissions')->where('module_id', $row->id)->delete();
                $this->db->table('modules')->where('id', $row->id)->delete();
            }
        }
    }
}
