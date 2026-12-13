<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seed app_currency from data/app_currency.tsv (copied from agl).
 * TSV columns: country, currency, code
 */
class AppCurrencySeeder extends Seeder
{
    public function run()
    {
        $file = __DIR__ . '/data/app_currency.tsv';
        if (! is_file($file)) {
            return;
        }

        $data = [];
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $cols = explode("\t", $line);
            if (count($cols) < 3) {
                continue;
            }
            $data[] = [
                'country'  => trim($cols[0]),
                'currency' => trim($cols[1]),
                'code'     => trim($cols[2]),
            ];
        }

        foreach (array_chunk($data, 100) as $chunk) {
            $this->db->table('app_currency')->insertBatch($chunk);
        }
    }
}
