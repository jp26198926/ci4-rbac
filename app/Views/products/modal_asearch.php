<!-- ADVANCE SEARCH MODAL -->
<div id="modal_asearch" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-md"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button>
            <h4 class="modal-title blue bigger">
                <i class="fa fa-search-plus fa-fw"></i>
                Advance Search
            </h4></div>
        <div class="modal-body">
            <div class="alert alert-danger modal_error hidden"></div>
            <form id="form_asearch">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="code_asearch">Code</label>
                            <input type="text" class="form-control" name="code" id="code_asearch" />
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="name_asearch">Name</label>
                            <input type="text" class="form-control" name="name" id="name_asearch" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="category_id_asearch">Category</label>
                            <select class="form-control" name="category_id" id="category_id_asearch">
                                <option value="">-- All --</option>
                                <?php foreach (($categories ?? []) as $c): ?>
                                <option value="<?= (int) $c->id ?>"><?= esc($c->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="uom_id_asearch">UOM</label>
                            <select class="form-control" name="uom_id" id="uom_id_asearch">
                                <option value="">-- All --</option>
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
                            <label for="gst_type_id_asearch">GST Type</label>
                            <select class="form-control" name="gst_type_id" id="gst_type_id_asearch">
                                <option value="">-- All --</option>
                                <?php foreach (($gst_types ?? []) as $g): ?>
                                <option value="<?= (int) $g->id ?>"><?= esc($g->gst_type) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="status_id_asearch">Status</label>
                            <select class="form-control" name="status_id" id="status_id_asearch">
                                <option value="">-- All --</option>
                                <option value="2">ACTIVE</option>
                                <option value="1">INACTIVE</option>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm btn-info" id="btn_asearch_start"><i class="ace-icon fa fa-check"></i> Search</button>
        </div>
    </div></div>
</div>
