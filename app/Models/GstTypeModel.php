<?php

namespace App\Models;

use CodeIgniter\Model;

class GstTypeModel extends Model
{
    protected $table = 'gst_types';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = ['gst_code', 'gst_type', 'status_id', 'deleted_reason', 'created_by', 'updated_by', 'deleted_by'];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('gst_types.*, gst_type_statuses.name AS status_name');
        $builder->join('gst_type_statuses', 'gst_type_statuses.id = gst_types.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()->orLike('gst_types.gst_code', $q)->orLike('gst_types.gst_type', $q)->groupEnd();
        }
        $builder->like('gst_types.gst_code', $filters['gst_code']);
        $builder->like('gst_types.gst_type', $filters['gst_type']);
        return $builder->orderBy('gst_types.id')->get()->getResult();
    }
}
