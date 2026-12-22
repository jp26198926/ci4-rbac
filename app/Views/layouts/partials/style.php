<!-- bootstrap & fontawesome -->
<link rel="stylesheet" href="<?= asset_url('css/bootstrap.min.css') ?>" />
<link rel="stylesheet" href="<?= asset_url('font-awesome/4.5.0/css/font-awesome.min.css') ?>" />

<!-- page specific plugin styles -->
<link rel="stylesheet" href="<?= asset_url('css/jquery-ui.min.css') ?>" />
<link rel="stylesheet" href="<?= asset_url('css/chosen.min.css') ?>" />
<link rel="stylesheet" href="<?= asset_url('css/jquery.gritter.min.css') ?>" />
<link rel="stylesheet" href="<?= asset_url('css/table-fixed-header.css') ?>" />

<!-- text fonts -->
<link rel="stylesheet" href="<?= asset_url('css/fonts.googleapis.com.css') ?>" />

<!-- ace styles -->
<link rel="stylesheet" href="<?= asset_url('css/ace.min.css') ?>" class="ace-main-stylesheet" id="main-ace-style" />
<link rel="stylesheet" href="<?= asset_url('css/ace-skins.min.css') ?>" />
<link rel="stylesheet" href="<?= asset_url('css/ace-rtl.min.css') ?>" />

<!-- countdown style -->
<link rel="stylesheet" href="<?= asset_url('css/jquery.countdown.css') ?>" />

<!-- animate css -->
<link rel="stylesheet" href="<?= asset_url('css/animate.min.css') ?>" />

<!-- ace settings handler -->
<script src="<?= asset_url('js/ace-extra.min.js') ?>"></script>

<style>
@media (min-width: 768px) {
    .modal-xl {
        width: 95%;
        max-width: 1400px;
    }
}
.modal-body {
    padding: 2em;
}
.modal-body * {
    font-size: 98%;
}
.btn-file {
    position: relative;
    overflow: hidden;
}
.btn-file input[type=file] {
    position: absolute;
    top: 0;
    right: 0;
    min-width: 100%;
    min-height: 100%;
    font-size: 100px;
    text-align: right;
    filter: alpha(opacity=0);
    opacity: 0;
    cursor: inherit;
    display: block;
}
</style>
