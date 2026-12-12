<?php

namespace App\Controllers;

use App\Models\PermissionModel;

class PermissionController extends BaseController
{
    protected $moduleSlug = 'permissions';

    public function index()
    {
        return $this->renderPage('permissions/index', [
            'page_name'         => 'Permission Module',
            'parent_menu'       => 'Administration',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
        ]);
    }

    public function search()
    {
        $model = new PermissionModel();
        $q = $this->request->getGet('search') ?? '';
        return $this->respondOk($model->search($q));
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new PermissionModel();
        $rules = ['name' => 'required|max_length[100]|is_unique[permissions.name]'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert([
            'name'       => $this->request->getPost('name'),
            'status_id'  => 2,
            'created_by' => audit_user_id(),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new PermissionModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk($row);
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new PermissionModel();
        $rules = ['name' => 'required|max_length[100]|is_unique[permissions.name,id,' . $id . ']'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, [
            'name'       => $this->request->getPost('name'),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }
}
