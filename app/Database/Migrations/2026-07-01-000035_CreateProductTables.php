<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 20],
            'created_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'created_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'updated_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_reason' => ['type' => 'TEXT', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('product_statuses');

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'default' => null],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'default' => null],
            'category_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => null],
            'uom_id'         => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => null],
            'stock'          => ['type' => 'DECIMAL', 'constraint' => '10,4', 'default' => 0],
            'reorder_level'  => ['type' => 'DECIMAL', 'constraint' => '10,4', 'default' => 0],
            'last_cost'      => ['type' => 'DECIMAL', 'constraint' => '10,4', 'default' => 0],
            'avg_cost'       => ['type' => 'DECIMAL', 'constraint' => '10,4', 'default' => 0],
            'price'          => ['type' => 'DECIMAL', 'constraint' => '10,4', 'default' => 0],
            'gst_type_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => null],
            'description'    => ['type' => 'TEXT', 'null' => true, 'default' => null],
            'status_id'      => ['type' => 'INT', 'unsigned' => true, 'default' => 2],
            'created_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            'created_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'updated_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
            'deleted_reason' => ['type' => 'TEXT', 'null' => true, 'default' => null],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addUniqueKey('name');
        $this->forge->addKey('category_id');
        $this->forge->addKey('uom_id');
        $this->forge->addKey('status_id');
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products');
        $this->forge->dropTable('product_statuses');
    }
}
