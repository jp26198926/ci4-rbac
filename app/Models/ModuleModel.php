<?php

namespace App\Models;

use CodeIgniter\Model;

class ModuleModel extends Model
{
    protected $table = 'modules';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'description', 'parent_id'];
    protected $useTimestamps = true;

    public function search(string $q = '')
    {
        $builder = $this->builder();
        $builder->select('modules.*, parents.name AS parent_name');
        $builder->join('parents', 'parents.id = modules.parent_id', 'left');
        if ($q !== '') {
            $builder->groupStart()->like('modules.name', $q)->orLike('modules.description', $q)->orLike('parents.name', $q)->groupEnd();
        }
        return $builder->orderBy('modules.parent_id')->orderBy('modules.description')->get()->getResult();
    }
}
