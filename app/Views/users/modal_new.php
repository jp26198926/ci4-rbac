<div id="modal_new" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title text-primary bigger">
                <i class="fa fa-plus"></i>
                New User
            </h4>
            </div>
            <form id="form_new" method="post" action="<?= base_url('users') ?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="new_username">Username</label>
                                <input type="text" class="form-control" id="new_username" name="username" maxlength="50" required placeholder="Enter username" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="new_email">Email</label>
                                <input type="email" class="form-control" id="new_email" name="email" maxlength="100" placeholder="Enter email" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="new_password">Password</label>
                                <input type="password" class="form-control" id="new_password" name="password" required placeholder="Enter password" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="new_repassword">Re-enter Password</label>
                                <input type="password" class="form-control" id="new_repassword" name="repassword" required placeholder="Re-enter password" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="new_fname">First Name</label>
                                <input type="text" class="form-control" id="new_fname" name="fname" maxlength="50" required placeholder="Enter first name" />
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="new_mname">Middle Name</label>
                                <input type="text" class="form-control" id="new_mname" name="mname" maxlength="50" placeholder="Enter middle name" />
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="new_lname">Last Name</label>
                                <input type="text" class="form-control" id="new_lname" name="lname" maxlength="50" required placeholder="Enter last name" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="new_department_id">Department</label>
                                <select class="form-control" id="new_department_id" name="department_id">
                                    <option value="">-- Select Department --</option>
                                    <?php foreach (($all_departments ?? []) as $d): ?>
                                    <option value="<?= (int) $d->id ?>"><?= esc($d->name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="new_role_id">Role</label>
                                <select class="form-control" id="new_role_id" name="role_id" required>
                                    <option value="">-- Select Role --</option>
                                    <?php foreach (($all_roles ?? []) as $r): ?>
                                    <option value="<?= (int) $r->id ?>"><?= esc($r->name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Signature</label>
                        <input type="hidden" id="new_signature_data" name="signature_data" />
                        <div id="signature-pad-new" class="signature-pad-wrap" style="position:relative; border:1px solid #ccc; background:#fff; width:100%; height:120px; min-width:200px; min-height:80px; max-width:100%; overflow:hidden;">
                            <canvas style="width:100%; height:100%; display:block;"></canvas>
                            <div class="signature-pad-resize" title="Drag to resize"
                                 style="position:absolute; right:0; bottom:0; width:14px; height:14px; cursor:nwse-resize; background:linear-gradient(135deg,transparent 50%,#999 50%); z-index:2;"></div>
                        </div>
                        <div style="margin-top:5px;">
                            <input type="file" id="new_signature_upload" accept="image/*" class="hidden" />
                            <button type="button" class="btn btn-xs btn-default btn-upload-sig-new">
                                <i class="ace-icon fa fa-upload"></i> Upload
                            </button>
                            <button type="button" class="btn btn-xs btn-default btn-clear-sig-new">
                                <i class="ace-icon fa fa-undo"></i> Clear Signature
                            </button>
                        </div>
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
