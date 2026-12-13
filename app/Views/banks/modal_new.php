<!-- NEW MODAL -->
<div id="modal_new" class="modal fade" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button>
            <h4 class="modal-title text-primary bigger">
                <i class="fa fa-plus"></i>
                New Bank
            </h4></div>
        <div class="modal-body">
            <div class="alert alert-danger modal_error hidden"></div>
            <form id="form_new">
                <div class="form-group">
                    <label>Alias</label>
                    <input type="text" class="form-control" name="alias" id="txt_new_alias" required />
                </div>
                <div class="form-group">
                    <label>Account Name</label>
                    <input type="text" class="form-control" name="account_name" id="txt_new_account_name" required />
                </div>
                <div class="form-group">
                    <label>Account Number</label>
                    <input type="text" class="form-control" name="account_number" id="txt_new_account_number" required />
                </div>
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" class="form-control" name="bank_name" id="txt_new_bank_name" required />
                </div>
                <div class="form-group">
                    <label>BSB No</label>
                    <input type="text" class="form-control" name="bsb_no" id="txt_new_bsb_no" />
                </div>
                <div class="form-group">
                    <label>SWIFT Code</label>
                    <input type="text" class="form-control" name="swift_code" id="txt_new_swift_code" />
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm btn-primary btn_save_new"><i class="ace-icon fa fa-save"></i> Save</button>
        </div>
    </div></div>
</div>
