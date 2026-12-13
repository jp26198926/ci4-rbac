<?php

namespace App\Controllers;

use App\Models\GstTypeModel;

class GstTypeController extends BaseController
{
    protected $moduleSlug = 'gst_types';

    public function index()
    {
        return $this->renderPage('gst_types/index', [
            'page_name'         => 'GST Type',
            'parent_menu'       => 'Data',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
        ]);
    }

    public function search()
    {
        $model = new GstTypeModel();
        $q = $this->request->getGet('search') ?? '';
        $filters = [
            'gst_code' => (string) $this->request->getGet('gst_code'),
            'gst_type' => (string) $this->request->getGet('gst_type'),
        ];
        return $this->respondOk($model->search($q, $filters));
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new GstTypeModel();
        $rules = ['gst_code' => 'required|max_length[10]', 'gst_type' => 'required|max_length[50]'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert([
            'gst_code' => $this->request->getPost('gst_code'),
            'gst_type' => $this->request->getPost('gst_type'),
            'status_id'  => 2,
            'created_by' => audit_user_id(),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new GstTypeModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk(audit_names($row, 'gst_types'));
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new GstTypeModel();
        $rules = ['gst_code' => 'required|max_length[10]', 'gst_type' => 'required|max_length[50]'];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, [
            'gst_code' => $this->request->getPost('gst_code'),
            'gst_type' => $this->request->getPost('gst_type'),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        $model = new GstTypeModel();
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
        $model = new GstTypeModel();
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
