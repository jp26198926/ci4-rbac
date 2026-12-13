<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class WidenCompanyLogo extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('app_settings', [
            'company_logo' => [
                'name'       => 'company_logo',
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'default'    => null,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('app_settings', [
            'company_logo' => [
                'name'       => 'company_logo',
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
                'default'    => null,
            ],
        ]);
    }
}
