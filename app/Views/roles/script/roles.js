(() => {
    'use strict';

    const { BASE_URL, api, can, escapeHtml, notify, disableBtn, enableBtn, showModalError, hideModalError, initChosen, openViewModal } = window.App;

    let table;
    let permsTable;

    const customizePdf = (doc) => {
        window.App.applyCorporatePdf(doc, {
            title: 'Role',
            fallbackTitle: 'Role',
            widths: ['50%', '50%']
        });
    };

    const buildExportButtons = () => [
        {
            extend: 'copy',
            text: "<i class='fa fa-copy bigger-110 pink' title='Copy' data-toggle='tooltip'></i> <span class='hidden'>Copy to clipboard</span>",
            className: 'btn btn-white btn-primary btn-bold',
            title: 'Copy',
            exportOptions: { columns: [1, 2] }
        },
        {
            extend: 'csv',
            text: "<i class='fa fa-file-excel-o bigger-110 warning' title='CSV' data-toggle='tooltip'></i> <span class='hidden'>Export to CSV</span>",
            className: 'btn btn-white btn-primary btn-bold',
            exportOptions: { columns: [1, 2] }
        },
        {
            extend: 'excel',
            text: "<i class='fa fa-file-excel-o bigger-110 green' title='Excel' data-toggle='tooltip'></i> <span class='hidden'>Export to Excel</span>",
            className: 'btn btn-white btn-primary btn-bold',
            exportOptions: { columns: [1, 2] }
        },
        {
            extend: 'pdf',
            text: "<i class='fa fa-file-pdf-o bigger-110 red' title='PDF' data-toggle='tooltip'></i> <span class='hidden'>Export to PDF</span>",
            className: 'btn btn-white btn-primary btn-bold',
            title: 'Role Module',
            filename: 'Role Module',
            exportOptions: { columns: [1, 2] },
            customize: customizePdf
        },
        {
            extend: 'print',
            text: "<i class='fa fa-print bigger-110 grey' title='Print' data-toggle='tooltip'></i> <span class='hidden'>Print</span>",
            className: 'btn btn-white btn-primary btn-bold',
            autoPrint: false,
            message: 'This print was produced using the Print button for DataTables',
            exportOptions: { columns: [1, 2] }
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
            const res = await api.get(`${BASE_URL}/roles/search`, params);
            if (!res.success) { notify('error', res.message); return; }
            populateTable(res.data);
        } catch {
            notify('error', 'Error: Critical Error Encountered!');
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
        const name = $('#name_asearch').val();
        if (name) params.name = name;
        loadTable(params);
    };

    const statusBadge = (name) => {
        const label = escapeHtml(name || '');
        const active = String(label).toUpperCase() === 'ACTIVE';
        return `<span class="label label-${active ? 'success' : 'default'}">${label}</span>`;
    };

    const buildRow = (row) => {
        let option = '';
            const isInactive = row.status_id == 1 || row.deleted_at;
            if (isInactive) {
                if (can('activate')) {
                    option += `<button data-id="${row.id}" class="btn_activate btn btn-xs btn-success fa fa-check" title="Activate" data-toggle="tooltip"></button>`;
                }
            } else {
                if (true) {
                    option += `<button data-id="${row.id}" class="btn_view btn btn-xs btn-primary fa fa-eye" title="View" data-toggle="tooltip"></button> `;
                }
                if (can('modify')) {
                    option += `<button data-id="${row.id}" class="btn_edit btn btn-xs btn-info fa fa-pencil" title="Modify" data-toggle="tooltip"></button> `;
                }
                option += `<button data-id="${row.id}" data-name="${escapeHtml(row.name)}" class="btn-perm btn btn-xs btn-warning fa fa-key" title="Permissions" data-toggle="tooltip"></button> `;
                if (can('add')) {
                    option += `<button data-id="${row.id}" data-name="${escapeHtml(row.name)}" class="btn_clone btn btn-xs btn-purple fa fa-clone" title="Clone" data-toggle="tooltip"></button> `;
                }
                if (can('delete')) {
                    option += `<button data-id="${row.id}" class="btn_delete btn btn-xs btn-danger fa fa-times-circle" title="Delete" data-toggle="tooltip"></button>`;
                }
            }
        return [
                option,
                escapeHtml(row.name),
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


    const handleView = async (id) => {
        try {
            const res = await api.get(`${BASE_URL}/roles/${id}`);
            if (!res.success) {
                notify('error', res.message);
                return;
            }
            const d = res.data;
            openViewModal('Roles Details', [
                { label: 'Name', value: d.name },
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
        hideModalError('#modal_new');
        $('#modal_new').modal('show');
    };

    const handleSaveNew = async (e) => {
        e.preventDefault();
        const form = e.target;
        const $btn = $(form).find('button[type=submit]');
        disableBtn($btn);
        try {
            const res = await api.post(`${BASE_URL}/roles`, new FormData(form));
            enableBtn($btn);
            if (!res.success) { notify('error', res.message); return; }
            $('#modal_new').modal('hide');
            form.reset();
            notify('success', res.message);
            loadTable();
        } catch {
            enableBtn($btn);
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handleEdit = async (id) => {
        try {
            const res = await api.get(`${BASE_URL}/roles/${id}`);
            if (!res.success) { notify('error', res.message); return; }
            $('#modify_id').val(res.data.id);
            $('#modify_name').val(res.data.name);
            $('#modal_modify').modal('show');
        } catch {
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handleSaveModify = async (e) => {
        e.preventDefault();
        const form = e.target;
        const $btn = $(form).find('button[type=submit]');
        disableBtn($btn);
        try {
            const id = $('#modify_id').val();
            const res = await api.post(`${BASE_URL}/roles/${id}`, new FormData(form));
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

    const handleClone = (id, name) => {
        $('#clone_id').val(id);
        $('#clone_source_name').text(name);
        $('#clone_name').val('');
        hideModalError('#modal_clone');
        $('#modal_clone').modal('show');
    };

    const handleCloneConfirm = async () => {
        const id = $('#clone_id').val();
        const name = $('#clone_name').val().trim();
        if (!name) {
            showModalError('#modal_clone', 'Error: Please enter a new role name.');
            return;
        }
        const $btn = $('#btn_clone_confirm');
        disableBtn($btn);
        hideModalError('#modal_clone');
        try {
            const body = new URLSearchParams();
            body.set('name', name);
            const res = await api.post(`${BASE_URL}/roles/clone/${id}`, body);
            enableBtn($btn);
            if (res.success) {
                $('#modal_clone').modal('hide');
                notify('success', res.message);
                loadTable();
            } else {
                showModalError('#modal_clone', res.message);
            }
        } catch {
            enableBtn($btn);
            showModalError('#modal_clone', 'Error: Critical Error Encountered!');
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
            const res = await api.post(`${BASE_URL}/roles/delete/${id}`, { reason });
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
        bootbox.confirm('Are you sure you want to activate this role?', (confirmed) => {
            if (!confirmed) return;
            api.post(`${BASE_URL}/roles/activate/${id}`)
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

    const loadPermissions = async (roleId) => {
        try {
            const res = await api.get(`${BASE_URL}/roles/${roleId}/permissions`);
            if (!res.success) { notify('error', res.message); return; }
            const dataSet = res.data.map((row) => [
                `<button class="btn btn-xs btn-danger btn-del-perm" data-id="${row.id}" title="Remove" data-toggle="tooltip"><i class="ace-icon fa fa-trash"></i></button>`,
                escapeHtml(row.module_name),
                escapeHtml(row.permission_name)
            ]);

            if (permsTable) {
                permsTable.destroy();
                permsTable = null;
            }

            permsTable = $('#tbl_perms').DataTable({
                destroy: true,
                bAutoWidth: false,
                aoColumns: [
                    { bSortable: false, className: 'text-center' },
                    null,
                    null
                ],
                data: dataSet,
                aaSorting: []
            });

            $('[data-toggle="tooltip"]').tooltip({ html: true, container: 'body' });
        } catch {
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handlePermissions = async (roleId, roleName) => {
        $('#perm_role_id').val(roleId);
        $('#perm_role_name').text(roleName);
        $('#perm_module_id').val('');
        $('#perm_permission_id').val('');
        initChosen('#modal_permission');
        await loadPermissions(roleId);
        $('#modal_permission').modal('show');
    };

    const handleAddPermission = async () => {
        const roleId = $('#perm_role_id').val();
        const moduleId = $('#perm_module_id').val();
        const permissionId = $('#perm_permission_id').val();
        if (!moduleId || !permissionId) {
            notify('error', 'Please select both module and permission.');
            return;
        }
        const $btn = $('#btn_add_perm');
        disableBtn($btn);
        try {
            const res = await api.post(`${BASE_URL}/roles/permissions`, {
                role_id: roleId,
                module_id: moduleId,
                permission_id: permissionId
            });
            enableBtn($btn);
            if (!res.success) { notify('error', res.message); return; }
            notify('success', res.message);
            $('#perm_module_id').val('');
            $('#perm_permission_id').val('');
            initChosen('#modal_permission');
            loadPermissions(roleId);
        } catch {
            enableBtn($btn);
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handleDeletePermission = async (id) => {
        const ok = await new Promise((resolve) => {
            bootbox.confirm('Are you sure you want to delete this permission?', resolve);
        });
        if (!ok) return;
        const roleId = $('#perm_role_id').val();
        try {
            const res = await api.post(`${BASE_URL}/roles/permissions/delete/${id}`);
            if (!res.success) { notify('error', res.message); return; }
            notify('success', res.message);
            loadPermissions(roleId);
        } catch {
            notify('error', 'Error: Critical Error Encountered!');
        }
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
        $('#modal_asearch').on('shown.bs.modal', () => $('#name_asearch').trigger('focus'));
        $('#btn_asearch_start').on('click', () => {
            $('#modal_asearch').modal('hide');
            runAdvanceSearch();
        });
        $(document).on('keypress', '#name_asearch', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                $('#btn_asearch_start').trigger('click');
            }
        });

        if (can('modify')) {
            $(document).on('click', '.btn_view', function () {
            handleView($(this).data('id'));
        });
        $(document).on('click', '.btn-edit, .btn_edit', function () {
                handleEdit($(this).data('id'));
            });
            $('#form_modify').on('submit', handleSaveModify);
            $(document).on('click', '.btn-perm', function () {
                handlePermissions($(this).data('id'), $(this).data('name'));
            });
            $('#btn_add_perm').on('click', handleAddPermission);
            $(document).on('click', '.btn-del-perm', function () {
                handleDeletePermission($(this).data('id'));
            });
        }

        $(document).on('click', '.btn_clone', function () {
            handleClone($(this).data('id'), $(this).data('name'));
        });
        $('#btn_clone_confirm').on('click', handleCloneConfirm);
        $(document).on('click', '.btn_delete', function () {
            handleDelete($(this).data('id'), $(this).closest('tr').find('td').eq(1).text());
        });
        $('#btn_delete_confirm').on('click', handleDeleteConfirm);
        $(document).on('click', '.btn_activate', function () {
            handleActivate($(this).data('id'));
        });
    });
})();
