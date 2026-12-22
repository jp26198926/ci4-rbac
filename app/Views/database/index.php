<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <h1><?= esc(ucwords($parent_menu ?? '')) ?>
        <small>
            <i class="ace-icon fa fa-angle-double-right"></i>
            <?= esc($page_name) ?>
        </small>
    </h1>
</div>

<div class="row">
    <!-- Backup -->
    <div class="col-xs-12 col-md-6">
        <div class="widget-box">
            <div class="widget-header">
                <h4 class="widget-title"><i class="ace-icon fa fa-download"></i> Backup</h4>
                <div class="widget-toolbar">
                    <?php if (can('add', $module) || can('modify', $module)): ?>
                    <button type="button" class="btn btn-xs btn-success btn-backup">
                        <i class="ace-icon fa fa-plus"></i> Create Backup
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="widget-body" style="padding:2em;">
                <div class="widget-main no-padding">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>File</th>
                                    <th class="text-right">Size</th>
                                    <th>Created</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($backups)): ?>
                                <tr><td colspan="4" class="text-center">No backups yet</td></tr>
                                <?php else: ?>
                                    <?php foreach ($backups as $b): ?>
                                    <tr>
                                        <td><?= esc($b['name']) ?></td>
                                        <td class="text-right"><?= number_format($b['size'] / 1024, 1) ?> KB</td>
                                        <td><?= esc($b['created_at']) ?></td>
                                        <td class="text-center">
                                            <a class="btn btn-xs btn-info" href="<?= base_url('database/backup/' . rawurlencode($b['name'])) ?>" title="Download">
                                                <i class="ace-icon fa fa-download"></i>
                                            </a>
                                            <?php if (can('delete', $module)): ?>
                                            <button type="button" class="btn btn-xs btn-danger btn-del-backup" data-name="<?= esc($b['name']) ?>" title="Delete">
                                                <i class="ace-icon fa fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Restore -->
    <div class="col-xs-12 col-md-6">
        <div class="widget-box">
            <div class="widget-header">
                <h4 class="widget-title"><i class="ace-icon fa fa-upload"></i> Restore</h4>
            </div>
            <div class="widget-body" style="padding:2em;">
                <div class="widget-main">
                    <p class="text-danger">
                        <i class="ace-icon fa fa-exclamation-triangle"></i>
                        Restoring will overwrite tables in the SQL file. Use a backup first.
                    </p>
                    <div class="form-group">
                        <label for="sql_file">SQL file (.sql)</label>
                        <input type="file" id="sql_file" name="sql_file" accept=".sql,text/plain" />
                    </div>
                    <button type="button" class="btn btn-sm btn-warning btn-restore">
                        <i class="ace-icon fa fa-upload"></i> Restore Database
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Clear records -->
<div class="row">
    <div class="col-xs-12">
        <div class="widget-box">
            <div class="widget-header">
                <h4 class="widget-title"><i class="ace-icon fa fa-eraser"></i> Clear Records (Truncate)</h4>
                <div class="widget-toolbar">
                    <button type="button" class="btn btn-xs btn-default btn-select-all">Select all</button>
                    <button type="button" class="btn btn-xs btn-default btn-select-none">None</button>
                    <?php if (can('delete', $module)): ?>
                    <button type="button" class="btn btn-xs btn-danger btn-truncate">
                        <i class="ace-icon fa fa-trash"></i> Truncate selected
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="widget-body" style="padding:2em;">
                <div class="widget-main">
                    <div class="row">
                        <?php foreach (($tables ?? []) as $t): ?>
                        <div class="col-xs-6 col-sm-4 col-md-3">
                            <label class="block">
                                <input type="checkbox" class="ace table-check" value="<?= esc($t) ?>" />
                                <span class="lbl"> <?= esc($t) ?></span>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('database/modal_truncate') ?>
<?= view('database/modal_restore') ?>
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
<script src="<?= js_app_url('database') ?>"></script>
<?= $this->endSection() ?>
