<!-- NEW MODAL -->
<div id="modal_new" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title text-primary bigger">
                <i class="fa fa-plus"></i>
                New Payment Method
            </h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger modal_error hidden"></div>
                <form id="form_new">
                    <div class="form-group">
                        <label>Code</label>
                        <input type="text" class="form-control" name="code" id="txt_new_code" required />
                    </div>
                    <div class="form-group">
                        <label>Method</label>
                        <input type="text" class="form-control" name="method" id="txt_new_method" required />
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" class="form-control" name="description" id="txt_new_description" required />
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary btn_save_new">
                    <i class="ace-icon fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
