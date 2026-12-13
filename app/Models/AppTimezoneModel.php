<?php

namespace App\Models;

use CodeIgniter\Model;

class AppTimezoneModel extends Model
{
    protected $table = 'app_timezone';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['country_code', 'zone', 'created_by', 'updated_by', 'deleted_by', 'deleted_reason'];
    protected $useTimestamps = true;
}
