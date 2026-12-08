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
        return $this->respondOk($model->search($q));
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
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new ModuleModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk($row);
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
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }
}
