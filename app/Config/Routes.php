<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ── Public ───────────────────────────────────────────────────────────
$routes->get('/', 'AnalyticsController::index', ['filter' => 'auth']);
$routes->get('login', 'AuthController::index', ['filter' => 'guest']);
$routes->post('login', 'AuthController::authenticate', ['filter' => 'guest']);
$routes->post('logout', 'AuthController::logout');

// Readable page scripts (dev only; production uses public/assets/js/app/)
if (ENVIRONMENT !== 'production') {
    $routes->get('app-js/(:segment)', 'AppJsController::show/$1');
}

// ── Protected ────────────────────────────────────────────────────────
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Dashboard
    $routes->get('analytics', 'AnalyticsController::index');

    // Parents
    $routes->get('parents', 'ParentController::index');
    $routes->get('parents/search', 'ParentController::search');
    $routes->post('parents', 'ParentController::create');
    $routes->get('parents/(:num)', 'ParentController::read/$1');
    $routes->post('parents/(:num)', 'ParentController::update/$1');
    $routes->post('parents/delete/(:num)', 'ParentController::delete/$1');
    $routes->post('parents/activate/(:num)', 'ParentController::activate/$1');

    // Modules
    $routes->get('modules', 'ModuleController::index');
    $routes->get('modules/search', 'ModuleController::search');
    $routes->post('modules', 'ModuleController::create');
    $routes->get('modules/(:num)', 'ModuleController::read/$1');
    $routes->post('modules/(:num)', 'ModuleController::update/$1');
    $routes->post('modules/delete/(:num)', 'ModuleController::delete/$1');
    $routes->post('modules/activate/(:num)', 'ModuleController::activate/$1');

    // Permissions
    $routes->get('permissions', 'PermissionController::index');
    $routes->get('permissions/search', 'PermissionController::search');
    $routes->post('permissions', 'PermissionController::create');
    $routes->get('permissions/(:num)', 'PermissionController::read/$1');
    $routes->post('permissions/(:num)', 'PermissionController::update/$1');
    $routes->post('permissions/delete/(:num)', 'PermissionController::delete/$1');
    $routes->post('permissions/activate/(:num)', 'PermissionController::activate/$1');

    // Roles
    $routes->get('roles', 'RoleController::index');
    $routes->get('roles/search', 'RoleController::search');
    $routes->post('roles', 'RoleController::create');
    $routes->get('roles/(:num)', 'RoleController::read/$1');
    $routes->post('roles/(:num)', 'RoleController::update/$1');
    $routes->get('roles/(:num)/permissions', 'RoleController::permissions/$1');
    $routes->post('roles/permissions', 'RoleController::addPermission');
    $routes->post('roles/permissions/delete/(:num)', 'RoleController::deletePermission/$1');
    $routes->post('roles/delete/(:num)', 'RoleController::delete/$1');
    $routes->post('roles/activate/(:num)', 'RoleController::activate/$1');
    $routes->post('roles/clone/(:num)', 'RoleController::clone/$1');

    // Users
    $routes->get('users', 'UserController::index');
    $routes->get('users/search', 'UserController::search');
    $routes->get('users/profile', 'UserController::profile');
    $routes->post('users/profile', 'UserController::updateProfile');
    $routes->post('users/profile/password', 'UserController::changeOwnPassword');
    $routes->post('users', 'UserController::create');
    $routes->get('users/(:num)', 'UserController::read/$1');
    $routes->post('users/(:num)', 'UserController::update/$1');
    $routes->post('users/status', 'UserController::updateStatus');
    $routes->post('users/password', 'UserController::changePassword');
    $routes->post('users/delete/(:num)', 'UserController::delete/$1');
    $routes->post('users/activate/(:num)', 'UserController::activate/$1');

    // Departments
    $routes->get('departments', 'DepartmentController::index');
    $routes->get('departments/search', 'DepartmentController::search');
    $routes->post('departments', 'DepartmentController::create');
    $routes->get('departments/(:num)', 'DepartmentController::read/$1');
    $routes->post('departments/(:num)', 'DepartmentController::update/$1');
    $routes->post('departments/delete/(:num)', 'DepartmentController::delete/$1');
    $routes->post('departments/activate/(:num)', 'DepartmentController::activate/$1');

    // Setup modules (uoms, gst_types, payment_terms, payment_methods, categories)
    foreach (['uoms' => 'Uom', 'gst_types' => 'GstType', 'payment_terms' => 'PaymentTerm', 'payment_methods' => 'PaymentMethod', 'categories' => 'Category'] as $path => $ctrl) {
        $routes->get($path, $ctrl . 'Controller::index');
        $routes->get($path . '/search', $ctrl . 'Controller::search');
        $routes->post($path, $ctrl . 'Controller::create');
        $routes->get($path . '/(:num)', $ctrl . 'Controller::read/$1');
        $routes->post($path . '/(:num)', $ctrl . 'Controller::update/$1');
        $routes->post($path . '/delete/(:num)', $ctrl . 'Controller::delete/$1');
        $routes->post($path . '/activate/(:num)', $ctrl . 'Controller::activate/$1');
    }

    // Products (next-code must be registered before the generic :num route)
    $routes->get('products/next-code', 'ProductController::nextCode');

    // Master data modules (locations, customers, suppliers, products)
    foreach (['locations' => 'Location', 'customers' => 'Customer', 'suppliers' => 'Supplier', 'products' => 'Product'] as $path => $ctrl) {
        $routes->get($path, $ctrl . 'Controller::index');
        $routes->get($path . '/search', $ctrl . 'Controller::search');
        $routes->post($path, $ctrl . 'Controller::create');
        $routes->get($path . '/(:num)', $ctrl . 'Controller::read/$1');
        $routes->post($path . '/(:num)', $ctrl . 'Controller::update/$1');
        $routes->post($path . '/delete/(:num)', $ctrl . 'Controller::delete/$1');
        $routes->post($path . '/activate/(:num)', $ctrl . 'Controller::activate/$1');
    }

    // Banks
    $routes->get('banks', 'BankController::index');
    $routes->get('banks/search', 'BankController::search');
    $routes->post('banks', 'BankController::create');
    $routes->get('banks/(:num)', 'BankController::read/$1');
    $routes->post('banks/(:num)', 'BankController::update/$1');
    $routes->post('banks/delete/(:num)', 'BankController::delete/$1');
    $routes->post('banks/activate/(:num)', 'BankController::activate/$1');

    // App Settings
    $routes->get('app_settings', 'AppSettingController::index');
    $routes->post('app_settings/save', 'AppSettingController::save');
    $routes->post('app_settings/test-email', 'AppSettingController::testEmail');
    $routes->post('app_settings/test-sms', 'AppSettingController::testSms');

    // Database tools
    $routes->get('database', 'DatabaseController::index');
    $routes->post('database/backup', 'DatabaseController::backup');
    $routes->get('database/backup/(:segment)', 'DatabaseController::download/$1');
    $routes->post('database/backup/delete/(:segment)', 'DatabaseController::deleteBackup/$1');
    $routes->post('database/restore', 'DatabaseController::restore');
    $routes->post('database/truncate', 'DatabaseController::truncate');
});
