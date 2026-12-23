<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\UserStatusModel;
use App\Models\DepartmentModel;

class UserController extends BaseController
{
    protected $moduleSlug = 'users';

    public function index()
    {
        $roleModel        = new RoleModel();
        $userStatusModel  = new UserStatusModel();
        $departmentModel  = new DepartmentModel();

        return $this->renderPage('users/index', [
            'page_name'         => 'User',
            'parent_menu'       => 'Administration',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
            'all_roles'         => $roleModel->search(''),
            'all_departments'   => $departmentModel->search(''),
            'all_statuses'      => $userStatusModel->orderBy('id')->findAll(),
        ]);
    }

    public function search()
    {
        $model = new UserModel();
        $q     = $this->request->getGet('search') ?? '';
        $filters = [
            'username'   => (string) $this->request->getGet('username'),
            'fname'      => (string) $this->request->getGet('fname'),
            'lname'      => (string) $this->request->getGet('lname'),
            'email'      => (string) $this->request->getGet('email'),
            'role'       => (string) $this->request->getGet('role'),
            'department' => (string) $this->request->getGet('department'),
        ];
        return $this->respondOk($model->search($q, $filters));
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();
        $model = new UserModel();
        $rules = [
            'username'   => 'required|max_length[50]|is_unique[users.username]',
            'password'   => 'required|min_length[6]',
            'repassword' => 'required|matches[password]',
            'fname'      => 'required|max_length[50]',
            'mname'      => 'permit_empty|max_length[50]',
            'lname'      => 'required|max_length[50]',
            'email'      => 'permit_empty|valid_email|max_length[100]',
            'department_id' => 'permit_empty|integer',
            'role_id'    => 'required|integer',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));

