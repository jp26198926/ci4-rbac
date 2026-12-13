<!-- NEW MODAL -->
<div id="modal_new" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title text-primary bigger">
                <i class="fa fa-plus"></i>
                New Module
            </h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger modal_error hidden"></div>
                <form id="form_new">
                    <div class="form-group">
                        <label>Module Name (slug)</label>
                        <input type="text" class="form-control" name="name" id="txt_new_name" placeholder="lowercase_letters_numbers" required />
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" class="form-control" name="description" id="txt_new_description" required />
                    </div>
                    <div class="form-group">
                        <label>Parent</label>
                        <select class="form-control" name="parent_id" id="txt_new_parent_id" required>
                            <option value="">-- Select Parent --</option>
                            <?php foreach (($parents ?? []) as $p): ?>
                            <option value="<?= esc($p->id) ?>"><?= esc($p->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Order</label>
                        <input type="number" class="form-control" name="sort_order" id="txt_new_sort_order" value="1" />
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary btn_save_new">
                    <i class="ace-icon fa fa-check"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
