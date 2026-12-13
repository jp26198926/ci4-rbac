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

if (!function_exists('audit_names')) {
    /**
     * LEFT JOIN users for created_by / updated_by / deleted_by display names.
     * Adds created_by_name, updated_by_name, deleted_by_name to the row.
     */
    function audit_names(object $row, string $table): object
    {
        $id = (int) ($row->id ?? 0);
        if (! $id) {
            return $row;
        }

        $db = \Config\Database::connect();
        $data = $db->query(
            'SELECT t.created_by, t.updated_by, t.deleted_by,
                    TRIM(CONCAT(COALESCE(cu.fname, \'\'), \' \', COALESCE(cu.lname, \'\'))) AS created_by_name,
                    cu.username AS created_by_username,
                    TRIM(CONCAT(COALESCE(uu.fname, \'\'), \' \', COALESCE(uu.lname, \'\'))) AS updated_by_name,
                    uu.username AS updated_by_username,
                    TRIM(CONCAT(COALESCE(du.fname, \'\'), \' \', COALESCE(du.lname, \'\'))) AS deleted_by_name,
                    du.username AS deleted_by_username
             FROM `' . str_replace('`', '', $table) . '` t
             LEFT JOIN users cu ON cu.id = t.created_by
             LEFT JOIN users uu ON uu.id = t.updated_by
             LEFT JOIN users du ON du.id = t.deleted_by
             WHERE t.id = ?',
            [$id]
        )->getRow();

        if ($data) {
            $row->created_by_name = trim((string) ($data->created_by_name ?: $data->created_by_username)) ?: null;
            $row->updated_by_name = trim((string) ($data->updated_by_name ?: $data->updated_by_username)) ?: null;
            $row->deleted_by_name = trim((string) ($data->deleted_by_name ?: $data->deleted_by_username)) ?: null;
        }

        return $row;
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
