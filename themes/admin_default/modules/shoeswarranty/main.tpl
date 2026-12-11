<!-- BEGIN: main -->
<div class="row" style="margin-bottom: 15px;">
    <div class="col-sm-4">
        <div class="panel panel-primary" style="margin-bottom: 0;">
            <div class="panel-body text-center">
                <h3 style="margin: 0 0 5px;">{STAT_TOTAL}</h3>
                <span class="text-muted">Tổng số thẻ bảo hành</span>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="panel panel-success" style="margin-bottom: 0;">
            <div class="panel-body text-center">
                <h3 style="margin: 0 0 5px; color: #3c763d;">{STAT_ACTIVE}</h3>
                <span class="text-muted">Thẻ đang còn hạn</span>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="panel panel-warning" style="margin-bottom: 0;">
            <div class="panel-body text-center">
                <h3 style="margin: 0 0 5px; color: #8a6d3b;">{STAT_PENDING_REQ}</h3>
                <a href="{REQUESTS_URL}">Yêu cầu Đổi Size / BH chờ duyệt &rarr;</a>
            </div>
        </div>
    </div>
</div>

<!-- BEGIN: error -->
<div class="alert alert-danger">{ERROR}</div>
<!-- END: error -->

<!-- BEGIN: success -->
<div class="alert alert-success">{SUCCESS}</div>
<!-- END: success -->

<div class="panel panel-default">
    <div class="panel-heading"><strong><i class="fa fa-plus-circle"></i> {FORM_TITLE}</strong></div>
    <div class="panel-body">
        <form action="{FORM_ACTION}" method="post">
            <input type="hidden" name="checkss" value="{CHECKSS}">
            <input type="hidden" name="id" value="{FORM.id}">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>{LANG.order_code}</label>
                        <input type="text" name="order_code" value="{FORM.order_code}" class="form-control" placeholder="VD: DH2026001">
                    </div>
                </div>
                <div class="col-sm-5">
                    <div class="form-group">
                        <label>{LANG.product_title} <span class="text-danger">*</span></label>
                        <input type="text" name="product_title" value="{FORM.product_title}" list="shop-products-list" class="form-control" placeholder="Nhập hoặc chọn tên đôi giày..." required>
                        <datalist id="shop-products-list">
                            <!-- BEGIN: shop_product -->
                            <option value="{SHOP_PRODUCT_TITLE}">
                            <!-- END: shop_product -->
                        </datalist>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group">
                        <label>{LANG.shoe_size}</label>
                        <input type="text" name="shoe_size" value="{FORM.shoe_size}" class="form-control" placeholder="38 - 43">
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group">
                        <label>Thời hạn (tháng)</label>
                        <input type="number" name="warranty_months" value="{FORM.warranty_months}" min="1" max="60" class="form-control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>{LANG.customer_name} <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" value="{FORM.customer_name}" class="form-control" required>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>{LANG.customer_phone} <span class="text-danger">*</span></label>
                        <input type="text" name="customer_phone" value="{FORM.customer_phone}" class="form-control" required>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group">
                        <label>{LANG.status}</label>
                        <select name="status" class="form-control">
                            <option value="1" {FORM.status_1}>{LANG.status_active}</option>
                            <option value="0" {FORM.status_0}>{LANG.status_revoked}</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>{LANG.note}</label>
                        <input type="text" name="note" value="{FORM.note}" class="form-control" placeholder="Ghi chú tình trạng ban đầu...">
                    </div>
                </div>
            </div>
            <button type="submit" name="save_card" value="1" class="btn btn-primary"><i class="fa fa-save"></i> {LANG.save}</button>
            <!-- BEGIN: cancel_edit -->
            <a href="{FORM_ACTION}" class="btn btn-default">Hủy sửa</a>
            <!-- END: cancel_edit -->
        </form>
    </div>
</div>

<div class="well well-sm">
    <form action="{NV_BASE_ADMINURL}index.php" method="get" class="form-inline">
        <input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}">
        <input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}">
        <div class="form-group">
            <input type="text" name="q" value="{Q}" class="form-control" style="min-width: 280px;" placeholder="Tìm mã thẻ, mã đơn, SĐT, tên khách...">
        </div>
        <div class="form-group">
            <select name="filter_status" class="form-control">
                <!-- BEGIN: filter_status -->
                <option value="{FILTER.key}" {FILTER.selected}>{FILTER.title}</option>
                <!-- END: filter_status -->
            </select>
        </div>
        <button type="submit" class="btn btn-info"><i class="fa fa-search"></i> {LANG.search}</button>
        <a href="{FORM_ACTION}" class="btn btn-default">Đặt lại</a>
    </form>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover">
        <thead>
            <tr>
                <th>{LANG.warranty_code}</th>
                <th>{LANG.order_code}</th>
                <th>{LANG.product_title}</th>
                <th>{LANG.customer_name}</th>
                <th class="text-center">Thời hạn BH</th>
                <th class="text-center">{LANG.status}</th>
                <th class="text-center">YC</th>
                <th class="text-center" style="width: 130px;">{LANG.actions}</th>
            </tr>
        </thead>
        <tbody>
            <!-- BEGIN: row -->
            <tr>
                <td><strong>{ROW.warranty_code}</strong></td>
                <td>{ROW.order_code}</td>
                <td>
                    {ROW.product_title}<br>
                    <small class="text-muted">Size: <strong>{ROW.shoe_size}</strong></small>
                </td>
                <td>
                    {ROW.customer_name}<br>
                    <small class="text-muted"><i class="fa fa-phone"></i> {ROW.customer_phone}</small>
                </td>
                <td class="text-center">
                    <small>{ROW.start_time} &rarr;<br><strong>{ROW.expire_time}</strong></small>
                </td>
                <td class="text-center">{ROW.status_label}</td>
                <td class="text-center"><span class="badge">{ROW.total_requests}</span></td>
                <td class="text-center">
                    <a href="{ROW.edit_url}" class="btn btn-xs btn-default"><i class="fa fa-edit"></i> Sửa</a>
                    <a href="{ROW.delete_url}" class="btn btn-xs btn-danger" onclick="return confirm('{LANG.delete_confirm}');"><i class="fa fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <!-- END: row -->
            <!-- BEGIN: empty -->
            <tr>
                <td colspan="8" class="text-center text-muted">Chưa có thẻ bảo hành nào. Hãy cấp thẻ thủ công ở trên hoặc đặt hàng từ Module Shops (sau khi gắn Plugin ở Day 10).</td>
            </tr>
            <!-- END: empty -->
        </tbody>
    </table>
</div>

<!-- BEGIN: generate_page -->
<div class="text-center">{GENERATE_PAGE}</div>
<!-- END: generate_page -->
<!-- END: main -->