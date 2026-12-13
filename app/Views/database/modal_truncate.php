<!-- TRUNCATE CONFIRM -->
<div id="modal_truncate" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title red bigger"><i class="ace-icon fa fa-trash"></i> Truncate Tables</h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger modal_error hidden"></div>
                <p>Permanently delete <strong id="truncate_count">0</strong> table(s):</p>
                <ul id="truncate_list"></ul>
                <p class="text-danger">This cannot be undone. Type <strong>TRUNCATE</strong> to confirm.</p>
                <input type="text" class="form-control" id="truncate_confirm_text" placeholder="TRUNCATE" autocomplete="off" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-danger" id="btn_truncate_confirm">
                    <i class="ace-icon fa fa-trash"></i> Truncate
                </button>
            </div>
        </div>
    </div>
</div>
