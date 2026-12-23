(() => {
    'use strict';

    const { BASE_URL, api, can, escapeHtml, notify, disableBtn, enableBtn, showModalError, hideModalError, openViewModal } = window.App;

    let table = null;

    const customizePdf = (doc) => {
        window.App.applyCorporatePdf(doc, {
            title: 'Product',
            fallbackTitle: 'Product',
            widths: ['10%', '18%', '14%', '12%', '12%', '12%', '12%']
        });
    };

    const buildExportButtons = () => [
        {
            extend: 'copy',
            text: "<i class='fa fa-copy bigger-110 pink' title='Copy' data-toggle='tooltip'></i> <span class='hidden'>Copy to clipboard</span>",
            className: 'btn btn-white btn-primary btn-bold',
            exportOptions: { columns: [1, 2, 3, 4, 5, 6, 7] }
        },
        {
            extend: 'csv',
            text: "<i class='fa fa-file-excel-o bigger-110 warning' title='CSV' data-toggle='tooltip'></i> <span class='hidden'>Export to CSV</span>",
            className: 'btn btn-white btn-primary btn-bold',
            exportOptions: { columns: [1, 2, 3, 4, 5, 6, 7] }
        },
        {
            extend: 'excel',
            text: "<i class='fa fa-file-excel-o bigger-110 green' title='Excel' data-toggle='tooltip'></i> <span class='hidden'>Export to Excel</span>",
            className: 'btn btn-white btn-primary btn-bold',
            exportOptions: { columns: [1, 2, 3, 4, 5, 6, 7] }
        },
        {
            extend: 'pdf',
            text: "<i class='fa fa-file-pdf-o bigger-110 red' title='PDF' data-toggle='tooltip'></i> <span class='hidden'>Export to PDF</span>",
            className: 'btn btn-white btn-primary btn-bold',
            title: 'Product',
            filename: 'Product',
            exportOptions: { columns: [1, 2, 3, 4, 5, 6, 7] },
            customize: customizePdf
        },
        {
            extend: 'print',
            text: "<i class='fa fa-print bigger-110 grey' title='Print' data-toggle='tooltip'></i> <span class='hidden'>Print</span>",
            className: 'btn btn-white btn-primary btn-bold',
            autoPrint: false,
            exportOptions: { columns: [1, 2, 3, 4, 5, 6, 7] }
        }
    ];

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
                escapeHtml(row.code),
                escapeHtml(row.name),
                escapeHtml(row.category_name),
                escapeHtml(row.uom_name),
                Number(row.price || 0).toFixed(2),
                Number(row.stock || 0),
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
            const res = await api.get(`${BASE_URL}/products/search`, params);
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
        const code = $('#code_asearch').val();
        const name = $('#name_asearch').val();
        const category = $('#category_id_asearch').val();
        const uom = $('#uom_id_asearch').val();
        const gst = $('#gst_type_id_asearch').val();
        const status = $('#status_id_asearch').val();
        if (code) params.code = code;
        if (name) params.name = name;
        if (category) params.category_id = category;
        if (uom) params.uom_id = uom;
        if (gst) params.gst_type_id = gst;
        if (status) params.status_id = status;
        loadTable(params);
    };

    const populateTable = (data) => {
        const dataSet = data.map(buildRow);
        $('#lbl_count').text(data.length);
        $('#lbl_result_info').text(`${data.length} record(s)`);
        reloadTable(dataSet);
    };


    const handleView = async (id) => {
        try {
            const res = await api.get(`${BASE_URL}/products/${id}`);
            if (!res.success) {
                notify('error', res.message);
                return;
            }
            const d = res.data;
            openViewModal('Products Details', [
                { label: 'Code', value: d.code },
                { label: 'Name', value: d.name },
                { label: 'Description', value: d.description },
                { label: 'Category', value: d.category_name },
                { label: 'UOM', value: d.uom_name },
                { label: 'GST Type', value: d.gst_type_name },
                { label: 'Price', value: d.price },
                { label: 'Stock', value: d.stock },
                { label: 'Reorder Level', value: d.reorder_level },
                { label: 'Last Cost', value: d.last_cost },
                { label: 'Avg Cost', value: d.avg_cost },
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

    const handleNew = async () => {
        $('#form_new')[0].reset();
        const $gst = $('#txt_new_gst_type_id');
        $gst.val($gst.find('option').filter(function () {
            return $(this).text().trim() === 'Inclusive';
        }).val() || '');
        try {
            const res = await api.get(`${BASE_URL}/products/next-code`);
            if (res.success && res.data && res.data.code) {
                $('#txt_new_code').val(res.data.code);
            }
        } catch { /* leave blank; user can type */ }
        if (typeof initChosen === 'function') initChosen('#modal_new');
        hideModalError('#modal_new');
        $('#modal_new').modal('show');
    };

    const handleSaveNew = async () => {
        const $btn = $('.btn_save_new');
        disableBtn($btn);
        hideModalError('#modal_new');
        try {
            const res = await api.post(`${BASE_URL}/products`, $('#form_new').serialize());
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
            const res = await api.get(`${BASE_URL}/products/${id}`);
            if (!res.success) {
                bootbox.alert(res.message);
                return;
            }
            const d = res.data;
            $('#txt_modify_id').val(d.id);
            $('#txt_modify_code').val(d.code);
            $('#txt_modify_name').val(d.name);
            $('#txt_modify_category_id').val(d.category_id || '');
            $('#txt_modify_uom_id').val(d.uom_id || '');
            $('#txt_modify_gst_type_id').val(d.gst_type_id || '');
            $('#txt_modify_price').val(d.price);
            $('#txt_modify_stock').val(d.stock);
            $('#txt_modify_reorder_level').val(d.reorder_level);
            $('#txt_modify_last_cost').val(d.last_cost);
            $('#txt_modify_avg_cost').val(d.avg_cost);
            $('#txt_modify_description').val(d.description);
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
            const res = await api.post(`${BASE_URL}/products/${id}`, $('#form_modify').serialize());
            enableBtn($btn);
            if (res.success) {
                $('#modal_modify').modal('hide');
                notify('success', res.message);
                updateRowInTable(id, {
                    id: id,
                    code: $('#txt_modify_code').val(),
                    name: $('#txt_modify_name').val(),
                    category_name: $('#txt_modify_category_id option:selected').text(),
                    uom_name: $('#txt_modify_uom_id option:selected').text(),
                    price: $('#txt_modify_price').val(),
                    stock: $('#txt_modify_stock').val(),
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

    const handleDelete = (id, code, name) => {
        $('#delete_id').val(id);
        $('#delete_code').text(code);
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
            const res = await api.post(`${BASE_URL}/products/delete/${id}`, { reason });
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
            api.post(`${BASE_URL}/products/activate/${id}`)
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
        $(document).on('keypress', '#code_asearch, #name_asearch, #category_id_asearch, #uom_id_asearch, #gst_type_id_asearch, #status_id_asearch', (e) => {
            if (e.which === 13) { e.preventDefault(); $('#btn_asearch_start').trigger('click'); }
        });
        $(document).on('click', '.btn_view', function () {
            handleView($(this).data('id'));
        });
        $(document).on('click', '.btn-edit, .btn_edit', function () {
            handleEdit($(this).data('id'));
        });
        $(document).on('click', '.btn_delete', function () {
            handleDelete($(this).data('id'), $(this).closest('tr').find('td').eq(1).text(), $(this).closest('tr').find('td').eq(2).text());
        });
        $('#btn_delete_confirm').on('click', handleDeleteConfirm);
        $(document).on('click', '.btn_activate', function () {
            handleActivate($(this).data('id'));
        });
        $('.btn_save_modify').on('click', handleSaveModify);
    });
})();
