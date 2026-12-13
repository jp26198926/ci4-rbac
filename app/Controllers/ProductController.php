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
        ];
        return $this->respondOk($model->search($q, $filters));
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new ProductModel();
        $rules = [
            'code'        => 'permit_empty|max_length[50]|is_unique[products.code]',
            'name'        => 'required|max_length[100]|is_unique[products.name]',
            'category_id' => 'permit_empty|integer',
            'uom_id'      => 'permit_empty|integer',
            'gst_type_id' => 'permit_empty|integer',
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
        $model = new ProductModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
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
