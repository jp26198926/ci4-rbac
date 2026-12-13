<?php

namespace App\Controllers;

/**
 * Database tools: backup (.sql), restore, truncate tables.
 * Files live in writable/backups/ (not web-accessible).
 */
class DatabaseController extends BaseController
{
    protected $moduleSlug = 'database';

    private function backupDir(): string
    {
        $dir = WRITEPATH . 'backups';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    private function sanitizeFilename(string $name): ?string
    {
        $name = basename($name);
        if ($name === '' || $name === '.' || $name === '..') {
            return null;
        }
        if (! preg_match('/^[a-z0-9_\-\.]+$/i', $name)) {
            return null;
        }
        return $name;
    }

    private function listTables(): array
    {
        $db = \Config\Database::connect();
        $rows = $db->query('SHOW TABLES')->getResultArray();
        $tables = [];
        foreach ($rows as $r) {
            $tables[] = array_values($r)[0];
        }
        sort($tables);
        return $tables;
    }

    private function listBackups(): array
    {
        $dir = $this->backupDir();
        $out = [];
        foreach (glob($dir . DIRECTORY_SEPARATOR . '*.sql') ?: [] as $file) {
            $out[] = [
                'name'       => basename($file),
                'size'       => (int) filesize($file),
                'created_at' => date('Y-m-d H:i:s', (int) filemtime($file)),
            ];
        }
        usort($out, static fn ($a, $b) => strcmp($b['created_at'], $a['created_at']));
        return $out;
    }

    public function index()
    {
        return $this->renderPage('database/index', [
            'page_name'         => 'Database',
            'parent_menu'       => 'Maintenance',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
            'tables'            => $this->listTables(),
            'backups'           => $this->listBackups(),
        ]);
    }

    public function backup()
    {
        if (! can('add', $this->moduleSlug) && ! can('modify', $this->moduleSlug)) {
            return $this->denyAccess();
        }

        $db = \Config\Database::connect();
        $dbname = $db->getDatabase();
        $file = $this->backupDir() . DIRECTORY_SEPARATOR . 'backup-' . date('Ymd-His') . '.sql';

        $sql = $this->dumpViaMysqldump($db, $dbname);
        if ($sql === null) {
            $sql = $this->dumpViaPhp($db);
        }
        if ($sql === '' || $sql === null) {
            return $this->respondError('Error: Backup failed.');
        }

        file_put_contents($file, $sql);

        return $this->respondOk([
            'name' => basename($file),
            'size' => (int) filesize($file),
        ], 'Backup created!');
    }

    private function dumpViaMysqldump($db, string $dbname): ?string
    {
        if (! function_exists('exec')) {
            return null;
        }
        $cmd = sprintf(
            'mysqldump --skip-comments --single-transaction -h%s -P%s -u%s %s %s 2>/dev/null',
            escapeshellarg((string) $db->hostname),
            escapeshellarg((string) $db->port),
            escapeshellarg((string) $db->username),
            escapeshellarg($dbname),
            $db->password !== '' ? '-p' . escapeshellarg((string) $db->password) : ''
        );
        $out = [];
        $code = 0;
        @exec($cmd, $out, $code);
        if ($code !== 0 || $out === []) {
            return null;
        }
        return implode("\n", $out) . "\n";
    }

    private function dumpViaPhp($db): string
    {
        $lines = [];
        $lines[] = '-- CI4-RBAC PHP backup ' . date('c');
        $lines[] = 'SET FOREIGN_KEY_CHECKS=0;';
        $lines[] = '';

        foreach ($this->listTables() as $table) {
            $create = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
            $createSql = $create['Create Table'] ?? ($create['Create View'] ?? '');
            if ($createSql === '') {
                continue;
            }
            $lines[] = "DROP TABLE IF EXISTS `{$table}`;";
            $lines[] = $createSql . ';';
            $lines[] = '';

            $rows = $db->table($table)->get()->getResultArray();
            if ($rows) {
                $cols = array_keys($rows[0]);
                $colList = '`' . implode('`, `', $cols) . '`';
                foreach (array_chunk($rows, 100) as $chunk) {
                    $values = [];
                    foreach ($chunk as $row) {
                        $vals = [];
                        foreach ($cols as $c) {
                            $vals[] = $row[$c] === null ? 'NULL' : $db->escape($row[$c]);
                        }
                        $values[] = '(' . implode(', ', $vals) . ')';
                    }
                    $lines[] = "INSERT INTO `{$table}` ({$colList}) VALUES\n" . implode(",\n", $values) . ';';
                }
                $lines[] = '';
            }
        }

        $lines[] = 'SET FOREIGN_KEY_CHECKS=1;';
        return implode("\n", $lines);
    }

    public function download($name)
    {
        if (! can('add', $this->moduleSlug) && ! can('modify', $this->moduleSlug)) {
            return $this->denyAccess();
        }
        $name = $this->sanitizeFilename($name);
        if ($name === null) {
            return $this->respondError('Error: Invalid filename.');
        }
        $path = $this->backupDir() . DIRECTORY_SEPARATOR . $name;
        if (! is_file($path)) {
            return $this->respondError('Error: Backup not found.');
        }
        return $this->response
            ->setHeader('Content-Type', 'application/sql')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $name . '"')
            ->setBody((string) file_get_contents($path));
    }

