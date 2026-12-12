<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table = 'permissions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'status_id', 'created_by', 'updated_by', 'deleted_by', 'deleted_reason'];
    protected $useTimestamps = true;

    public function search(string $q = '')
    {
        $builder = $this->builder();
        $builder->select('permissions.*, permission_statuses.name AS status_name');
        $builder->join('permission_statuses', 'permission_statuses.id = permissions.status_id', 'left');
        if ($q !== '') {
            $builder->like('permissions.name', $q);
        }
        return $builder->orderBy('permissions.id')->get()->getResult();
    }
}
