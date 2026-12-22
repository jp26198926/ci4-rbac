# Agent Guide — Module List Page UI Spec

Standard for every CRUD list page in this app (Ace Admin / Bootstrap 3).
Ported from the agl project's print-ready design. **Reference implementation:**
`app/Views/parents/index.php` + `app/Views/parents/script/parents.js` (with `modal_new.php`,
`modal_modify.php`, `modal_asearch.php`). agl reference: `C:\laragon\www\agl\application\views\admin_parent\index.php`
and `setup_common_status\index.php` (+ `modal_asearch.php`, `report_sales\view_print.php` for print design).

---

## 1. Page structure (`app/Views/<module>/index.php`)

Extends `layouts/main`; sections `content` + `scripts`.

```
page-header
  h1: <Parent Menu> » <Page Name> [badge #lbl_count]
      right: .input-group.pull-right (15em)  → search bar (§5–§7)
row > col-xs-12
  .table-header.clearfix
      "Result List" [badge #lbl_result_info]  |  right: .tableTools-container (§4)
  table#tbl_data (§3)
modals: modal_new, modal_modify, modal_asearch
scripts: window.EXPORT_INFO (§8) + js_app_url('<module>')
```

Key markup (from `parents/index.php`):

```html
<h1><?= esc(ucwords($parent_menu ?? '')) ?>
    <small><i class="ace-icon fa fa-angle-double-right"></i> <?= esc($page_name) ?>
        <span id="lbl_count" class="badge badge-warning">0</span></small>
    <div class="input-group pull-right" style="width: 15em;">
        <input id="txt_search" class="form-control" type="text" placeholder="Search" />
        <span class="input-group-btn">
            <button id="btn_search"  class="btn btn-sm btn-primary" title="Search" data-toggle="tooltip">
                <i class="ace-icon fa fa-search bigger-110"></i> Go!</button>
            <button id="btn_asearch" class="btn btn-sm btn-info" title="Advance Search" data-toggle="tooltip">
                <i class="ace-icon fa fa-search-plus bigger-110"></i></button>
            <?php if (can('add', $module)): ?>
            <button id="btn_new" class="btn btn-sm btn-success" title="New" data-toggle="tooltip">
                <i class="ace-icon fa fa-plus bigger-110"></i></button>
            <?php endif; ?>
        </span>
    </div>
</h1>
```

## 2. Page script file (`app/Views/<module>/script/<module>.js`)

IIFE using `window.App` from `core.js`:
`{ BASE_URL, api, can, escapeHtml, notify, disableBtn, enableBtn, showModalError, hideModalError }`.
Keep `parents.js`'s structure: `buildExportButtons()`, `customizePdf()`, `reloadTable()`,
`loadTable()` / `runQuickSearch()` / `runAdvanceSearch()`, `populateTable()`, save/edit/delete handlers,
and one `$(...)` init block that wires ALL events **once** (never bind `shown.bs.modal` inside a click
handler — it stacks).

## 3. DataTable

- Markup: `table#tbl_data.table.table-bordered.table-hover.table-striped.table-fixed-header`
  with `<thead class="header">` and a placeholder row `<td align="center" colspan="N">Use search button to display record</td>`.
  (`table-fixed-header.css/.js` are loaded globally in `layouts/partials`; init `$('.table-fixed-header').fixedHeader()` lives in `script.php`.)
- Columns: `OPTION | <ENTITY> NAME | DESCRIPTION | ICON | ORDER` (adjust per module).
- **Client-side** data loading (no serverSide/ajax). Rows are passed as a `dataSet` array:

```js
table = $('#tbl_data').DataTable({
    destroy: true,
    bAutoWidth: false,
    aoColumns: [{ bSortable: false, className: 'text-center' }, null, null, null, null],
    data: dataSet,
    aaSorting: []
});
```

- Do NOT use the shared `createDataTable()` from `core.js` on these pages — build the table locally
  (keeps export-tool placement and `aoColumns` config per module).
