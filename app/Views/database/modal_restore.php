<!-- RESTORE CONFIRM -->
<div id="modal_restore" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title orange bigger"><i class="ace-icon fa fa-upload"></i> Restore Database</h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger modal_error hidden"></div>
                <p>This will run SQL from your file and may <strong>overwrite existing data</strong>.</p>
                <p>File: <code id="restore_filename"></code></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-warning" id="btn_restore_confirm">
                    <i class="ace-icon fa fa-upload"></i> Restore
                </button>
            </div>
        </div>
    </div>
</div>
