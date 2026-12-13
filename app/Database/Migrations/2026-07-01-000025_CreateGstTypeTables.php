<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGstTypeTables extends Migration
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
        $this->forge->createTable('gst_type_statuses');

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'gst_code'     => ['type' => 'VARCHAR', 'constraint' => 10],
            'gst_type'     => ['type' => 'VARCHAR', 'constraint' => 50],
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
        $this->forge->addKey('status_id');
        $this->forge->createTable('gst_types');
    }

    public function down()
    {
        $this->forge->dropTable('gst_types');
        $this->forge->dropTable('gst_type_statuses');
    }
}
