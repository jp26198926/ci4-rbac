<!-- ADVANCE SEARCH MODAL -->
<div id="modal_asearch" class="modal fade" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><button type="button" class="close" data-dismiss="modal">×</button>
            <h4 class="modal-title blue bigger">
                <i class="fa fa-search-plus fa-fw"></i>
                Advance Search
            </h4></div>
        <div class="modal-body">
            <div class="alert alert-danger modal_error hidden"></div>
            <form id="form_asearch">
                <div class="form-group">
                    <label>Alias</label>
                    <input type="text" class="form-control" name="alias" id="alias_asearch" />
                </div>
                <div class="form-group">
                    <label>Account Name</label>
                    <input type="text" class="form-control" name="account_name" id="account_name_asearch" />
                </div>
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" class="form-control" name="bank_name" id="bank_name_asearch" />
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-sm" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm btn-info" id="btn_asearch_start"><i class="ace-icon fa fa-check"></i> Search</button>
        </div>
    </div></div>
</div>
