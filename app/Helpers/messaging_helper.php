<?php

/**
 * Outbound messaging helpers (email + TextBee SMS).
 * Settings come from app_settings. Accepts a single recipient or a list.
 */

if (! function_exists('messaging_normalize_list')) {
    /**
     * @param string|array|null $value
     * @return list<string>
     */
    function messaging_normalize_list($value): array
    {
        if ($value === null || $value === '') {
            return [];
        }
        $list = is_array($value) ? $value : (preg_split('/\s*[,;]\s*/', (string) $value) ?: []);
        $out = [];
        foreach ($list as $item) {
            $item = trim((string) $item);
            if ($item !== '') {
                $out[] = $item;
            }
        }
        return array_values(array_unique($out));
    }
}

if (! function_exists('messaging_settings')) {
    /**
     * @return object|null
     */
    function messaging_settings(): ?object
    {
        static $settings = false;
        if ($settings === false) {
            $model = new \App\Models\AppSettingModel();
            $settings = $model->getSingleton();
        }
        return $settings;
    }
}

if (! function_exists('send_email')) {
    /**
     * Send HTML email via app_settings SMTP/mail config.
     *
     * @param string|array $to       Recipient email(s)
     * @param string       $subject
     * @param string       $body     HTML body
     * @return array{success: bool, message: string}
     */
    function send_email($to, string $subject, string $body): array
    {
        $toList = messaging_normalize_list($to);
        if ($toList === []) {
            return ['success' => false, 'message' => 'Error: No email recipient provided.'];
        }
        foreach ($toList as $addr) {
            if (filter_var($addr, FILTER_VALIDATE_EMAIL) === false) {
                return ['success' => false, 'message' => 'Error: Invalid email address: ' . $addr];
            }
        }

        $settings = messaging_settings();
        if (! $settings) {
            return ['success' => false, 'message' => 'Error: App settings not found.'];
        }

        $config = new \Config\Email();
        $protocol = $settings->email_protocol ?: 'mail';
        $config->protocol = $protocol;
        $config->mailType  = 'html';
        $config->charset   = 'utf-8';
        $config->SMTPTimeout = 15;

        if ($protocol === 'smtp') {
            $config->SMTPHost = (string) ($settings->smtp_host ?? '');
            $config->SMTPUser = (string) ($settings->smtp_user ?? '');
            $config->SMTPPass = (string) ($settings->smtp_pass ?? '');
            $config->SMTPPort = (int) ($settings->smtp_port ?: 587);
            $crypto = (string) ($settings->smtp_crypto ?? '');
            if ($crypto === 'ssl' || $crypto === 'tls') {
                $config->SMTPCrypto = $crypto;
            }
            if ($config->SMTPHost === '') {
                return ['success' => false, 'message' => 'Error: SMTP host is required when protocol is smtp.'];
            }
        }

        $fromEmail = (string) ($settings->smtp_user ?: $settings->sms_email ?: '');
        if ($fromEmail === '' || filter_var($fromEmail, FILTER_VALIDATE_EMAIL) === false) {
            $fromEmail = 'no-reply@localhost';
        }
        $fromName = (string) ($settings->company_name ?: $settings->app_name ?: 'App');
        $config->fromEmail = $fromEmail;
        $config->fromName  = $fromName;

        $email = new \CodeIgniter\Email\Email($config);
        $email->setTo($toList);
        $email->setSubject($subject);
        $email->setMessage($body);

        try {
            if (! $email->send(false)) {
                $debug = (string) $email->printDebugger(['headers']);
                log_message('error', 'send_email failed: {debug}', ['debug' => $debug]);
                $lines = preg_split('/\R/', strip_tags($debug)) ?: [];
                $lines = array_values(array_filter(array_map('trim', $lines)));
                $last  = end($lines) ?: 'SMTP send failed.';
                return ['success' => false, 'message' => 'Error: Failed to send email. ' . mb_substr($last, 0, 200)];
            }
        } catch (\Throwable $e) {
            log_message('error', 'send_email exception: {msg}', ['msg' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Error: Failed to send email.'];
        }

        return ['success' => true, 'message' => 'Email sent!'];
    }
}

if (! function_exists('send_sms')) {
    /**
     * Send SMS via TextBee (app_settings: sms_api_code + sms_device_id).
     *
     * @param string|array $to      Phone number(s)
     * @param string       $message
     * @return array{success: bool, message: string}
     */
    function send_sms($to, string $message): array
    {
        $rawList = messaging_normalize_list($to);
        $phones = [];
        foreach ($rawList as $n) {
            $n = preg_replace('/[\s\-()]/', '', $n);
            if ($n !== '' && preg_match('/^\+?[0-9]{8,15}$/', $n)) {
                $phones[] = $n;
            }
        }
        $phones = array_values(array_unique($phones));
        if ($phones === []) {
            return ['success' => false, 'message' => 'Error: No valid mobile number provided.'];
        }
        $message = trim($message);
        if ($message === '') {
            return ['success' => false, 'message' => 'Error: Message is required.'];
        }

        $settings = messaging_settings();
        $apiKey = (string) ($settings->sms_api_code ?? '');
        $deviceId = (string) ($settings->sms_device_id ?? '');
        if ($apiKey === '' || $deviceId === '') {
            return ['success' => false, 'message' => 'Error: TextBee API key and Device ID are required.'];
        }

        $url = 'https://api.textbee.dev/api/v1/gateway/devices/' . rawurlencode($deviceId) . '/send-sms';
        $payload = json_encode([
            'recipients' => $phones,
            'message'    => $message,
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'x-api-key: ' . $apiKey,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $raw = curl_exec($ch);
        $errno = curl_errno($ch);
        $err = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errno) {
            log_message('error', 'send_sms curl error: {err}', ['err' => $err]);
            return ['success' => false, 'message' => 'Error: Could not reach TextBee API.'];
        }

        $json = json_decode((string) $raw, true);
        $ok = is_array($json) && (! empty($json['success']) || ! empty($json['ok']));
        if ($status >= 200 && $status < 300 && ($ok || $raw === '')) {
            return ['success' => true, 'message' => 'SMS sent!'];
        }

        $detail = is_array($json)
            ? trim((string) ($json['message'] ?? $json['error'] ?? $json['msg'] ?? ''))
            : mb_substr(strip_tags((string) $raw), 0, 160);
        log_message('error', 'send_sms failed status={status} body={body}', ['status' => $status, 'body' => (string) $raw]);
        return [
            'success' => false,
            'message' => 'Error: Failed to send SMS.' . ($detail !== '' ? ' ' . $detail : ' (HTTP ' . $status . ')'),
        ];
    }
}
