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
| Module slug (URL + RBAC) | Plural, snake_case, matches URL | `products` |
| Migration class | `Create` + Singular PascalCase | `CreateProducts` |
| Seeder class | Singular PascalCase + `Seeder` | `ProductSeeder` |

**The module slug is load-bearing.** It must match:
- The URL route (`/products`)
- The `modules.name` value in the database
- The `data-module` attribute on `<body>`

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

Create `app/Database/Migrations/2026-07-01-000010_CreateProducts.php`:

```php
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProducts extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'price'       => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'status_id'   => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('products');
    }

    public function down()
    {
        $this->forge->dropTable('products');
    }
}
```

**Migration file naming:** `YYYY-MM-DD-NNNNNN_CreateTableName.php` (sequential numbering).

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
    protected $returnType    = 'object';        // stdClass rows
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'description', 'price', 'status_id'];
    protected $useTimestamps = true;            // auto created_at / updated_at

    public function search(string $q = '')
    {
        $builder = $this->builder();
        if ($q !== '') {
            $builder->groupStart()
                ->like('name', $q)
                ->orLike('description', $q)
                ->groupEnd();
        }
        return $builder->orderBy('name')->get()->getResult();
    }
}
```

**Key points:**
- `returnType = 'object'` — all rows returned as `stdClass`
- `useTimestamps = true` — auto-manages `created_at` / `updated_at`
- `search()` method — called by the controller's `search()` endpoint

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
node build-js.js
```

This writes the obfuscated output to `public/assets/js/app/products.js` (same filename).
Edit the source under `app/Views/<module>/script/`, then re-run the build.

---

## Quick Reference Checklist

- [ ] Migration created + `php spark migrate`
- [ ] Model created (`app/Models/ProductModel.php`)
- [ ] Controller created (`app/Controllers/ProductController.php`)
- [ ] Routes added to `app/Config/Routes.php` (inside auth group)
- [ ] Views created (`app/Views/products/index.php` + modals)
- [ ] JS module created (`app/Views/products/script/products.js`)
- [ ] Module registered in `modules` table (name = URL slug)
- [ ] Parent registered in `parents` table (if new group)
- [ ] Permissions granted in `role_permissions` for admin role
- [ ] `node build-js.js` to obfuscate into `public/assets/js/app/`
- [ ] Test: login → sidebar shows module → search/create/edit works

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
- **Obfuscated in production** — `node build-js.js` writes obfuscated output to `public/assets/js/app/`. `js_app_url()` serves that build in production, and the readable source via `AppJsController` in development.
- **Secrets masked** — password/API key fields show placeholder, never echo plaintext
- **Ace Admin** — Bootstrap 3 + jQuery 2.1.4 + FontAwesome 4.5 layout
