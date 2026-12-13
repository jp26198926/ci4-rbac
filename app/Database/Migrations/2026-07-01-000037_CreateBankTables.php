<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBankTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 20],
            'created_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'created_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'updated_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_reason' => ['type' => 'TEXT', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('bank_statuses');

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'alias'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'account_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'account_number' => ['type' => 'VARCHAR', 'constraint' => 50],
            'bank_name'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'bsb_no'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'default' => null],
            'swift_code'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'default' => null],
            'status_id'      => ['type' => 'INT', 'unsigned' => true, 'default' => 2],
            'created_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'created_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'updated_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_reason' => ['type' => 'TEXT', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('alias');
        $this->forge->addUniqueKey('account_number');
        $this->forge->addKey('status_id');
        $this->forge->createTable('banks');
    }

    public function down()
    {
        $this->forge->dropTable('banks');
        $this->forge->dropTable('bank_statuses');
    }
}
