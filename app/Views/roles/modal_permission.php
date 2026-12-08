<div id="modal_permission" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">
                    <i class="ace-icon fa fa-key"></i> Role Permissions
                    <small id="perm_role_name"></small>
                </h4>
            </div>
            <div class="modal-body">
                <input type="hidden" id="perm_role_id" />

                <div class="row">
                    <div class="col-sm-5">
                        <div class="form-group">
                            <label for="perm_module_id">Module</label>
                            <select class="form-control" id="perm_module_id">
                                <option value="">-- Select Module --</option>
                                <?php foreach (($all_modules ?? []) as $m): ?>
                                <option value="<?= (int) $m->id ?>"><?= esc($m->description ?: $m->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="form-group">
                            <label for="perm_permission_id">Permission</label>
                            <select class="form-control" id="perm_permission_id">
                                <option value="">-- Select Permission --</option>
                                <?php foreach (($all_permissions ?? []) as $p): ?>
                                <option value="<?= (int) $p->id ?>"><?= esc($p->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label> </label>
                            <button type="button" class="btn btn-success btn-block" id="btn_add_perm">
                                <i class="ace-icon fa fa-plus"></i> Add
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tbl_perms" class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width:80px;">OPTION</th>
                                <th>MODULE</th>
                                <th>PERMISSION</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">
                    <i class="ace-icon fa fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>
