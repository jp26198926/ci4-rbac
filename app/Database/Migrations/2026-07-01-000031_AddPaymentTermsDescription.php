<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentTermsDescription extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('description', 'payment_terms')) {
            $this->forge->addColumn('payment_terms', [
                'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'default' => null],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('description', 'payment_terms')) {
            $this->forge->dropColumn('payment_terms', 'description');
        }
    }
}
