<?php

if (!defined('NV_IS_MOD_SHOES_WARRANTY')) {
    exit('Stop!!!');
}

$page_title = $lang_module['request_page_title'];
$contents = '<div class="alert alert-info">Form gửi yêu cầu Đổi Size / Bảo hành sẽ hoàn thiện ở Day 10.</div>';

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';