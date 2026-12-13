<?php

namespace App\Models;

use CodeIgniter\Model;

class AppCurrencyModel extends Model
{
    protected $table = 'app_currency';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['country', 'currency', 'code', 'created_by', 'updated_by', 'deleted_by', 'deleted_reason'];
    protected $useTimestamps = true;
}
