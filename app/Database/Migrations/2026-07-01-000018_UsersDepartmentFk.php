<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UsersDepartmentFk extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('position', 'users')) {
            $this->forge->dropColumn('users', 'position');
        }
        if (! $this->db->fieldExists('department_id', 'users')) {
            $this->forge->addColumn('users', [
                'department_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => null],
            ]);
            $this->db->query('ALTER TABLE `users` ADD INDEX `department_id` (`department_id`)');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('department_id', 'users')) {
            $this->db->query('ALTER TABLE `users` DROP INDEX `department_id`');
            $this->forge->dropColumn('users', 'department_id');
        }
        if (! $this->db->fieldExists('position', 'users')) {
            $this->forge->addColumn('users', [
                'position' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            ]);
        }
    }
}
