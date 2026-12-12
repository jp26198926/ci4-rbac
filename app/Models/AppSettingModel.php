<?php

namespace App\Models;

use CodeIgniter\Model;

class AppSettingModel extends Model
{
    protected $table = 'app_settings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'app_code', 'app_name', 'app_version',
        'company_code', 'company_name', 'company_address', 'company_contact', 'contact_person', 'company_logo',
        'session_prefix', 'email_protocol', 'smtp_crypto', 'smtp_host', 'smtp_user', 'smtp_pass', 'smtp_port',
        'sms_api_code', 'sms_mobile_no', 'sms_email', 'sms_name',
        'timezone', 'timer_countdown', 'gst_percent', 'currency_id', 'updated_by',
        'created_by', 'deleted_by', 'deleted_reason',
    ];
    protected $useTimestamps = true;

    public function getSingleton(): ?object
    {
        return $this->where('id', 1)->first();
    }

    public function saveSingleton(array $data)
    {
        $data['updated_by'] = audit_user_id();
        return $this->where('id', 1)->set($data)->update();
    }
}
