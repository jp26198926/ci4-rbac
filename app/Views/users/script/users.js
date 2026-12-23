(() => {
    'use strict';

    const { BASE_URL, api, can, escapeHtml, notify, disableBtn, enableBtn, showModalError, hideModalError, initChosen, openViewModal } = window.App;

    let table;
    let sigPadNew = null;
    let sigPadModify = null;

    const customizePdf = (doc) => {
        window.App.applyCorporatePdf(doc, {
            title: 'User',
            fallbackTitle: 'User',
            widths: ['14%', '18%', '18%', '18%', '16%', '16%']
        });
    };

    const buildExportButtons = () => [
        {
            extend: 'copy',
            text: "<i class='fa fa-copy bigger-110 pink' title='Copy' data-toggle='tooltip'></i> <span class='hidden'>Copy to clipboard</span>",
            className: 'btn btn-white btn-primary btn-bold',
            title: 'Copy',
            exportOptions: { columns: [1, 2, 3, 4, 5, 6] }
        },
        {
            extend: 'csv',
            text: "<i class='fa fa-file-excel-o bigger-110 warning' title='CSV' data-toggle='tooltip'></i> <span class='hidden'>Export to CSV</span>",
            className: 'btn btn-white btn-primary btn-bold',
            exportOptions: { columns: [1, 2, 3, 4, 5, 6] }
        },
        {
            extend: 'excel',
            text: "<i class='fa fa-file-excel-o bigger-110 green' title='Excel' data-toggle='tooltip'></i> <span class='hidden'>Export to Excel</span>",
            className: 'btn btn-white btn-primary btn-bold',
            exportOptions: { columns: [1, 2, 3, 4, 5, 6] }
        },
        {
            extend: 'pdf',
            text: "<i class='fa fa-file-pdf-o bigger-110 red' title='PDF' data-toggle='tooltip'></i> <span class='hidden'>Export to PDF</span>",
            className: 'btn btn-white btn-primary btn-bold',
            title: 'User',
            filename: 'User',
            exportOptions: { columns: [1, 2, 3, 4, 5, 6] },
            customize: customizePdf
        },
        {
            extend: 'print',
            text: "<i class='fa fa-print bigger-110 grey' title='Print' data-toggle='tooltip'></i> <span class='hidden'>Print</span>",
            className: 'btn btn-white btn-primary btn-bold',
            autoPrint: false,
            message: 'This print was produced using the Print button for DataTables',
            exportOptions: { columns: [1, 2, 3, 4, 5, 6] }
        }
    ];

    const reloadTable = (dataSet) => {
        $('.tableTools-container').empty();

        table = $('#tbl_data').DataTable({
            destroy: true,
            bAutoWidth: false,
            aoColumns: [
                { bSortable: false, className: 'text-center' },
                null,
                null,
                null,
                null,
                null,
                null
            ],
            data: dataSet,
            aaSorting: []
        });

        $.fn.dataTable.Buttons.defaults.dom.container.className = 'dt-buttons btn-overlap btn-group btn-overlap';
        const buttonsInst = new $.fn.dataTable.Buttons(table, { buttons: buildExportButtons() });
        buttonsInst.container().appendTo($('.tableTools-container'));

        $('[data-toggle="tooltip"]').tooltip({ html: true, container: 'body' });
    };

    const loadTable = async (params = {}) => {
        try {
            const res = await api.get(`${BASE_URL}/users/search`, params);
            if (!res.success) {
                bootbox.alert(res.message);
                return;
            }
            populateTable(res.data);
        } catch {
            bootbox.alert('Error: Critical Error Encountered!');
        }
    };

    const runQuickSearch = () => {
        const params = {};
        const search = $('#txt_search').val();
        if (search) params.search = search;
        loadTable(params);
    };

    const runAdvanceSearch = () => {
        const params = {};
        const username = $('#username_asearch').val();
        const fname = $('#fname_asearch').val();
        const lname = $('#lname_asearch').val();
        const email = $('#email_asearch').val();
        const role = $('#role_asearch').val();
        if (username) params.username = username;
        if (fname) params.fname = fname;
        if (lname) params.lname = lname;
        if (email) params.email = email;
        const department = $('#department_asearch').val();
        if (department) params.department = department;
        if (role) params.role = role;
        loadTable(params);
    };

    const statusBadge = (name) => {
        const label = escapeHtml(name || '');
        // user_statuses: 1 = ACTIVE
        const active = String(label).toUpperCase() === 'ACTIVE';
        return `<span class="label label-${active ? 'success' : 'default'}">${label}</span>`;
    };

    const buildRow = (row) => {
                    const fullName = [row.fname, row.mname, row.lname].filter(Boolean).join(' ').trim();
let option = '';
            const isInactive = row.status_id == 2 || row.deleted_at;
            if (isInactive) {
                option += `<button data-id="${row.id}" class="btn_view btn btn-xs btn-primary fa fa-eye" title="View" data-toggle="tooltip"></button> `;
                if (can('modify')) {
                    option += `<button data-id="${row.id}" class="btn_activate btn btn-xs btn-success fa fa-check" title="Activate" data-toggle="tooltip"></button>`;
                }
            } else {
                if (true) {
                    option += `<button data-id="${row.id}" class="btn_view btn btn-xs btn-primary fa fa-eye" title="View" data-toggle="tooltip"></button> `;
                }
                if (can('modify')) {
                    option += `<button data-id="${row.id}" class="btn_edit btn btn-xs btn-info fa fa-pencil" title="Modify" data-toggle="tooltip"></button> `;
                    option += `<button data-id="${row.id}" data-username="${escapeHtml(row.username)}" class="btn_pass btn btn-xs btn-warning fa fa-lock" title="Change Password" data-toggle="tooltip"></button> `;
                }
                if (can('delete')) {
                    option += `<button data-id="${row.id}" class="btn_delete btn btn-xs btn-danger fa fa-times-circle" title="Delete" data-toggle="tooltip"></button>`;
                }
            }
        return [
                option,
                escapeHtml(row.username),
                escapeHtml(fullName),
                escapeHtml(row.email),
                escapeHtml(row.department_name),
                escapeHtml(row.role_name),
                statusBadge(row.status_name)
            ];
    };

    const updateRowInTable = (id, row) => {
        const $tr = $('#tbl_data').find(`[data-id="${id}"]`).closest('tr');
        if (!table || !$tr.length) {
            loadTable();
            return;
        }
        table.row($tr).data(buildRow(row)).draw(false);
        $('[data-toggle="tooltip"]').tooltip({ html: true, container: 'body' });
    };

    const populateTable = (data) => {
        const dataSet = data.map(buildRow);
        $('#lbl_count').text(data.length);
        $('#lbl_result_info').text(`${data.length} record(s)`);
        reloadTable(dataSet);
    };

    const sizeSignatureCanvas = (wrapper, canvas) => {
        const displayWidth = wrapper.clientWidth || canvas.clientWidth || 400;
        const displayHeight = wrapper.clientHeight || 120;
        const ratio = Math.max(window.devicePixelRatio || 1, 1);

        canvas.width = Math.floor(displayWidth * ratio);
        canvas.height = Math.floor(displayHeight * ratio);
        canvas.style.width = displayWidth + 'px';
        canvas.style.height = displayHeight + 'px';

        const ctx = canvas.getContext('2d');
        if (ctx) {
            ctx.setTransform(1, 0, 0, 1, 0, 0);
            ctx.scale(ratio, ratio);
        }
        return { displayWidth, displayHeight };
    };

    const initSignaturePad = (wrapperSelector) => {
        const wrapper = document.querySelector(wrapperSelector);
        const canvas = wrapper ? wrapper.querySelector('canvas') : null;
        if (!wrapper || !canvas || typeof SignaturePad === 'undefined') return null;

        sizeSignatureCanvas(wrapper, canvas);
        const pad = new SignaturePad(canvas);
        wrapper._sigPad = pad;
        return pad;
    };

    const bindSignatureResize = (wrapperSelector) => {
        const wrapper = document.querySelector(wrapperSelector);
        if (!wrapper || wrapper._resizeBound) return;
        wrapper._resizeBound = true;

        const handle = wrapper.querySelector('.signature-pad-resize');
        if (!handle) return;

        const startResize = (e) => {
            e.preventDefault();
            const touch = e.touches ? e.touches[0] : e;
            const startX = touch.clientX;
            const startY = touch.clientY;
            const startW = wrapper.clientWidth;
            const startH = wrapper.clientHeight;
            const parentW = wrapper.parentElement ? wrapper.parentElement.clientWidth : startW;

            const onMove = (ev) => {
                const t = ev.touches ? ev.touches[0] : ev;
                const w = Math.min(Math.max(startW + (t.clientX - startX), 200), parentW);
                const h = Math.min(Math.max(startH + (t.clientY - startY), 80), 280);
                wrapper.style.width = w + 'px';
                wrapper.style.height = h + 'px';
            };

            const onEnd = () => {
                document.removeEventListener('mousemove', onMove);
                document.removeEventListener('mouseup', onEnd);
                document.removeEventListener('touchmove', onMove);
                document.removeEventListener('touchend', onEnd);

                const pad = wrapper._sigPad;
                const canvas = wrapper.querySelector('canvas');
                if (!pad || !canvas) return;

                const data = pad.isEmpty() ? '' : pad.toDataURL();
                sizeSignatureCanvas(wrapper, canvas);
                const next = new SignaturePad(canvas);
                wrapper._sigPad = next;

                if (wrapper.id === 'signature-pad-new') sigPadNew = next;
                if (wrapper.id === 'signature-pad-modify') sigPadModify = next;

                if (data) {
                    next.fromDataURL(data);
                } else {
                    next.clear();
                }
            };

            document.addEventListener('mousemove', onMove);
            document.addEventListener('mouseup', onEnd);
            document.addEventListener('touchmove', onMove, { passive: false });
            document.addEventListener('touchend', onEnd);
        };

        handle.addEventListener('mousedown', startResize);
        handle.addEventListener('touchstart', startResize, { passive: false });
    };


    const handleView = async (id) => {
        try {
            const res = await api.get(`${BASE_URL}/users/${id}`);
            if (!res.success) {
                notify('error', res.message);
                return;
            }
            const d = res.data;
            openViewModal('Users Details', [
                { label: 'Username', value: d.username },
                { label: 'Full Name', value: [d.fname, d.mname, d.lname].filter(Boolean).join(' ') },
                { label: 'Email', value: d.email },
                { label: 'Department', value: d.department_name },
                { label: 'Role', value: d.role_name },
                { label: 'Status', value: d.status_name },
                { label: 'Created At', value: d.created_at },
                { label: 'Created By', value: d.created_by_name || d.created_by },
                { label: 'Updated At', value: d.updated_at },
                { label: 'Updated By', value: d.updated_by_name || d.updated_by },
                { label: 'Deleted At', value: d.deleted_at },
                { label: 'Deleted By', value: d.deleted_by_name || d.deleted_by },
                { label: 'Deleted Reason', value: d.deleted_reason }
            ]);
        } catch (err) {
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handleNew = () => {
        $('#form_new')[0].reset();
        initChosen('#modal_new');
        if (sigPadNew) sigPadNew.clear();
        $('#modal_new').modal('show');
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
            $('#modify_department_id').val(res.data.department_id || '');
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
            updateRowInTable(id, {
                id: id,
                username: $('#modify_username').val(),
                fname: $('#modify_fname').val(),
                mname: $('#modify_mname').val(),
                lname: $('#modify_lname').val(),
                email: $('#modify_email').val(),
                department_name: $('#modify_department_id option:selected').text(),
                role_name: $('#modify_role_id option:selected').text(),
                status_id: 2,
                status_name: 'ACTIVE'
            });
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

    const handleDelete = (id, name) => {
        $('#delete_id').val(id);
        $('#delete_name').text(name);
        $('#delete_reason').val('');
        hideModalError('#modal_delete');
        $('#modal_delete').modal('show');
    };

    const handleDeleteConfirm = async () => {
        const id = $('#delete_id').val();
        const reason = $('#delete_reason').val().trim();
        if (!reason) {
            showModalError('#modal_delete', 'Error: Please enter a reason.');
            return;
        }
        const $btn = $('#btn_delete_confirm');
        disableBtn($btn);
        hideModalError('#modal_delete');
        try {
            const res = await api.post(`${BASE_URL}/users/delete/${id}`, { reason });
            enableBtn($btn);
            if (res.success) {
                $('#modal_delete').modal('hide');
                notify('success', res.message);
                loadTable();
            } else {
                showModalError('#modal_delete', res.message);
            }
        } catch {
            enableBtn($btn);
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handleActivate = (id) => {
        bootbox.confirm('Are you sure you want to activate this user?', (confirmed) => {
            if (!confirmed) return;
            api.post(`${BASE_URL}/users/activate/${id}`)
                .then((res) => {
                    if (res.success) {
                        notify('success', res.message);
                        loadTable();
                    } else {
                        notify('error', res.message);
                    }
                })
                .catch(() => notify('error', 'Error: Critical Error Encountered!'));
        });
    };

    $(() => {
        loadTable();

        $('#btn_search').on('click', runQuickSearch);
        $(document).on('keypress', '#txt_search', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                runQuickSearch();
            }
        });

        $('#btn_new').on('click', handleNew);
        if (can('add')) {
            $('#form_new').on('submit', handleSaveNew);
        }

        $('#btn_asearch').on('click', () => {
            hideModalError('#modal_asearch');
            $('#modal_asearch').modal('show');
        });
        $('#modal_asearch').on('shown.bs.modal', () => $('#username_asearch').trigger('focus'));
        $('#btn_asearch_start').on('click', () => {
            $('#modal_asearch').modal('hide');
            runAdvanceSearch();
        });
        $(document).on('keypress', '#username_asearch, #fname_asearch, #lname_asearch, #email_asearch, #role_asearch', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                $('#btn_asearch_start').trigger('click');
            }
        });

        $('#modal_new').on('shown.bs.modal', () => {
            if (!sigPadNew) sigPadNew = initSignaturePad('#signature-pad-new');
            bindSignatureResize('#signature-pad-new');
        });
        $('#modal_modify').on('shown.bs.modal', () => {
            if (!sigPadModify) sigPadModify = initSignaturePad('#signature-pad-modify');
            bindSignatureResize('#signature-pad-modify');
            const data = $('#modify_signature_data').val();
            if (sigPadModify && data) {
                sigPadModify.clear();
                sigPadModify.fromDataURL(data);
            }
        });

        const loadSignatureUpload = (file, sigPad, hiddenSelector) => {
            if (!file || !sigPad) return;
            if (file.size > 2 * 1024 * 1024) {
                notify('error', 'Error: Signature image must be 2MB or smaller.');
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                sigPad.clear();
                sigPad.fromDataURL(e.target.result);
                $(hiddenSelector).val(sigPad.toDataURL());
            };
            reader.onerror = () => notify('error', 'Error: Could not read the image.');
            reader.readAsDataURL(file);
        };

        $('.btn-upload-sig-new').on('click', () => $('#new_signature_upload').trigger('click'));
        $('.btn-upload-sig-modify').on('click', () => $('#modify_signature_upload').trigger('click'));

        $('#new_signature_upload').on('change', function () {
            loadSignatureUpload(this.files[0], sigPadNew, '#new_signature_data');
            this.value = '';
        });
        $('#modify_signature_upload').on('change', function () {
            loadSignatureUpload(this.files[0], sigPadModify, '#modify_signature_data');
            this.value = '';
        });

        $('.btn-clear-sig-new').on('click', () => {
            if (sigPadNew) sigPadNew.clear();
            $('#new_signature_data').val('');
        });
        $('.btn-clear-sig-modify').on('click', () => {
            if (sigPadModify) sigPadModify.clear();
            $('#modify_signature_data').val('');
        });

        if (can('modify')) {
            $(document).on('click', '.btn_view', function () {
            handleView($(this).data('id'));
        });
        $(document).on('click', '.btn-edit, .btn_edit', function () {
                handleEdit($(this).data('id'));
            });
            $('#form_modify').on('submit', handleSaveModify);

            $(document).on('click', '.btn-pass, .btn_pass', function () {
                $('#changepass_id').val($(this).data('id'));
                $('#changepass_username').text($(this).data('username'));
                $('#changepass_password').val('');
                $('#changepass_repassword').val('');
                $('#modal_changepass').modal('show');
            });
            $('#form_changepass').on('submit', handleChangePassword);
        }

        $(document).on('click', '.btn_delete', function () {
            handleDelete($(this).data('id'), $(this).closest('tr').find('td').eq(1).text());
        });
        $('#btn_delete_confirm').on('click', handleDeleteConfirm);
        $(document).on('click', '.btn_activate', function () {
            handleActivate($(this).data('id'));
        });
    });
})();
