<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1><?= esc($page_name) ?>
        <small><i class="ace-icon fa fa-angle-double-right"></i> manage <?= esc($page_name) ?></small>
    </h1>
</div>

<div class="row">
    <div class="col-xs-12">
        <div class="clearfix">
            <div class="pull-right tableTools-container"></div>
        </div>
        <div class="table-header">
            Results for "<?= esc($page_name) ?>"
            <?php if (can('add', $module)): ?>
            <div class="pull-right">
                <button class="btn btn-xs btn-primary btn-new" data-toggle="modal" data-target="#modal_new">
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
                        <th>ICON</th>
                        <th>ORDER</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<?= view('parents/modal_new') ?>
<?= view('parents/modal_modify') ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= js_app_url('parents') ?>"></script>
<?= $this->endSection() ?>
