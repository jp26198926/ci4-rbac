# CI4-RBAC — Creating a New Module

Step-by-step guide to add a new feature module to this CodeIgniter 4 RBAC project.

---

## Naming Conventions

| Thing | Convention | Example |
|---|---|---|
| Database table | Plural, snake_case | `products`, `stock_moves` |
| Model class | Singular, PascalCase + `Model` | `ProductModel`, `StockMoveModel` |
| Controller class | Singular, PascalCase + `Controller` | `ProductController` |
| View folder | Plural, snake_case | `app/Views/products/` |
| JS module | Same as view folder | `app/Views/products/script/products.js` |
| Status lookup table | `<table>_statuses` | `product_statuses` |
| Module slug (URL + RBAC) | Plural, snake_case, matches URL | `products` |
| Migration class | `Create` + Singular PascalCase | `CreateProducts` |
| Seeder class | Singular PascalCase + `Seeder` | `ProductSeeder` |

**The module slug is load-bearing.** It must match:
- The URL route (`/products`)
- The `modules.name` value in the database
- The `data-module` attribute on `<body>`

---

## Database Pattern (all entity tables)

Every entity table uses the same audit + status + soft-delete shape. Use **`DATETIME`** (not `TIMESTAMP`) for audit timestamps.

### Required columns

| Column | Type | Notes |
|---|---|---|
| `created_at` | `DATETIME` NULL | CI4 `$useTimestamps` |
| `updated_at` | `DATETIME` NULL | CI4 `$useTimestamps` |
| `deleted_at` | `DATETIME` NULL | Soft delete |
| `created_by` | `INT` UNSIGNED 0 | `audit_user_id()` |
| `updated_by` | `INT` UNSIGNED 0 | `audit_user_id()` |
| `deleted_by` | `INT` UNSIGNED 0 | Set on delete, cleared on activate |
| `deleted_reason` | `TEXT` NULL | Required reason from delete modal |
| `status_id` | `INT` UNSIGNED default `2` | FK → `<table>_statuses.id` |

### Status lookup (`parent_statuses`, `module_statuses`, `product_statuses`, …)

```
id  name
1   INACTIVE
2   ACTIVE
```

- **`status_id = 2` (ACTIVE)** → show Edit + Delete
- **`status_id = 1` (INACTIVE)** / soft-deleted → show Activate
- Delete sets `status_id = 1`, `deleted_at`, `deleted_reason`, `deleted_by`
- Activate sets `status_id = 2`, clears `deleted_at` / `deleted_reason` / `deleted_by`
- List/search must **include** soft-deleted rows (`withDeleted()`) so Activate is reachable

> `user_statuses` is the exception: `1 = ACTIVE`, `2 = INACTIVE`.

### Process flow (Create → Delete → Activate)

```
CREATE   → status_id=2 (ACTIVE), created_by/updated_by = audit_user_id()
EDIT     → updated_by = audit_user_id()
DELETE   → modal (required reason) → status_id=1, deleted_reason, deleted_by, deleted_at
ACTIVATE → confirm modal → status_id=2, clear deleted_* fields
```

PHP helper: `audit_user_id()` in `app/Helpers/rbac_helper.php` (session `user_id`).

---

## Files to Create (Overview)

```
app/
├── Database/
│   ├── Migrations/
│   │   └── 2026-07-01-000010_CreateProducts.php     ← table schema
│   └── Seeds/
│       └── ProductSeeder.php                         ← optional seed data
├── Controllers/
│   └── ProductController.php                         ← hybrid API + view
├── Models/
│   └── ProductModel.php                              ← Eloquent-style model
└── Views/
    └── products/
        ├── index.php                                 ← grid page
        ├── modal_new.php                             ← create form modal
        ├── modal_modify.php                          ← edit form modal
        └── script/
            └── products.js                           ← ES6 CRUD logic (source)

public/assets/js/app/
└── products.js                                       ← obfuscated build output

app/Config/
└── Routes.php                                        ← add routes
```

---

## Step-by-Step Process

### 1. Database Migration

Create **status lookup** + **entity table** migrations.

**A. `CreateProductStatuses.php`** (same shape as `CreateParentStatuses` / `CreateModuleStatuses`):

