<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSmsDeviceId extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('sms_device_id', 'app_settings')) {
            $this->forge->addColumn('app_settings', [
                'sms_device_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'default' => null],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('sms_device_id', 'app_settings')) {
            $this->forge->dropColumn('app_settings', 'sms_device_id');
        }
    }
}
