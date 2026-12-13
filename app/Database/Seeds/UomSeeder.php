<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UomSeeder extends Seeder
{
    public function run()
    {
        $file = __DIR__ . '/data/uoms.tsv';
        if (! is_file($file)) {
            return;
        }
        $data = [];
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $cols = explode("	", $line);
            if (count($cols) < 2) {
                continue;
            }
            $data[] = [
'code' => trim($cols[0]),
'name' => trim($cols[1]),
            ];
        }
        foreach (array_chunk($data, 100) as $chunk) {
            $this->db->table('uoms')->insertBatch($chunk);
        }
    }
}