    public function deleteBackup($name)
    {
        if (! can('delete', $this->moduleSlug)) return $this->denyAccess();
        $name = $this->sanitizeFilename($name);
        if ($name === null) {
            return $this->respondError('Error: Invalid filename.');
        }
        $path = $this->backupDir() . DIRECTORY_SEPARATOR . $name;
        if (! is_file($path)) {
            return $this->respondError('Error: Backup not found.');
        }
        unlink($path);
        return $this->respondOk(null, 'Backup deleted!');
    }

    public function restore()
    {
        if (! can('modify', $this->moduleSlug)) return $this->denyAccess();

        $file = $this->request->getFile('sql_file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return $this->respondError('Error: Please choose a .sql file.');
        }
        if ($file->getSize() > 64 * 1024 * 1024) {
            return $this->respondError('Error: File must be 64MB or smaller.');
        }

        $tmp = $file->getTempName();
        $sql = (string) file_get_contents($tmp);
        if (trim($sql) === '') {
            return $this->respondError('Error: File is empty.');
        }

        $db = \Config\Database::connect();
        $statements = preg_split('/;\s*[\r\n]+/', $sql) ?: [];
        $ok = 0;
        $fail = 0;
        foreach ($statements as $stmt) {
            $stmt = trim($stmt);
            if ($stmt === '' || str_starts_with($stmt, '--') || str_starts_with($stmt, '/*')) {
                continue;
            }
            if (preg_match('/^(CREATE\s+DATABASE|USE\s+)/i', $stmt)) {
                continue;
            }
            try {
                $db->query($stmt);
                $ok++;
            } catch (\Throwable $e) {
                $fail++;
                log_message('error', 'restore statement failed: {msg}', ['msg' => $e->getMessage()]);
            }
        }

        if ($fail > 0 && $ok === 0) {
            return $this->respondError("Error: Restore failed on all {$fail} statements.");
        }
        return $this->respondOk(['ok' => $ok, 'fail' => $fail], "Restore finished ({$ok} ok, {$fail} failed).");
    }

    public function truncate()
    {
        if (! can('delete', $this->moduleSlug)) return $this->denyAccess();

        $posted = $this->request->getPost('tables');
        if (! is_array($posted) || $posted === []) {
            return $this->respondError('Error: Select at least one table.');
        }

        $allowed = array_flip($this->listTables());
        $db = \Config\Database::connect();
        $done = [];
        foreach ($posted as $table) {
            $table = (string) $table;
            if (! isset($allowed[$table])) {
                return $this->respondError('Error: Invalid table name.');
            }
            $db->query("TRUNCATE TABLE `{$table}`");
            $done[] = $table;
        }

        return $this->respondOk(['tables' => $done], 'Truncated: ' . implode(', ', $done));
    }
}
