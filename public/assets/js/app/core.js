/**
 * CI4-RBAC Core — shared utilities
 * Requires: jQuery 2.1.4+, Bootstrap 3, bootbox, jquery.gritter
 */
(() => {
    'use strict';

    /* ── Config from <body> data attributes ─────────────────────── */
    const BASE_URL = document.body.dataset.baseUrl || '';
    const PERMS = JSON.parse(document.body.dataset.permissions || '{}');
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
            if (res.status === 401) {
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
        hideModalError
    };

    /* ── Global handlers (moved from script.php) ────────────────── */
    $(document).on('click', '.btn-logout', (e) => {
        e.preventDefault();
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `${BASE_URL}/logout`;
        document.body.appendChild(form);
        form.submit();
    });

})();
