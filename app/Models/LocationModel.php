<?php

namespace App\Models;

use CodeIgniter\Model;

class LocationModel extends Model
{
    protected $table = 'locations';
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
        $builder->select('locations.*, location_statuses.name AS status_name');
        $builder->join('location_statuses', 'location_statuses.id = locations.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()->orLike('locations.name', $q)->orLike('locations.code', $q)->groupEnd();
        }
        if (!empty($filters['code'])) { $builder->like('locations.code', $filters['code']); }
        if (!empty($filters['name'])) { $builder->like('locations.name', $filters['name']); }
        return $builder->orderBy('locations.id')->get()->getResult();
    }
}
