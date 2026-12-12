<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Serves readable page-script sources from app/Views/<module>/script/ in non-production.
 * Production loads the obfuscated build from public/assets/js/app/ instead.
 */
class AppJsController extends BaseController
{
    public function show(string $name): ResponseInterface
    {
        if (ENVIRONMENT === 'production') {
            return $this->response->setStatusCode(404);
        }

        // js_app_url() emits app-js/<name>.js — strip the extension before lookup
        $name = preg_replace('/\.js$/i', '', $name) ?? $name;

        if (! preg_match('/^[a-z0-9_-]+$/i', $name)) {
            return $this->response->setStatusCode(404);
        }

        $path = $this->resolveSource($name);
        if ($path === null) {
            return $this->response->setStatusCode(404);
        }

        return $this->response
            ->setHeader('Content-Type', 'application/javascript; charset=utf-8')
            ->setBody(file_get_contents($path));
    }

    private function resolveSource(string $name): ?string
    {
        $exact = APPPATH . "Views/{$name}/script/{$name}.js";
        if (is_file($exact)) {
            return $exact;
        }

        foreach (glob(APPPATH . 'Views/*/script/' . $name . '.js') ?: [] as $file) {
            return $file;
        }

        return null;
    }
}
