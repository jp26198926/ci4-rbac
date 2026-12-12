<?php

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        return (int) (session()->get('role_id') ?? 0) === 1;
    }
}

if (!function_exists('current_user')) {
    function current_user(): ?array
    {
        return session()->get('user_id') ? [
            'id'       => session()->get('user_id'),
            'username' => session()->get('username'),
            'fname'    => session()->get('fname'),
            'lname'    => session()->get('lname'),
            'role_id'  => session()->get('role_id'),
            'role_name'=> session()->get('role_name'),
        ] : null;
    }
}

if (!function_exists('current_role_id')) {
    function current_role_id(): int
    {
        return (int) (session()->get('role_id') ?? 0);
    }
}

if (!function_exists('audit_user_id')) {
    function audit_user_id(): int
    {
        return (int) (session()->get('user_id') ?? 0);
    }
}

if (!function_exists('module_permission')) {
    function module_permission(string $perm, array $list): bool
    {
        return in_array(strtolower($perm), array_map('strtolower', $list), true);
    }
}

if (!function_exists('can')) {
    function can(string $permission, string $moduleSlug): bool
    {
        if (is_admin()) {
            return true;
        }
        $perms = session()->get('module_permission') ?? [];
        $list  = $perms[$moduleSlug] ?? [];
        return module_permission($permission, $list);
    }
}

if (!function_exists('asset_url')) {
    function asset_url(string $path): string
    {
        return base_url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('js_app_url')) {
    /**
     * URL for a page script. Sources live in app/Views/<module>/script/<name>.js.
     * Production serves the obfuscated build from public/assets/js/app/.
     * Development serves the readable source via AppJsController.
     */
    function js_app_url(string $name): string
    {
        if (ENVIRONMENT === 'production') {
            return asset_url("js/app/{$name}.js");
        }
        return base_url("app-js/{$name}.js");
    }
}
