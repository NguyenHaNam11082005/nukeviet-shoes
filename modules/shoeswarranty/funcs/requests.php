<?php

if (!defined('NV_IS_MOD_SHOES_WARRANTY')) {
    exit('Stop!!!');
}

if (!function_exists('nv_theme_sw_request')) {
    require_once NV_ROOTDIR . '/modules/' . $module_file . '/theme.php';
}

$page_title = $lang_module['request_page_title'];
$config = nv_sw_get_front_config();
$code = trim($nv_Request->get_title('code', 'get', ''));

if ($code === '') {
    nv_redirect_location(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name);
}

$stmt = $db->prepare('SELECT * FROM ' . NV_SW_TABLE_CARDS . ' WHERE warranty_code = :code LIMIT 1');
$stmt->execute([':code' => $code]);
$card = $stmt->fetch();

if (!$card || (int) $card['status'] !== 1 || (int) $card['expire_time'] < NV_CURRENTTIME) {
    nv_redirect_location(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&q=' . urlencode($code));
}

$days_passed = (int) floor((NV_CURRENTTIME - (int) $card['start_time']) / 86400);
$can_exchange = ($days_passed <= (int) $config['exchange_days']);

$form = [
    'request_type' => $can_exchange ? 'exchange_size' : 'repair',
    'target_size' => '41',
    'reason' => ''
];
$error = '';
$success = '';

if ($nv_Request->isset_request('submit_request', 'post')) {
    $post_checkss = $nv_Request->get_title('checkss', 'post', '');
    if ($post_checkss === NV_CHECK_SESSION) {
        $form['request_type'] = $nv_Request->get_title('request_type', 'post', 'repair');
        $form['target_size'] = $nv_Request->get_title('target_size', 'post', '');
        $form['reason'] = trim($nv_Request->get_textarea('reason', '', 'br'));

        if (!in_array($form['request_type'], ['exchange_size', 'repair'], true)) {
            $form['request_type'] = 'repair';
        }

        if ($form['request_type'] === 'exchange_size' && !$can_exchange) {
            $error = 'Thẻ này đã quá thời hạn ' . (int) $config['exchange_days'] . ' ngày hỗ trợ Đổi Size. Bạn vẫn có thể chọn Bảo hành keo / đế.';
        } elseif ($form['request_type'] === 'exchange_size' && $form['target_size'] === '') {
            $error = 'Vui lòng chọn Size giày bạn muốn đổi sang.';
        } elseif ($form['request_type'] === 'exchange_size' && $form['target_size'] === (string) $card['shoe_size']) {
            $error = 'Size muốn đổi đang trùng với Size hiện tại (' . nv_htmlspecialchars($card['shoe_size']) . '). Vui lòng chọn Size khác.';
        } elseif ($form['reason'] === '') {
            $error = 'Vui lòng mô tả chi tiết tình trạng giày hoặc lý do đổi Size.';
        } else {
            $target_size_val = ($form['request_type'] === 'exchange_size') ? $form['target_size'] : '';

            $stmt_ins = $db->prepare('INSERT INTO ' . NV_SW_TABLE_REQUESTS . ' (
                card_id, request_type, target_size, reason, evidence_image, admin_note, status, created_at, updated_at
            ) VALUES (
                :card_id, :request_type, :target_size, :reason, "", "", 0, :created_at, :updated_at
            )');
            $stmt_ins->execute([
                ':card_id' => (int) $card['id'],
                ':request_type' => $form['request_type'],
                ':target_size' => $target_size_val,
                ':reason' => $form['reason'],
                ':created_at' => NV_CURRENTTIME,
                ':updated_at' => NV_CURRENTTIME
            ]);

            $success = 'Gửi yêu cầu thành công! Cửa hàng sẽ kiểm tra và phản hồi sớm nhất (Hotline: ' . nv_htmlspecialchars((string) $config['hotline']) . ').';
            $form['reason'] = '';
        }
    }
}

$contents = nv_theme_sw_request($card, $config, $can_exchange, $form, $error, $success);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';