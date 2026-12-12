<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionStatusModel extends Model
{
    protected $table = 'permission_statuses';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'created_by', 'updated_by', 'deleted_by', 'deleted_reason'];
    protected $useTimestamps = true;
}