- After render: `$('#lbl_count').text(rows.length)` and
  `$('#lbl_result_info').text(rows.length + ' record(s)')`.

## 4. Export tools (`.tableTools-container` in the table-header bar)

Buttons are created per render and moved into the bar. **Empty the container first** —
`table.destroy()` does not remove the previous button group (duplicate/leak bug):

```js
$('.tableTools-container').empty();
// ... DataTable init ...
$.fn.dataTable.Buttons.defaults.dom.container.className = 'dt-buttons btn-overlap btn-group btn-overlap';
const buttonsInst = new $.fn.dataTable.Buttons(table, { buttons: buildExportButtons() });
buttonsInst.container().appendTo($('.tableTools-container'));
```

Button set (icon-only, `btn btn-white btn-primary btn-bold`, all with
`exportOptions: { columns: [1..N] }` to skip the OPTION column):
`copy` (fa-copy pink) · `csv` (fa-file-excel-o green) · `excel` (fa-file-excel-o green) ·
`pdf` (fa-file-pdf-o red, §8) · `print` (fa-print grey). No pdfMake-less `pdf`, no Flash buttons.

### Corporate PDF (`customize: customizePdf`) — **default for all modules**

**Do not hand-roll header/footer per module.** Call the shared helper from `core.js`:

```js
const customizePdf = (doc) => {
    window.App.applyCorporatePdf(doc, {
        title: 'Bank',                 // becomes "<Title> LIST"
        fallbackTitle: 'Bank',
        widths: ['18%', '22%', '22%', '18%', '20%']  // data-col widths (no # col)
    });
};
```

`window.App.applyCorporatePdf(doc, opts)` (implemented in `core.js`) always produces:

- **`doc.header` (every page):** company **logo** (left, ~48px) + company **name** (16pt bold `#2c5aa0`)
  + **address** + **phone** (`company_contact`, 8pt `#555`) + blue rule.
- **Content:** centered `<TITLE> LIST` (14pt bold blue) + `Generated: <date>` (9pt `#666`),
  grey info box `#f5f5f5` (Prepared By / Total Records), then the data table.
  Timestamp format is **`yyyy-mm-dd H:i:s`** (e.g. `2026-12-22 21:55:03`).
- **Row numbers:** the PDF table always has a leading **`#` column** (header `#`, then `1..N`).
  This is **PDF-only** — do **not** add a `#` column to the HTML DataTable and do **not**
  include it in `exportOptions.columns`.
- **Footer:** grey rule + `Generated by <user> | <company> | <date>` left, `Page X of Y` right.

Brand data:

- `window.EXPORT_BRAND` is emitted once in `layouts/partials/script.php` from `sharedData()`
  (`company_name`, `company_address`, `company_contact`, `company_logo` → `/assets/images/company/<file>` URL).
- Per-page `window.EXPORT_INFO` still provides `page_name` + `username` (view `scripts` section).
- Logo preload: `window.App.preloadExportLogo()` runs on ready and fills `window.EXPORT_LOGO_DATA`
  (PNG data URL for pdfMake 0.1.x `doc.images` / inline `image`). Missing logo → header without image.

## 5. Action buttons (OPTION column)

Icon-on-button, `data-id` + tooltip; one delegated handler each in the init block:

```js
const isInactive = row.status_id == 1 || row.deleted_at;
if (isInactive) {
    can('modify') && /* btn_activate fa-check, title=Activate */;
} else {
    can('modify') && /* btn_edit fa-pencil */;
    can('delete') && /* btn_delete fa-times-circle */;
}
```

- Edit → `GET <module>/{id}` → fill `#modal_modify` → `POST <module>/{id}`.
- Delete → open `#modal_delete` (required `#delete_reason`) → `POST <module>/delete/{id}` with `reason`.
- Activate → `bootbox.confirm` (plain function) → `POST <module>/activate/{id}`.
- **Delete callback must be a plain function** (bootbox 4 + jQuery 2 rejects `async`).
- Delete endpoints must refuse when child rows exist (no FK on `modules.parent_id`).

