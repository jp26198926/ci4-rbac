<!-- CLONE ROLE MODAL -->
<div id="modal_clone" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title text-warning bigger">
                <i class="ace-icon fa fa-clone"></i>
                Clone Role
            </h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger modal_error hidden"></div>
                <form id="form_clone">
                    <input type="hidden" id="clone_id" name="id" />
                    <div class="form-group">
                        <label>Source Role</label>
                        <p class="form-control-static"><strong id="clone_source_name"></strong></p>
                    </div>
                    <div class="form-group">
                        <label for="clone_name">New Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="clone_name" name="name" maxlength="100" required
                               placeholder="Enter new role name" />
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary" id="btn_clone_confirm">
                    <i class="ace-icon fa fa-clone"></i> Clone
                </button>
            </div>
        </div>
    </div>
</div>
