<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seed app_timezone from data/app_timezone.tsv (copied from agl).
 * TSV columns: country_code, zone
 */
class AppTimezoneSeeder extends Seeder
{
    public function run()
    {
        $file = __DIR__ . '/data/app_timezone.tsv';
        if (! is_file($file)) {
            return;
        }

        $data = [];
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $cols = explode("\t", $line);
            if (count($cols) < 2) {
                continue;
            }
            $data[] = [
                'country_code' => trim($cols[0]),
                'zone'         => trim($cols[1]),
            ];
        }

        foreach (array_chunk($data, 100) as $chunk) {
            $this->db->table('app_timezone')->insertBatch($chunk);
        }
    }
}
