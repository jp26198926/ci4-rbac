(() => {
    'use strict';

    const { BASE_URL, api, notify, disableBtn, enableBtn, showModalError, hideModalError } = window.App;

    const loading = (show) => $('#loading').modal(show ? 'show' : 'hide');

    $(() => {
        $('.btn-select-all').on('click', () => {
            $('.table-check').prop('checked', true);
        });
        $('.btn-select-none').on('click', () => {
            $('.table-check').prop('checked', false);
        });

        // Backup
        $('.btn-backup').on('click', async () => {
            const $btn = $('.btn-backup');
            disableBtn($btn);
            loading(true);
            try {
                const res = await api.post(`${BASE_URL}/database/backup`, {});
                if (res.success) {
                    notify('success', res.message);
                    location.reload();
                } else {
                    notify('error', res.message);
                }
            } catch {
                notify('error', 'Error: Critical Error Encountered!');
            } finally {
                loading(false);
                enableBtn($btn);
            }
        });

        // Delete backup
        $(document).on('click', '.btn-del-backup', function () {
            const name = $(this).data('name');
            bootbox.confirm(`Delete backup "${name}"?`, (ok) => {
                if (!ok) return;
                api.post(`${BASE_URL}/database/backup/delete/${encodeURIComponent(name)}`)
                    .then((res) => {
                        if (res.success) {
                            notify('success', res.message);
                            location.reload();
                        } else {
                            notify('error', res.message);
                        }
                    })
                    .catch(() => notify('error', 'Error: Critical Error Encountered!'));
            });
        });

        // Restore
        $('.btn-restore').on('click', () => {
            const input = document.getElementById('sql_file');
            if (!input || !input.files[0]) {
                notify('error', 'Error: Please choose a .sql file.');
                return;
            }
            $('#restore_filename').text(input.files[0].name);
            hideModalError('#modal_restore');
            $('#modal_restore').modal('show');
        });

        $('#btn_restore_confirm').on('click', async () => {
            const input = document.getElementById('sql_file');
            const file = input && input.files[0];
            if (!file) {
                showModalError('#modal_restore', 'Error: Please choose a .sql file.');
                return;
            }
            const fd = new FormData();
            fd.append('sql_file', file);
            const $btn = $('#btn_restore_confirm');
            disableBtn($btn);
            loading(true);
            hideModalError('#modal_restore');
            try {
                const res = await api.post(`${BASE_URL}/database/restore`, fd);
                if (res.success) {
                    $('#modal_restore').modal('hide');
                    notify('success', res.message);
                } else {
                    showModalError('#modal_restore', res.message);
                }
            } catch {
                showModalError('#modal_restore', 'Error: Critical Error Encountered!');
            } finally {
                loading(false);
                enableBtn($btn);
            }
        });

        // Truncate
        $('.btn-truncate').on('click', () => {
            const tables = $('.table-check:checked').map(function () { return this.value; }).get();
            if (!tables.length) {
                notify('error', 'Error: Select at least one table.');
                return;
            }
            $('#truncate_count').text(tables.length);
            $('#truncate_list').html(tables.map((t) => `<li>${$('<div>').text(t).html()}</li>`).join(''));
            $('#truncate_confirm_text').val('');
            hideModalError('#modal_truncate');
            $('#modal_truncate').modal('show');
        });

        $('#btn_truncate_confirm').on('click', async () => {
            if ($('#truncate_confirm_text').val().trim() !== 'TRUNCATE') {
                showModalError('#modal_truncate', 'Error: Type TRUNCATE to confirm.');
                return;
            }
            const tables = $('.table-check:checked').map(function () { return this.value; }).get();
            const $btn = $('#btn_truncate_confirm');
            disableBtn($btn);
            loading(true);
            hideModalError('#modal_truncate');
            try {
                const body = new URLSearchParams();
                tables.forEach((t) => body.append('tables[]', t));
                const res = await api.post(`${BASE_URL}/database/truncate`, body);
                if (res.success) {
                    $('#modal_truncate').modal('hide');
                    notify('success', res.message);
                } else {
                    showModalError('#modal_truncate', res.message);
                }
            } catch {
                showModalError('#modal_truncate', 'Error: Critical Error Encountered!');
            } finally {
                loading(false);
                enableBtn($btn);
            }
        });
    });
})();