```php
$this->forge->addField([
    'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
    'name'           => ['type' => 'VARCHAR', 'constraint' => 20],
    'created_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
    'updated_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
    'deleted_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
    'created_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
    'updated_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
    'deleted_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
    'deleted_reason' => ['type' => 'TEXT', 'null' => true, 'default' => null],
]);
$this->forge->addKey('id', true);
$this->forge->addUniqueKey('name');
$this->forge->createTable('product_statuses');
```

Seed `1 = INACTIVE`, `2 = ACTIVE` (copy `ParentStatusSeeder`).

**B. `CreateProducts.php`** (standard entity audit block):

```php
$this->forge->addField([
    'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
    'name'           => ['type' => 'VARCHAR', 'constraint' => 100],
    'description'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
    'price'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
    'status_id'      => ['type' => 'INT', 'unsigned' => true, 'default' => 2],
    'created_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
    'updated_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
    'deleted_at'     => ['type' => 'DATETIME', 'null' => true, 'default' => null],
    'created_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
    'updated_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
    'deleted_by'     => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'default' => 0],
    'deleted_reason' => ['type' => 'TEXT', 'null' => true, 'default' => null],
]);
$this->forge->addKey('id', true);
$this->forge->addUniqueKey('name');
$this->forge->addKey('status_id');
$this->forge->createTable('products');
```

**Use `DATETIME`, never `TIMESTAMP`, for audit fields.**

Run it:
```bash
php spark migrate
```

---

### 2. Seed Data (optional)

Create `app/Database/Seeds/ProductSeeder.php`:

```php
<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('products')->insertBatch([
            ['name' => 'Product A', 'description' => 'First product', 'price' => 10.00],
            ['name' => 'Product B', 'description' => 'Second product', 'price' => 20.00],
        ]);
    }
}
```

Register it in `app/Database/Seeds/DatabaseSeeder.php`:
```php
$this->call(ProductSeeder::class);
```

Run it:
```bash
php spark db:seed DatabaseSeeder
```

---

### 3. Register the Module in the RBAC Menu

Insert into `parents` (sidebar group) and `modules` (menu item) tables. The `modules.name` value **must** match your URL slug.

```sql
-- If the parent group doesn't exist yet:
INSERT INTO parents (name, description, icon, sort_order)
VALUES ('Inventory', 'Inventory', 'fa-box', 50);

-- Register the module (module name = URL slug):
INSERT INTO modules (name, description, parent_id)
VALUES ('products', 'Product', <parent_id>);

-- Grant permissions to Administrator (role_id = 1):
INSERT INTO role_permissions (role_id, module_id, permission_id)
SELECT 1, m.id, p.id
FROM modules m, permissions p
WHERE m.name = 'products';
```

Or via a seeder.

---

### 4. Model

