<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1><?= esc(ucwords($parent_menu ?? '')) ?>
        <small>
            <i class="ace-icon fa fa-angle-double-right"></i>
            <?= esc($page_name) ?>
            <span id="lbl_count" class="badge badge-warning">0</span>
        </small>

        <div class="input-group pull-right" style="width: 15em;">
            <input id="txt_search" class="form-control" type="text" placeholder="Search" />
            <span class="input-group-btn">
                <button id="btn_search" class="btn btn-sm btn-primary" type="button" title="Search" data-toggle="tooltip">
                    <i class="ace-icon fa fa-search bigger-110"></i>
                    Go!
                </button>

                <button id="btn_asearch" class="btn btn-sm btn-info" type="button" title="Advance Search" data-toggle="tooltip">
                    <i class="ace-icon fa fa-search-plus bigger-110"></i>
                </button>

                <?php if (can('add', $module)): ?>
                <button id="btn_new" class="btn btn-sm btn-success" type="button" title="New" data-toggle="tooltip">
                    <i class="ace-icon fa fa-plus bigger-110"></i>
                </button>
                <?php endif; ?>
            </span>
        </div>
    </h1>
</div>

<div class="row">
    <div class="col-xs-12">
        <div class="table-header clearfix">
            Result List <span id="lbl_result_info" class="badge badge-warning"></span>
            <div class="pull-right" style="padding-right: 0.5em; padding-top: 0.4em;">
                <div class="pull-right tableTools-container"></div>
            </div>
        </div>
        <div>
            <table id="tbl_data" class="table table-bordered table-hover table-striped table-fixed-header">
                <thead class="header">
                    <tr>
                        <th>OPTION</th>
                        <th>MODULE NAME</th>
                        <th>DESCRIPTION</th>
                        <th>PARENT</th>
                        <th>ORDER</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td align="center" colspan="6">Use search button to display record</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('modules/modal_new', ['parents' => $parents ?? []]) ?>
<?= view('modules/modal_modify', ['parents' => $parents ?? []]) ?>
<?= view('modules/modal_asearch') ?>
<?= view('modules/modal_delete') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    window.EXPORT_INFO = {
        company_name: <?= json_encode($company_name ?? '') ?>,
        company_address: <?= json_encode($company_address ?? '') ?>,
        company_contact: <?= json_encode($company_contact ?? '') ?>,
        page_name: <?= json_encode($page_name ?? '') ?>,
        username: <?= json_encode($username ?? '') ?>
    };
</script>
<script src="<?= js_app_url('modules') ?>"></script>
<?= $this->endSection() ?>
