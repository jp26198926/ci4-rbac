<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAppSettings extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'app_code'         => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'app_name'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'app_version'      => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'company_code'     => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'company_name'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'company_address'  => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'company_contact'  => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'contact_person'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'company_logo'     => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'session_prefix'   => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'ci4'],
            'email_protocol'   => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'smtp_crypto'      => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true],
            'smtp_host'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'smtp_user'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'smtp_pass'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'smtp_port'        => ['type' => 'INT', 'null' => true],
            'sms_api_code'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'sms_mobile_no'    => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'sms_email'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'sms_name'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'timezone'         => ['type' => 'VARCHAR', 'constraint' => 64, 'default' => 'Pacific/Port_Moresby'],
            'timer_countdown'  => ['type' => 'INT', 'default' => 120],
            'gst_percent'      => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'currency_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'updated_by'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'dt_updated'       => ['type' => 'TIMESTAMP', 'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('app_settings');
    }

    public function down()
    {
        $this->forge->dropTable('app_settings');
    }
}
