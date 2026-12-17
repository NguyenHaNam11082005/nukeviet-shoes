<!-- BEGIN: main -->
<div style="background:#fff; border:1px solid #e5e5e5; border-top:3px solid #ff3e3e; padding:12px; border-radius:4px;">
    <p style="font-size:12px; color:#555; margin-bottom:8px;">{NOTE}</p>
    <form action="{FORM_ACTION}" method="get">
        <input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}">
        <input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}">
        <div class="form-group" style="margin-bottom:8px;">
            <input type="text" name="q" class="form-control input-sm" placeholder="Mã đơn / Mã thẻ / SĐT..." required>
        </div>
        <button type="submit" class="btn btn-sm btn-block" style="background:#111111; color:#fff;">
            <i class="fa fa-shield"></i> Kiểm tra bảo hành
        </button>
    </form>
</div>
<!-- END: main -->