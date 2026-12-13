<?php

namespace App\Models;

use CodeIgniter\Model;

class AppSettingModel extends Model
{
    protected $table = 'app_settings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'app_code', 'app_name', 'app_version',
        'company_code', 'company_name', 'company_address', 'company_contact', 'contact_person', 'company_logo',
        'session_prefix', 'email_protocol', 'smtp_crypto', 'smtp_host', 'smtp_user', 'smtp_pass', 'smtp_port',
        'sms_api_code', 'sms_device_id', 'sms_mobile_no', 'sms_email', 'sms_name',
        'timezone', 'timer_countdown', 'gst_percent', 'currency_id', 'updated_by',
        'created_by', 'deleted_by', 'deleted_reason',
    ];
    protected $useTimestamps = true;

    public function getSingleton(): ?object
    {
        return $this->where('id', 1)->first();
    }

    public function saveSingleton(array $data)
    {
        $data['updated_by'] = audit_user_id();
        return $this->where('id', 1)->set($data)->update();
    }

    /**
     * Build/version info from writable/version.json (written by scripts/write-version.js).
     * Falls back to app_settings.app_version when the file is missing.
     */
    public function buildInfo(?object $settings = null): array
    {
        $settings ??= $this->getSingleton();
        $fallback = [
            'version'   => (string) ($settings->app_version ?? ''),
            'commit'    => null,
            'built_at'  => null,
        ];

        $file = WRITEPATH . 'version.json';
        if (! is_file($file)) {
            return $fallback;
        }

        $json = json_decode((string) file_get_contents($file), true);
        if (! is_array($json)) {
            return $fallback;
        }

        return [
            'version'   => (string) ($json['version'] ?? $fallback['version']),
            'commit'    => isset($json['commit']) ? (string) $json['commit'] : null,
            'built_at'  => isset($json['built_at']) ? (string) $json['built_at'] : null,
        ];
    }

    /**
     * First section of root CHANGELOG.md (until the next ## heading).
     */
    public function changelogExcerpt(): string
    {
        $file = ROOTPATH . 'CHANGELOG.md';
        if (! is_file($file)) {
            return '';
        }

        $lines = preg_split('/\r\n|\r|\n/', (string) file_get_contents($file)) ?: [];
        $out = [];
        $started = false;
        foreach ($lines as $line) {
            if (! $started) {
                if (preg_match('/^##\s+/', $line)) {
                    $started = true;
                    $out[] = $line;
                }
                continue;
            }
            if (preg_match('/^##\s+/', $line)) {
                break;
            }
            $out[] = $line;
        }

        return trim(implode("\n", $out));
    }
}
