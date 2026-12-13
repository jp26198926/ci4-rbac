<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $file = __DIR__ . '/data/suppliers.tsv';
        if (! is_file($file)) return;
        $data = [];
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $cols = explode("\t", $line);
            if (count($cols) < 2) continue;
            $data[] = [
                'code' => trim($cols[0]),
                'name' => trim($cols[1]),
                'contact_person' => trim($cols[2] ?? ''),
                'phone' => trim($cols[3] ?? ''),
                'email' => trim($cols[4] ?? ''),
                'address' => trim($cols[5] ?? ''),
            ];
        }
        foreach (array_chunk($data, 100) as $chunk) {
            $this->db->table('suppliers')->insertBatch($chunk);
        }
    }
}
