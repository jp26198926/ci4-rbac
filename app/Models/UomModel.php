<?php

namespace App\Models;

use CodeIgniter\Model;

class UomModel extends Model
{
    protected $table = 'uoms';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = ['code', 'name', 'status_id', 'deleted_reason', 'created_by', 'updated_by', 'deleted_by'];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('uoms.*, uom_statuses.name AS status_name');
        $builder->join('uom_statuses', 'uom_statuses.id = uoms.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()->orLike('uoms.code', $q)->orLike('uoms.name', $q)->groupEnd();
        }
        $builder->like('uoms.name', $filters['name']);
        $builder->like('uoms.code', $filters['code']);
        return $builder->orderBy('uoms.id')->get()->getResult();
    }
}
