(() => {
    'use strict';

    const { BASE_URL, api, can, escapeHtml, notify, createDataTable, disableBtn, enableBtn, showModalError, hideModalError } = window.App;

    let table = null;

    const loadTable = async () => {
        try {
            const res = await api.get(`${BASE_URL}/permissions/search`, { search: $('#txt_search').val() });
            if (!res.success) {
                bootbox.alert(res.message);
                return;
            }
            populateTable(res.data);
        } catch (err) {
            bootbox.alert('Error: Critical Error Encountered!');
        }
    };

    const statusBadge = (name) => {
        const label = escapeHtml(name || '');
        const active = String(label).toUpperCase() === 'ACTIVE';
        return `<span class="label label-${active ? 'success' : 'default'}">${label}</span>`;
    };

    const populateTable = (data) => {
        if (table) table.destroy();

        const tbody = data.map((row) => {
            const editBtn = can('modify')
                ? `<button class="btn btn-xs btn-info btn-edit" data-id="${row.id}"><i class="ace-icon fa fa-pencil bigger-110"></i></button> `
                : '';
            return `
                <tr>
                    <td class="center">${editBtn}</td>
                    <td>${escapeHtml(row.name)}</td>
                    <td>${statusBadge(row.status_name)}</td>
                </tr>`;
        }).join('');

        $('#tbl_data tbody').html(tbody);
        table = createDataTable('#tbl_data');
    };

    const handleSaveNew = async () => {
        const $btn = $('.btn_save_new');
        disableBtn($btn);
        hideModalError('#modal_new');

        try {
            const res = await api.post(`${BASE_URL}/permissions`, $('#form_new').serialize());
            enableBtn($btn);
            if (res.success) {
                $('#modal_new').modal('hide');
                $('#form_new')[0].reset();
                notify('success', res.message);
                loadTable();
            } else {
                showModalError('#modal_new', res.message);
            }
        } catch (err) {
            enableBtn($btn);
            bootbox.alert('Error: Critical Error Encountered!');
        }
    };

    const handleEdit = async (id) => {
        try {
            const res = await api.get(`${BASE_URL}/permissions/${id}`);
            if (!res.success) {
                bootbox.alert(res.message);
                return;
            }
            const d = res.data;
            $('#txt_modify_id').val(d.id);
            $('#txt_modify_name').val(d.name);
            $('#modal_modify').modal('show');
        } catch (err) {
            bootbox.alert('Error: Critical Error Encountered!');
        }
    };

    const handleSaveModify = async () => {
        const $btn = $('.btn_save_modify');
        const id = $('#txt_modify_id').val();
        disableBtn($btn);
        hideModalError('#modal_modify');

        try {
            const res = await api.post(`${BASE_URL}/permissions/${id}`, $('#form_modify').serialize());
            enableBtn($btn);
            if (res.success) {
                $('#modal_modify').modal('hide');
                notify('success', res.message);
                loadTable();
            } else {
                showModalError('#modal_modify', res.message);
            }
        } catch (err) {
            enableBtn($btn);
            bootbox.alert('Error: Critical Error Encountered!');
        }
    };

    $(() => {
        loadTable();

        $('.btn_save_new').on('click', handleSaveNew);

        $(document).on('click', '.btn-edit', function () {
            handleEdit($(this).data('id'));
        });

        $('.btn_save_modify').on('click', handleSaveModify);
    });
})();
