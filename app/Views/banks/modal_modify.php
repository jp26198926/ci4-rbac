<!-- MODIFY MODAL -->
<div id="modal_modify" class="modal fade" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button>
            <h4 class="modal-title text-warning bigger">
                <i class="fa fa-pencil"></i>
                Modify Bank
            </h4>
        </div>
        <div class="modal-body">
            <div class="alert alert-danger modal_error hidden"></div>
            <form id="form_modify">
                <input type="hidden" id="txt_modify_id" name="id" />
                <div class="form-group">
                    <label>Alias</label>
                    <input type="text" class="form-control" name="alias" id="txt_modify_alias" required />
                </div>
                <div class="form-group">
                    <label>Account Name</label>
                    <input type="text" class="form-control" name="account_name" id="txt_modify_account_name" required />
                </div>
                <div class="form-group">
                    <label>Account Number</label>
                    <input type="text" class="form-control" name="account_number" id="txt_modify_account_number" required />
                </div>
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" class="form-control" name="bank_name" id="txt_modify_bank_name" required />
                </div>
                <div class="form-group">
                    <label>BSB No</label>
                    <input type="text" class="form-control" name="bsb_no" id="txt_modify_bsb_no" />
                </div>
                <div class="form-group">
                    <label>SWIFT Code</label>
                    <input type="text" class="form-control" name="swift_code" id="txt_modify_swift_code" />
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm btn-primary btn_save_modify"><i class="ace-icon fa fa-save"></i> Save</button>
        </div>
    </div></div>
</div>
