<!-- NEW MODAL -->
<div id="modal_new" class="modal fade" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button>
            <h4 class="modal-title text-primary bigger">
                <i class="fa fa-plus"></i>
                New Supplier
            </h4></div>
        <div class="modal-body">
            <div class="alert alert-danger modal_error hidden"></div>
            <form id="form_new">
                    <div class="form-group">
                        <label>Code</label>
                        <input type="text" class="form-control" name="code" id="txt_new_code" />
                    </div>
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" id="txt_new_name" required />
                    </div>
                    <div class="form-group">
                        <label>Contact Person</label>
                        <input type="text" class="form-control" name="contact_person" id="txt_new_contact_person" />
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" class="form-control" name="phone" id="txt_new_phone" />
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" id="txt_new_email" />
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="form-control" name="address" id="txt_new_address" />
                    </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm btn-primary btn_save_new"><i class="ace-icon fa fa-save"></i> Save</button>
        </div>
    </div></div>
</div>
