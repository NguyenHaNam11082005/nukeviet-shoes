<!-- BEGIN: main -->
<div style="background:#fff; padding:20px; border:1px solid #e5e5e5; border-radius:6px;">
    <div style="border-bottom:2px solid #111111; padding-bottom:10px; margin-bottom:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">
        <h1 style="margin:0; font-size:20px; color:#111111;">{LANG.request_page_title}</h1>
        <a href="{BACK_URL}" class="btn btn-default btn-sm">&larr; Quay lại tra cứu</a>
    </div>

    <div class="well well-sm" style="background:#fafafa;">
        <strong>Thẻ {CARD.warranty_code}</strong> (Đơn: {CARD.order_code}) &mdash;
        <strong>{CARD.product_title}</strong> | Size hiện tại: <strong>{CARD.shoe_size}</strong> |
        Khách: {CARD.customer_name} ({CARD.customer_phone}) | Hạn BH: {CARD.expire_time}
    </div>

    <!-- BEGIN: exchange_expired_note -->
    <div class="alert alert-info">
        Lưu ý: Đơn hàng đã quá <strong>{EXCHANGE_DAYS} ngày</strong> hỗ trợ Đổi Size. Bạn vẫn có thể gửi yêu cầu <strong>Bảo hành keo / đế</strong> bình thường.
    </div>
    <!-- END: exchange_expired_note -->

    <!-- BEGIN: error -->
    <div class="alert alert-danger">{ERROR}</div>
    <!-- END: error -->

    <!-- BEGIN: success -->
    <div class="alert alert-success">
        <strong><i class="fa fa-check-circle"></i></strong> {SUCCESS}
        <div style="margin-top:8px;"><a href="{BACK_URL}" class="btn btn-xs btn-default">Xem trạng thái yêu cầu</a></div>
    </div>
    <!-- END: success -->

    <form action="{FORM_ACTION}" method="post">
        <input type="hidden" name="checkss" value="{CHECKSS}">

        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label>Loại yêu cầu <span class="text-danger">*</span></label>
                    <select name="request_type" id="sw-request-type" class="form-control" onchange="swToggleSizeBox()">
                        <option value="exchange_size" {FORM.type_exchange}>{LANG.req_type_exchange}</option>
                        <option value="repair" {FORM.type_repair}>{LANG.req_type_repair}</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-6" id="sw-target-size-box">
                <div class="form-group">
                    <label>Chọn Size giày muốn đổi sang <span class="text-danger">*</span></label>
                    <select name="target_size" class="form-control">
                        <!-- BEGIN: size_opt -->
                        <option value="{SIZE.val}" {SIZE.selected}>Size {SIZE.val}</option>
                        <!-- END: size_opt -->
                    </select>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Lý do đổi Size / Mô tả tình trạng giày <span class="text-danger">*</span></label>
            <textarea name="reason" rows="4" class="form-control" placeholder="VD: Đi hơi chật mũi chân, giày còn nguyên tem mác chưa sử dụng ngoài trời, muốn đổi lên Size 42..." required>{FORM.reason}</textarea>
        </div>

        <button type="submit" name="submit_request" value="1" class="btn" style="background:#ff3e3e; color:#fff; padding:8px 20px;">
            <i class="fa fa-paper-plane"></i> Gửi yêu cầu
        </button>
    </form>
</div>

<script>
function swToggleSizeBox() {
    var typeEl = document.getElementById('sw-request-type');
    var sizeBox = document.getElementById('sw-target-size-box');
    if (typeEl && sizeBox) {
        sizeBox.style.display = (typeEl.value === 'exchange_size') ? 'block' : 'none';
    }
}
swToggleSizeBox();
</script>
<!-- END: main -->