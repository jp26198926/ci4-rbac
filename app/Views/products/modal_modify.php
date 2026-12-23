<!-- MODIFY MODAL -->
<div id="modal_modify" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-md"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button>
            <h4 class="modal-title text-warning bigger">
                <i class="fa fa-pencil"></i>
                Modify Product
            </h4></div>
        <div class="modal-body">
            <div class="alert alert-danger modal_error hidden"></div>
            <form id="form_modify">
                <input type="hidden" id="txt_modify_id" name="id" />
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="txt_modify_code">Code</label>
                            <input type="text" class="form-control" name="code" id="txt_modify_code" maxlength="50" required />
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="txt_modify_name">Name</label>
                            <input type="text" class="form-control" name="name" id="txt_modify_name" maxlength="100" required />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="txt_modify_category_id">Category</label>
                            <select class="form-control" name="category_id" id="txt_modify_category_id" required>
                                <option value="">-- Select --</option>
                                <?php foreach (($categories ?? []) as $c): ?>
                                <option value="<?= (int) $c->id ?>"><?= esc($c->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="txt_modify_uom_id">UOM</label>
                            <select class="form-control" name="uom_id" id="txt_modify_uom_id" required>
                                <option value="">-- Select --</option>
                                <?php foreach (($uoms ?? []) as $u): ?>
                                <option value="<?= (int) $u->id ?>"><?= esc($u->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="txt_modify_gst_type_id">GST Type</label>
                            <select class="form-control" name="gst_type_id" id="txt_modify_gst_type_id" required>
                                <option value="">-- Select --</option>
                                <?php foreach (($gst_types ?? []) as $g): ?>
                                <option value="<?= (int) $g->id ?>"><?= esc($g->gst_type) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="txt_modify_price">Price</label>
                            <input type="number" step="0.0001" class="form-control text-center" name="price" id="txt_modify_price" />
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="txt_modify_reorder_level">Reorder Level</label>
                            <input type="number" step="0.0001" class="form-control text-center" name="reorder_level" id="txt_modify_reorder_level" />
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="txt_modify_description">Description</label>
                    <textarea class="form-control" name="description" id="txt_modify_description" rows="2"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm btn-primary btn_save_modify"><i class="ace-icon fa fa-save"></i> Save</button>
        </div>
    </div></div>
</div>
