<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddModulesSortOrder extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('sort_order', 'modules')) {
            $this->forge->addColumn('modules', [
                'sort_order' => ['type' => 'INT', 'unsigned' => true, 'null' => false, 'default' => 1],
            ]);
            $this->db->query('ALTER TABLE `modules` ADD INDEX `sort_order` (`sort_order`)');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('sort_order', 'modules')) {
            $this->db->query('ALTER TABLE `modules` DROP INDEX `sort_order`');
            $this->forge->dropColumn('modules', 'sort_order');
        }
    }
}
