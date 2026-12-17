<!-- BEGIN: main -->
<div class="sw-wrapper" style="background:#fff; padding:20px; border:1px solid #e5e5e5; border-radius:6px;">
    <div style="border-bottom:2px solid #111111; padding-bottom:10px; margin-bottom:18px;">
        <h1 style="margin:0; font-size:22px; color:#111111; text-transform:uppercase;">
            <i class="fa fa-shield" style="color:#ff3e3e;"></i> {LANG.main_title}
        </h1>
        <p class="text-muted" style="margin:6px 0 0;">
            Bảo hành keo/đế <strong>{CONFIG.warranty_months} tháng</strong> &bull; Hỗ trợ đổi Size trong <strong>{CONFIG.exchange_days} ngày</strong> &bull; Hotline: <strong style="color:#ff3e3e;">{CONFIG.hotline}</strong>
        </p>
    </div>

    <form action="{FORM_ACTION}" method="get" style="margin-bottom:20px;">
        <input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}">
        <input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}">
        <div class="input-group input-group-lg">
            <input type="text" name="q" value="{Q}" class="form-control" placeholder="{LANG.search_placeholder}" required>
            <span class="input-group-btn">
                <button class="btn" type="submit" style="background:#111111; color:#fff; border-color:#111111;">
                    <i class="fa fa-search"></i> {LANG.search_btn}
                </button>
            </span>
        </div>
    </form>

    <!-- BEGIN: not_found -->
    <div class="alert alert-warning">
        <i class="fa fa-exclamation-triangle"></i> {LANG.not_found}
    </div>
    <!-- END: not_found -->

    <!-- BEGIN: results -->
    <!-- BEGIN: card -->
    <div class="panel panel-default" style="border-color:#ddd; margin-bottom:18px;">
        <div class="panel-heading" style="background:#fafafa; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
            <div>
                <strong style="font-size:16px; color:#ffffff;">Thẻ: {CARD.warranty_code}</strong>
                <span class="text-muted" style="margin-left:10px;">Đơn hàng: <strong>{CARD.order_code}</strong></span>
            </div>
            <div>{CARD.status_badge}</div>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-sm-7">
                    <p style="margin-bottom:6px;"><strong>Sản phẩm:</strong> {CARD.product_title}</p>
                    <p style="margin-bottom:6px;"><strong>Size hiện tại:</strong> <span class="label label-default" style="font-size:12px;">Size {CARD.shoe_size}</span></p>
                    <p style="margin-bottom:0;"><strong>Khách hàng:</strong> {CARD.customer_name} &mdash; {CARD.customer_phone}</p>
                </div>
                <div class="col-sm-5 text-right">
                    <p style="margin-bottom:6px;"><strong>Hiệu lực:</strong> {CARD.start_time} &rarr; <strong style="color:#ff3e3e;">{CARD.expire_time}</strong></p>
                    <p class="text-muted" style="font-size:12px; margin-bottom:10px;">{CARD.exchange_hint}</p>
                    <!-- BEGIN: action_btn -->
                    <a href="{CARD.request_url}" class="btn btn-sm" style="background:#ff3e3e; color:#fff;">
                        <i class="fa fa-exchange"></i> Gửi yêu cầu Đổi Size / Bảo hành
                    </a>
                    <!-- END: action_btn -->
                </div>
            </div>

            <!-- BEGIN: history -->
            <hr style="margin:14px 0 10px;">
            <strong style="display:block; margin-bottom:8px;">Lịch sử yêu cầu của thẻ này:</strong>
            <div class="table-responsive">
                <table class="table table-bordered table-condensed" style="margin-bottom:0; font-size:13px;">
                    <thead>
                        <tr class="active">
                            <th>Ngày gửi</th>
                            <th>Loại yêu cầu</th>
                            <th>Nội dung khách gửi</th>
                            <th>Phản hồi của Shop</th>
                            <th class="text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- BEGIN: req_row -->
                        <tr>
                            <td>{REQ.created_at}</td>
                            <td><strong>{REQ.type_text}</strong></td>
                            <td>{REQ.reason}</td>
                            <td class="text-info">{REQ.admin_note}</td>
                            <td class="text-center">{REQ.status_badge}</td>
                        </tr>
                        <!-- END: req_row -->
                    </tbody>
                </table>
            </div>
            <!-- END: history -->
        </div>
    </div>
    <!-- END: card -->
    <!-- END: results -->
</div>
<!-- END: main -->