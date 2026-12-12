<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'status_id', 'created_by', 'updated_by', 'deleted_by', 'deleted_reason'];
    protected $useTimestamps = true;

    public function search(string $q = '')
    {
        $builder = $this->builder();
        $builder->select('roles.*, role_statuses.name AS status_name');
        $builder->join('role_statuses', 'role_statuses.id = roles.status_id', 'left');
        if ($q !== '') {
            $builder->like('roles.name', $q);
        }
        return $builder->orderBy('roles.id')->get()->getResult();
    }
}
