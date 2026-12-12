<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'username', 'password', 'fname', 'mname', 'lname', 'position', 'email', 'signature_data',
        'role_id', 'status_id', 'created_by', 'updated_by', 'deleted_by', 'deleted_reason', 'date_created',
    ];
    protected $useTimestamps = true;

    public function search(string $q = '')
    {
        $builder = $this->builder();
        $builder->select('users.id, users.username, users.fname, users.mname, users.lname, users.email, users.position, users.role_id, users.status_id, roles.name AS role_name, user_statuses.name AS status_name');
        $builder->join('roles', 'roles.id = users.role_id', 'left');
        $builder->join('user_statuses', 'user_statuses.id = users.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()
                ->like('users.username', $q)
                ->orLike('users.fname', $q)
                ->orLike('users.lname', $q)
                ->orLike('users.email', $q)
                ->groupEnd();
        }
        return $builder->orderBy('users.username')->get()->getResult();
    }
}
