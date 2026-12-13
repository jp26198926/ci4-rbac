<!-- MY PROFILE MODAL -->
<div id="modal_profile" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title"><i class="ace-icon fa fa-user"></i> My Profile</h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger modal_error hidden"></div>
                <form id="form_profile">
                    <input type="hidden" id="profile_id" name="id" />
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label text-muted">Username</label>
                                <p class="form-control-static"><strong id="profile_username"></strong></p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label text-muted">Full Name</label>
                                <p class="form-control-static"><strong id="profile_fullname"></strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label text-muted">Email</label>
                                <p class="form-control-static"><strong id="profile_email"></strong></p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label text-muted">Department</label>
                                <p class="form-control-static"><strong id="profile_department"></strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label text-muted">Role</label>
                                <p class="form-control-static"><strong id="profile_role"></strong></p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label text-muted">Status</label>
                                <p class="form-control-static"><strong id="profile_status"></strong></p>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label text-muted">Signature</label>
                        <input type="hidden" id="profile_signature_data" name="signature_data" />
                        <div id="signature-pad-profile" class="signature-pad-wrap" style="position:relative; border:1px solid #ccc; background:#fff; width:100%; height:120px; min-width:200px; min-height:80px; max-width:100%; overflow:hidden;">
                            <canvas style="width:100%; height:100%; display:block;"></canvas>
                            <div class="signature-pad-resize" title="Drag to resize"
                                 style="position:absolute; right:0; bottom:0; width:14px; height:14px; cursor:nwse-resize; background:linear-gradient(135deg,transparent 50%,#999 50%); z-index:2;"></div>
                        </div>
                        <div style="margin-top:5px;">
                            <input type="file" id="profile_signature_upload" accept="image/*" class="hidden" />
                            <button type="button" class="btn btn-xs btn-default btn-upload-sig-profile">
                                <i class="ace-icon fa fa-upload"></i> Upload
                            </button>
                            <button type="button" class="btn btn-xs btn-default btn-clear-sig-profile">
                                <i class="ace-icon fa fa-undo"></i> Clear Signature
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-sm btn-primary btn_save_profile">
                    <i class="ace-icon fa fa-save"></i> Save Signature
                </button>
            </div>
        </div>
    </div>
</div>