Create `app/Models/ProductModel.php`:

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $useAutoIncrement = true;
    protected $returnType    = 'object';
    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';
    protected $allowedFields = [
        'name', 'description', 'price', 'status_id', 'deleted_reason',
        'created_by', 'updated_by', 'deleted_by',
    ];
    protected $useTimestamps = true;

    public function search(string $q = '', array $filters = [])
    {
        $builder = $this->withDeleted()->builder(); // include soft-deleted for Activate
        $builder->select('products.*, product_statuses.name AS status_name');
        $builder->join('product_statuses', 'product_statuses.id = products.status_id', 'left');
        if ($q !== '') {
            $builder->groupStart()
                ->like('products.name', $q)
                ->orLike('products.description', $q)
                ->groupEnd();
        }
        return $builder->orderBy('products.name')->get()->getResult();
    }
}
```

**Key points:**
- `returnType = 'object'` — stdClass rows
- `useTimestamps = true` — auto `created_at` / `updated_at`
- `useSoftDeletes = true` + `deleted_at`
- `search()` uses **`withDeleted()`** and joins `<table>_statuses` → `status_name`
- Stamp `created_by` / `updated_by` / `deleted_by` via `audit_user_id()` in the controller

---

### 5. Controller

Create `app/Controllers/ProductController.php`:

```php
<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProductController extends BaseController
{
    protected $moduleSlug = 'products';    // MUST match modules.name

    public function index()
    {
        return $this->renderPage('products/index', [
            'page_name'         => 'Product',
            'parent_menu'       => 'Inventory',     // matches parents.name
            'module'            => $this->moduleSlug,
            'module_permission' => $this->session->get('module_permission')[$this->moduleSlug] ?? [],
        ]);
    }

    public function search()
    {
        $model = new ProductModel();
        $q = $this->request->getGet('search') ?? '';
        return $this->respondOk($model->search($q));
    }

    public function create()
    {
        if (!can('add', $this->moduleSlug)) return $this->denyAccess();

        $model = new ProductModel();
        $rules = [
            'name'  => 'required|max_length[100]|is_unique[products.name]',
            'price' => 'numeric',
        ];
        if (!$this->validate($rules)) {
            return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        }

        $model->insert([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description') ?? '',
            'price'       => (float) ($this->request->getPost('price') ?? 0),
            'status_id'   => (int) ($this->request->getPost('status_id') ?? 1),
        ]);

        return $this->respondOk(null, 'Successfully Saved!');
    }

    public function read($id)
    {
        $model = new ProductModel();
        $row = $model->find($id);
        if (!$row) return $this->respondError('Error: Record not found.');
        return $this->respondOk($row);
    }

    public function update($id)
    {
        if (!can('modify', $this->moduleSlug)) return $this->denyAccess();

        $model = new ProductModel();
        $rules = [
            'name'  => "required|max_length[100]|is_unique[products.name,id,{$id}]",
            'price' => 'numeric',
        ];
        if (!$this->validate($rules)) {
            return $this->respondError('Error: ' . strip_tags($this->validator->listErrors(' ')));
        }

        $model->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description') ?? '',
            'price'       => (float) ($this->request->getPost('price') ?? 0),
            'status_id'   => (int) ($this->request->getPost('status_id') ?? 1),
        ]);

        return $this->respondOk(null, 'Successfully Saved!');
    }
}
```

**Hybrid API + View pattern:**
- `index()` → always returns HTML (Ace Admin layout)
- `search()`, `create()`, `read()`, `update()` → always return JSON
- No separate API controller needed

**Standard methods per CRUD module:**

| Method | HTTP | Purpose | Returns |
|---|---|---|---|
| `index()` | GET | Render the page | HTML |
| `search()` | GET | List rows (`?search=`) | JSON |
| `create()` | POST | Insert new row | JSON |
| `read($id)` | GET | Fetch single row | JSON |
| `update($id)` | POST | Update existing row | JSON |

---

### 6. Routes

Add to `app/Config/Routes.php` **inside the auth group**:

```php
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // ... existing routes ...

    // Products
    $routes->get('products',           'ProductController::index');
    $routes->get('products/search',    'ProductController::search');
    $routes->post('products',          'ProductController::create');
    $routes->get('products/(:num)',    'ProductController::read/$1');
    $routes->post('products/(:num)',   'ProductController::update/$1');
});
```

**Route pattern:**

| Route | Method | Handler |
|---|---|---|
| `GET /{slug}` | index | Render page |
| `GET /{slug}/search` | search | JSON list |
| `POST /{slug}` | create | JSON insert |
| `GET /{slug}/(:num)` | read | JSON single |
| `POST /{slug}/(:num)` | update | JSON update |

---

### 7. Views

#### `app/Views/products/index.php`

```php
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1><?= esc($page_name) ?>
        <small><i class="ace-icon fa fa-angle-double-right"></i> manage <?= esc($page_name) ?></small>
    </h1>
</div>

<div class="row">
    <div class="col-xs-12">
        <div class="table-header">
            Results for "<?= esc($page_name) ?>"
            <?php if (can('add', $module)): ?>
            <div class="pull-right">
                <button class="btn btn-xs btn-primary" data-toggle="modal" data-target="#modal_new">
                    <i class="ace-icon fa fa-plus bigger-110"></i> New
                </button>
            </div>
            <?php endif; ?>
        </div>
        <div>
            <table id="tbl_data" class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>OPTION</th>
                        <th>NAME</th>
                        <th>DESCRIPTION</th>
                        <th>PRICE</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<?= view('products/modal_new') ?>
<?= view('products/modal_modify') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= js_app_url('products') ?>"></script>
<?= $this->endSection() ?>
```

#### `app/Views/products/modal_new.php`

```php
<div id="modal_new" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">New Product</h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger modal_error hidden"></div>
                <form id="form_new">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" id="txt_new_name" required />
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="description" id="txt_new_description"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" class="form-control" name="price" id="txt_new_price" step="0.01" value="0" />
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary btn_save_new">
                    <i class="ace-icon fa fa-check"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
