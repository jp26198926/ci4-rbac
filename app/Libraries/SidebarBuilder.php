<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;

class SidebarBuilder
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Build sidebar data for a role.
     * Returns ['parents' => [...], 'modules' => [...]]
     */
    public function build(int $roleId): array
    {
        // Parents that have at least one allowed module for this role
        $parents = $this->db->table('role_permissions rp')
            ->select('p.id, p.name, p.description, p.icon, p.sort_order')
            ->join('modules m', 'm.id = rp.module_id')
            ->join('parents p', 'p.id = m.parent_id')
            ->where('rp.role_id', $roleId)
            ->groupBy('p.id, p.name, p.description, p.icon, p.sort_order')
            ->orderBy('p.sort_order', 'ASC')
            ->get()
            ->getResult();

        // Modules allowed for this role
        $modules = $this->db->table('role_permissions rp')
            ->select('m.id, m.name, m.description, m.parent_id, m.sort_order')
            ->join('modules m', 'm.id = rp.module_id')
            ->where('rp.role_id', $roleId)
            ->groupBy('m.id, m.name, m.description, m.parent_id, m.sort_order')
            ->orderBy('m.parent_id')
            ->orderBy('m.sort_order', 'ASC')
            ->orderBy('m.description')
            ->get()
            ->getResult();

        return ['parents' => $parents, 'modules' => $modules];
    }

    /**
     * Get permission list per module for a role.
     * Returns assoc: module_slug => [permission_name, ...]
     */
    public function permissionsByRole(int $roleId): array
    {
        $rows = $this->db->table('role_permissions rp')
            ->select('m.name AS module_slug, p.name AS permission')
            ->join('modules m', 'm.id = rp.module_id')
            ->join('permissions p', 'p.id = rp.permission_id')
            ->where('rp.role_id', $roleId)
            ->get()
            ->getResult();

        $result = [];
        foreach ($rows as $r) {
            $result[$r->module_slug][] = strtolower($r->permission);
        }
        return $result;
    }
}
