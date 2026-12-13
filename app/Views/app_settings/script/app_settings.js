(() => {
    'use strict';

    const { BASE_URL, api, notify, disableBtn, enableBtn, initChosen } = window.App;

    $(() => {
        initChosen();

        $(document).on('click', '.toggle-pass', function () {
            const $input = $($(this).data('target'));
            const show = $input.attr('type') === 'password';
            $input.attr('type', show ? 'text' : 'password');
            $(this).find('i').toggleClass('fa-eye').toggleClass('fa-eye-slash');
        });

        $('#company_logo').on('change', function () {
            const file = this.files[0];
            const $img = $('#company_logo_preview');
            if (!file) return;
            if (!/^image\//.test(file.type)) {
                notify('error', 'Error: Logo must be an image.');
                this.value = '';
                return;
            }
            const url = URL.createObjectURL(file);
            $img.attr('src', url);
        });

        $('.btn-test-email').on('click', async () => {
            const to = $('#test_email_to').val().trim();
            if (!to) {
                notify('error', 'Error: Please enter a recipient email.');
                return;
            }
            const $btn = $('.btn-test-email');
            disableBtn($btn);
            $('#loading').modal('show');
            try {
                const body = new URLSearchParams();
                body.set('to', to);
                const res = await api.post(`${BASE_URL}/app_settings/test-email`, body);
                if (res.success) {
                    notify('success', res.message);
                } else {
                    notify('error', res.message);
                }
            } catch {
                notify('error', 'Error: Critical Error Encountered!');
            } finally {
                $('#loading').modal('hide');
                enableBtn($btn);
            }
        });

        $('.btn-test-sms').on('click', async () => {
            const to = $('#test_sms_to').val().trim();
            if (!to) {
                notify('error', 'Error: Please enter a mobile number.');
                return;
            }
            const $btn = $('.btn-test-sms');
            disableBtn($btn);
            $('#loading').modal('show');
            try {
                const body = new URLSearchParams();
                body.set('to', to);
                body.set('message', $('#test_sms_message').val() || '');
                const res = await api.post(`${BASE_URL}/app_settings/test-sms`, body);
                if (res.success) {
                    notify('success', res.message);
                } else {
                    notify('error', res.message);
                }
            } catch {
                notify('error', 'Error: Critical Error Encountered!');
            } finally {
                $('#loading').modal('hide');
                enableBtn($btn);
            }
        });

        $('#form_settings').on('submit', async (e) => {
            e.preventDefault();
            const form = e.target;
            const $btn = $(form).find('button[type=submit]');
            disableBtn($btn);
            try {
                const res = await api.post(`${BASE_URL}/app_settings/save`, new FormData(form));
                enableBtn($btn);
                if (!res.success) { notify('error', res.message); return; }
                notify('success', res.message);
            } catch {
                enableBtn($btn);
                notify('error', 'Error: Critical Error Encountered!');
            }
        });
    });
})();
