<!-- BEGIN: main -->
<!-- BEGIN: success -->
<div class="alert alert-success">{SUCCESS}</div>
<!-- END: success -->

<div class="panel panel-default">
    <div class="panel-heading"><strong><i class="fa fa-cogs"></i> {LANG.config_title}</strong></div>
    <div class="panel-body">
        <form action="{FORM_ACTION}" method="post" class="form-horizontal">
            <input type="hidden" name="checkss" value="{CHECKSS}">

            <div class="form-group">
                <label class="col-sm-4 control-label">Thời hạn bảo hành keo / đế mặc định (tháng)</label>
                <div class="col-sm-3">
                    <input type="number" name="warranty_months" value="{DATA.warranty_months}" min="1" max="60" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-4 control-label">Số ngày cho phép gửi yêu cầu Đổi Size</label>
                <div class="col-sm-3">
                    <input type="number" name="exchange_days" value="{DATA.exchange_days}" min="1" max="90" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-4 control-label">Hotline hỗ trợ bảo hành</label>
                <div class="col-sm-4">
                    <input type="text" name="hotline" value="{DATA.hotline}" class="form-control" placeholder="VD: 0988.123.456">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-4 control-label">Tự động cấp thẻ khi có đơn hàng mới</label>
                <div class="col-sm-6">
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="auto_issue" value="1" {DATA.auto_issue_checked}>
                            Cho phép Plugin tự động tạo thẻ bảo hành ngay khi khách chốt đơn trên Module Shops
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-offset-4 col-sm-6">
                    <button type="submit" name="save_config" value="1" class="btn btn-primary"><i class="fa fa-save"></i> Lưu cấu hình</button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- END: main -->