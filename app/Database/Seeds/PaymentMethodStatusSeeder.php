<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentMethodStatusSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('payment_method_statuses')->insertBatch([
            ['id' => 1, 'name' => 'INACTIVE'],
            ['id' => 2, 'name' => 'ACTIVE'],
        ]);
    }
}