        $password = $this->request->getPost('password');
        $model->insert([
            'username'       => $this->request->getPost('username'),
            'password'       => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'fname'          => $this->request->getPost('fname'),
            'mname'          => $this->request->getPost('mname') ?? '',
            'lname'          => $this->request->getPost('lname'),
            'email'          => $this->request->getPost('email'),
            'department_id'  => $this->request->getPost('department_id') !== null && $this->request->getPost('department_id') !== ''
                ? (int) $this->request->getPost('department_id')
                : null,
            'role_id'        => (int) $this->request->getPost('role_id'),
            'status_id'      => 1,
            'signature_data' => $this->request->getPost('signature_data'),
            'created_by'     => audit_user_id(),
            'updated_by'     => audit_user_id(),
            'date_created'   => date('Y-m-d H:i:s'),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new UserModel();
        $row   = $model->withDeleted()
            ->select('users.id, users.username, users.fname, users.mname, users.lname, users.email, users.signature_data, users.department_id, users.role_id, users.status_id, users.deleted_at, roles.name AS role_name, user_statuses.name AS status_name, departments.name AS department_name')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->join('user_statuses', 'user_statuses.id = users.status_id', 'left')
            ->join('departments', 'departments.id = users.department_id', 'left')
            ->where('users.id', (int) $id)
            ->first();
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk(audit_names($row, 'users'));
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new UserModel();
        $rules = [
            'username' => 'required|max_length[50]|is_unique[users.username,id,' . $id . ']',
            'fname'    => 'required|max_length[50]',
            'mname'    => 'permit_empty|max_length[50]',
            'lname'    => 'required|max_length[50]',
            'email'    => 'permit_empty|valid_email|max_length[100]',
            'department_id' => 'permit_empty|integer',
            'role_id'  => 'required|integer',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));

        $model->update($id, [
            'username'       => $this->request->getPost('username'),
            'fname'          => $this->request->getPost('fname'),
            'mname'          => $this->request->getPost('mname') ?? '',
            'lname'          => $this->request->getPost('lname'),
            'email'          => $this->request->getPost('email'),
            'department_id'  => $this->request->getPost('department_id') !== null && $this->request->getPost('department_id') !== ''
                ? (int) $this->request->getPost('department_id')
                : null,
            'role_id'        => (int) $this->request->getPost('role_id'),
            'signature_data' => $this->request->getPost('signature_data'),
            'updated_by'     => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function updateStatus()
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new UserModel();
        $rules = [
            'id'        => 'required|integer',
            'status_id' => 'required|integer',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));

        $id = (int) $this->request->getPost('id');
        if (!$model->find($id)) return $this->respondError('Error: Record not found.');

        $model->update($id, ['status_id' => (int) $this->request->getPost('status_id'), 'updated_by' => audit_user_id()]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function changePassword()
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new UserModel();
        $rules = [
            'id'         => 'required|integer',
            'password'   => 'required|min_length[6]',
            'repassword' => 'required|matches[password]',
        ];
        if (!$this->validate($rules)) return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));

        $id = (int) $this->request->getPost('id');
        if (!$model->find($id)) return $this->respondError('Error: Record not found.');

        $password = $this->request->getPost('password');
        $model->update($id, [
            'password'   => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function profile()
    {
        $id = (int) session()->get('user_id');
        if (! $id) return $this->respondError('Error: Not logged in.');

        $model = new UserModel();
        $row = $model->withDeleted()
            ->select('users.id, users.username, users.fname, users.mname, users.lname, users.email, users.signature_data, users.department_id, users.role_id, users.status_id, roles.name AS role_name, user_statuses.name AS status_name, departments.name AS department_name')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->join('user_statuses', 'user_statuses.id = users.status_id', 'left')
            ->join('departments', 'departments.id = users.department_id', 'left')
            ->where('users.id', $id)
            ->first();

        if (! $row) return $this->respondError('Error: Record not found.');
        return $this->respondOk($row);
    }

    public function updateProfile()
    {
        $id = (int) session()->get('user_id');
        if (! $id) return $this->respondError('Error: Not logged in.');

        $model = new UserModel();
        if (! $model->find($id)) return $this->respondError('Error: Record not found.');

        $model->update($id, [
            'signature_data' => (string) $this->request->getPost('signature_data'),
            'updated_by'     => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function changeOwnPassword()
    {
        $id = (int) session()->get('user_id');
        if (! $id) return $this->respondError('Error: Not logged in.');

        $model = new UserModel();
        $user = $model->find($id);
        if (! $user) return $this->respondError('Error: Record not found.');

        $current = (string) $this->request->getPost('current_password');
        $password = (string) $this->request->getPost('password');
        $repassword = (string) $this->request->getPost('repassword');

        if ($current === '' || $password === '' || $repassword === '') {
            return $this->respondError('Error: Please fill in all password fields.');
        }
        if (! password_verify($current, $user->password)) {
            return $this->respondError('Error: Current password is incorrect.');
        }
        if (strlen($password) < 6) {
            return $this->respondError('Error: New password must be at least 6 characters.');
        }
        if ($password !== $repassword) {
            return $this->respondError('Error: New passwords do not match.');
        }

        $model->update($id, [
            'password'   => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'updated_by' => audit_user_id(),
        ]);
        return $this->respondOk(null, 'Password changed successfully!');
    }

    public function delete($id)
    {
        if (!can('delete', $this->moduleSlug)) return $this->denyAccess();
        if ((int) $id === 1) return $this->respondError('Error: Cannot delete the default administrator.');
        $model = new UserModel();
        $row = $model->withDeleted()->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        $reason = trim((string) $this->request->getPost('reason'));
        if ($reason === '') return $this->respondError('Error: Please enter a reason.');
        $now = date('Y-m-d H:i:s');
        // user_statuses: 1 = ACTIVE, 2 = INACTIVE
        $model->withDeleted()->builder()->where('id', $id)->update([
            'status_id'       => 2,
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
        $model = new UserModel();
        $row = $model->withDeleted()->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        $now = date('Y-m-d H:i:s');
        $model->withDeleted()->builder()->where('id', $id)->update([
            'status_id'       => 1,
            'deleted_reason'  => null,
            'deleted_at'      => null,
            'deleted_by'      => 0,
            'updated_by'      => audit_user_id(),
            'updated_at'      => $now,
        ]);
        return $this->respondOk(null, 'Successfully Activated!');
    }
}
