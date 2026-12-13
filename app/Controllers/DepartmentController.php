<?php

namespace App\Controllers;

use App\Models\DepartmentModel;

class DepartmentController extends BaseController
{
    protected $moduleSlug = 'departments';

    public function index()
    {
        return $this->renderPage('departments/index', [
            'page_name'         => 'Department Module',
            'parent_menu'       => 'Data',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
        ]);
    }

    public function search()
    {
        $model = new DepartmentModel();
        $q = $this->request->getGet('search') ?? '';
        $filters = [
            'name'        => (string) $this->request->getGet('name'),
            'description' => (string) $this->request->getGet('description'),
        ];
        return $this->respondOk($model->search($q, $filters));
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new DepartmentModel();
        $rules = [
            'name'        => 'required|max_length[100]|is_unique[departments.name]',
            'description' => 'required|max_length[100]',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status_id'   => 2,
            'created_by'  => audit_user_id(),
            'updated_by'  => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new DepartmentModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk(audit_names($row, 'departments'));
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new DepartmentModel();
        $rules = [
            'name'        => 'required|max_length[100]|is_unique[departments.name,id,' . $id . ']',
            'description' => 'required|max_length[100]',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'updated_by'  => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        $model = new DepartmentModel();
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
        $model = new DepartmentModel();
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
