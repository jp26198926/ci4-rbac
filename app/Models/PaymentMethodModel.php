<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentMethodModel extends Model
{
    protected $table = 'payment_methods';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = ['code', 'method', 'description', 'status_id', 'deleted_reason', 'created_by', 'updated_by', 'deleted_by'];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('payment_methods.*, payment_method_statuses.name AS status_name');
        $builder->join('payment_method_statuses', 'payment_method_statuses.id = payment_methods.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()->orLike('payment_methods.code', $q)->orLike('payment_methods.method', $q)->orLike('payment_methods.description', $q)->groupEnd();
        }
        $builder->like('payment_methods.code', $filters['code']);
        $builder->like('payment_methods.method', $filters['method']);
        return $builder->orderBy('payment_methods.id')->get()->getResult();
    }
}
