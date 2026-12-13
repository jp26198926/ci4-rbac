<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers';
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
        $builder->select('customers.*, customer_statuses.name AS status_name');
        $builder->join('customer_statuses', 'customer_statuses.id = customers.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()
                ->orLike('customers.code', $q)
                ->orLike('customers.name', $q)
                ->orLike('customers.contact_person', $q)
                ->orLike('customers.phone', $q)
                ->orLike('customers.email', $q)
                ->groupEnd();
        }
        foreach (['code', 'name', 'contact_person', 'phone', 'email'] as $f) {
            if (!empty($filters[$f])) {
                $builder->like('customers.' . $f, $filters[$f]);
            }
        }
        return $builder->orderBy('customers.id')->get()->getResult();
    }
}
