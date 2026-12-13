<!-- CHANGE MY PASSWORD MODAL -->
<div id="modal_profile_password" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title"><i class="ace-icon fa fa-key"></i> Change Password</h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger modal_error hidden"></div>
                <form id="form_profile_password">
                    <div class="form-group">
                        <label for="profile_current_password">Current Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="profile_current_password" name="current_password" required autocomplete="current-password" />
                    </div>
                    <div class="form-group">
                        <label for="profile_password">New Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="profile_password" name="password" required minlength="6" autocomplete="new-password" />
                    </div>
                    <div class="form-group">
                        <label for="profile_repassword">Re-type New Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="profile_repassword" name="repassword" required minlength="6" autocomplete="new-password" />
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary btn_save_profile_password">
                    <i class="ace-icon fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
