<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\ResponseInterface;

abstract class BaseController extends Controller
{
    protected $helpers = ['url', 'form', 'rbac'];

    protected $session;
    protected $appSettings;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->session     = session();
        $this->appSettings = $this->loadAppSettings();
    }

    protected function loadAppSettings(): ?object
    {
        return \Config\Database::connect()
            ->table('app_settings')
            ->where('id', 1)
            ->get()
            ->getRow();
    }

    // ── Content negotiation ──────────────────────────────────────────

    protected function wantsJson(): bool
    {
        return $this->request->isAJAX()
            || str_contains((string) $this->request->getHeaderLine('Accept'), 'application/json');
    }

    protected function respond($data, int $status = 200)
    {
        return $this->response->setStatusCode($status)->setJSON($data);
    }

    protected function respondOk($data = null, string $message = 'OK')
    {
        return $this->respond(['success' => true, 'message' => $message, 'data' => $data]);
    }

    protected function respondError(string $message = 'Error: Critical Error Encountered!', int $status = 400)
    {
        return $this->respond(['success' => false, 'message' => $message], $status);
    }

    // ── View rendering ───────────────────────────────────────────────

    protected function renderPage(string $view, array $data = [])
    {
        $data = array_merge($this->sharedData(), $data);
        return view($view, $data);
    }

    protected function sharedData(): array
    {
        $as = $this->appSettings;
        $sidebarBuilder = new \App\Libraries\SidebarBuilder();
        $roleId = (int) $this->session->get('role_id');

        return [
            'app_code'          => strtoupper($as->app_code ?? 'APP'),
            'app_name'          => $as->app_name ?? '',
            'app_title'         => strtoupper($as->app_code ?? 'APP') . ' - ' . ($as->app_name ?? ''),
            'app_version'       => $as->app_version ?? '',
            'company_code'      => $as->company_code ?? '',
            'company_name'      => $as->company_name ?? '',
            'company_address'   => $as->company_address ?? '',
            'company_contact'   => $as->company_contact ?? '',
            'company_logo'      => $as->company_logo ?? '',
            'user_id'           => $this->session->get('user_id'),
            'username'          => $this->session->get('username'),
            'fname'             => $this->session->get('fname'),
            'lname'             => $this->session->get('lname'),
            'role_id'           => $roleId,
            'role_name'         => $this->session->get('role_name'),
            'module_permission' => $this->session->get('module_permission') ?? [],
            'sidebar'           => $sidebarBuilder->build($roleId),
        ];
    }

    // ── RBAC checks ──────────────────────────────────────────────────

    protected function canAccess(string $slug): bool
    {
        return is_admin() || in_array($slug, array_column($this->session->get('sidebar_modules') ?? [], 'name'), true);
    }

    protected function denyAccess()
    {
        return $this->respondError('Error: Access Denied.', 403);
    }
}
