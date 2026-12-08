<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $data = [
            'page_name'         => 'Dashboard',
            'parent_menu'       => 'Dashboard',
            'module'            => 'dashboard',
            'module_permission' => $this->session->get('module_permission')['dashboard'] ?? [],
            'count_users'       => $db->table('users')->countAllResults(),
            'count_roles'       => $db->table('roles')->countAllResults(),
            'count_modules'     => $db->table('modules')->countAllResults(),
            'count_parents'     => $db->table('parents')->countAllResults(),
        ];

        return $this->renderPage('dashboard/index', $data);
    }
}
