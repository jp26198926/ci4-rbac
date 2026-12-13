<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $file = __DIR__ . '/data/products.tsv';
        if (! is_file($file)) return;

        $catIds = [];
        foreach ($this->db->table('categories')->get()->getResult() as $r) {
            $catIds[trim((string) $r->name)] = (int) $r->id;
        }
        $uomIds = [];
        foreach ($this->db->table('uoms')->get()->getResult() as $r) {
            $uomIds[trim((string) $r->name)] = (int) $r->id;
        }
        $gstIds = [];
        foreach ($this->db->table('gst_types')->get()->getResult() as $r) {
            $gstIds[trim((string) $r->gst_type)] = (int) $r->id;
        }

        $data = [];
        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $cols = explode("\t", $line);
            if (count($cols) < 11) continue;
            $data[] = [
                'code' => trim($cols[0]),
                'name' => trim($cols[1]),
                'category_id' => $catIds[trim($cols[2])] ?? null,
                'uom_id' => $uomIds[trim($cols[3])] ?? null,
                'gst_type_id' => $gstIds[trim($cols[4])] ?? null,
                'description' => trim($cols[5]),
                'price' => (float) $cols[6],
                'stock' => (float) $cols[7],
                'reorder_level' => (float) $cols[8],
                'last_cost' => (float) $cols[9],
                'avg_cost' => (float) $cols[10],
            ];
        }
        foreach (array_chunk($data, 100) as $chunk) {
            $this->db->table('products')->insertBatch($chunk);
        }
    }
}
