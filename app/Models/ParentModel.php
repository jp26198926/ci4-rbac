<?php

namespace App\Models;

use CodeIgniter\Model;

class ParentModel extends Model
{
    protected $table = 'parents';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = [
        'name', 'description', 'icon', 'sort_order', 'status_id', 'deleted_reason',
        'created_by', 'updated_by', 'deleted_by',
    ];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('parents.*, parent_statuses.name AS status_name');
        $builder->join('parent_statuses', 'parent_statuses.id = parents.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()->like('parents.name', $q)->orLike('parents.description', $q)->groupEnd();
        }
        if (!empty($filters['name'])) {
            $builder->like('parents.name', $filters['name']);
        }
        if (!empty($filters['description'])) {
            $builder->like('parents.description', $filters['description']);
        }
        return $builder->orderBy('parents.sort_order', 'DESC')->get()->getResult();
    }
}
