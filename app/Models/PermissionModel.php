<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table = 'permissions';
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
        $builder->select('permissions.*, permission_statuses.name AS status_name');
        $builder->join('permission_statuses', 'permission_statuses.id = permissions.status_id', 'left');
        if ($q !== '') {
            $builder->like('permissions.name', $q);
        }
        if (!empty($filters['name'])) {
            $builder->like('permissions.name', $filters['name']);
        }
        return $builder->orderBy('permissions.id')->get()->getResult();
    }
}
