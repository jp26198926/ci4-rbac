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
    protected $allowedFields = ['name'];
    protected $useTimestamps = true;

    public function search(string $q = '')
    {
        $builder = $this->builder();
        if ($q !== '') {
            $builder->like('name', $q);
        }
        return $builder->orderBy('id')->get()->getResult();
    }
}
