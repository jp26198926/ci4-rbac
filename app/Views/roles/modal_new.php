<div id="modal_new" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title text-primary bigger">
                <i class="fa fa-plus"></i>
                New Role
            </h4>
            </div>
            <form id="form_new" method="post" action="<?= base_url('roles') ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="new_name">Role Name</label>
                        <input type="text" class="form-control" id="new_name" name="name" maxlength="100" required placeholder="Enter role name" />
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
