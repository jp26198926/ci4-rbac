(() => {
    'use strict';

    const { BASE_URL, can, escapeHtml, api, notify, createDataTable, disableBtn, enableBtn } = window.App;

    let table;

    const loadTable = async () => {
        try {
            const res = await api.get(`${BASE_URL}/roles/search`, { search: '' });
            if (!res.success) { notify('error', res.message); return; }
            populateTable(res.data);
        } catch {
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const statusBadge = (name) => {
        const label = escapeHtml(name || '');
        const active = String(label).toUpperCase() === 'ACTIVE';
        return `<span class="label label-${active ? 'success' : 'default'}">${label}</span>`;
    };

    const populateTable = (data) => {
        if (table) table.destroy();
        let tbody = '';
        data.forEach((row) => {
            tbody += '<tr>';
            tbody += '<td class="center">';
            if (can('modify')) {
                tbody += `<button class="btn btn-xs btn-info btn-edit" data-id="${row.id}"><i class="ace-icon fa fa-pencil"></i></button> `;
            }
            tbody += `<button class="btn btn-xs btn-warning btn-perm" data-id="${row.id}" data-name="${escapeHtml(row.name)}"><i class="ace-icon fa fa-key"></i></button>`;
            tbody += '</td>';
            tbody += `<td>${escapeHtml(row.name)}</td>`;
            tbody += `<td>${statusBadge(row.status_name)}</td>`;
            tbody += '</tr>';
        });
        $('#tbl_data tbody').html(tbody);
        table = createDataTable('#tbl_data');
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

    const loadPermissions = async (roleId) => {
        try {
            const res = await api.get(`${BASE_URL}/roles/${roleId}/permissions`);
            if (!res.success) { notify('error', res.message); return; }
            let tbody = '';
            res.data.forEach((row) => {
                tbody += '<tr>';
                tbody += `<td class="center"><button class="btn btn-xs btn-danger btn-del-perm" data-id="${row.id}"><i class="ace-icon fa fa-trash"></i></button></td>`;
                tbody += `<td>${escapeHtml(row.module_name)}</td>`;
                tbody += `<td>${escapeHtml(row.permission_name)}</td>`;
                tbody += '</tr>';
            });
            $('#tbl_perms tbody').html(tbody);
        } catch {
            notify('error', 'Error: Critical Error Encountered!');
        }
    };

    const handlePermissions = async (roleId, roleName) => {
        $('#perm_role_id').val(roleId);
        $('#perm_role_name').text(roleName);
        $('#perm_module_id').val('');
        $('#perm_permission_id').val('');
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

        if (can('add')) {
            $('#form_new').on('submit', handleSaveNew);
        }

        if (can('modify')) {
            $(document).on('click', '.btn-edit', function () {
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
    });
})();
