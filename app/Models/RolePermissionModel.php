<?php

namespace App\Models;

use CodeIgniter\Model;

class RolePermissionModel extends Model
{
    protected $table = 'role_permissions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['role_id', 'module_id', 'permission_id', 'created_by', 'updated_by', 'deleted_by', 'deleted_reason'];
    protected $useTimestamps = false;

    public function byRole(int $roleId)
    {
        return $this->builder()
            ->select('role_permissions.*, modules.name AS module_name, modules.description AS module_description, permissions.name AS permission_name')
            ->join('modules', 'modules.id = role_permissions.module_id')
            ->join('permissions', 'permissions.id = role_permissions.permission_id')
            ->where('role_id', $roleId)
            ->orderBy('modules.description')
            ->orderBy('permissions.id')
            ->get()
            ->getResult();
    }
}
