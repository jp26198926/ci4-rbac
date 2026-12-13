<?php

namespace App\Controllers;

use App\Models\AppSettingModel;
use App\Models\AppTimezoneModel;
use App\Models\AppCurrencyModel;

class AppSettingController extends BaseController
{
    protected $moduleSlug = 'app_settings';

    public function index()
    {
        $model = new AppSettingModel();
        $settings = $model->getSingleton();
        $zones = (new AppTimezoneModel())->orderBy('zone', 'ASC')->findAll();
        $currencies = (new AppCurrencyModel())->orderBy('code', 'ASC')->findAll();

        return $this->renderPage('app_settings/index', [
            'page_name'         => 'App Setting',
            'parent_menu'       => 'Maintenance',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
            'settings'          => $settings,
            'build_info'        => $model->buildInfo($settings),
            'changelog'         => $model->changelogExcerpt(),
            'timezones'         => $zones,
            'currencies'        => $currencies,
        ]);
    }

    public function save()
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();
        $model = new AppSettingModel();
        $data = [
            'app_code'        => $this->request->getPost('app_code'),
            'app_name'        => $this->request->getPost('app_name'),
            'app_version'     => $this->request->getPost('app_version'),
            'company_code'    => $this->request->getPost('company_code'),
            'company_name'    => $this->request->getPost('company_name'),
            'company_address' => $this->request->getPost('company_address'),
            'company_contact' => $this->request->getPost('company_contact'),
            'contact_person'  => $this->request->getPost('contact_person'),
            'email_protocol'  => $this->request->getPost('email_protocol'),
            'smtp_crypto'     => $this->request->getPost('smtp_crypto'),
            'smtp_host'       => $this->request->getPost('smtp_host'),
            'smtp_user'       => $this->request->getPost('smtp_user'),
            'smtp_port'       => $this->request->getPost('smtp_port'),
            'sms_mobile_no'   => $this->request->getPost('sms_mobile_no'),
            'sms_email'       => $this->request->getPost('sms_email'),
            'sms_name'        => $this->request->getPost('sms_name'),
            'sms_device_id'   => $this->request->getPost('sms_device_id'),
            'timezone'        => $this->request->getPost('timezone'),
            'currency_id'     => $this->request->getPost('currency_id') !== '' && $this->request->getPost('currency_id') !== null
                ? (int) $this->request->getPost('currency_id')
                : null,
            'timer_countdown' => $this->request->getPost('timer_countdown'),
            'gst_percent'     => $this->request->getPost('gst_percent'),
            'session_prefix'  => $this->request->getPost('session_prefix'),
        ];
        $model->saveSingleton($data);

        // Company logo upload (optional)
        $logo = $this->request->getFile('company_logo');
        if ($logo && $logo->isValid() && ! $logo->hasMoved()) {
            $allowed = ['image/png', 'image/jpeg', 'image/gif', 'image/webp'];
            if (! in_array($logo->getMimeType(), $allowed, true)) {
                return $this->respondError('Error: Logo must be PNG, JPG, GIF or WebP.');
            }
            if ($logo->getSize() > 2 * 1024 * 1024) {
                return $this->respondError('Error: Logo must be 2MB or smaller.');
            }
            $dir = FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'company';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = $logo->guessExtension() ?: $logo->getClientExtension();
            $name = 'logo-' . date('YmdHis') . '.' . preg_replace('/[^a-z0-9]/i', '', $ext);
            $logo->move($dir, $name, true);
            $model->saveSingleton(['company_logo' => $name]);
        }

        // Only update secrets if user entered a new value (empty = keep existing)
        $secrets = [];
        $smtpPass    = $this->request->getPost('smtp_pass');
        $smsApiCode  = $this->request->getPost('sms_api_code');
        if (!empty($smtpPass))   $secrets['smtp_pass']    = $smtpPass;
        if (!empty($smsApiCode)) $secrets['sms_api_code'] = $smsApiCode;
        if ($secrets) $model->saveSingleton($secrets);

        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function testEmail()
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();

        $to = trim((string) $this->request->getPost('to'));
        $app = $this->appSettings;
        $subject = 'Test email from ' . ($app->company_name ?: $app->app_name ?: 'App');
        $body = 'This is a test email sent from App Settings.<br><br>'
            . 'Time: ' . date('Y-m-d H:i:s') . '<br>'
            . 'App: ' . esc($app->app_name ?? '') . ' ' . esc($app->app_version ?? '');

        $result = send_email($to, $subject, $body);
        return $result['success']
            ? $this->respondOk(null, $result['message'])
            : $this->respondError($result['message']);
    }

    /**
     * Send test SMS via TextBee helper.
     */
    public function testSms()
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();

        $to = trim((string) $this->request->getPost('to'));
        $message = trim((string) $this->request->getPost('message'));
        if ($message === '') {
            $message = 'Test SMS from ' . ($this->appSettings->app_name ?? 'App');
        }

        $result = send_sms($to, $message);
        return $result['success']
            ? $this->respondOk(null, $result['message'])
            : $this->respondError($result['message']);
    }
}
