<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class SupplierController extends BaseController
{
    protected $moduleSlug = 'suppliers';

    public function index()
    {
        return $this->renderPage('suppliers/index', [
            'page_name'         => 'Supplier',
            'parent_menu'       => 'Data',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
        ]);
    }

    public function search()
    {
        $model = new SupplierModel();
        $q = $this->request->getGet('search') ?? '';
        $filters = [
            'code' => (string) $this->request->getGet('code'),
            'name' => (string) $this->request->getGet('name'),
            'contact_person' => (string) $this->request->getGet('contact_person'),
            'phone' => (string) $this->request->getGet('phone'),
            'email' => (string) $this->request->getGet('email'),
        ];
        return $this->respondOk($model->search($q, $filters));
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new SupplierModel();
        $rules = [
            'code' => 'permit_empty|max_length[5]|is_unique[suppliers.code]',
            'name' => 'required|max_length[100]|is_unique[suppliers.name]',
            'contact_person' => 'permit_empty|max_length[100]',
            'phone' => 'permit_empty|max_length[20]',
            'email' => 'permit_empty|max_length[255]',
            'address' => 'permit_empty',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert([
            'code' => $this->request->getPost('code'),
            'name' => $this->request->getPost('name'),
            'contact_person' => $this->request->getPost('contact_person'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'address' => $this->request->getPost('address'),
            'status_id' => 2,
            'created_by' => audit_user_id(),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new SupplierModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk(audit_names($row, 'suppliers'));
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new SupplierModel();
        $rules = [
            'code' => 'permit_empty|max_length[5]|is_unique[suppliers.code,id,' . $id . ']',
            'name' => 'required|max_length[100]|is_unique[suppliers.name,id,' . $id . ']',
            'contact_person' => 'permit_empty|max_length[100]',
            'phone' => 'permit_empty|max_length[20]',
            'email' => 'permit_empty|max_length[255]',
            'address' => 'permit_empty',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, [
            'code' => $this->request->getPost('code'),
            'name' => $this->request->getPost('name'),
            'contact_person' => $this->request->getPost('contact_person'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'address' => $this->request->getPost('address'),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        $model = new SupplierModel();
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
        $model = new SupplierModel();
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
