<?php

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!function_exists('nv_plugin_shoes_warranty_issue_order')) {
    /**
     * Hook callback: Tu dong tao the bao hanh dien tu khi Module Shops luu don hang moi
     *
     * @param array $payload
     * @return void
     */
    function nv_plugin_shoes_warranty_issue_order(array $payload)
    {
        global $db, $db_config, $site_mods;

        $order_id = (int) ($payload['order_id'] ?? 0);
        $order_code = trim((string) ($payload['order_code'] ?? ''));
        $shops_mod_data = trim((string) ($payload['shops_module_data'] ?? 'shops'));

        if ($order_id <= 0 || $order_code === '') {
            return;
        }

        // Tu dong xac dinh ten bang cua module shoes-warranty dang cai trong he thong
        $sw_mod_data = '';
        if (!empty($site_mods) && is_array($site_mods)) {
            foreach ($site_mods as $m_val) {
                if (!empty($m_val['module_file']) && $m_val['module_file'] === 'shoes-warranty') {
                    $sw_mod_data = $m_val['module_data'];
                    break;
                }
            }
        }
        if ($sw_mod_data === '') {
            $sw_mod_data = 'shoeswarranty';
        }

        $tbl_cards = $db_config['prefix'] . '_' . $sw_mod_data . '_cards';
        $tbl_config = $db_config['prefix'] . '_' . $sw_mod_data . '_config';

        // Doc cau hinh module (mac dinh bat auto_issue = 1, 12 thang)
        $warranty_months = 12;
        $auto_issue = 1;
        try {
            $stmt_cfg = $db->query('SELECT config_name, config_value FROM ' . $tbl_config);
            while ($c = $stmt_cfg->fetch()) {
                if ($c['config_name'] === 'warranty_months') {
                    $warranty_months = max(1, (int) $c['config_value']);
                } elseif ($c['config_name'] === 'auto_issue') {
                    $auto_issue = (int) $c['config_value'];
                }
            }
        } catch (PDOException $e) {
            return; // Module shoes-warranty chua cai dat
        }

        if ($auto_issue !== 1) {
            return;
        }

        // Lay danh sach san pham trong don hang tu nv4_shops_orders_id JOIN nv4_shops_rows
        $tbl_orders_id = $db_config['prefix'] . '_' . $shops_mod_data . '_orders_id';
        $tbl_rows = $db_config['prefix'] . '_' . $shops_mod_data . '_rows';
        $tbl_group = $db_config['prefix'] . '_' . $shops_mod_data . '_group';

        $stmt_items = $db->prepare('SELECT oi.proid, oi.num, oi.listgroupid, r.' . NV_LANG_DATA . '_title AS product_title
            FROM ' . $tbl_orders_id . ' oi
            LEFT JOIN ' . $tbl_rows . ' r ON oi.proid = r.id
            WHERE oi.order_id = :order_id');
        $stmt_items->execute([':order_id' => $order_id]);
        $items = $stmt_items->fetchAll();

        if (empty($items)) {
            return;
        }

        $start_time = (int) ($payload['order_time'] ?? NV_CURRENTTIME);
        if ($start_time <= 0) {
            $start_time = NV_CURRENTTIME;
        }
        $expire_time = strtotime('+' . $warranty_months . ' months', $start_time);
        $year = date('Y', $start_time);

        $stmt_check = $db->prepare('SELECT id FROM ' . $tbl_cards . ' WHERE order_id = :order_id AND product_id = :product_id AND shoe_size = :shoe_size LIMIT 1');
        $stmt_ins = $db->prepare('INSERT INTO ' . $tbl_cards . ' (
            warranty_code, order_id, order_code, product_id, product_title, shoe_size,
            customer_name, customer_phone, start_time, expire_time, status, note, created_at
        ) VALUES (
            :warranty_code, :order_id, :order_code, :product_id, :product_title, :shoe_size,
            :customer_name, :customer_phone, :start_time, :expire_time, 1, :note, :created_at
        )');

        foreach ($items as $item) {
            $pro_id = (int) $item['proid'];
            $qty = max(1, (int) $item['num']);
            $title = !empty($item['product_title']) ? (string) $item['product_title'] : ('Sản phẩm #' . $pro_id);

            // Giai ma listgroupid (VD: "2,5") thanh Size giay (VD: "41")
            $shoe_size = 'Tiêu chuẩn';
            if (!empty($item['listgroupid'])) {
                $gids = array_filter(array_map('intval', explode(',', (string) $item['listgroupid'])));
                if (!empty($gids)) {
                    $stmt_g = $db->query('SELECT ' . NV_LANG_DATA . '_title AS gtitle FROM ' . $tbl_group . ' WHERE groupid IN (' . implode(',', $gids) . ')');
                    $gtitles = [];
                    while ($g = $stmt_g->fetch()) {
                        if (!empty($g['gtitle'])) {
                            $gtitles[] = trim((string) $g['gtitle']);
                        }
                    }
                    foreach ($gtitles as $gt) {
                        if (preg_match('/size\s*([0-9]{2})/i', $gt, $m)) {
                            $shoe_size = $m[1];
                            break;
                        } elseif (preg_match('/^\d{2}$/', $gt)) {
                            $shoe_size = $gt;
                            break;
                        }
                    }
                    if ($shoe_size === 'Tiêu chuẩn' && !empty($gtitles)) {
                        $shoe_size = implode(' / ', $gtitles);
                    }
                }
            }

            // Tranh tao trung the neu don hang bi submit lai
            $stmt_check->execute([
                ':order_id' => $order_id,
                ':product_id' => $pro_id,
                ':shoe_size' => $shoe_size
            ]);
            if ($stmt_check->fetch()) {
                continue;
            }

            // Sinh ma the BH-YYYY-XXXXXX duy nhat
            $warranty_code = 'BH-' . $year . '-' . strtoupper(substr(md5($order_id . '_' . $pro_id . '_' . uniqid((string) mt_rand(), true)), 0, 6));
            $note = 'Cấp tự động qua Plugin khi đặt đơn ' . $order_code . ($qty > 1 ? ' (SL: ' . $qty . ' đôi)' : '');

            $stmt_ins->execute([
                ':warranty_code' => $warranty_code,
                ':order_id' => $order_id,
                ':order_code' => $order_code,
                ':product_id' => $pro_id,
                ':product_title' => $title,
                ':shoe_size' => $shoe_size,
                ':customer_name' => (string) ($payload['order_name'] ?? ''),
                ':customer_phone' => (string) ($payload['order_phone'] ?? ''),
                ':start_time' => $start_time,
                ':expire_time' => $expire_time,
                ':note' => $note,
                ':created_at' => NV_CURRENTTIME
            ]);
        }
    }
}

// Dang ky callback toan cuc de Module Shops kich hoat khi chot don hang
$GLOBALS['nv_shoes_warranty_order_hook'] = 'nv_plugin_shoes_warranty_issue_order';