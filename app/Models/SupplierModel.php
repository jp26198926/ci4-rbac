<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = 'suppliers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = ['code', 'name', 'contact_person', 'phone', 'email', 'address', 'status_id', 'deleted_reason', 'created_by', 'updated_by', 'deleted_by'];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('suppliers.*, supplier_statuses.name AS status_name');
        $builder->join('supplier_statuses', 'supplier_statuses.id = suppliers.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()
                ->orLike('suppliers.code', $q)
                ->orLike('suppliers.name', $q)
                ->orLike('suppliers.contact_person', $q)
                ->orLike('suppliers.phone', $q)
                ->orLike('suppliers.email', $q)
                ->groupEnd();
        }
        foreach (['code', 'name', 'contact_person', 'phone', 'email'] as $f) {
            if (!empty($filters[$f])) {
                $builder->like('suppliers.' . $f, $filters[$f]);
            }
        }
        return $builder->orderBy('suppliers.id')->get()->getResult();
    }
}
