<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusAndDeleteReasonParentsModules extends Migration
{
    public function up()
    {
        foreach (['parents', 'modules'] as $table) {
            $this->forge->addColumn($table, [
                // 2 = active, 1 = inactive/deleted (opposite of users table)
                'status_id'     => ['type' => 'INT', 'unsigned' => true, 'default' => 2],
                'delete_reason' => ['type' => 'TEXT', 'null' => true, 'default' => null],
            ]);
        }
    }

    public function down()
    {
        foreach (['parents', 'modules'] as $table) {
            $this->forge->dropColumn($table, 'status_id');
            $this->forge->dropColumn($table, 'delete_reason');
        }
    }
}
