(() => {
    'use strict';

    const { BASE_URL, api, can, escapeHtml, notify, disableBtn, enableBtn, showModalError, hideModalError, initChosen, openViewModal } = window.App;

    let table = null;

    const customizePdf = (doc) => {
        window.App.applyCorporatePdf(doc, {
            title: 'Module',
            fallbackTitle: 'Module',
            widths: ['20%', '30%', '18%', '14%', '18%']
        });
    };

    const buildExportButtons = () => [
        {
            extend: 'copy',
            text: "<i class='fa fa-copy bigger-110 pink' title='Copy' data-toggle='tooltip'></i> <span class='hidden'>Copy to clipboard</span>",
            className: 'btn btn-white btn-primary btn-bold',
            title: 'Copy',
            exportOptions: { columns: [1, 2, 3, 4, 5] }
        },
        {
            extend: 'csv',
            text: "<i class='fa fa-file-excel-o bigger-110 warning' title='CSV' data-toggle='tooltip'></i> <span class='hidden'>Export to CSV</span>",
            className: 'btn btn-white btn-primary btn-bold',
            exportOptions: { columns: [1, 2, 3, 4, 5] }
        },
        {
            extend: 'excel',
            text: "<i class='fa fa-file-excel-o bigger-110 green' title='Excel' data-toggle='tooltip'></i> <span class='hidden'>Export to Excel</span>",
            className: 'btn btn-white btn-primary btn-bold',
            exportOptions: { columns: [1, 2, 3, 4, 5] }
        },
        {
            extend: 'pdf',
            text: "<i class='fa fa-file-pdf-o bigger-110 red' title='PDF' data-toggle='tooltip'></i> <span class='hidden'>Export to PDF</span>",
            className: 'btn btn-white btn-primary btn-bold',
            title: 'Module Module',
            filename: 'Module Module',
            exportOptions: { columns: [1, 2, 3, 4, 5] },
            customize: customizePdf
        },
        {
            extend: 'print',
            text: "<i class='fa fa-print bigger-110 grey' title='Print' data-toggle='tooltip'></i> <span class='hidden'>Print</span>",
            className: 'btn btn-white btn-primary btn-bold',
            autoPrint: false,
            message: 'This print was produced using the Print button for DataTables',
            exportOptions: { columns: [1, 2, 3, 4, 5] }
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
            const res = await api.get(`${BASE_URL}/modules/search`, params);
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
        const name = $('#name_asearch').val();
        const description = $('#description_asearch').val();
        const parent = $('#parent_asearch').val();
        if (name) params.name = name;
        if (description) params.description = description;
        if (parent) params.parent = parent;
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
            if (true) {
                option += `<button data-id="${row.id}" class="btn_view btn btn-xs btn-primary fa fa-eye" title="View" data-toggle="tooltip"></button> `;
            }
            if (can('modify')) {
                option += `<button data-id="${row.id}" class="btn_activate btn btn-xs btn-success fa fa-check" title="Activate" data-toggle="tooltip"></button>`;
            }
        } else {
            if (true) {
                option += `<button data-id="${row.id}" class="btn_view btn btn-xs btn-primary fa fa-eye" title="View" data-toggle="tooltip"></button> `;
            }
            if (can('modify')) {
                option += `<button data-id="${row.id}" class="btn_edit btn btn-xs btn-info fa fa-pencil" title="Modify" data-toggle="tooltip"></button> `;
            }
            if (can('delete')) {
                option += `<button data-id="${row.id}" class="btn_delete btn btn-xs btn-danger fa fa-times-circle" title="Delete" data-toggle="tooltip"></button>`;
            }
        }
        return [
            option,
            escapeHtml(row.name),
            escapeHtml(row.description),
            escapeHtml(row.parent_name),
            row.sort_order,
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
            const res = await api.get(`${BASE_URL}/modules/${id}`);
            if (!res.success) {
                notify('error', res.message);
                return;
            }
            const d = res.data;
            openViewModal('Modules Details', [
                { label: 'Name', value: d.name },
                { label: 'Description', value: d.description },
                { label: 'Parent Name', value: d.parent_name },
                { label: 'Order', value: d.sort_order },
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
        hideModalError('#modal_new');
        $('#modal_new').modal('show');
    };

    const handleSaveNew = async () => {
        const $btn = $('.btn_save_new');
        disableBtn($btn);
        hideModalError('#modal_new');

        try {
            const res = await api.post(`${BASE_URL}/modules`, $('#form_new').serialize());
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
            const res = await api.get(`${BASE_URL}/modules/${id}`);
            if (!res.success) {
                bootbox.alert(res.message);
                return;
            }
            const d = res.data;
            $('#txt_modify_id').val(d.id);
            $('#txt_modify_name').val(d.name);
            $('#txt_modify_description').val(d.description);
            $('#txt_modify_parent_id').val(d.parent_id);
            $('#txt_modify_sort_order').val(d.sort_order);
            initChosen('#modal_modify');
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
            const res = await api.post(`${BASE_URL}/modules/${id}`, $('#form_modify').serialize());
            enableBtn($btn);
            if (res.success) {
                $('#modal_modify').modal('hide');
                notify('success', res.message);
                updateRowInTable(id, {
                    id: id,
                    name: $('#txt_modify_name').val(),
                    description: $('#txt_modify_description').val(),
                    parent_name: $('#txt_modify_parent_id option:selected').text(),
                    sort_order: $('#txt_modify_sort_order').val(),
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
            const res = await api.post(`${BASE_URL}/modules/delete/${id}`, { reason });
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
        // NB: callback must stay a plain function — bootbox 4 + jQuery 2 rejects async ones
        bootbox.confirm('Are you sure you want to activate this module?', (confirmed) => {
            if (!confirmed) return;
            api.post(`${BASE_URL}/modules/activate/${id}`)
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
            if (e.which === 13) {
                e.preventDefault();
                runQuickSearch();
            }
        });

        $('#btn_new').on('click', handleNew);
        $('.btn_save_new').on('click', handleSaveNew);

        $('#btn_asearch').on('click', () => {
            hideModalError('#modal_asearch');
            $('#modal_asearch').modal('show');
        });
        $('#modal_asearch').on('shown.bs.modal', () => $('#name_asearch').trigger('focus'));
        $('#btn_asearch_start').on('click', () => {
            $('#modal_asearch').modal('hide');
            runAdvanceSearch();
        });
        $(document).on('keypress', '#name_asearch, #description_asearch, #parent_asearch', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                $('#btn_asearch_start').trigger('click');
            }
        });

        $(document).on('click', '.btn_view', function () {
            handleView($(this).data('id'));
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
