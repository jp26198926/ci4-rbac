<!-- basic scripts -->
<script src="<?= asset_url('js/jquery-2.1.4.min.js') ?>"></script>
<script>
if ('ontouchstart' in document.documentElement) document.write("<script src='<?= asset_url('js/jquery.mobile.custom.min.js') ?>'>" + "<" + "/script>");
</script>
<script src="<?= asset_url('js/popper.min.js') ?>"></script>
<script src="<?= asset_url('js/bootstrap.min.js') ?>"></script>

<!-- page specific plugin scripts -->
<script src="<?= asset_url('js/jquery-ui.min.js') ?>"></script>
<script src="<?= asset_url('js/bootbox.js') ?>"></script>
<script src="<?= asset_url('js/chosen.jquery.min.js') ?>"></script>
<script src="<?= asset_url('js/jquery.gritter.min.js') ?>"></script>
<script src="<?= asset_url('js/moment.min.js') ?>"></script>
<script src="<?= asset_url('js/jquery.validate.min.js') ?>"></script>
<script src="<?= asset_url('js/signature_pad.min.js') ?>"></script>

<!-- dataTables -->
<script src="<?= asset_url('js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= asset_url('js/jquery.dataTables.bootstrap.min.js') ?>"></script>
<script src="<?= asset_url('js/dataTables.buttons.min.js') ?>"></script>
<script src="<?= asset_url('js/buttons.html5.min.js') ?>"></script>
<script src="<?= asset_url('js/buttons.print.min.js') ?>"></script>
<script src="<?= asset_url('js/buttons.colVis.min.js') ?>"></script>
<script src="<?= asset_url('js/dataTables.select.min.js') ?>"></script>

<!-- ace scripts -->
<script src="<?= asset_url('js/ace-elements.min.js') ?>"></script>
<script src="<?= asset_url('js/ace.min.js') ?>"></script>

<!-- app core (shared utilities) -->
<script src="<?= js_app_url('core') ?>"></script>
