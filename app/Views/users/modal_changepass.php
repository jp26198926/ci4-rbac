<div id="modal_changepass" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">
                    <i class="ace-icon fa fa-lock"></i> Change Password
                    <small id="changepass_username"></small>
                </h4>
            </div>
            <form id="form_changepass" method="post" action="<?= base_url('users/password') ?>">
                <div class="modal-body">
                    <input type="hidden" id="changepass_id" name="id" />
                    <div class="form-group">
                        <label for="changepass_password">New Password</label>
                        <input type="password" class="form-control" id="changepass_password" name="password" required placeholder="Enter new password" />
                    </div>
                    <div class="form-group">
                        <label for="changepass_repassword">Re-enter Password</label>
                        <input type="password" class="form-control" id="changepass_repassword" name="repassword" required placeholder="Re-enter new password" />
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
