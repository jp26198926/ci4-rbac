/**
 * CI4-RBAC Core — shared utilities
 * Requires: jQuery 2.1.4+, Bootstrap 3, bootbox, jquery.gritter
 */
(() => {
    'use strict';

    /* ── Config from <body> data attributes ─────────────────────── */
    // CI4 base_url() always ends with "/"; trim so `${BASE_URL}/path` never doubles
    const BASE_URL = (document.body.dataset.baseUrl || '').replace(/\/+$/, '');
    // data-permissions may be a permission-name list ["add","modify"] or a map {add:true}
    const PERMS = (() => {
        const raw = JSON.parse(document.body.dataset.permissions || '{}');
        const map = {};
        (Array.isArray(raw) ? raw : Object.keys(raw || {})).forEach((key) => {
            map[String(key).toLowerCase()] = Array.isArray(raw) ? true : raw[key];
        });
        return map;
    })();
    const MODULE = document.body.dataset.module || '';

    /* ── Utilities ──────────────────────────────────────────────── */
    const escapeHtml = (text) => {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = String(text);
        return div.innerHTML;
    };

    /* ── Fetch-based API wrapper (replaces $.get / $.post) ──────── */
    const api = {
        async get(url, params = {}) {
            const qs = new URLSearchParams(params).toString();
            const full = qs ? `${url}?${qs}` : url;
            const res = await fetch(full, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            return this._handle(res);
        },

        async post(url, data = {}) {
            const body = data instanceof FormData ? data : new URLSearchParams(data);
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body
            });
            return this._handle(res);
        },

        async _handle(res) {
            // 401 means session expiry on protected pages — not a failed login attempt
            const onLogin = /\/login\/?$/.test(location.pathname);
            if (res.status === 401 && !onLogin) {
                window.location.href = `${BASE_URL}/login`;
                throw new Error('Session expired');
            }
            return await res.json();
        }
    };

    /* ── Notification (wraps jquery.gritter) ────────────────────── */
    const notify = (type, message) => {
        if (typeof $.gritter === 'undefined') return;
        $.gritter.add({
            title: type === 'success' ? 'Success!' : 'Error!',
            text: message,
            class_name: type === 'success' ? 'gritter-success gritter-light' : 'gritter-error gritter-light',
            time: 3000
        });
    };

    /* ── DataTable factory ──────────────────────────────────────── */
    const createDataTable = (selector) => {
        return $(selector).DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'print', 'colvis']
        });
    };

    /* ── Button helpers ─────────────────────────────────────────── */
    const disableBtn = ($btn) => $btn.prop('disabled', true);
    const enableBtn  = ($btn) => $btn.prop('disabled', false);

    /* ── Show modal error ───────────────────────────────────────── */
    const showModalError = (modalSelector, message) => {
        $(`${modalSelector} .modal_error`).removeClass('hidden').text(message);
    };

    const hideModalError = (modalSelector) => {
        $(`${modalSelector} .modal_error`).addClass('hidden').text('');
    };

    /* ── Permission check ───────────────────────────────────────── */
    const can = (perm) => PERMS[perm] === true || PERMS[perm] === 1;

    /* ── Chosen select (all modules) ────────────────────────────── */
    const initChosen = (root) => {
        // jQuery ready() passes jQuery itself as the first arg — ignore it
        const $scope = (root && root.nodeType) ? $(root) : $(document);
        $scope.find('select.form-control').each(function () {
            const $el = $(this);
            if ($el.data('chosen')) {
                $el.trigger('chosen:updated');
            } else {
                $el.chosen({ width: '100%', allow_single_deselect: true });
            }
        });
    };

    /* ── Read-only View modal ──────────────────────────────────── */
    const openViewModal = (title, fields) => {
        $('#view_title').text(title || 'Details');
        const $box = $('#view_fields').empty();
        const visible = (fields || []).filter((f) => {
            const v = f.value;
            if (v === null || v === undefined || v === '') return false;
            if (v === 0 || v === '0') return false;
            return true;
        });

        const $row = $('<div class="row">');
        visible.forEach((f, i) => {
            const value = String(f.value);
            const $col = $('<div class="col-sm-6">').append(
                $('<div class="form-group">').append(
                    $('<label class="control-label text-muted">').text(f.label || ''),
                    $('<p class="form-control-static">').append($('<strong>').text(value))
                )
            );
            $row.append($col);
        });
        $box.append($row);
        $('#modal_view').modal('show');
    };

    /* ── Corporate PDF (shared default for all modules) ─────────── */
    const preloadExportLogo = () => {
        const url = (window.EXPORT_BRAND && window.EXPORT_BRAND.company_logo) || '';
        if (!url) {
            window.EXPORT_LOGO_DATA = null;
            return;
        }
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => {
            try {
                const maxH = 48;
                const scale = img.height > 0 ? Math.min(1, maxH / img.height) : 1;
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(img.width * scale));
                canvas.height = Math.max(1, Math.round(img.height * scale));
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                window.EXPORT_LOGO_DATA = canvas.toDataURL('image/png');
            } catch (e) {
                window.EXPORT_LOGO_DATA = null;
            }
        };
        img.onerror = () => {
            window.EXPORT_LOGO_DATA = null;
        };
        img.src = url;
    };

    const applyCorporatePdf = (doc, opts) => {
        const options = opts || {};
        const brand = window.EXPORT_BRAND || {};
        const info = window.EXPORT_INFO || {};
        const blue = '#2c5aa0';
        const company = brand.company_name || info.company_name || '';
        const address = brand.company_address || info.company_address || '';
        const phone = brand.company_contact || info.company_contact || '';
        const pad = (n) => String(n).padStart(2, '0');
        const d = new Date();
        const generated = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate())
            + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
        const title = options.title || info.page_name || options.fallbackTitle || 'Report';
        const docTitle = title + ' List';
        const tableNode = doc.content[doc.content.length - 1];
        const logo = window.EXPORT_LOGO_DATA || '';

        doc.styles.tableHeader = { bold: true, fontSize: 9, color: '#ffffff', fillColor: blue, alignment: 'center' };
        doc.styles.tableBodyOdd = { fontSize: 8.5, fillColor: '#f9f9f9' };
        doc.styles.tableBodyEven = { fontSize: 8.5 };

        if (tableNode && tableNode.table && tableNode.table.body && tableNode.table.body.length) {
            const body = tableNode.table.body;
            body[0].unshift({
                text: '#',
                bold: true,
                fontSize: 9,
                color: '#ffffff',
                fillColor: blue,
                alignment: 'center'
            });
            for (let i = 1; i < body.length; i++) {
                body[i].unshift({ text: String(i), fontSize: 8.5, alignment: 'center' });
            }
            const widths = options.widths || tableNode.table.widths || [];
            tableNode.table.widths = [24].concat(widths);
        }

        doc.pageSize = 'A4';
        doc.pageMargins = [40, 92, 40, 56];
        doc.defaultStyle = { fontSize: 9 };
        doc.info = { title: docTitle, author: company, subject: docTitle };

        const brandStack = [
            { text: company, fontSize: 16, bold: true, color: blue },
            { text: address || '', fontSize: 8, color: '#555555' },
            { text: phone || '', fontSize: 8, color: '#555555' }
        ];

        doc.header = {
            margin: [40, 24, 40, 0],
            stack: [
                logo
                    ? {
                        columns: [
                            { image: logo, width: 48, margin: [0, 0, 10, 0] },
                            { stack: brandStack }
                        ]
                    }
                    : { stack: brandStack },
                { canvas: [{ type: 'rect', x: 0, y: 0, w: 515, h: 2.5, color: blue }], margin: [0, 8, 0, 0] }
            ]
        };

        doc.footer = (currentPage, pageCount) => ({
            margin: [40, 10, 40, 0],
            stack: [
                { canvas: [{ type: 'rect', x: 0, y: 0, w: 515, h: 1, color: '#dddddd' }] },
                {
                    columns: [
                        {
                            text: 'Generated by ' + (info.username || '') + (company ? ' | ' + company : '') + ' | ' + generated,
                            fontSize: 7,
                            color: '#666666'
                        },
                        { text: 'Page ' + currentPage + ' of ' + pageCount, fontSize: 7, color: '#666666', alignment: 'right' }
                    ],
                    margin: [0, 4, 0, 0]
                }
            ]
        });

        doc.content = [
            { text: docTitle.toUpperCase(), fontSize: 14, bold: true, color: blue, alignment: 'center', margin: [0, 0, 0, 2] },
            { text: 'Generated: ' + generated, fontSize: 9, color: '#666666', alignment: 'center', margin: [0, 0, 0, 10] },
            {
                table: {
                    widths: [80, '*', 80, '*'],
                    body: [[
                        { text: 'Prepared By', bold: true, color: '#333333', fillColor: '#f5f5f5' },
                        { text: info.username || '', color: '#555555', fillColor: '#f5f5f5' },
                        { text: 'Total Records', bold: true, color: '#333333', fillColor: '#f5f5f5' },
                        {
                            text: String(Math.max((tableNode && tableNode.table && tableNode.table.body
                                ? tableNode.table.body.length : 1) - 1, 0)),
                            color: '#555555',
                            fillColor: '#f5f5f5'
                        }
                    ]]
                },
                layout: 'noBorders',
                margin: [0, 0, 0, 12]
            },
            tableNode
        ];
    };

    /* ── Expose to page scripts ─────────────────────────────────── */
    window.App = {
        BASE_URL,
        PERMS,
        MODULE,
        can,
        escapeHtml,
        api,
        notify,
        createDataTable,
        disableBtn,
        enableBtn,
        showModalError,
        hideModalError,
        initChosen,
        openViewModal,
        preloadExportLogo,
        applyCorporatePdf
    };

    /* ── Global handlers (moved from script.php) ────────────────── */
    $(() => {
        initChosen();
        preloadExportLogo();
    });
    $(document).on('shown.bs.modal', (e) => initChosen(e.target));

    $(document).on('click', '.btn-logout', (e) => {
        e.preventDefault();
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `${BASE_URL}/logout`;
        document.body.appendChild(form);
        form.submit();
    });

    /* ── My Profile / Change Password (header menu) ─────────────── */
    let sigPadProfile = null;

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
    };

    const initProfileSignaturePad = () => {
        const wrapper = document.querySelector('#signature-pad-profile');
        const canvas = wrapper ? wrapper.querySelector('canvas') : null;
        if (!wrapper || !canvas || typeof SignaturePad === 'undefined') return null;
        sizeSignatureCanvas(wrapper, canvas);
        const pad = new SignaturePad(canvas);
        wrapper._sigPad = pad;
        return pad;
    };

    $(document).on('shown.bs.modal', (e) => {
        if (e.target && e.target.id === 'modal_profile') {
            if (!sigPadProfile) sigPadProfile = initProfileSignaturePad();
            const data = $('#profile_signature_data').val();
            if (sigPadProfile) {
                sigPadProfile.clear();
                if (data) sigPadProfile.fromDataURL(data);
            }
        }
    });

    $(document).on('click', '.show_profile', async (e) => {
        e.preventDefault();
        hideModalError('#modal_profile');
        try {
            const res = await api.get(`${BASE_URL}/users/profile`);
            if (!res.success) {
                showModalError('#modal_profile', res.message || 'Error: Could not load profile.');
                $('#modal_profile').modal('show');
                return;
            }
            const d = res.data;
            $('#profile_id').val(d.id);
            $('#profile_username').text(d.username || '');
            $('#profile_fullname').text([d.fname, d.mname, d.lname].filter(Boolean).join(' '));
            $('#profile_email').text(d.email || '—');
            $('#profile_department').text(d.department_name || '—');
            $('#profile_role').text(d.role_name || '—');
            $('#profile_status').text(d.status_name || '—');
            $('#profile_signature_data').val(d.signature_data || '');
            $('#modal_profile').modal('show');
        } catch {
            showModalError('#modal_profile', 'Error: Critical Error Encountered!');
            $('#modal_profile').modal('show');
        }
    });

    $(document).on('click', '.btn_save_profile', async () => {
        const $btn = $('.btn_save_profile');
        disableBtn($btn);
        hideModalError('#modal_profile');
        try {
            if (sigPadProfile && !sigPadProfile.isEmpty()) {
                $('#profile_signature_data').val(sigPadProfile.toDataURL());
            }
            const body = new URLSearchParams();
            body.set('signature_data', $('#profile_signature_data').val() || '');
            const res = await api.post(`${BASE_URL}/users/profile`, body);
            enableBtn($btn);
            if (res.success) {
                notify('success', res.message);
                $('#modal_profile').modal('hide');
            } else {
                showModalError('#modal_profile', res.message);
            }
        } catch {
            enableBtn($btn);
            showModalError('#modal_profile', 'Error: Critical Error Encountered!');
        }
    });

    $(document).on('click', '.common_changepass', (e) => {
        e.preventDefault();
        $('#form_profile_password')[0].reset();
        hideModalError('#modal_profile_password');
        $('#modal_profile_password').modal('show');
    });

    $(document).on('click', '.btn_save_profile_password', async () => {
        const current = $('#profile_current_password').val();
        const password = $('#profile_password').val();
        const repassword = $('#profile_repassword').val();
        if (!current || !password || !repassword) {
            showModalError('#modal_profile_password', 'Error: Please fill in all password fields.');
            return;
        }
        if (password !== repassword) {
            showModalError('#modal_profile_password', 'Error: New passwords do not match.');
            return;
        }
        const $btn = $('.btn_save_profile_password');
        disableBtn($btn);
        hideModalError('#modal_profile_password');
        try {
            const body = new URLSearchParams();
            body.set('current_password', current);
            body.set('password', password);
            body.set('repassword', repassword);
            const res = await api.post(`${BASE_URL}/users/profile/password`, body);
            enableBtn($btn);
            if (res.success) {
                notify('success', res.message);
                $('#modal_profile_password').modal('hide');
            } else {
                showModalError('#modal_profile_password', res.message);
            }
        } catch {
            enableBtn($btn);
            showModalError('#modal_profile_password', 'Error: Critical Error Encountered!');
        }
    });

    // Profile signature upload / clear
    $(document).on('click', '.btn-upload-sig-profile', () => $('#profile_signature_upload').trigger('click'));
    $(document).on('click', '.btn-clear-sig-profile', () => {
        if (sigPadProfile) sigPadProfile.clear();
        $('#profile_signature_data').val('');
    });
    $(document).on('change', '#profile_signature_upload', function () {
        const file = this.files[0];
        this.value = '';
        if (!file || !sigPadProfile) return;
        if (file.size > 2 * 1024 * 1024) {
            notify('error', 'Error: Signature image must be 2MB or smaller.');
            return;
        }
        const reader = new FileReader();
        reader.onload = (ev) => {
            sigPadProfile.clear();
            sigPadProfile.fromDataURL(ev.target.result);
            $('#profile_signature_data').val(sigPadProfile.toDataURL());
        };
        reader.onerror = () => notify('error', 'Error: Could not read the image.');
        reader.readAsDataURL(file);
    });

})();
