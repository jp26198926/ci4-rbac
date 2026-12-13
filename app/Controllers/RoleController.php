<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\RolePermissionModel;
use App\Models\ModuleModel;
use App\Models\PermissionModel;

class RoleController extends BaseController
{
    protected $moduleSlug = 'roles';

    public function index()
    {
        $moduleModel     = new ModuleModel();
        $permissionModel = new PermissionModel();

        return $this->renderPage('roles/index', [
            'page_name'         => 'Role',
            'parent_menu'       => 'Administration',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
            'all_modules'       => $moduleModel->search(''),
            'all_permissions'   => $permissionModel->search(''),
        ]);
    }

    public function search()
    {
        $model = new RoleModel();
        $q     = $this->request->getGet('search') ?? '';
        $filters = [
            'name' => (string) $this->request->getGet('name'),
        ];
        return $this->respondOk($model->search($q, $filters));
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new RoleModel();
        $rules = ['name' => 'required|max_length[100]|is_unique[roles.name]'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert([
            'name'       => $this->request->getPost('name'),
            'status_id'  => 2,
            'created_by' => audit_user_id(),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function clone($id)
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new RoleModel();
        $source = $model->withDeleted()->find($id);
        if (!$source) return $this->respondError('Error: Record not found.');

        $rules = ['name' => 'required|max_length[100]|is_unique[roles.name]'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));

        $name = $this->request->getPost('name');
        $newId = $model->insert([
            'name'       => $name,
            'status_id'  => 2,
            'created_by' => audit_user_id(),
            'updated_by' => audit_user_id(),
        ], true);

        $permModel = new RolePermissionModel();
        $perms = $permModel->where('role_id', (int) $id)->findAll();
        $rows = [];
        foreach ($perms as $p) {
            $rows[] = [
                'role_id'       => (int) $newId,
                'module_id'     => (int) $p->module_id,
                'permission_id' => (int) $p->permission_id,
                'created_by'    => audit_user_id(),
                'updated_by'    => audit_user_id(),
            ];
        }
        if ($rows) {
            $permModel->insertBatch($rows);
        }

        return $this->respondOk(['id' => $newId, 'name' => $name], 'Role cloned successfully!');
    }

    public function read($id)
    {
        $model = new RoleModel();
        $row   = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk(audit_names($row, 'roles'));
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new RoleModel();
        $rules = ['name' => 'required|max_length[100]|is_unique[roles.name,id,' . $id . ']'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, ['name' => $this->request->getPost('name'), 'updated_by' => audit_user_id()]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function permissions($roleId)
    {
        $model = new RolePermissionModel();
        return $this->respondOk($model->byRole((int) $roleId));
    }

    public function addPermission()
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new RolePermissionModel();
        $rules = [
            'role_id'       => 'required|integer',
            'module_id'     => 'required|integer',
            'permission_id' => 'required|integer',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert([
            'role_id'       => (int) $this->request->getPost('role_id'),
            'module_id'     => (int) $this->request->getPost('module_id'),
            'permission_id' => (int) $this->request->getPost('permission_id'),
            'created_by'    => audit_user_id(),
            'updated_by'    => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function deletePermission($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new RolePermissionModel();
        if (!$model->find($id)) return $this->respondError('Error: Record not found.');
        $model->delete($id);
        return $this->respondOk(null, 'Successfully Deleted!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        $model = new RoleModel();
        $row = $model->withDeleted()->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        $reason = trim((string) $this->request->getPost('reason'));
        if ($reason === '') return $this->respondError('Error: Please enter a reason.');
        $childCount = (new RolePermissionModel())->where('role_id', $id)->countAllResults();
        if ($childCount > 0) return $this->respondError('Error: Cannot delete, role permission(s) exist.');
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
        $model = new RoleModel();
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
