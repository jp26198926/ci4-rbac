<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run()
    {
        $file = __DIR__ . '/data/payment_methods.tsv';
        if (! is_file($file)) {
            return;
        }
        $data = [];
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $cols = explode("	", $line);
            if (count($cols) < 3) {
                continue;
            }
            $data[] = [
'code' => trim($cols[0]),
'method' => trim($cols[1]),
'description' => trim($cols[2]),
            ];
        }
        foreach (array_chunk($data, 100) as $chunk) {
            $this->db->table('payment_methods')->insertBatch($chunk);
        }
    }
}
