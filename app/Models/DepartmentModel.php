<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartmentModel extends Model
{
    protected $table = 'departments';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = [
        'name', 'description', 'status_id', 'deleted_reason',
        'created_by', 'updated_by', 'deleted_by',
    ];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('departments.*, department_statuses.name AS status_name');
        $builder->join('department_statuses', 'department_statuses.id = departments.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()
                ->like('departments.name', $q)
                ->orLike('departments.description', $q)
                ->groupEnd();
        }
        if (!empty($filters['name'])) {
            $builder->like('departments.name', $filters['name']);
        }
        if (!empty($filters['description'])) {
            $builder->like('departments.description', $filters['description']);
        }
        return $builder->orderBy('departments.name')->get()->getResult();
    }
}
