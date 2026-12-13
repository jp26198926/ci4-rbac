<?php

namespace App\Models;

use CodeIgniter\Model;

class BankModel extends Model
{
    protected $table = 'banks';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = [
        'alias', 'account_name', 'account_number', 'bank_name', 'bsb_no', 'swift_code',
        'status_id', 'deleted_reason', 'created_by', 'updated_by', 'deleted_by',
    ];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('banks.*, bank_statuses.name AS status_name');
        $builder->join('bank_statuses', 'bank_statuses.id = banks.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()
                ->orLike('banks.alias', $q)
                ->orLike('banks.account_name', $q)
                ->orLike('banks.account_number', $q)
                ->orLike('banks.bank_name', $q)
                ->groupEnd();
        }
        if (!empty($filters['alias'])) { $builder->like('banks.alias', $filters['alias']); }
        if (!empty($filters['account_name'])) { $builder->like('banks.account_name', $filters['account_name']); }
        if (!empty($filters['bank_name'])) { $builder->like('banks.bank_name', $filters['bank_name']); }
        return $builder->orderBy('banks.id')->get()->getResult();
    }
}
