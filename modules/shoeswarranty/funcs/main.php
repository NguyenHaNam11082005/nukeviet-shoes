<?php

if (!defined('NV_IS_MOD_SHOES_WARRANTY')) {
    exit('Stop!!!');
}

$page_title = $module_info['site_title'];
$contents = '<div class="alert alert-info"><strong>Module Bảo hành Điện tử & Đổi Size Giày</strong> đã cài đặt thành công. Giao diện tra cứu sẽ hoàn thiện ở Day 10.</div>';

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';