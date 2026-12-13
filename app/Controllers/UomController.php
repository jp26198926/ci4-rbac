<?php

namespace App\Controllers;

use App\Models\UomModel;

class UomController extends BaseController
{
    protected $moduleSlug = 'uoms';

    public function index()
    {
        return $this->renderPage('uoms/index', [
            'page_name'         => 'UOM',
            'parent_menu'       => 'Data',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
        ]);
    }

    public function search()
    {
        $model = new UomModel();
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
        $model = new UomModel();
        $rules = ['code' => 'required|max_length[10]|is_unique[uoms.code]', 'name' => 'required|max_length[100]|is_unique[uoms.name]'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert([
            'code' => $this->request->getPost('code'),
            'name' => $this->request->getPost('name'),
            'status_id'  => 2,
            'created_by' => audit_user_id(),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new UomModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk(audit_names($row, 'uoms'));
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new UomModel();
        $rules = ['code' => 'required|max_length[10]|is_unique[uoms.code,id,' . $id . ']', 'name' => 'required|max_length[100]|is_unique[uoms.name,id,' . $id . ']'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, [
            'code' => $this->request->getPost('code'),
            'name' => $this->request->getPost('name'),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        $model = new UomModel();
        $row = $model->withDeleted()->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        $reason = trim((string) $this->request->getPost('reason'));
        if ($reason === '') return $this->respondError('Error: Please enter a reason.');
        $now = date('Y-m-d H:i:s');
        $model->withDeleted()->builder()->where('id', $id)->update([
            'status_id'       => 1,
            'deleted_reason'  => $reason,
            'deleted_at'      => $now,
            'deleted_by'      => audit_user_id(),
            'updated_by'      => audit_user_id(),
            'updated_at'      => $now,
        ]);
        return $this->respondOk(null, 'Successfully Deleted!');
    }

    public function activate($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new UomModel();
        $row = $model->withDeleted()->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        $now = date('Y-m-d H:i:s');
        $model->withDeleted()->builder()->where('id', $id)->update([
            'status_id'       => 2,
            'deleted_reason'  => null,
            'deleted_at'      => null,
            'deleted_by'      => 0,
            'updated_by'      => audit_user_id(),
            'updated_at'      => $now,
        ]);
        return $this->respondOk(null, 'Successfully Activated!');
    }
}
