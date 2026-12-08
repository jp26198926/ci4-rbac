<div id="modal_modify" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">
                    <i class="ace-icon fa fa-pencil"></i> Modify User
                </h4>
            </div>
            <form id="form_modify" method="post" action="">
                <div class="modal-body">
                    <input type="hidden" id="modify_id" name="id" />
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="modify_username">Username</label>
                                <input type="text" class="form-control" id="modify_username" name="username" maxlength="50" required placeholder="Enter username" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="modify_email">Email</label>
                                <input type="email" class="form-control" id="modify_email" name="email" maxlength="100" placeholder="Enter email" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="modify_fname">First Name</label>
                                <input type="text" class="form-control" id="modify_fname" name="fname" maxlength="50" required placeholder="Enter first name" />
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="modify_mname">Middle Name</label>
                                <input type="text" class="form-control" id="modify_mname" name="mname" maxlength="50" placeholder="Enter middle name" />
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="modify_lname">Last Name</label>
                                <input type="text" class="form-control" id="modify_lname" name="lname" maxlength="50" required placeholder="Enter last name" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="modify_position">Position</label>
                                <input type="text" class="form-control" id="modify_position" name="position" maxlength="50" placeholder="Enter position" />
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="modify_role_id">Role</label>
                                <select class="form-control" id="modify_role_id" name="role_id" required>
                                    <option value="">-- Select Role --</option>
                                    <?php foreach (($all_roles ?? []) as $r): ?>
                                    <option value="<?= (int) $r->id ?>"><?= esc($r->name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="modify_signature_data">Signature</label>
                        <textarea class="form-control" id="modify_signature_data" name="signature_data" rows="3" placeholder="Signature (optional)"></textarea>
                        <p class="help-block">Draw signature pad below or paste data URL.</p>
                        <div id="signature-pad-modify" style="border:1px solid #ccc; background:#fff;">
                            <canvas width="400" height="120" style="width:100%; height:120px;"></canvas>
                        </div>
                        <button type="button" class="btn btn-xs btn-default btn-clear-sig-modify" style="margin-top:5px;">
                            <i class="ace-icon fa fa-undo"></i> Clear Signature
                        </button>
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
