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
        initChosen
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

})();