## 6. Quick search

- `#txt_search` + `#btn_search` ("Go!") in the page-header input-group; Enter (`e.which === 13`) also fires.
- Sends only `search` to `GET <module>/search` → LIKE on name OR description.
- **Independent of advanced search** (hidden advanced filters must NOT leak into Go!).

## 7. Advance search

- `#btn_asearch` (fa-search-plus) opens `#modal_asearch` (view partial `<module>/modal_asearch.php`).
- Modal: `#form_asearch` with one input per filter field (`#name_asearch`, `#description_asearch` …),
  footer `#btn_asearch_start` (btn-info, fa-check "Search") + Cancel.
- Submit sends **only** the non-empty field values to the same `GET <module>/search` endpoint;
  server ANDs them (per-field `LIKE` in the model). Enter in a field submits.
- Error display uses the project convention compatible with helpers:
  `<div class="alert alert-danger modal_error hidden"></div>` +
  `showModalError('#modal_asearch', msg)` / `hideModalError(...)`.
  (NOT agl's `display:none` + `.modal_error_msg` markup.)

## 8. New entry

- `#btn_new` in the search bar (btn-success, fa-plus), gated by PHP `can('add', $module)`.
- Open the modal **from JS** (`$('#modal_new').modal('show')` after `$('#form_new')[0].reset()` +
  `hideModalError`) — do not use `data-toggle="modal"` on the button: it collides with
  `data-toggle="tooltip"` (duplicate attribute; first one wins).
- Save: `api.post(BASE_URL + '/<module>', $('#form_new').serialize())` → on success
  `notify('success', …)` + `loadTable()`, else `showModalError`.

## 9. Backend contract

- JSON: `respondOk($data, $msg)` → `{success:true, message, data}` /
  `respondError($msg)` → `{success:false, message}` (BaseController).
- `search()`: reads GET `search`, `name`, `description` → `Model::search($q, $filters)`
  (`$q` = LIKE name OR description; `$filters` = AND-ed per-field LIKEs; `orderBy sort_order DESC`).
- Routes (inside the `auth` filter group):

```php
$routes->get('parents/search', 'ParentController::search');
$routes->post('parents', 'ParentController::create');
$routes->get('parents/(:num)', 'ParentController::read/$1');
$routes->post('parents/(:num)', 'ParentController::update/$1');
$routes->post('parents/delete/(:num)', 'ParentController::delete/$1');   // delete = POST, 3 segments
$routes->post('parents/activate/(:num)', 'ParentController::activate/$1');
```

- Permissions gate everything: `can('add'|'modify'|'delete', $this->moduleSlug)` server-side,
  `can('add'|'modify'|'delete')` client-side. Permission names come from the `permissions` table
  (seeded: Add, Modify, Delete, Sendback, Audit, Activate, Print, Generate, Export).
- `delete()` requires POST `reason`; sets `status_id=1`, `deleted_reason`, `deleted_by`, `deleted_at`.
- `activate()` (gated by `can('modify')`) sets `status_id=2` and clears `deleted_*`.

## 10. Shared infrastructure — rules & gotchas

| Topic | Rule |
|---|---|
| DB audit pattern | Entity tables: `created_by/updated_by/deleted_by`, `created_at/updated_at/deleted_at` (**DATETIME**, not TIMESTAMP), `deleted_reason`, `status_id` → `<table>_statuses`. Stamp with `audit_user_id()`. |
| Status tables | `parent_statuses` / `module_statuses` / … : `1=INACTIVE`, `2=ACTIVE`. (`user_statuses` is `1=ACTIVE`, `2=INACTIVE`.) Lists join `status_name` and show a STATUS badge. |
| Soft delete + Activate | `useSoftDeletes`; search uses `withDeleted()` so inactive rows stay listed. Delete = reason modal; Activate = confirm modal. |
| DataTable edit | After Modify save, update **only that row** via `table.row($tr).data(buildRow(row)).draw(false)` (keep paging/filter). Full `loadTable()` only for create / delete / activate / search. |
| `core.js` `can()` | `data-permissions` is a **name list** (`["add","modify"]`); `core.js` normalizes it to a map. Do not change the shape without updating both. |
| Tooltips | jQuery UI loads AFTER Bootstrap and hijacks `$.fn.tooltip`. `script.php` keeps Bootstrap's as `.tooltip()` (what the Ace theme + this spec expect) and stores jQuery UI's as `.uiTooltip()`. Do not reorder/remove that shim. |
| JSZip | `buttons.html5` (Buttons 1.1.2, 2015) calls `zip.generate({type:'blob'})` = **JSZip 2.x API**. `jszip.min.js` must stay on **2.x** (2.6.1). Upgrading to 3.x silently breaks Excel export. |
| pdfMake | The same `buttons.html5` calls `createPdf(doc).getBuffer(cb)` = **pdfMake 0.1.x API**. Keep `pdfmake.min.js` + `vfs_fonts.min.js` on **0.1.x** (0.1.66). pdfMake 0.2.x breaks it silently. |
| Obfuscated builds | Page scripts live in `app/Views/<module>/script/<module>.js`. Run `npm run build` (or `node build-js.js`) to obfuscate into `public/assets/js/app/<name>.js`. `js_app_url()` serves the public build in production and the readable source (`/app-js/<name>.js`) in development. **Do not enable `selfDefending` / `controlFlowFlattening` / `deadCodeInjection`** — they break jQuery 2 ready (`Invalid array length`). |
| Version / changelog | After `git tag vX.Y.Z`, run `npm run version:write` (or `npm run release:prepare`). App Settings reads `writable/version.json` + first section of `CHANGELOG.md`. Keep changelog curated; do not expose raw `git log` in the UI. |
| Messaging | `send_email($to, $subject, $html)` / `send_sms($to, $message)` (`messaging_helper`). `$to` may be a string or array. Config from App Settings (SMTP / TextBee). Return `{success, message}`. |
| Chosen selects | Every `<select class="form-control">` uses Chosen (`window.App.initChosen()` in `core.js`). After `.val()` / `form.reset()`, call `initChosen(modal)` so the widget refreshes. |
| bootbox | v4.4.0: confirm callbacks must be plain functions (no `async`). `users.js` has the `bootbox.confirm` precedent. |
| Exports | Always set `exportOptions: { columns: [...] }` excluding the OPTION column. Include STATUS. PDF uses `applyCorporatePdf` (logo + name + phone + address + `#` row numbers). |

## 11. New-module checklist

1. Status table migration + seed (`<table>_statuses`: 1=INACTIVE, 2=ACTIVE) and entity migration with full audit columns + `status_id` default 2.
2. Model: `$useSoftDeletes`, `search()` with `withDeleted()` + `status_name` join.
3. `app/Views/<module>/index.php` — §1 structure + **STATUS** column (same chrome as `modules/index.php`).
4. `app/Views/<module>/modal_asearch.php`, `modal_delete.php` (required reason) + new/modify modals.
5. `app/Views/<module>/script/<module>.js` — copy `parents.js`/`modules.js`; status badge, delete-reason modal, Activate, Chosen on selects; `npm run build`.
6. Controller: `index()`, `search()`, `create()`, `read()`, `update()`, `delete()` (reason + child guard + audit stamp), `activate()`.
7. Routes: search/create/read/update/delete/activate as in §9.
8. Verify: search, delete (reason) → INACTIVE + Activate → ACTIVE, exports include STATUS, dropdowns are Chosen.

> Reference UIs: `modules`, `permissions`, `roles` share the full list lifecycle. `parents` matches except extra ICON/ORDER columns.
