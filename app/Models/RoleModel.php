<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = ['name', 'status_id', 'created_by', 'updated_by', 'deleted_by', 'deleted_reason'];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('roles.*, role_statuses.name AS status_name');
        $builder->join('role_statuses', 'role_statuses.id = roles.status_id', 'left');
        if ($q !== '') {
            $builder->like('roles.name', $q);
        }
        if (!empty($filters['name'])) {
            $builder->like('roles.name', $filters['name']);
        }
        return $builder->orderBy('roles.id')->get()->getResult();
    }
}
