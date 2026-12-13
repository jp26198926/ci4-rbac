(() => {
    'use strict';

    const { BASE_URL, api, can, escapeHtml, notify, disableBtn, enableBtn, showModalError, hideModalError } = window.App;

    let table = null;

    const statusBadge = (name) => {
        const label = escapeHtml(name || '');
        const active = String(label).toUpperCase() === 'ACTIVE';
        return `<span class="label label-${active ? 'success' : 'default'}">${label}</span>`;
    };

    const buildRow = (row) => {
        let option = '';
        const isInactive = row.status_id == 1 || row.deleted_at;
        if (isInactive) {
            if (can('modify')) {
                option += `<button data-id="${row.id}" class="btn_activate btn btn-xs btn-success fa fa-check" title="Activate" data-toggle="tooltip"></button>`;
            }
        } else {
            if (can('modify')) {
                option += `<button data-id="${row.id}" class="btn_edit btn btn-xs btn-info fa fa-pencil" title="Modify" data-toggle="tooltip"></button> `;
            }
            if (can('delete')) {
                option += `<button data-id="${row.id}" class="btn_delete btn btn-xs btn-danger fa fa-times-circle" title="Delete" data-toggle="tooltip"></button>`;
            }
        }
        return [
                option,
                escapeHtml(row.code),
                escapeHtml(row.name),
                escapeHtml(row.contact_person),
                escapeHtml(row.phone),
                escapeHtml(row.email),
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
        const exp = { columns: [1, 2, 3, 4, 5, 6] };
        const buttonsInst = new $.fn.dataTable.Buttons(table, {
            buttons: [
                { extend: 'copy', className: 'btn btn-white btn-primary btn-bold', exportOptions: exp },
                { extend: 'csv', className: 'btn btn-white btn-primary btn-bold', exportOptions: exp },
                { extend: 'excel', className: 'btn btn-white btn-primary btn-bold', exportOptions: exp },
                { extend: 'pdf', className: 'btn btn-white btn-primary btn-bold', title: 'Customer', filename: 'Customer', exportOptions: exp },
                { extend: 'print', className: 'btn btn-white btn-primary btn-bold', autoPrint: false, exportOptions: exp }
            ]
        });
        buttonsInst.container().appendTo($('.tableTools-container'));
        $('[data-toggle="tooltip"]').tooltip({ html: true, container: 'body' });
    };

    const loadTable = async (params = {}) => {
        try {
            const res = await api.get(`${BASE_URL}/customers/search`, params);
            if (!res.success) {
                bootbox.alert(res.message);
                return;
            }
            populateTable(res.data);
        } catch (err) {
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
        const code_ = $('#code_asearch').val();
        if (code_) params.code_ = code_;
        const name_ = $('#name_asearch').val();
        if (name_) params.name_ = name_;
        const contact_person_ = $('#contact_person_asearch').val();
        if (contact_person_) params.contact_person_ = contact_person_;
        const phone_ = $('#phone_asearch').val();
        if (phone_) params.phone_ = phone_;
        const email_ = $('#email_asearch').val();
        if (email_) params.email_ = email_;
        loadTable(params);
    };

    const populateTable = (data) => {
        const dataSet = data.map(buildRow);
        $('#lbl_count').text(data.length);
        $('#lbl_result_info').text(`${data.length} record(s)`);
        reloadTable(dataSet);
    };

    const handleNew = () => {
        $('#form_new')[0].reset();
        if (typeof initChosen === 'function') initChosen('#modal_new');
        hideModalError('#modal_new');
        $('#modal_new').modal('show');
    };

    const handleSaveNew = async () => {
        const $btn = $('.btn_save_new');
        disableBtn($btn);
        hideModalError('#modal_new');
        try {
            const res = await api.post(`${BASE_URL}/customers`, $('#form_new').serialize());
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
            const res = await api.get(`${BASE_URL}/customers/${id}`);
            if (!res.success) {
                bootbox.alert(res.message);
                return;
            }
            const d = res.data;
            $('#txt_modify_id').val(d.id);
            $('#txt_modify_code').val(d.code);
            $('#txt_modify_name').val(d.name);
            $('#txt_modify_contact_person').val(d.contact_person);
            $('#txt_modify_phone').val(d.phone);
            $('#txt_modify_email').val(d.email);
            $('#txt_modify_address').val(d.address);
            if (typeof initChosen === 'function') initChosen('#modal_modify');
            hideModalError('#modal_modify');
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
            const res = await api.post(`${BASE_URL}/customers/${id}`, $('#form_modify').serialize());
            enableBtn($btn);
            if (res.success) {
                $('#modal_modify').modal('hide');
                notify('success', res.message);
                updateRowInTable(id, {
                    id: id,
                    code: $('#txt_modify_code').val(),
                    name: $('#txt_modify_name').val(),
                    contact_person: $('#txt_modify_contact_person').val(),
                    phone: $('#txt_modify_phone').val(),
                    email: $('#txt_modify_email').val(),
                    address: $('#txt_modify_address').val(),
                    status_id: 2,
                    status_name: 'ACTIVE'
                });
            } else {
                showModalError('#modal_modify', res.message);
            }
        } catch (err) {
            enableBtn($btn);
            bootbox.alert('Error: Critical Error Encountered!');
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
            const res = await api.post(`${BASE_URL}/customers/delete/${id}`, { reason });
            enableBtn($btn);
            if (res.success) {
                $('#modal_delete').modal('hide');
                notify('success', res.message);
                loadTable();
            } else {
                showModalError('#modal_delete', res.message);
            }
        } catch (err) {
            enableBtn($btn);
            bootbox.alert('Error: Critical Error Encountered!');
        }
    };

    const handleActivate = (id) => {
        bootbox.confirm('Are you sure you want to activate this record?', (confirmed) => {
            if (!confirmed) return;
            api.post(`${BASE_URL}/customers/activate/${id}`)
                .then((res) => {
                    if (res.success) {
                        notify('success', res.message);
                        loadTable();
                    } else {
                        notify('error', res.message);
                    }
                })
                .catch(() => bootbox.alert('Error: Critical Error Encountered!'));
        });
    };

    $(() => {
        loadTable();
        $('#btn_search').on('click', runQuickSearch);
        $(document).on('keypress', '#txt_search', (e) => {
            if (e.which === 13) { e.preventDefault(); runQuickSearch(); }
        });
        $('#btn_new').on('click', handleNew);
        $('.btn_save_new').on('click', handleSaveNew);
        $('#btn_asearch').on('click', () => {
            hideModalError('#modal_asearch');
            $('#modal_asearch').modal('show');
        });
        $('#btn_asearch_start').on('click', () => {
            $('#modal_asearch').modal('hide');
            runAdvanceSearch();
        });
        $(document).on('keypress', '#code_asearch', '#name_asearch', '#contact_person_asearch', '#phone_asearch', '#email_asearch', (e) => {
            if (e.which === 13) { e.preventDefault(); $('#btn_asearch_start').trigger('click'); }
        });
        $(document).on('click', '.btn-edit, .btn_edit', function () {
            handleEdit($(this).data('id'));
        });
        $(document).on('click', '.btn_delete', function () {
            handleDelete($(this).data('id'), $(this).closest('tr').find('td').eq(1).text());
        });
        $('#btn_delete_confirm').on('click', handleDeleteConfirm);
        $(document).on('click', '.btn_activate', function () {
            handleActivate($(this).data('id'));
        });
        $('.btn_save_modify').on('click', handleSaveModify);
    });
})();
