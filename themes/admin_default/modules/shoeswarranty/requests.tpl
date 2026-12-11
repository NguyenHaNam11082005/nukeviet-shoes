<!-- BEGIN: main -->
<!-- BEGIN: success -->
<div class="alert alert-success">{SUCCESS}</div>
<!-- END: success -->

<!-- BEGIN: process_box -->
<div class="panel panel-info">
    <div class="panel-heading"><strong><i class="fa fa-check-square-o"></i> Xử lý yêu cầu #{PROC.id} — Thẻ {PROC.warranty_code}</strong></div>
    <div class="panel-body">
        <div class="row" style="margin-bottom: 12px;">
            <div class="col-sm-6">
                <p><strong>Khách hàng:</strong> {PROC.customer_name} ({PROC.customer_phone})</p>
                <p><strong>Sản phẩm:</strong> {PROC.product_title}</p>
            </div>
            <div class="col-sm-6">
                <p><strong>Loại yêu cầu:</strong> {PROC.type_text}</p>
                <p><strong>Lý do khách gửi:</strong> {PROC.reason}</p>
            </div>
        </div>
        <form action="{FORM_ACTION}" method="post">
            <input type="hidden" name="checkss" value="{CHECKSS}">
            <input type="hidden" name="req_id" value="{PROC.id}">
            <div class="row">
                <div class="col-sm-4">
                    <div class="form-group">
                        <label>Cập nhật trạng thái</label>
                        <select name="status" class="form-control">
                            <option value="0" {PROC.st_0}>{LANG.req_status_0}</option>
                            <option value="1" {PROC.st_1}>{LANG.req_status_1}</option>
                            <option value="2" {PROC.st_2}>{LANG.req_status_2} (Tự cập nhật Size mới nếu đổi Size)</option>
                            <option value="3" {PROC.st_3}>{LANG.req_status_3}</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="form-group">
                        <label>Ghi chú phản hồi cho khách hàng</label>
                        <textarea name="admin_note" rows="2" class="form-control" placeholder="VD: Đã duyệt đổi sang Size 42, shop sẽ gọi xác nhận gửi ship...">{PROC.admin_note}</textarea>
                    </div>
                </div>
            </div>
            <button type="submit" name="update_request" value="1" class="btn btn-primary"><i class="fa fa-save"></i> Cập nhật yêu cầu</button>
            <a href="{FORM_ACTION}" class="btn btn-default">Đóng</a>
        </form>
    </div>
</div>
<!-- END: process_box -->

<div class="well well-sm">
    <form action="{NV_BASE_ADMINURL}index.php" method="get" class="form-inline">
        <input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}">
        <input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}">
        <input type="hidden" name="{NV_OP_VARIABLE}" value="requests">
        <div class="form-group">
            <input type="text" name="q" value="{Q}" class="form-control" style="min-width: 240px;" placeholder="Tìm mã thẻ, SĐT, lý do...">
        </div>
        <div class="form-group">
            <select name="filter_type" class="form-control">
                <!-- BEGIN: filter_type -->
                <option value="{FTYPE.key}" {FTYPE.selected}>{FTYPE.title}</option>
                <!-- END: filter_type -->
            </select>
        </div>
        <div class="form-group">
            <select name="filter_status" class="form-control">
                <!-- BEGIN: filter_status -->
                <option value="{FSTATUS.key}" {FSTATUS.selected}>{FSTATUS.title}</option>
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
                <th>#</th>
                <th>Thẻ / Sản phẩm</th>
                <th>Khách hàng</th>
                <th>Loại yêu cầu</th>
                <th>Lý do &amp; Phản hồi</th>
                <th class="text-center">{LANG.status}</th>
                <th class="text-center">Ngày gửi</th>
                <th class="text-center" style="width: 135px;">{LANG.actions}</th>
            </tr>
        </thead>
        <tbody>
            <!-- BEGIN: row -->
            <tr>
                <td>#{ROW.id}</td>
                <td>
                    <strong>{ROW.warranty_code}</strong><br>
                    <small>{ROW.product_title}</small>
                </td>
                <td>
                    {ROW.customer_name}<br>
                    <small class="text-muted">{ROW.customer_phone}</small>
                </td>
                <td>{ROW.type_badge}</td>
                <td>
                    <div>{ROW.reason}</div>
                    <div class="text-info" style="margin-top: 4px;"><small><strong>Admin:</strong> {ROW.admin_note}</small></div>
                </td>
                <td class="text-center">{ROW.status_badge}</td>
                <td class="text-center"><small>{ROW.created_at}</small></td>
                <td class="text-center">
                    <a href="{ROW.process_url}" class="btn btn-xs btn-primary"><i class="fa fa-check"></i> Xử lý</a>
                    <a href="{ROW.delete_url}" class="btn btn-xs btn-danger" onclick="return confirm('{LANG.delete_confirm}');"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
            <!-- END: row -->
            <!-- BEGIN: empty -->
            <tr>
                <td colspan="8" class="text-center text-muted">Chưa có yêu cầu Đổi Size hoặc Bảo hành nào.</td>
            </tr>
            <!-- END: empty -->
        </tbody>
    </table>
</div>

<!-- BEGIN: generate_page -->
<div class="text-center">{GENERATE_PAGE}</div>
<!-- END: generate_page -->
<!-- END: main -->