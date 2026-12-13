<?php

namespace App\Controllers;

class AnalyticsController extends BaseController
{
    public function index()
    {
        // Dummy inventory dashboard data (replace with real queries later)
        $data = [
            'page_name'         => 'Analytics',
            'parent_menu'       => 'Dashboard',
            'module'            => 'analytics',
            'module_permission' => $this->session->get('module_permission')['analytics'] ?? [],

            'kpi' => [
                'total_skus'   => 1240,
                'stock_value'  => 86400,
                'low_stock'    => 32,
                'out_of_stock' => 8,
            ],

            // Last 7 days: [label, in, out]
            'movements' => [
                ['Mon', 120, 80],
                ['Tue', 90, 110],
                ['Wed', 140, 95],
                ['Thu', 75, 130],
                ['Fri', 160, 120],
                ['Sat', 60, 45],
                ['Sun', 40, 35],
            ],

            'categories' => [
                ['name' => 'Electronics', 'qty' => 420, 'percent' => 85],
                ['name' => 'Office', 'qty' => 310, 'percent' => 62],
                ['name' => 'Raw Materials', 'qty' => 245, 'percent' => 49],
                ['name' => 'Packaging', 'qty' => 180, 'percent' => 36],
                ['name' => 'Spare Parts', 'qty' => 85, 'percent' => 17],
            ],

            'low_stock' => [
                ['name' => 'USB-C Cable 1m', 'qty' => 4, 'reorder' => 20],
                ['name' => 'A4 Paper Ream', 'qty' => 6, 'reorder' => 30],
                ['name' => 'Printer Toner 85A', 'qty' => 2, 'reorder' => 10],
                ['name' => 'Safety Gloves M', 'qty' => 9, 'reorder' => 25],
                ['name' => 'Box Tape 48mm', 'qty' => 5, 'reorder' => 40],
            ],

            'recent' => [
                ['date' => '2026-12-13 09:12', 'product' => 'USB-C Cable 1m', 'type' => 'OUT', 'qty' => 12, 'user' => 'admin'],
                ['date' => '2026-12-13 08:40', 'product' => 'A4 Paper Ream', 'type' => 'IN', 'qty' => 50, 'user' => 'admin'],
                ['date' => '2026-12-12 16:05', 'product' => 'Printer Toner 85A', 'type' => 'OUT', 'qty' => 3, 'user' => 'staff01'],
                ['date' => '2026-12-12 14:22', 'product' => 'Safety Gloves M', 'type' => 'IN', 'qty' => 24, 'user' => 'staff01'],
                ['date' => '2026-12-12 11:01', 'product' => 'Box Tape 48mm', 'type' => 'OUT', 'qty' => 18, 'user' => 'admin'],
                ['date' => '2026-12-11 17:33', 'product' => 'HDMI Cable 2m', 'type' => 'OUT', 'qty' => 7, 'user' => 'staff02'],
            ],
        ];

        return $this->renderPage('analytics/index', $data);
    }
}
