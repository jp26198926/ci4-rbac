<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1><?= esc($page_name) ?>
        <small><i class="ace-icon fa fa-angle-double-right"></i> manage <?= esc($page_name) ?></small>
    </h1>
</div>

<div class="row">
    <div class="col-xs-12">
        <form id="form_settings" method="post" action="<?= base_url('app_settings/save') ?>">
            <div class="tabbable">
                <ul class="nav nav-tabs" id="settings-tabs">
                    <li class="active">
                        <a href="#tab-app" data-toggle="tab">
                            <i class="ace-icon fa fa-cog"></i> App
                        </a>
                    </li>
                    <li>
                        <a href="#tab-company" data-toggle="tab">
                            <i class="ace-icon fa fa-building"></i> Company
                        </a>
                    </li>
                    <li>
                        <a href="#tab-email" data-toggle="tab">
                            <i class="ace-icon fa fa-envelope"></i> Email
                        </a>
                    </li>
                    <li>
                        <a href="#tab-sms" data-toggle="tab">
                            <i class="ace-icon fa fa-comment"></i> SMS
                        </a>
                    </li>
                    <li>
                        <a href="#tab-others" data-toggle="tab">
                            <i class="ace-icon fa fa-sliders"></i> Others
                        </a>
                    </li>
                </ul>

                <div class="tab-content" style="padding-top:15px;">
                    <!-- App -->
                    <div class="tab-pane in active" id="tab-app">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="app_code">App Code</label>
                                    <input type="text" class="form-control" id="app_code" name="app_code" maxlength="10"
                                           value="<?= esc($settings->app_code ?? '') ?>" placeholder="App code" />
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="app_name">App Name</label>
                                    <input type="text" class="form-control" id="app_name" name="app_name" maxlength="100"
                                           value="<?= esc($settings->app_name ?? '') ?>" placeholder="App name" />
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="app_version">App Version</label>
                                    <input type="text" class="form-control" id="app_version" name="app_version" maxlength="50"
                                           value="<?= esc($settings->app_version ?? '') ?>" placeholder="App version" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Company -->
                    <div class="tab-pane" id="tab-company">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="company_code">Company Code</label>
                                    <input type="text" class="form-control" id="company_code" name="company_code" maxlength="10"
                                           value="<?= esc($settings->company_code ?? '') ?>" placeholder="Company code" />
                                </div>
                            </div>
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label for="company_name">Company Name</label>
                                    <input type="text" class="form-control" id="company_name" name="company_name" maxlength="100"
                                           value="<?= esc($settings->company_name ?? '') ?>" placeholder="Company name" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="company_address">Company Address</label>
                                    <textarea class="form-control" id="company_address" name="company_address" maxlength="200" rows="2"
                                              placeholder="Company address"><?= esc($settings->company_address ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="company_contact">Company Contact</label>
                                    <input type="text" class="form-control" id="company_contact" name="company_contact" maxlength="50"
                                           value="<?= esc($settings->company_contact ?? '') ?>" placeholder="Company contact" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="contact_person">Contact Person</label>
                                    <input type="text" class="form-control" id="contact_person" name="contact_person" maxlength="100"
                                           value="<?= esc($settings->contact_person ?? '') ?>" placeholder="Contact person" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="tab-pane" id="tab-email">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="email_protocol">Email Protocol</label>
                                    <select class="form-control" id="email_protocol" name="email_protocol">
                                        <option value="" <?= empty($settings->email_protocol ?? '') ? 'selected' : '' ?>>-- Select --</option>
                                        <option value="mail" <?= ($settings->email_protocol ?? '') === 'mail' ? 'selected' : '' ?>>mail</option>
                                        <option value="smtp" <?= ($settings->email_protocol ?? '') === 'smtp' ? 'selected' : '' ?>>smtp</option>
                                        <option value="sendmail" <?= ($settings->email_protocol ?? '') === 'sendmail' ? 'selected' : '' ?>>sendmail</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="smtp_crypto">SMTP Crypto</label>
                                    <select class="form-control" id="smtp_crypto" name="smtp_crypto">
                                        <option value="" <?= empty($settings->smtp_crypto ?? '') ? 'selected' : '' ?>>-- Select --</option>
                                        <option value="ssl" <?= ($settings->smtp_crypto ?? '') === 'ssl' ? 'selected' : '' ?>>ssl</option>
                                        <option value="tls" <?= ($settings->smtp_crypto ?? '') === 'tls' ? 'selected' : '' ?>>tls</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="smtp_host">SMTP Host</label>
                                    <input type="text" class="form-control" id="smtp_host" name="smtp_host" maxlength="50"
                                           value="<?= esc($settings->smtp_host ?? '') ?>" placeholder="smtp.example.com" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="smtp_user">SMTP User</label>
                                    <input type="text" class="form-control" id="smtp_user" name="smtp_user" maxlength="50"
                                           value="<?= esc($settings->smtp_user ?? '') ?>" placeholder="SMTP username" />
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="smtp_pass">SMTP Password</label>
                                    <input type="password" class="form-control" id="smtp_pass" name="smtp_pass" value="" placeholder="<?= $settings->smtp_pass ? '----- (saved)' : '' ?>" autocomplete="new-password" />
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="smtp_port">SMTP Port</label>
                                    <input type="number" class="form-control" id="smtp_port" name="smtp_port"
                                           value="<?= esc($settings->smtp_port ?? '') ?>" placeholder="587" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SMS -->
                    <div class="tab-pane" id="tab-sms">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="sms_api_code">SMS API Code</label>
                                    <input type="password" class="form-control" id="sms_api_code" name="sms_api_code" maxlength="255" value="" placeholder="<?= $settings->sms_api_code ? '----- (saved)' : '' ?>" autocomplete="new-password" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="sms_mobile_no">SMS Mobile No.</label>
                                    <input type="text" class="form-control" id="sms_mobile_no" name="sms_mobile_no" maxlength="20"
                                           value="<?= esc($settings->sms_mobile_no ?? '') ?>" placeholder="SMS mobile number" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="sms_email">SMS Email</label>
                                    <input type="text" class="form-control" id="sms_email" name="sms_email" maxlength="50"
                                           value="<?= esc($settings->sms_email ?? '') ?>" placeholder="SMS email" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="sms_name">SMS Name</label>
                                    <input type="text" class="form-control" id="sms_name" name="sms_name" maxlength="100"
                                           value="<?= esc($settings->sms_name ?? '') ?>" placeholder="SMS name" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Others -->
                    <div class="tab-pane" id="tab-others">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="timezone">Timezone</label>
                                    <input type="text" class="form-control" id="timezone" name="timezone" maxlength="64"
                                           value="<?= esc($settings->timezone ?? '') ?>" placeholder="Pacific/Port_Moresby" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="session_prefix">Session Prefix</label>
                                    <input type="text" class="form-control" id="session_prefix" name="session_prefix" maxlength="10"
                                           value="<?= esc($settings->session_prefix ?? '') ?>" placeholder="ci4" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="timer_countdown">Timer Countdown</label>
                                    <input type="number" class="form-control" id="timer_countdown" name="timer_countdown"
                                           value="<?= esc($settings->timer_countdown ?? '') ?>" placeholder="120" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="gst_percent">GST Percent</label>
                                    <input type="number" step="0.01" class="form-control" id="gst_percent" name="gst_percent"
                                           value="<?= esc($settings->gst_percent ?? '') ?>" placeholder="0.00" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="clearfix form-actions center">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="ace-icon fa fa-save bigger-110"></i> Save
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= js_app_url('app-settings') ?>"></script>
<?= $this->endSection() ?>
