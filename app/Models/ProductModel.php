<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = [
        'code', 'name', 'category_id', 'uom_id', 'stock', 'reorder_level', 'last_cost', 'avg_cost', 'price', 'gst_type_id', 'description',
        'status_id', 'deleted_reason', 'created_by', 'updated_by', 'deleted_by',
    ];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder();
        $builder->select('products.*, product_statuses.name AS status_name, categories.name AS category_name, uoms.name AS uom_name, gst_types.gst_type AS gst_type_name');
        $builder->join('product_statuses', 'product_statuses.id = products.status_id', 'left');
        $builder->join('categories', 'categories.id = products.category_id', 'left');
        $builder->join('uoms', 'uoms.id = products.uom_id', 'left');
        $builder->join('gst_types', 'gst_types.id = products.gst_type_id', 'left');
        if ($q !== '') {
            $builder->groupStart()
                ->orLike('products.code', $q)
                ->orLike('products.name', $q)
                ->orLike('products.description', $q)
                ->groupEnd();
        }
        if (!empty($filters['code'])) { $builder->like('products.code', $filters['code']); }
        if (!empty($filters['name'])) { $builder->like('products.name', $filters['name']); }
        return $builder->orderBy('products.id')->get()->getResult();
    }
}
