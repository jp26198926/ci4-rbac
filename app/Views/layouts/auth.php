<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?= esc($app_title ?? 'Login') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?= view('layouts/partials/style') ?>
</head>
<body class="login-layout" data-base-url="<?= base_url() ?>">
    <div class="main-container">
        <div class="main-content">
            <div class="row">
                <div class="col-sm-10 col-sm-offset-1">
                    <div class="login-container">
                        <div class="center">
                            <h1>
                                <i class="ace-icon fa fa-leaf green"></i>
                                <!-- <span class="red"><?= esc($app_code ?? '') ?></span> -->
                                <span class="white" id="id-text2"><?= esc($app_name ?? '') ?></span>
                            </h1>
                            <h4 class="blue" id="id-company-text">&copy; <?= esc($company_name ?? '') ?></h4>
                        </div>

                        <div class="space-6"></div>

                        <div class="position-relative">
                            <?= $this->renderSection('content') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= view('layouts/partials/script') ?>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
