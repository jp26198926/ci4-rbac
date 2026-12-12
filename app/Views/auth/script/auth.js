(() => {
    'use strict';

    const { BASE_URL, api } = window.App;

    const $loginBox = $('#login-box');
    const $forgotBox = $('#forgot-box');
    const $loginAlert = $('#login-alert');
    const $loginAlertText = $('#login-alert-text');
    const $btnLogin = $('#btn_login');
    const $username = $('#txt_login_username');
    const $password = $('#txt_login_password');

    const LOGIN_BTN_HTML = '<i class="ace-icon fa fa-key"></i> <span class="bigger-110">Login</span>';
    const LOADING_BTN_HTML = '<i class="ace-icon fa fa-spinner fa-spin"></i> Logging in...';

    const showLoginError = (msg) => {
        $loginAlert.removeClass('hidden');
        $loginAlertText.text(msg);
    };

    const hideLoginError = () => {
        $loginAlert.addClass('hidden');
    };

    const resetLoginBtn = () => {
        $btnLogin.prop('disabled', false).html(LOGIN_BTN_HTML);
    };

    const doLogin = async () => {
        
        const username = $username.val().trim();
        const password = $password.val().trim();

        if (!username || !password) {
            showLoginError('Error: Please enter username and password.');
            return;
        }

        hideLoginError();
        $btnLogin.prop('disabled', true).html(LOADING_BTN_HTML);

        try {
            const res = await api.post(`${BASE_URL}/login`, { username, password });
            if (res.success) {
                window.location.href = res.data.redirect;
            } else {
                showLoginError(res.message);
                resetLoginBtn();
            }
        } catch (err) {
            showLoginError('Error: Login Failed, try again!');
            resetLoginBtn();
        }
    };

    $(() => {
        $(document).on('click', '.forgot-password-link', (e) => {
            e.preventDefault();
            $loginBox.removeClass('visible');
            $forgotBox.addClass('visible');
        });

        $(document).on('click', '.back-to-login-link', (e) => {
            e.preventDefault();
            $forgotBox.removeClass('visible');
            $loginBox.addClass('visible');
        });

        $('#login-form').on('submit', (e) => e.preventDefault());

        $btnLogin.on('click', doLogin);

        $password.on('keypress', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                doLogin();
            }
        });
    });
})();
