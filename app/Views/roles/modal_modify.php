<div id="modal_modify" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title text-warning bigger">
                <i class="fa fa-pencil"></i>
                Modify Role
            </h4>
            </div>
            <form id="form_modify" method="post" action="">
                <div class="modal-body">
                    <input type="hidden" id="modify_id" name="id" />
                    <div class="form-group">
                        <label for="modify_name">Role Name</label>
                        <input type="text" class="form-control" id="modify_name" name="name" maxlength="100" required placeholder="Enter role name" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">
                        <i class="ace-icon fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="ace-icon fa fa-save"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
