<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div id="login-box" class="login-box visible widget-box no-border">
    <div class="widget-body">
        <div class="widget-main">
            <h4 class="header blue lighter bigger">
                <i class="ace-icon fa fa-coffee green"></i>
                Please Enter Your Information
            </h4>

            <div class="space-6"></div>

            <div id="login-alert" class="alert alert-danger hidden">
                <i class="ace-icon fa fa-times"></i>
                <span id="login-alert-text">Error: Login Failed, try again!</span>
            </div>

            <form id="login-form">
                <fieldset>
                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="text" id="txt_login_username" class="form-control" placeholder="Username" autocomplete="username" />
                            <i class="ace-icon fa fa-user"></i>
                        </span>
                    </label>

                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="password" id="txt_login_password" class="form-control" placeholder="Password" autocomplete="current-password" />
                            <i class="ace-icon fa fa-lock"></i>
                        </span>
                    </label>

                    <div class="space"></div>

                    <div class="clearfix">
                        <label class="inline">
                            <input type="checkbox" class="ace" id="chk_remember" />
                            <span class="lbl"> Remember Me</span>
                        </label>

                        <button type="button" id="btn_login" class="width-35 pull-right btn btn-sm btn-primary">
                            <i class="ace-icon fa fa-key"></i>
                            <span class="bigger-110">Login</span>
                        </button>
                    </div>

                    <div class="space-4"></div>
                </fieldset>
            </form>

            <div class="social-or-login center">
                <span class="bigger-110">Login Using</span>
            </div>

            <div class="social-login center">
                <a class="btn btn-primary btn-sm" href="#">
                    <i class="ace-icon fa fa-facebook"></i>
                </a>
                <a class="btn btn-info btn-sm" href="#">
                    <i class="ace-icon fa fa-twitter"></i>
                </a>
                <a class="btn btn-danger btn-sm" href="#">
                    <i class="ace-icon fa fa-google-plus"></i>
                </a>
            </div>
        </div>

        <div class="toolbar clearfix center">
            <a href="#" data-target="#forgot-box" class="forgot-password-link">
                <i class="ace-icon fa fa-arrow-left"></i>
                I forgot my password
            </a>
        </div>
    </div>
</div>

<div id="forgot-box" class="forgot-box widget-box no-border">
    <div class="widget-body">
        <div class="widget-main">
            <h4 class="header red lighter bigger">
                <i class="ace-icon fa fa-key"></i>
                Retrieve Password
            </h4>

            <div class="space-6"></div>
            <p>
                Enter your email and to receive instructions
            </p>

            <form id="forgot-form">
                <fieldset>
                    <label class="block clearfix">
                        <span class="block input-icon input-icon-right">
                            <input type="email" id="txt_login_email" class="form-control" placeholder="Email" />
                            <i class="ace-icon fa fa-envelope"></i>
                        </span>
                    </label>

                    <div class="clearfix">
                        <button type="button" id="btn_login_sendmail" class="width-35 pull-right btn btn-sm btn-danger">
                            <i class="ace-icon fa fa-lightbulb-o"></i>
                            <span class="bigger-110">Send Me!</span>
                        </button>
                    </div>
                </fieldset>
            </form>
        </div>

        <div class="toolbar center">
            <a href="#" data-target="#login-box" class="back-to-login-link">
                Back to login
                <i class="ace-icon fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= js_app_url('login') ?>"></script>
<?= $this->endSection() ?>
