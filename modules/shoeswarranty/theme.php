<?php

if (!defined('NV_IS_MOD_SHOES_WARRANTY')) {
    exit('Stop!!!');
}

/**
 * Render trang tra cuu bao hanh
 */
function nv_theme_sw_main($q, $cards, $requests_by_card, $config, $searched)
{
    global $module_info, $lang_module, $module_name, $module_file;

    $tpl_dir = NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_file;
    if (!file_exists($tpl_dir . '/main.tpl')) {
        $tpl_dir = NV_ROOTDIR . '/themes/shopgiay/modules/' . $module_file;
    }

    $xtpl = new XTemplate('main.tpl', $tpl_dir);
    $xtpl->assign('LANG', $lang_module);
    $xtpl->assign('FORM_ACTION', NV_BASE_SITEURL . 'index.php');
    $xtpl->assign('NV_LANG_VARIABLE', NV_LANG_VARIABLE);
    $xtpl->assign('NV_LANG_DATA', NV_LANG_DATA);
    $xtpl->assign('NV_NAME_VARIABLE', NV_NAME_VARIABLE);
    $xtpl->assign('MODULE_NAME', $module_name);
    $xtpl->assign('Q', nv_htmlspecialchars($q));
    $xtpl->assign('CONFIG', [
        'warranty_months' => (int) $config['warranty_months'],
        'exchange_days' => (int) $config['exchange_days'],
        'hotline' => nv_htmlspecialchars((string) $config['hotline'])
    ]);

    $req_status_badges = [
        0 => '<span class="label label-warning">' . $lang_module['req_status_0'] . '</span>',
        1 => '<span class="label label-info">' . $lang_module['req_status_1'] . '</span>',
        2 => '<span class="label label-success">' . $lang_module['req_status_2'] . '</span>',
        3 => '<span class="label label-danger">' . $lang_module['req_status_3'] . '</span>'
    ];

    if ($searched) {
        if (!empty($cards)) {
            foreach ($cards as $card) {
                $is_active = ((int) $card['status'] === 1 && (int) $card['expire_time'] >= NV_CURRENTTIME);
                if ((int) $card['status'] === 0) {
                    $status_badge = '<span class="label label-danger">' . $lang_module['status_revoked'] . '</span>';
                } elseif ((int) $card['expire_time'] < NV_CURRENTTIME) {
                    $status_badge = '<span class="label label-warning">' . $lang_module['status_expired'] . '</span>';
                } else {
                    $status_badge = '<span class="label label-success">' . $lang_module['status_active'] . '</span>';
                }

                $days_passed = (int) floor((NV_CURRENTTIME - (int) $card['start_time']) / 86400);
                $can_exchange = ($is_active && $days_passed <= (int) $config['exchange_days']);

                $request_url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;action=request&amp;code=' . urlencode($card['warranty_code']);
                $xtpl->assign('CARD', [
                    'warranty_code' => nv_htmlspecialchars($card['warranty_code']),
                    'order_code' => $card['order_code'] !== '' ? nv_htmlspecialchars($card['order_code']) : 'Cấp tại cửa hàng',
                    'product_title' => nv_htmlspecialchars($card['product_title']),
                    'shoe_size' => nv_htmlspecialchars($card['shoe_size']),
                    'customer_name' => nv_htmlspecialchars($card['customer_name']),
                    'customer_phone' => nv_htmlspecialchars($card['customer_phone']),
                    'start_time' => nv_date('d/m/Y', (int) $card['start_time']),
                    'expire_time' => nv_date('d/m/Y', (int) $card['expire_time']),
                    'status_badge' => $status_badge,
                    'exchange_hint' => $can_exchange ? 'Còn hạn đổi Size (' . max(0, (int) $config['exchange_days'] - $days_passed) . ' ngày)' : 'Đã quá hạn đổi Size ' . (int) $config['exchange_days'] . ' ngày',
                    'request_url' => $request_url
                ]);

                if ($is_active) {
                    $xtpl->parse('main.results.card.action_btn');
                }

                $card_reqs = $requests_by_card[(int) $card['id']] ?? [];
                if (!empty($card_reqs)) {
                    foreach ($card_reqs as $req) {
                        $type_text = $req['request_type'] === 'exchange_size'
                            ? $lang_module['req_type_exchange'] . ' (sang Size ' . nv_htmlspecialchars($req['target_size']) . ')'
                            : $lang_module['req_type_repair'];

                        $xtpl->assign('REQ', [
                            'id' => $req['id'],
                            'type_text' => $type_text,
                            'reason' => $req['reason'],
                            'admin_note' => !empty($req['admin_note']) ? $req['admin_note'] : '<em class="text-muted">Shop đang kiểm tra...</em>',
                            'status_badge' => $req_status_badges[(int) $req['status']] ?? '',
                            'created_at' => nv_date('d/m/Y H:i', (int) $req['created_at'])
                        ]);
                        $xtpl->parse('main.results.card.history.req_row');
                    }
                    $xtpl->parse('main.results.card.history');
                }

                $xtpl->parse('main.results.card');
            }
            $xtpl->parse('main.results');
        } else {
            $xtpl->parse('main.not_found');
        }
    }

    $xtpl->parse('main');
    return $xtpl->text('main');
}

