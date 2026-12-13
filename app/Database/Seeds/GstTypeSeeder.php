<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GstTypeSeeder extends Seeder
{
    public function run()
    {
        $file = __DIR__ . '/data/gst_types.tsv';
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
'gst_code' => trim($cols[0]),
'gst_type' => trim($cols[1]),
            ];
        }
        foreach (array_chunk($data, 100) as $chunk) {
            $this->db->table('gst_types')->insertBatch($chunk);
        }
    }
}
