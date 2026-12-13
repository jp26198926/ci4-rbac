<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentTermSeeder extends Seeder
{
    public function run()
    {
        $file = __DIR__ . '/data/payment_terms.tsv';
        if (! is_file($file)) {
            return;
        }
        $data = [];
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $cols = explode("	", $line);
            if (count($cols) < 1) {
                continue;
            }
            $data[] = [
'terms' => (int) trim($cols[0]),
            ];
        }
        foreach (array_chunk($data, 100) as $chunk) {
            $this->db->table('payment_terms')->insertBatch($chunk);
        }
    }
}