/**
 * Render form gui yeu cau Doi Size / Bao hanh
 */
function nv_theme_sw_request($card, $config, $can_exchange, $form, $error, $success)
{
    global $module_info, $lang_module, $module_name, $module_file;

    $tpl_dir = NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_file;
    if (!file_exists($tpl_dir . '/request.tpl')) {
        $tpl_dir = NV_ROOTDIR . '/themes/shopgiay/modules/' . $module_file;
    }

    $xtpl = new XTemplate('request.tpl', $tpl_dir);
    $xtpl->assign('LANG', $lang_module);
    $xtpl->assign('CHECKSS', NV_CHECK_SESSION);
    $xtpl->assign('BACK_URL', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;q=' . urlencode($card['warranty_code']));
$xtpl->assign('FORM_ACTION', NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;action=request&amp;code=' . urlencode($card['warranty_code']));
    
    $xtpl->assign('CARD', [
        'warranty_code' => nv_htmlspecialchars($card['warranty_code']),
        'order_code' => $card['order_code'] !== '' ? nv_htmlspecialchars($card['order_code']) : 'Cấp tại cửa hàng',
        'product_title' => nv_htmlspecialchars($card['product_title']),
        'shoe_size' => nv_htmlspecialchars($card['shoe_size']),
        'customer_name' => nv_htmlspecialchars($card['customer_name']),
        'customer_phone' => nv_htmlspecialchars($card['customer_phone']),
        'expire_time' => nv_date('d/m/Y', (int) $card['expire_time'])
    ]);

    $xtpl->assign('FORM', [
        'type_exchange' => $form['request_type'] === 'exchange_size' ? 'selected="selected"' : '',
        'type_repair' => $form['request_type'] === 'repair' ? 'selected="selected"' : '',
        'reason' => nv_htmlspecialchars($form['reason'])
    ]);

    $sizes = ['38', '39', '40', '41', '42', '43'];
    foreach ($sizes as $sz) {
        $xtpl->assign('SIZE', [
            'val' => $sz,
            'selected' => ($form['target_size'] === $sz) ? 'selected="selected"' : ''
        ]);
        $xtpl->parse('main.size_opt');
    }

    if (!$can_exchange) {
        $xtpl->assign('EXCHANGE_DAYS', (int) $config['exchange_days']);
        $xtpl->parse('main.exchange_expired_note');
    }

    if ($error !== '') {
        $xtpl->assign('ERROR', $error);
        $xtpl->parse('main.error');
    }
    if ($success !== '') {
        $xtpl->assign('SUCCESS', $success);
        $xtpl->parse('main.success');
    }

    $xtpl->parse('main');
    return $xtpl->text('main');
}