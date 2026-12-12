<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Standard audit columns on every table:
 * created_by, updated_by, deleted_by, created_at, updated_at, deleted_at, deleted_reason
 *
 * DATETIME is used (not TIMESTAMP): no 2038 limit, values written by PHP/CI4 useTimestamps.
 */
class StandardizeAuditColumns extends Migration
{
    private const TABLES = [
        'parents',
        'modules',
        'permissions',
        'roles',
        'role_permissions',
        'user_statuses',
        'users',
        'app_settings',
        'log_login',
    ];

    public function up()
    {
        foreach (self::TABLES as $table) {
            $hasDeletedReason = $this->db->fieldExists('deleted_reason', $table);
            $hasDeleteReason  = $this->db->fieldExists('delete_reason', $table);

            // Rename delete_reason → deleted_reason (parents/modules)
            if ($hasDeleteReason && ! $hasDeletedReason) {
                $this->forge->modifyColumn($table, [
                    'delete_reason' => [
                        'name'     => 'deleted_reason',
                        'type'     => 'TEXT',
                        'null'     => true,
                        'default'  => null,
                    ],
                ]);
                $hasDeletedReason = true;
            }

            $fields = [];
            if (! $this->db->fieldExists('created_at', $table)) {
                $fields['created_at'] = ['type' => 'DATETIME', 'null' => true, 'default' => null];
            }
            if (! $this->db->fieldExists('updated_at', $table)) {
                $fields['updated_at'] = ['type' => 'DATETIME', 'null' => true, 'default' => null];
            }
            if (! $this->db->fieldExists('deleted_at', $table)) {
                $fields['deleted_at'] = ['type' => 'DATETIME', 'null' => true, 'default' => null];
            }
            if (! $this->db->fieldExists('created_by', $table)) {
                $fields['created_by'] = ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0];
            }
            if (! $this->db->fieldExists('updated_by', $table)) {
                $fields['updated_by'] = ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0];
            }
            if (! $this->db->fieldExists('deleted_by', $table)) {
                $fields['deleted_by'] = ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0];
            }
            if (! $hasDeletedReason) {
                $fields['deleted_reason'] = ['type' => 'TEXT', 'null' => true, 'default' => null];
            }

            if ($fields !== []) {
                $this->forge->addColumn($table, $fields);
            }
        }

        // Align app_settings.dt_updated (TIMESTAMP) → updated_at (DATETIME)
        if ($this->db->fieldExists('dt_updated', 'app_settings')) {
            $rows = $this->db->table('app_settings')->select('id, dt_updated, updated_at')->get()->getResult();
            foreach ($rows as $row) {
                if (($row->updated_at ?? null) === null && ! empty($row->dt_updated)) {
                    $this->db->table('app_settings')
                        ->where('id', $row->id)
                        ->update(['updated_at' => $row->dt_updated]);
                }
            }
            if ($this->db->fieldExists('dt_updated', 'app_settings')) {
                $this->forge->dropColumn('app_settings', 'dt_updated');
            }
        }
    }

    public function down()
    {
        foreach (self::TABLES as $table) {
            foreach (['created_by', 'updated_by', 'deleted_by', 'deleted_reason', 'deleted_at'] as $col) {
                if ($this->db->fieldExists($col, $table)) {
                    $this->forge->dropColumn($table, $col);
                }
            }
        }
    }
}
