<?php

namespace App\Models;

use CodeIgniter\Model;

class ParentModel extends Model
{
    protected $table = 'parents';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'description', 'icon', 'sort_order'];
    protected $useTimestamps = true;

    public function search(string $q = '')
    {
        $builder = $this->builder();
        if ($q !== '') {
            $builder->groupStart()->like('name', $q)->orLike('description', $q)->groupEnd();
        }
        return $builder->orderBy('sort_order', 'DESC')->get()->getResult();
    }
}
