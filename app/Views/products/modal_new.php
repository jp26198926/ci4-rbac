<!-- NEW MODAL -->
<div id="modal_new" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button>
            <h4 class="modal-title text-primary bigger">
                <i class="fa fa-plus"></i>
                New Product
            </h4></div>
        <div class="modal-body">
            <div class="alert alert-danger modal_error hidden"></div>
            <form id="form_new">
                    <div class="form-group">
                        <label>Code</label>
                        <input type="text" class="form-control" name="code" id="txt_new_code" maxlength="50" />
                    </div>
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" id="txt_new_name" maxlength="100" required />
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select class="form-control" name="category_id" id="txt_new_category_id">
                            <option value="">-- Select --</option>
                            <?php foreach (($categories ?? []) as $c): ?>
                            <option value="<?= (int) $c->id ?>"><?= esc($c->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>UOM</label>
                        <select class="form-control" name="uom_id" id="txt_new_uom_id">
                            <option value="">-- Select --</option>
                            <?php foreach (($uoms ?? []) as $u): ?>
                            <option value="<?= (int) $u->id ?>"><?= esc($u->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>GST Type</label>
                        <select class="form-control" name="gst_type_id" id="txt_new_gst_type_id">
                            <option value="">-- Select --</option>
                            <?php foreach (($gst_types ?? []) as $g): ?>
                            <option value="<?= (int) $g->id ?>"><?= esc($g->gst_type) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" step="0.0001" class="form-control" name="price" id="txt_new_price" />
                    </div>
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" step="0.0001" class="form-control" name="stock" id="txt_new_stock" />
                    </div>
                    <div class="form-group">
                        <label>Reorder Level</label>
                        <input type="number" step="0.0001" class="form-control" name="reorder_level" id="txt_new_reorder_level" />
                    </div>
                    <div class="form-group">
                        <label>Last Cost</label>
                        <input type="number" step="0.0001" class="form-control" name="last_cost" id="txt_new_last_cost" />
                    </div>
                    <div class="form-group">
                        <label>Avg Cost</label>
                        <input type="number" step="0.0001" class="form-control" name="avg_cost" id="txt_new_avg_cost" />
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="description" id="txt_new_description" rows="2"></textarea>
                    </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm btn-primary btn_save_new"><i class="ace-icon fa fa-save"></i> Save</button>
        </div>
    </div></div>
</div>
