<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSoftDeletesParentsModules extends Migration
{
    public function up()
    {
        $this->forge->addColumn('parents', [
            'deleted_at' => ['type' => 'DATETIME', 'null' => true, 'default' => null],
        ]);
        $this->forge->addColumn('modules', [
            'deleted_at' => ['type' => 'DATETIME', 'null' => true, 'default' => null],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('parents', 'deleted_at');
        $this->forge->dropColumn('modules', 'deleted_at');
    }
}
