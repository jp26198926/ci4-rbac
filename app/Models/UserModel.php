<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = [
        'username', 'password', 'fname', 'mname', 'lname', 'email', 'signature_data',
        'role_id', 'department_id', 'status_id', 'created_by', 'updated_by', 'deleted_by', 'deleted_reason', 'date_created',
    ];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('users.id, users.username, users.fname, users.mname, users.lname, users.email, users.department_id, users.role_id, users.status_id, users.deleted_at, roles.name AS role_name, user_statuses.name AS status_name, departments.name AS department_name');
        $builder->join('roles', 'roles.id = users.role_id', 'left');
        $builder->join('user_statuses', 'user_statuses.id = users.status_id', 'left');
        $builder->join('departments', 'departments.id = users.department_id', 'left');
        if ($q !== '') {
            $builder->groupStart()
                ->like('users.username', $q)
                ->orLike('users.fname', $q)
                ->orLike('users.lname', $q)
                ->orLike('users.email', $q)
                ->groupEnd();
        }
        if (!empty($filters['username'])) {
            $builder->like('users.username', $filters['username']);
        }
        if (!empty($filters['fname'])) {
            $builder->like('users.fname', $filters['fname']);
        }
        if (!empty($filters['lname'])) {
            $builder->like('users.lname', $filters['lname']);
        }
        if (!empty($filters['email'])) {
            $builder->like('users.email', $filters['email']);
        }
        if (!empty($filters['role'])) {
            $builder->like('roles.name', $filters['role']);
        }
        if (!empty($filters['department'])) {
            $builder->like('departments.name', $filters['department']);
        }
        return $builder->orderBy('users.username')->get()->getResult();
    }
}
