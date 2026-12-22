<?php

namespace App\Controllers;

use App\Models\ModuleModel;
use App\Models\ParentModel;

class ModuleController extends BaseController
{
    protected $moduleSlug = 'modules';

    public function index()
    {
        $parentModel = new ParentModel();
        return $this->renderPage('modules/index', [
            'page_name'         => 'Module Module',
            'parent_menu'       => 'Administration',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
            'parents'           => $parentModel->search(''),
        ]);
    }

    public function search()
    {
        $model = new ModuleModel();
        $q = $this->request->getGet('search') ?? '';
        $filters = [
            'name'        => (string) $this->request->getGet('name'),
            'description' => (string) $this->request->getGet('description'),
            'parent'      => (string) $this->request->getGet('parent'),
        ];
        return $this->respondOk($model->search($q, $filters));
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new ModuleModel();
        $rules = [
            'name'        => 'required|max_length[100]|is_unique[modules.name]|regex_match[/^[a-z0-9_]+$/]',
            'description' => 'required|max_length[100]',
            'parent_id'   => 'required|integer',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'parent_id' => (int)$this->request->getPost('parent_id'),
            'sort_order' => (int)($this->request->getPost('sort_order') ?? 1),
            'created_by' => audit_user_id(),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new ModuleModel();
        $row = $model->findDetail((int) $id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk(audit_names($row, 'modules'));
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new ModuleModel();
        $rules = [
            'name'        => 'required|max_length[100]|is_unique[modules.name,id,' . $id . ']|regex_match[/^[a-z0-9_]+$/]',
            'description' => 'required|max_length[100]',
            'parent_id'   => 'required|integer',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'parent_id' => (int)$this->request->getPost('parent_id'),
            'sort_order' => (int)($this->request->getPost('sort_order') ?? 1),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        $model = new ModuleModel();
        $row = $model->withDeleted()->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        $reason = trim((string) $this->request->getPost('reason'));
        if ($reason === '') return $this->respondError('Error: Please enter a reason.');
        $childCount = \Config\Database::connect()
            ->table('role_permissions')->where('module_id', $id)->countAllResults();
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
        $model = new ModuleModel();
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
