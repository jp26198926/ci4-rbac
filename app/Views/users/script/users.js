(() => {
    'use strict';

    const { BASE_URL, can, escapeHtml, api, notify, createDataTable, disableBtn, enableBtn, initChosen } = window.App;

    let table;
    let sigPadNew = null;
    let sigPadModify = null;

    const loadTable = async () => {
        try {
            const res = await api.get(`${BASE_URL}/users/search`, { search: '' });
            if (!res.success) { notify('error', res.message); return; }
            populateTable(res.data);
        } catch {
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const populateTable = (data) => {
        if (table) table.destroy();
        let tbody = '';
        data.forEach((row) => {
            const fullName = [row.fname, row.mname, row.lname].filter(Boolean).join(' ').trim();
            tbody += '<tr>';
            tbody += '<td class="center">';
            if (can('modify')) {
                tbody += `<button class="btn btn-xs btn-info btn-edit" data-id="${row.id}"><i class="ace-icon fa fa-pencil"></i></button> `;
                tbody += `<button class="btn btn-xs btn-warning btn-pass" data-id="${row.id}" data-username="${escapeHtml(row.username)}"><i class="ace-icon fa fa-lock"></i></button> `;
                tbody += `<button class="btn btn-xs ${row.status_id == 1 ? 'btn-danger' : 'btn-success'} btn-status" data-id="${row.id}" data-status="${row.status_id}"><i class="ace-icon fa ${row.status_id == 1 ? 'fa-ban' : 'fa-check'}"></i></button>`;
            }
            tbody += '</td>';
            tbody += `<td>${escapeHtml(row.username)}</td>`;
            tbody += `<td>${escapeHtml(fullName)}</td>`;
            tbody += `<td>${escapeHtml(row.email)}</td>`;
            tbody += `<td>${escapeHtml(row.role_name)}</td>`;
            tbody += `<td>${escapeHtml(row.status_name)}</td>`;
            tbody += '</tr>';
        });
        $('#tbl_data tbody').html(tbody);
        table = createDataTable('#tbl_data');
    };

    const initSignaturePad = (canvasSelector) => {
        const canvas = document.querySelector(canvasSelector);
        if (!canvas || typeof SignaturePad === 'undefined') return null;
        return new SignaturePad(canvas);
    };

    const handleSaveNew = async (e) => {
        e.preventDefault();
        const form = e.target;
        if (sigPadNew && !sigPadNew.isEmpty()) {
            $('#new_signature_data').val(sigPadNew.toDataURL());
        }
        const $btn = $(form).find('button[type=submit]');
        disableBtn($btn);
        try {
            const res = await api.post(`${BASE_URL}/users`, new FormData(form));
            enableBtn($btn);
            if (!res.success) { notify('error', res.message); return; }
            $('#modal_new').modal('hide');
            form.reset();
            if (sigPadNew) sigPadNew.clear();
            notify('success', res.message);
            loadTable();
        } catch {
            enableBtn($btn);
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handleEdit = async (id) => {
        try {
            const res = await api.get(`${BASE_URL}/users/${id}`);
            if (!res.success) { notify('error', res.message); return; }
            $('#modify_id').val(res.data.id);
            $('#modify_username').val(res.data.username);
            $('#modify_fname').val(res.data.fname);
            $('#modify_mname').val(res.data.mname);
            $('#modify_lname').val(res.data.lname);
            $('#modify_email').val(res.data.email);
            $('#modify_position').val(res.data.position);
            $('#modify_role_id').val(res.data.role_id);
            initChosen('#modal_modify');
            $('#modify_signature_data').val(res.data.signature_data || '');
            $('#modal_modify').modal('show');
        } catch {
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handleSaveModify = async (e) => {
        e.preventDefault();
        const form = e.target;
        if (sigPadModify && !sigPadModify.isEmpty()) {
            $('#modify_signature_data').val(sigPadModify.toDataURL());
        }
        const $btn = $(form).find('button[type=submit]');
        disableBtn($btn);
        try {
            const id = $('#modify_id').val();
            const res = await api.post(`${BASE_URL}/users/${id}`, new FormData(form));
            enableBtn($btn);
            if (!res.success) { notify('error', res.message); return; }
            $('#modal_modify').modal('hide');
            notify('success', res.message);
            loadTable();
        } catch {
            enableBtn($btn);
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handleChangePassword = async (e) => {
        e.preventDefault();
        const form = e.target;
        const $btn = $(form).find('button[type=submit]');
        disableBtn($btn);
        try {
            const res = await api.post(`${BASE_URL}/users/password`, new FormData(form));
            enableBtn($btn);
            if (!res.success) { notify('error', res.message); return; }
            $('#modal_changepass').modal('hide');
            notify('success', res.message);
            loadTable();
        } catch {
            enableBtn($btn);
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handleToggleStatus = async (id, newStatus) => {
        const label = newStatus == 1 ? 'activate' : 'deactivate';
        const ok = await new Promise((resolve) => {
            bootbox.confirm(`Are you sure you want to ${label} this user?`, resolve);
        });
        if (!ok) return;
        try {
            const res = await api.post(`${BASE_URL}/users/status`, { id, status_id: newStatus });
            if (!res.success) { notify('error', res.message); return; }
            notify('success', res.message);
            loadTable();
        } catch {
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    $(() => {
        loadTable();

        // Signature pad init (optional; falls back to textarea if lib missing)
        $('#modal_new').on('shown.bs.modal', () => {
            if (!sigPadNew) sigPadNew = initSignaturePad('#signature-pad-new canvas');
        });
        $('#modal_modify').on('shown.bs.modal', () => {
            if (!sigPadModify) sigPadModify = initSignaturePad('#signature-pad-modify canvas');
        });

        $('.btn-clear-sig-new').on('click', () => {
            if (sigPadNew) sigPadNew.clear();
            $('#new_signature_data').val('');
        });
        $('.btn-clear-sig-modify').on('click', () => {
            if (sigPadModify) sigPadModify.clear();
            $('#modify_signature_data').val('');
        });

        if (can('add')) {
            $('#form_new').on('submit', handleSaveNew);
        }

        if (can('modify')) {
            $(document).on('click', '.btn-edit', function () {
                handleEdit($(this).data('id'));
            });
            $('#form_modify').on('submit', handleSaveModify);

            $(document).on('click', '.btn-pass', function () {
                $('#changepass_id').val($(this).data('id'));
                $('#changepass_username').text($(this).data('username'));
                $('#changepass_password').val('');
                $('#changepass_repassword').val('');
                $('#modal_changepass').modal('show');
            });
            $('#form_changepass').on('submit', handleChangePassword);

            $(document).on('click', '.btn-status', function () {
                const id = $(this).data('id');
                const statusId = $(this).data('status');
                const newStatus = statusId == 1 ? 2 : 1;
                handleToggleStatus(id, newStatus);
            });
        }
    });
})();