```

#### `app/Views/products/modal_modify.php`

Same as `modal_new.php` but with `id="modal_modify"`, `id="form_modify"`, hidden `id` field, and `btn_save_modify` button.

---

### 8. JavaScript Module

Create `app/Views/products/script/products.js`:

```js
(() => {
    'use strict';

    const { BASE_URL, can, escapeHtml, api, notify, createDataTable, showModalError, hideModalError } = window.App;
    let table;

    const loadTable = async () => {
        const res = await api.get(`${BASE_URL}/products/search`, {
            search: document.getElementById('txt_search')?.value || ''
        });
        if (!res.success) { bootbox.alert(res.message); return; }
        populateTable(res.data);
    };

    const populateTable = (data) => {
        if (table) table.destroy();
        const rows = data.map((row) => `
            <tr>
                <td class="center">
                    ${can('modify') ? `<button class="btn btn-xs btn-info btn-edit" data-id="${row.id}">
                        <i class="ace-icon fa fa-pencil bigger-110"></i>
                    </button>` : ''}
                </td>
                <td>${escapeHtml(row.name)}</td>
                <td>${escapeHtml(row.description)}</td>
                <td>${escapeHtml(row.price)}</td>
            </tr>
        `).join('');
        document.querySelector('#tbl_data tbody').innerHTML = rows;
        table = createDataTable('#tbl_data');
    };

    const handleSaveNew = async () => {
        const $btn = $('.btn_save_new');
        $btn.prop('disabled', true);
        try {
            const res = await api.post(`${BASE_URL}/products`, $('#form_new').serialize());
            $btn.prop('disabled', false);
            if (res.success) {
                $('#modal_new').modal('hide');
                $('#form_new')[0].reset();
                notify('success', res.message);
                loadTable();
            } else {
                showModalError('#modal_new', res.message);
            }
        } catch {
            $btn.prop('disabled', false);
            bootbox.alert('Error: Critical Error Encountered!');
        }
    };

    const handleEdit = async (e) => {
        const id = e.currentTarget.dataset.id;
        const res = await api.get(`${BASE_URL}/products/${id}`);
        if (!res.success) { bootbox.alert(res.message); return; }
        const d = res.data;
        $('#txt_modify_id').val(d.id);
        $('#txt_modify_name').val(d.name);
        $('#txt_modify_description').val(d.description);
        $('#txt_modify_price').val(d.price);
        hideModalError('#modal_modify');
        $('#modal_modify').modal('show');
    };

    const handleSaveModify = async () => {
        const $btn = $('.btn_save_modify');
        $btn.prop('disabled', true);
        const id = $('#txt_modify_id').val();
        try {
            const res = await api.post(`${BASE_URL}/products/${id}`, $('#form_modify').serialize());
            $btn.prop('disabled', false);
            if (res.success) {
                $('#modal_modify').modal('hide');
                notify('success', res.message);
                loadTable();
            } else {
                showModalError('#modal_modify', res.message);
            }
        } catch {
            $btn.prop('disabled', false);
            bootbox.alert('Error: Critical Error Encountered!');
        }
    };

    $(() => {
        loadTable();
        $(document).on('click', '.btn_save_new', handleSaveNew);
        $(document).on('click', '.btn-edit', handleEdit);
        $(document).on('click', '.btn_save_modify', handleSaveModify);
    });

})();
```

**JS conventions:**
- Wrap in IIFE with `'use strict'`
- Destructure `window.App` at the top
- Use `const`/`let`, arrow functions, template literals, `async/await`
- Permission gates via `can('modify')` (not PHP)
- URLs built from `BASE_URL` (no full URLs in source)

After creating the JS file, generate the obfuscated build:
```bash
npm run build
# same as: node build-js.js
```

This writes the obfuscated output to `public/assets/js/app/products.js` (same filename).
Edit the source under `app/Views/<module>/script/`, then re-run the build.

### npm scripts

| Script | Command | Purpose |
|---|---|---|
| `npm run build` | `node build-js.js` | Obfuscate page scripts into `public/assets/js/app/` |
| `npm run version:write` | `node scripts/write-version.js` | Write `writable/version.json` from the latest git tag (`vX.Y.Z`) + short commit |
| `npm run release:prepare` | version:write + build | Tag, then run this before deploy |

App Settings → **App** tab shows the version/build from `writable/version.json` and “What’s new” from the first section of `CHANGELOG.md`. Keep `CHANGELOG.md` curated; do not expose raw `git log` in production.

---

## Quick Reference Checklist

- [ ] Status migration + seed (`product_statuses`: 1=INACTIVE, 2=ACTIVE)
- [ ] Entity migration with full audit columns + `status_id` default 2
- [ ] Model (`ProductModel`) soft-delete + `withDeleted()` search + `status_name` join
- [ ] Controller: create/update stamp `audit_user_id()`; `delete()` requires reason; `activate()` clears deleted_*
- [ ] Routes: `products/delete/(:num)`, `products/activate/(:num)` (POST)
- [ ] Views: `index.php` (STATUS column), `modal_new`, `modal_modify`, `modal_asearch`, `modal_delete`
- [ ] JS: `app/Views/products/script/products.js` (status badge, delete-reason modal, activate)
- [ ] `node build-js.js` to obfuscate into `public/assets/js/app/`
- [ ] Module registered in `modules` (name = URL slug)
- [ ] Parent registered in `parents` (if new group)
- [ ] Permissions granted in `role_permissions` for admin role
- [ ] Test: create → delete (reason) → Activate → search/export

---

## URL ↔ Module Slug Mapping

| URL | `modules.name` | `parent_menu` |
|---|---|---|
| `/dashboard` | `dashboard` | Dashboard |
| `/parents` | `parents` | Administration |
| `/modules` | `modules` | Administration |
| `/permissions` | `permissions` | Administration |
| `/roles` | `roles` | Administration |
| `/users` | `users` | Administration |
| `/app_settings` | `app_settings` | Maintenance |
| `/products` | `products` | Inventory |

---

## Permission System

Permissions are stored in the `permissions` table and granted per role per module via `role_permissions`:

```
role_permissions: role_id × module_id × permission_id
```

| Permission | Gate in Controller | Gate in View |
|---|---|---|
| `add` | `can('add', $moduleSlug)` in `create()` | `can('add', $module)` around New button |
| `modify` | `can('modify', $moduleSlug)` in `update()` | `can('modify')` around edit buttons in JS |
| `delete` | `can('delete', $moduleSlug)` in `delete()` | `can('delete')` in JS |

Role ID 1 (Administrator) bypasses all checks automatically.

---

## Architecture Notes

- **Hybrid controllers** — one controller serves both HTML views and JSON API via content negotiation
- **JSON response format** — `{ success: bool, message: string, data: ... }`
- **External JS** — no inline `<script>` in views; page logic lives in `app/Views/<module>/script/<module>.js`
- **Obfuscated in production** — `npm run build` writes obfuscated output to `public/assets/js/app/`. `js_app_url()` serves that build in production, and the readable source via `AppJsController` in development.
- **Version / changelog** — `npm run version:write` after tagging; App tab reads `writable/version.json` + `CHANGELOG.md` (never raw git history on the server).
- **DB audit pattern** — every entity table has `created_by/updated_by/deleted_by` + `created_at/updated_at/deleted_at` (`DATETIME`) + `deleted_reason` + `status_id` → `<table>_statuses`
- **Soft delete + Activate** — delete requires a reason modal; inactive rows stay listed and can be activated
- **DataTable edit = single row update** — after a successful Modify save, update only that row (`table.row($tr).data(...).draw(false)`); do not reload the whole grid. Create / Delete / Activate still call `loadTable()`.
- **Messaging helpers** — `send_email($to, $subject, $html)` and `send_sms($to, $message)` in `app/Helpers/messaging_helper.php`. `$to` is a string or array of recipients. Uses App Settings SMTP / TextBee.
- **Chosen selects** — every `<select class="form-control">` is initialized with Chosen via `window.App.initChosen()` (core.js). After setting values or resetting a form, call `initChosen(modal)` or `trigger('chosen:updated')`.
- **Secrets masked** — password/API key fields show placeholder, never echo plaintext
- **Ace Admin** — Bootstrap 3 + jQuery 2.1.4 + FontAwesome 4.5 layout
