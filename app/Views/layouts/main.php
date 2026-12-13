<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?= esc($app_title ?? '') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?= view('layouts/partials/style') ?>
</head>
<body class="no-skin"
      data-base-url="<?= base_url() ?>"
      data-module="<?= esc($module ?? '') ?>"
      data-permissions='<?= json_encode($module_permission ?? []) ?>'>
    <?= view('layouts/partials/header') ?>

    <div class="main-container ace-save-state" id="main-container">
        <script type="text/javascript">try{ace.settings.loadState('main-container')}catch(e){}</script>

        <?= view('layouts/partials/sidebar') ?>

        <div class="main-content">
            <div class="main-content-inner">
                <div class="page-content">
                    <?= view('layouts/partials/ace_settings') ?>

                    <div class="row">
                        <div class="col-xs-12">
                            <!-- PAGE CONTENT -->
                            <?= $this->renderSection('content') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?= view('layouts/partials/footer') ?>
        <?= view('layouts/partials/loading') ?>
        <?= view('layouts/partials/modal_view') ?>
        <?= view('layouts/partials/modal_profile') ?>
        <?= view('layouts/partials/modal_profile_password') ?>

        <a href="#" id="btn-scroll-up" class="btn-scroll-up btn btn-sm btn-inverse">
            <i class="ace-icon fa fa-angle-double-up icon-only bigger-110"></i>
        </a>
    </div>

    <?= view('layouts/partials/script') ?>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
