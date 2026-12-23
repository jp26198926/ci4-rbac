<!-- DELETE MODAL (reason) -->
<div id="modal_delete" class="modal fade" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button>
            <h4 class="modal-title red bigger">
                <i class="ace-icon fa fa-trash"></i>
                Delete Product
            </h4>
        </div>
        <div class="modal-body">
            <div class="alert alert-danger modal_error hidden"></div>
            <form id="form_delete">
                <input type="hidden" id="delete_id" name="id" />
                <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label text-muted">Code</label>
                            <p class="form-control-static"><strong id="delete_code"></strong></p>
                        </div>                    
                    </div>

                    <div class="col-sm-8">
                        <div class="form-group">
                            <label class="control-label text-muted">Name</label>
                            <p class="form-control-static"><strong id="delete_name"></strong></p>
                        </div>
                    </div>
                </div>                
                
                <div class="form-group">
                    <label for="delete_reason">Reason <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="reason" id="delete_reason" rows="3" required></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm btn-danger" id="btn_delete_confirm"><i class="ace-icon fa fa-trash"></i> Delete</button>
        </div>
    </div></div>
</div>
