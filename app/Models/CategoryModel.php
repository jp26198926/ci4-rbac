<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = ['name', 'status_id', 'deleted_reason', 'created_by', 'updated_by', 'deleted_by'];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('categories.*, category_statuses.name AS status_name');
        $builder->join('category_statuses', 'category_statuses.id = categories.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()->orLike('categories.name', $q)->groupEnd();
        }
        $builder->like('categories.name', $filters['name']);
        return $builder->orderBy('categories.id')->get()->getResult();
    }
}
