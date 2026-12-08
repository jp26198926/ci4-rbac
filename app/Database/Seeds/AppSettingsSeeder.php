<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AppSettingsSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('app_settings')->insert([
            'id'              => 1,
            'app_code'        => 'CI4',
            'app_name'        => 'CI4 RBAC',
            'app_version'     => '1.0.0',
            'company_code'    => 'CO',
            'company_name'    => 'My Company',
            'company_address' => '',
            'company_contact' => '',
            'contact_person'  => '',
            'company_logo'    => 'png',
            'session_prefix'  => 'ci4',
            'timezone'        => 'Pacific/Port_Moresby',
            'timer_countdown' => 120,
            'gst_percent'     => 0,
            'updated_by'      => 0,
        ]);
    }
}
