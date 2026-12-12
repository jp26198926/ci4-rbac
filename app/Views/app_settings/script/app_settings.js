(() => {
    'use strict';

    const { BASE_URL, api, notify, disableBtn, enableBtn, initChosen } = window.App;

    $(() => {
        initChosen();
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
