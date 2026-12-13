<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentTermModel extends Model
{
    protected $table = 'payment_terms';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = ['terms', 'status_id', 'deleted_reason', 'created_by', 'updated_by', 'deleted_by'];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('payment_terms.*, payment_term_statuses.name AS status_name');
        $builder->join('payment_term_statuses', 'payment_term_statuses.id = payment_terms.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()->orLike('payment_terms.terms', $q)->groupEnd();
        }
        if ($filters['terms'] !== '') { $builder->where('payment_terms.terms', (int) $filters['terms']); }
        return $builder->orderBy('payment_terms.id')->get()->getResult();
    }
}
