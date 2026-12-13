<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentMethodTables extends Migration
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
        $this->forge->createTable('payment_method_statuses');

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'code'         => ['type' => 'VARCHAR', 'constraint' => 10],
            'method'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'description'  => ['type' => 'TEXT', 'null' => true, 'default' => null],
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
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('status_id');
        $this->forge->createTable('payment_methods');
    }

    public function down()
    {
        $this->forge->dropTable('payment_methods');
        $this->forge->dropTable('payment_method_statuses');
    }
}
