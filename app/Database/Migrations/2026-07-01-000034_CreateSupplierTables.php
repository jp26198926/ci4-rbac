<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSupplierTables extends Migration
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
        $this->forge->createTable('supplier_statuses');

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true, 'default' => null],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'default' => null],
            'contact_person' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'default' => null],
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'default' => null],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'default' => null],
            'address'        => ['type' => 'TEXT', 'null' => true, 'default' => null],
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
        $this->forge->addUniqueKey('name');
        $this->forge->addKey('status_id');
        $this->forge->createTable('suppliers');
    }

    public function down()
    {
        $this->forge->dropTable('suppliers');
        $this->forge->dropTable('supplier_statuses');
    }
}
