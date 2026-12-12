<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Status lookup tables linked via status_id.
 * Values for these tables: 1 = INACTIVE, 2 = ACTIVE
 * (user_statuses keeps its own 1=ACTIVE / 2=INACTIVE convention)
 */
class CreateStatusTables extends Migration
{
    private const STATUS_TABLES = [
        'parent_statuses',
        'module_statuses',
        'permission_statuses',
        'role_statuses',
    ];

    public function up()
    {
        foreach (self::STATUS_TABLES as $table) {
            $this->forge->addField([
                'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
                'name'          => ['type' => 'VARCHAR', 'constraint' => 20],
                'created_at'    => ['type' => 'DATETIME', 'null' => true, 'default' => null],
                'updated_at'    => ['type' => 'DATETIME', 'null' => true, 'default' => null],
                'deleted_at'    => ['type' => 'DATETIME', 'null' => true, 'default' => null],
                'created_by'    => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
                'updated_by'    => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
                'deleted_by'    => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
                'deleted_reason' => ['type' => 'TEXT', 'null' => true, 'default' => null],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('name');
            $this->forge->createTable($table);
        }

        foreach (['roles', 'permissions'] as $table) {
            if (! $this->db->fieldExists('status_id', $table)) {
                $this->forge->addColumn($table, [
                    'status_id' => ['type' => 'INT', 'unsigned' => true, 'default' => 2],
                ]);
            }
            $this->db->query("ALTER TABLE `{$table}` ADD INDEX `status_id` (`status_id`)");
        }

        foreach (['parents', 'modules'] as $table) {
            $this->db->query("ALTER TABLE `{$table}` ADD INDEX `status_id` (`status_id`)");
        }
    }

    public function down()
    {
        foreach (['roles', 'permissions', 'parents', 'modules'] as $table) {
            // Best-effort: drop only the index; leave status_id column on parents/modules
            $this->db->query("ALTER TABLE `{$table}` DROP INDEX `status_id`");
        }
        foreach (['roles', 'permissions'] as $table) {
            if ($this->db->fieldExists('status_id', $table)) {
                $this->forge->dropColumn($table, 'status_id');
            }
        }
        foreach (self::STATUS_TABLES as $table) {
            $this->forge->dropTable($table);
        }
    }
}
