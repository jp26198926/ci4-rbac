<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        if ($this->session->get('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        $as = $this->appSettings;
        return view('auth/login', [
            'app_code'      => strtoupper($as->app_code ?? 'APP'),
            'app_name'      => $as->app_name ?? '',
            'app_title'     => strtoupper($as->app_code ?? 'APP') . ' - ' . ($as->app_name ?? ''),
            'app_version'   => $as->app_version ?? '',
            'company_name'  => $as->company_name ?? '',
        ]);
    }

    public function authenticate()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            return $this->respondError('Error: Login Failed, try again!', 400);
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)
            ->where('status_id', 1)
            ->first();

        if (!$user || !password_verify($password, $user->password)) {
            return $this->respondError('Error: Login Failed, try again!', 400);
        }

        // Build sidebar & permissions
        $sidebarBuilder = new \App\Libraries\SidebarBuilder();
        $roleId = (int) $user->role_id;

        $roleName = \Config\Database::connect()
            ->table('roles')->where('id', $roleId)->get()->getRow()->name ?? '';

        $this->session->set([
            'user_id'           => $user->id,
            'username'          => $user->username,
            'fname'             => $user->fname,
            'lname'             => $user->lname,
            'role_id'           => $roleId,
            'role_name'         => $roleName,
            'module_permission' => $sidebarBuilder->permissionsByRole($roleId),
            'sidebar_modules'   => $sidebarBuilder->build($roleId)['modules'],
        ]);

        // Log login
        \Config\Database::connect()->table('log_login')->insert([
            'dt'           => date('Y-m-d H:i:s'),
            'user_id'      => $user->id,
            'local_ip'     => $this->request->getIPAddress(),
            'public_ip'    => $this->request->getIPAddress(),
            'computer_name' => '',
            'created_by'   => (int) $user->id,
            'updated_by'   => (int) $user->id,
        ]);

        $redirect = $this->session->get('intended_url') ?? site_url('analytics');
        $this->session->remove('intended_url');

        return $this->respondOk(['redirect' => $redirect], 'Login successful');
    }

    public function logout()
    {
        $this->session->remove(['user_id', 'username', 'fname', 'lname', 'role_id', 'role_name', 'module_permission', 'sidebar_modules']);
        $this->session->destroy();
        return redirect()->to(site_url('login'));
    }
}
