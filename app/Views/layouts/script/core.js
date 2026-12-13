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
        openViewModal
    };

    /* ── Global handlers (moved from script.php) ────────────────── */
    $(() => initChosen());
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
