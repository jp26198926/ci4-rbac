<?php

namespace App\Models;

use CodeIgniter\Model;

class ModuleModel extends Model
{
    protected $table = 'modules';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = [
        'name', 'description', 'parent_id', 'sort_order', 'status_id', 'deleted_reason',
        'created_by', 'updated_by', 'deleted_by',
    ];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('modules.*, parents.name AS parent_name, module_statuses.name AS status_name');
        $builder->join('parents', 'parents.id = modules.parent_id', 'left');
        $builder->join('module_statuses', 'module_statuses.id = modules.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()->like('modules.name', $q)->orLike('modules.description', $q)->orLike('parents.name', $q)->groupEnd();
        }
        if (!empty($filters['name'])) {
            $builder->like('modules.name', $filters['name']);
        }
        if (!empty($filters['description'])) {
            $builder->like('modules.description', $filters['description']);
        }
        if (!empty($filters['parent'])) {
            $builder->like('parents.name', $filters['parent']);
        }
        return $builder->orderBy('modules.sort_order', 'ASC')->orderBy('modules.description')->get()->getResult();
    }

    public function findDetail(int $id)
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('modules.*, parents.name AS parent_name, module_statuses.name AS status_name');
        $builder->join('parents', 'parents.id = modules.parent_id', 'left');
        $builder->join('module_statuses', 'module_statuses.id = modules.status_id', 'left');
        $builder->where('modules.id', $id);
        return $builder->get()->getRow();
    }
}
