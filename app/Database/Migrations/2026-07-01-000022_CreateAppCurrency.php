<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAppCurrency extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'country'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'currency'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 10],
            'created_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'created_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'updated_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_reason' => ['type' => 'TEXT', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('code');
        $this->forge->createTable('app_currency');
    }

    public function down()
    {
        $this->forge->dropTable('app_currency');
    }
}
