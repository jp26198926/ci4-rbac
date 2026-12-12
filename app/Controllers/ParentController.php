<?php

namespace App\Controllers;

use App\Models\ModuleModel;
use App\Models\ParentModel;

class ParentController extends BaseController
{
    protected $moduleSlug = 'parents';

    public function index()
    {
        return $this->renderPage('parents/index', [
            'page_name'         => 'Parent Module',
            'parent_menu'       => 'Administration',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
        ]);
    }

    public function search()
    {
        $model = new ParentModel();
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
        $model = new ParentModel();
        $rules = ['name' => 'required|max_length[100]|is_unique[parents.name]', 'description' => 'required|max_length[100]'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon') ?? '',
            'sort_order' => (int)($this->request->getPost('sort_order') ?? 1),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new ParentModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk($row);
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new ParentModel();
        $rules = ['name' => 'required|max_length[100]|is_unique[parents.name,id,' . $id . ']', 'description' => 'required|max_length[100]'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'icon' => $this->request->getPost('icon') ?? '',
            'sort_order' => (int)($this->request->getPost('sort_order') ?? 1),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        $model = new ParentModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        $childCount = (new ModuleModel())->where('parent_id', $id)->countAllResults();
        if ($childCount > 0) return $this->respondError('Error: Cannot delete, child module(s) exist.');
        $model->delete($id);
        return $this->respondOk(null, 'Successfully Deleted!');
    }
}
