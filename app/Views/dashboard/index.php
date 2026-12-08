<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1>
        Dashboard
        <small>
            <i class="ace-icon fa fa-angle-double-right"></i>
            welcome
        </small>
    </h1>
</div>

<div class="row">
    <div class="col-sm-3">
        <div class="widget-box widget-color-blue">
            <div class="widget-header">
                <h4 class="widget-title lighter smaller">
                    <i class="ace-icon fa fa-users"></i>
                    Users
                </h4>
            </div>
            <div class="widget-body">
                <div class="widget-main center">
                    <h1 class="bigger-200"><?= esc($count_users ?? 0) ?></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="widget-box widget-color-green">
            <div class="widget-header">
                <h4 class="widget-title lighter smaller">
                    <i class="ace-icon fa fa-shield"></i>
                    Roles
                </h4>
            </div>
            <div class="widget-body">
                <div class="widget-main center">
                    <h1 class="bigger-200"><?= esc($count_roles ?? 0) ?></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="widget-box widget-color-orange">
            <div class="widget-header">
                <h4 class="widget-title lighter smaller">
                    <i class="ace-icon fa fa-puzzle-piece"></i>
                    Modules
                </h4>
            </div>
            <div class="widget-body">
                <div class="widget-main center">
                    <h1 class="bigger-200"><?= esc($count_modules ?? 0) ?></h1>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="widget-box widget-color-red">
            <div class="widget-header">
                <h4 class="widget-title lighter smaller">
                    <i class="ace-icon fa fa-folder-open"></i>
                    Parents
                </h4>
            </div>
            <div class="widget-body">
                <div class="widget-main center">
                    <h1 class="bigger-200"><?= esc($count_parents ?? 0) ?></h1>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
