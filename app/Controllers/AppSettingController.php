<?php

namespace App\Controllers;

use App\Models\AppSettingModel;

class AppSettingController extends BaseController
{
    protected $moduleSlug = 'app_settings';

    public function index()
    {
        $model = new AppSettingModel();
        $settings = $model->getSingleton();

        return $this->renderPage('app_settings/index', [
            'page_name'         => 'App Setting',
            'parent_menu'       => 'Administration',
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
            'settings'          => $settings,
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
            'timezone'        => $this->request->getPost('timezone'),
            'timer_countdown' => $this->request->getPost('timer_countdown'),
            'gst_percent'     => $this->request->getPost('gst_percent'),
            'session_prefix'  => $this->request->getPost('session_prefix'),
        ];
        $model->saveSingleton($data);

        // Only update secrets if user entered a new value (empty = keep existing)
        $secrets = [];
        $smtpPass    = $this->request->getPost('smtp_pass');
        $smsApiCode  = $this->request->getPost('sms_api_code');
        if (!empty($smtpPass))   $secrets['smtp_pass']    = $smtpPass;
        if (!empty($smsApiCode)) $secrets['sms_api_code'] = $smsApiCode;
        if ($secrets) $model->saveSingleton($secrets);

        return $this->respondOk(null, 'Successfully Saved!');
    }
}
