<!-- MODIFY MODAL -->
<div id="modal_modify" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title text-warning bigger">
                <i class="fa fa-pencil"></i>
                Modify GST Type
            </h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger modal_error hidden"></div>
                <form id="form_modify">
                    <input type="hidden" id="txt_modify_id" name="id" />
                    <div class="form-group">
                        <label>GST Code</label>
                        <input type="text" class="form-control" name="gst_code" id="txt_modify_gst_code" required />
                    </div>
                    <div class="form-group">
                        <label>GST Type</label>
                        <input type="text" class="form-control" name="gst_type" id="txt_modify_gst_type" required />
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary btn_save_modify">
                    <i class="ace-icon fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
