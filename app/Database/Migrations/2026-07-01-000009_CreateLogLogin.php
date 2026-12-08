<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLogLogin extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'dt'            => ['type' => 'VARCHAR', 'constraint' => 30],
            'user_id'       => ['type' => 'INT', 'unsigned' => true],
            'local_ip'      => ['type' => 'VARCHAR', 'constraint' => 64],
            'public_ip'     => ['type' => 'VARCHAR', 'constraint' => 64],
            'computer_name' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('log_login');
    }

    public function down()
    {
        $this->forge->dropTable('log_login');
    }
}
