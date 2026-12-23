<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\UomModel;
use App\Models\GstTypeModel;

class ProductController extends BaseController
{
    protected $moduleSlug = 'products';

    private function lookups(): array
    {
        return [
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'uoms'       => (new UomModel())->orderBy('name')->findAll(),
            'gst_types'  => (new GstTypeModel())->orderBy('gst_type')->findAll(),
        ];
    }

    public function index()
    {
        return $this->renderPage('products/index', array_merge([
            'page_name'         => 'Product',
            'parent_menu'       => 'Data',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
        ], $this->lookups()));
    }

    public function search()
    {
        $model = new ProductModel();
        $q = $this->request->getGet('search') ?? '';
        $filters = [
            'code' => (string) $this->request->getGet('code'),
            'name' => (string) $this->request->getGet('name'),
            'category_id' => (string) $this->request->getGet('category_id'),
            'uom_id' => (string) $this->request->getGet('uom_id'),
            'gst_type_id' => (string) $this->request->getGet('gst_type_id'),
            'status_id' => (string) $this->request->getGet('status_id'),
        ];
        return $this->respondOk($model->search($q, $filters));
    }

    public function nextCode()
    {
        $db  = \Config\Database::connect();
        $max = $db->query("SELECT MAX(CAST(SUBSTRING(code, 2) AS UNSIGNED)) AS n FROM products WHERE code REGEXP '^P[0-9]{6}$'")->getRow();
        $n   = (int) ($max->n ?? 0) + 1;
        return $this->respondOk(['code' => 'P' . str_pad((string) $n, 6, '0', STR_PAD_LEFT)]);
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new ProductModel();
        $rules = [
            'code'        => 'required|max_length[50]|is_unique[products.code]',
            'name'        => 'required|max_length[100]|is_unique[products.name]',
            'category_id' => 'required|integer',
            'uom_id'      => 'required|integer',
            'gst_type_id' => 'required|integer',
            'price'       => 'permit_empty|decimal',
            'stock'       => 'permit_empty|decimal',
            'description' => 'permit_empty',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert($this->postData() + [
            'status_id' => 2,
            'created_by' => audit_user_id(),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    private function postData(): array
    {
        $num = fn ($k, $d = 0) => ($this->request->getPost($k) !== '' && $this->request->getPost($k) !== null)
            ? (float) $this->request->getPost($k) : $d;
        $intOrNull = fn ($k) => ($this->request->getPost($k) !== '' && $this->request->getPost($k) !== null)
            ? (int) $this->request->getPost($k) : null;
        return [
            'code' => $this->request->getPost('code'),
            'name' => $this->request->getPost('name'),
            'category_id' => $intOrNull('category_id'),
            'uom_id' => $intOrNull('uom_id'),
            'gst_type_id' => $intOrNull('gst_type_id'),
            'price' => $num('price'),
            'stock' => $num('stock'),
            'reorder_level' => $num('reorder_level'),
            'last_cost' => $num('last_cost'),
            'avg_cost' => $num('avg_cost'),
            'description' => $this->request->getPost('description'),
        ];
    }

    public function read($id)
    {
        $id = (int) $id;
        $row = \Config\Database::connect()->query(
            'SELECT p.*,
                    c.name AS category_name,
                    u.name AS uom_name,
                    g.gst_type AS gst_type_name,
                    TRIM(CONCAT(COALESCE(cu.fname, \'\'), \' \', COALESCE(cu.lname, \'\'))) AS created_by_name,
                    cu.username AS created_by_username,
                    TRIM(CONCAT(COALESCE(uu.fname, \'\'), \' \', COALESCE(uu.lname, \'\'))) AS updated_by_name,
                    uu.username AS updated_by_username,
                    TRIM(CONCAT(COALESCE(du.fname, \'\'), \' \', COALESCE(du.lname, \'\'))) AS deleted_by_name,
                    du.username AS deleted_by_username
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN uoms u ON u.id = p.uom_id
             LEFT JOIN gst_types g ON g.id = p.gst_type_id
             LEFT JOIN users cu ON cu.id = p.created_by
             LEFT JOIN users uu ON uu.id = p.updated_by
             LEFT JOIN users du ON du.id = p.deleted_by
             WHERE p.id = ?',
            [$id]
        )->getRow();

        if (!$row) return $this->respondError('Error: Record not found.');
        $row->created_by_name = trim((string) (($row->created_by_name ?? '') ?: ($row->created_by_username ?? ''))) ?: null;
        $row->updated_by_name = trim((string) (($row->updated_by_name ?? '') ?: ($row->updated_by_username ?? ''))) ?: null;
        $row->deleted_by_name = trim((string) (($row->deleted_by_name ?? '') ?: ($row->deleted_by_username ?? ''))) ?: null;
        return $this->respondOk($row);
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new ProductModel();
        $rules = [
            'code'        => 'permit_empty|max_length[50]|is_unique[products.code,id,' . $id . ']',
            'name'        => 'required|max_length[100]|is_unique[products.name,id,' . $id . ']',
            'category_id' => 'permit_empty|integer',
            'uom_id'      => 'permit_empty|integer',
            'gst_type_id' => 'permit_empty|integer',
            'price'       => 'permit_empty|decimal',
            'stock'       => 'permit_empty|decimal',
            'description' => 'permit_empty',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, $this->postData() + ['updated_by' => audit_user_id()]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        $model = new ProductModel();
        $row = $model->withDeleted()->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        $reason = trim((string) $this->request->getPost('reason'));
        if ($reason === '') return $this->respondError('Error: Please enter a reason.');
        $now = date('Y-m-d H:i:s');
        $model->withDeleted()->builder()->where('id', $id)->update([
            'status_id' => 1, 'deleted_reason' => $reason, 'deleted_at' => $now,
            'deleted_by' => audit_user_id(), 'updated_by' => audit_user_id(), 'updated_at' => $now,
        ]);
        return $this->respondOk(null, 'Successfully Deleted!');
    }

    public function activate($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new ProductModel();
        $row = $model->withDeleted()->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        $now = date('Y-m-d H:i:s');
        $model->withDeleted()->builder()->where('id', $id)->update([
            'status_id' => 2, 'deleted_reason' => null, 'deleted_at' => null, 'deleted_by' => 0,
            'updated_by' => audit_user_id(), 'updated_at' => $now,
        ]);
        return $this->respondOk(null, 'Successfully Activated!');
    }
}
