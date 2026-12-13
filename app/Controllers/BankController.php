<?php

namespace App\Controllers;

use App\Models\BankModel;

class BankController extends BaseController
{
    protected $moduleSlug = 'banks';

    public function index()
    {
        return $this->renderPage('banks/index', [
            'page_name'         => 'Bank',
            'parent_menu'       => 'Data',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
        ]);
    }

    public function search()
    {
        $model = new BankModel();
        $q = $this->request->getGet('search') ?? '';
        $filters = [
            'alias'        => (string) $this->request->getGet('alias'),
            'account_name' => (string) $this->request->getGet('account_name'),
            'bank_name'    => (string) $this->request->getGet('bank_name'),
        ];
        return $this->respondOk($model->search($q, $filters));
    }

    private function rules(?string $id = null): array
    {
        $aliasRule = 'required|max_length[100]|is_unique[banks.alias' . ($id !== null ? ',id,' . $id : '') . ']';
        $acctRule  = 'required|max_length[50]|is_unique[banks.account_number' . ($id !== null ? ',id,' . $id : '') . ']';
        return [
            'alias'          => $aliasRule,
            'account_name'   => 'required|max_length[100]',
            'account_number' => $acctRule,
            'bank_name'      => 'required|max_length[100]',
            'bsb_no'         => 'permit_empty|max_length[20]',
            'swift_code'     => 'permit_empty|max_length[20]',
        ];
    }

    private function data(): array
    {
        return [
            'alias'          => $this->request->getPost('alias'),
            'account_name'   => $this->request->getPost('account_name'),
            'account_number' => $this->request->getPost('account_number'),
            'bank_name'      => $this->request->getPost('bank_name'),
            'bsb_no'         => $this->request->getPost('bsb_no'),
            'swift_code'     => $this->request->getPost('swift_code'),
        ];
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new BankModel();
        if (!$this->validate($this->rules())) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->insert($this->data() + [
            'status_id' => 2,
            'created_by' => audit_user_id(),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new BankModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk(audit_names($row, 'banks'));
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new BankModel();
        if (!$this->validate($this->rules((string) $id))) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        $model->update($id, $this->data() + ['updated_by' => audit_user_id()]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        $model = new BankModel();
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
        $model = new BankModel();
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
