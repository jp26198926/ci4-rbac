<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'username'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'password'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'fname'          => ['type' => 'VARCHAR', 'constraint' => 50],
            'mname'          => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => ''],
            'lname'          => ['type' => 'VARCHAR', 'constraint' => 50],
            'position'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'signature_data' => ['type' => 'TEXT', 'null' => true],
            'role_id'        => ['type' => 'INT', 'unsigned' => true],
            'status_id'      => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'date_created'   => ['type' => 'DATETIME'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->addKey('role_id');
        $this->forge->addKey('status_id');
        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}
