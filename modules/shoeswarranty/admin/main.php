<?php

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$page_title = $lang_module['main'];
$base_admin_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;
$config = nv_sw_get_config();

$error = '';
$success = '';

// 1. Xu ly xoa the bao hanh
$delete_id = $nv_Request->get_int('delete_id', 'get', 0);
$delete_checkss = $nv_Request->get_title('checkss', 'get', '');
if ($delete_id > 0 and $delete_checkss === md5($delete_id . NV_CHECK_SESSION)) {
    $stmt = $db->prepare('DELETE FROM ' . NV_SW_TABLE_REQUESTS . ' WHERE card_id = :id');
    $stmt->execute([':id' => $delete_id]);

    $stmt = $db->prepare('DELETE FROM ' . NV_SW_TABLE_CARDS . ' WHERE id = :id');
    $stmt->execute([':id' => $delete_id]);

    nv_redirect_location($base_admin_url . '&msg=deleted');
}

// 2. Xu ly luu form Them / Sua the bao hanh
$edit_id = $nv_Request->get_int('edit_id', 'get', 0);
$form_data = [
    'id' => 0,
    'warranty_code' => '',
    'order_code' => '',
    'product_title' => '',
    'shoe_size' => '40',
    'customer_name' => '',
    'customer_phone' => '',
    'warranty_months' => (int) $config['warranty_months'],
    'status' => 1,
    'note' => ''
];

if ($edit_id > 0) {
    $stmt = $db->prepare('SELECT * FROM ' . NV_SW_TABLE_CARDS . ' WHERE id = :id');
    $stmt->execute([':id' => $edit_id]);
    $row_edit = $stmt->fetch();
    if ($row_edit) {
        $months_diff = max(1, (int) round(($row_edit['expire_time'] - $row_edit['start_time']) / (30 * 86400)));
        $form_data = [
            'id' => (int) $row_edit['id'],
            'warranty_code' => $row_edit['warranty_code'],
            'order_code' => $row_edit['order_code'],
            'product_title' => $row_edit['product_title'],
            'shoe_size' => $row_edit['shoe_size'],
            'customer_name' => $row_edit['customer_name'],
            'customer_phone' => $row_edit['customer_phone'],
            'warranty_months' => $months_diff,
            'status' => (int) $row_edit['status'],
            'note' => (string) $row_edit['note']
        ];
    }
}

if ($nv_Request->isset_request('save_card', 'post')) {
    $post_checkss = $nv_Request->get_title('checkss', 'post', '');
    if ($post_checkss === NV_CHECK_SESSION) {
        $form_data['id'] = $nv_Request->get_int('id', 'post', 0);
        $form_data['order_code'] = $nv_Request->get_title('order_code', 'post', '');
        $form_data['product_title'] = $nv_Request->get_title('product_title', 'post', '');
        $form_data['shoe_size'] = $nv_Request->get_title('shoe_size', 'post', '');
        $form_data['customer_name'] = $nv_Request->get_title('customer_name', 'post', '');
        $form_data['customer_phone'] = $nv_Request->get_title('customer_phone', 'post', '');
        $form_data['warranty_months'] = max(1, $nv_Request->get_int('warranty_months', 'post', (int) $config['warranty_months']));
        $form_data['status'] = $nv_Request->get_int('status', 'post', 1);
        $form_data['note'] = $nv_Request->get_textarea('note', '', 'br');

        if ($form_data['product_title'] === '' or $form_data['customer_name'] === '' or $form_data['customer_phone'] === '') {
            $error = $lang_module['error_required'];
        } else {
            if ($form_data['id'] > 0) {
                $stmt_old = $db->prepare('SELECT start_time FROM ' . NV_SW_TABLE_CARDS . ' WHERE id = :id');
                $stmt_old->execute([':id' => $form_data['id']]);
                $old_start = (int) $stmt_old->fetchColumn();
                if ($old_start <= 0) {
                    $old_start = NV_CURRENTTIME;
                }
                $expire_time = strtotime('+' . $form_data['warranty_months'] . ' months', $old_start);

                $stmt = $db->prepare('UPDATE ' . NV_SW_TABLE_CARDS . ' SET
                    order_code = :order_code,
                    product_title = :product_title,
                    shoe_size = :shoe_size,
                    customer_name = :customer_name,
                    customer_phone = :customer_phone,
                    expire_time = :expire_time,
                    status = :status,
                    note = :note
                    WHERE id = :id');
                $stmt->execute([
                    ':order_code' => $form_data['order_code'],
                    ':product_title' => $form_data['product_title'],
                    ':shoe_size' => $form_data['shoe_size'],
                    ':customer_name' => $form_data['customer_name'],
                    ':customer_phone' => $form_data['customer_phone'],
                    ':expire_time' => $expire_time,
                    ':status' => $form_data['status'],
                    ':note' => $form_data['note'],
                    ':id' => $form_data['id']
                ]);
            } else {
                $warranty_code = nv_sw_generate_code();
                $start_time = NV_CURRENTTIME;
                $expire_time = strtotime('+' . $form_data['warranty_months'] . ' months', $start_time);

                $stmt = $db->prepare('INSERT INTO ' . NV_SW_TABLE_CARDS . ' (
                    warranty_code, order_id, order_code, product_id, product_title, shoe_size,
                    customer_name, customer_phone, start_time, expire_time, status, note, created_at
                ) VALUES (
                    :warranty_code, 0, :order_code, 0, :product_title, :shoe_size,
                    :customer_name, :customer_phone, :start_time, :expire_time, :status, :note, :created_at
                )');
                $stmt->execute([
                    ':warranty_code' => $warranty_code,
                    ':order_code' => $form_data['order_code'],
                    ':product_title' => $form_data['product_title'],
                    ':shoe_size' => $form_data['shoe_size'],
                    ':customer_name' => $form_data['customer_name'],
                    ':customer_phone' => $form_data['customer_phone'],
                    ':start_time' => $start_time,
                    ':expire_time' => $expire_time,
                    ':status' => $form_data['status'],
                    ':note' => $form_data['note'],
                    ':created_at' => NV_CURRENTTIME
                ]);
            }

            nv_redirect_location($base_admin_url . '&msg=saved');
        }
    }
}

// Thong bao trang thai sau redirect
$msg = $nv_Request->get_title('msg', 'get', '');
if ($msg === 'saved') {
    $success = $lang_module['save_success'];
} elseif ($msg === 'deleted') {
    $success = $lang_module['delete_success'];
}

// 3. Bo loc & Tim kiem danh sach the
$q = $nv_Request->get_title('q', 'get', '');
$filter_status = $nv_Request->get_title('filter_status', 'get', 'all');
$page = max(1, $nv_Request->get_int('page', 'get', 1));
$per_page = 15;

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(c.warranty_code LIKE :q1 OR c.order_code LIKE :q2 OR c.customer_name LIKE :q3 OR c.customer_phone LIKE :q4 OR c.product_title LIKE :q5)';
    $q_like = '%' . $q . '%';
    $params[':q1'] = $q_like;
    $params[':q2'] = $q_like;
    $params[':q3'] = $q_like;
    $params[':q4'] = $q_like;
    $params[':q5'] = $q_like;
}

if ($filter_status === 'active') {
    $where[] = '(c.status = 1 AND c.expire_time >= :now)';
    $params[':now'] = NV_CURRENTTIME;
} elseif ($filter_status === 'expired') {
    $where[] = '(c.status = 1 AND c.expire_time < :now)';
    $params[':now'] = NV_CURRENTTIME;
} elseif ($filter_status === 'revoked') {
    $where[] = '(c.status = 0)';
}

$where_sql = !empty($where) ? ' WHERE ' . implode(' AND ', $where) : '';

// Dem tong so ban ghi
$stmt_count = $db->prepare('SELECT COUNT(*) FROM ' . NV_SW_TABLE_CARDS . ' c' . $where_sql);
$stmt_count->execute($params);
$num_items = (int) $stmt_count->fetchColumn();

// Thong ke nhanh
$stat_total = (int) $db->query('SELECT COUNT(*) FROM ' . NV_SW_TABLE_CARDS)->fetchColumn();
$stat_active = (int) $db->query('SELECT COUNT(*) FROM ' . NV_SW_TABLE_CARDS . ' WHERE status = 1 AND expire_time >= ' . NV_CURRENTTIME)->fetchColumn();
$stat_pending_req = (int) $db->query('SELECT COUNT(*) FROM ' . NV_SW_TABLE_REQUESTS . ' WHERE status = 0')->fetchColumn();

// Truy van danh sach
$offset = ($page - 1) * $per_page;
$sql_list = 'SELECT c.*, (SELECT COUNT(*) FROM ' . NV_SW_TABLE_REQUESTS . ' r WHERE r.card_id = c.id) AS total_requests
    FROM ' . NV_SW_TABLE_CARDS . ' c' . $where_sql . '
    ORDER BY c.id DESC
    LIMIT ' . $per_page . ' OFFSET ' . $offset;
$stmt_list = $db->prepare($sql_list);
$stmt_list->execute($params);
$rows = $stmt_list->fetchAll();

// Goi y ten giay tu Module Shops (neu co bang nv4_shops_rows)
$shop_products = [];
try {
    $stmt_p = $db->query('SELECT ' . NV_LANG_DATA . '_title AS title FROM ' . $db_config['prefix'] . '_shops_rows ORDER BY id DESC LIMIT 100');
    while ($p = $stmt_p->fetch()) {
        if (!empty($p['title'])) {
            $shop_products[] = $p['title'];
        }
    }
} catch (PDOException $e) {
    // Bo qua neu khong ton tai cot/bang shops
}

// 4. Render XTemplate
$xtpl = new XTemplate('main.tpl', NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file);
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('NV_BASE_ADMINURL', NV_BASE_ADMINURL);
$xtpl->assign('NV_LANG_VARIABLE', NV_LANG_VARIABLE);
$xtpl->assign('NV_LANG_DATA', NV_LANG_DATA);
$xtpl->assign('NV_NAME_VARIABLE', NV_NAME_VARIABLE);
$xtpl->assign('MODULE_NAME', $module_name);
$xtpl->assign('CHECKSS', NV_CHECK_SESSION);
$xtpl->assign('FORM_ACTION', NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name);
$xtpl->assign('REQUESTS_URL', NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=requests');
$xtpl->assign('Q', nv_htmlspecialchars($q));

$xtpl->assign('STAT_TOTAL', $stat_total);
$xtpl->assign('STAT_ACTIVE', $stat_active);
$xtpl->assign('STAT_PENDING_REQ', $stat_pending_req);

$xtpl->assign('FORM_TITLE', $form_data['id'] > 0 ? $lang_module['edit_card'] . ' (' . $form_data['warranty_code'] . ')' : $lang_module['add_card']);
$xtpl->assign('FORM', [
    'id' => $form_data['id'],
    'order_code' => nv_htmlspecialchars($form_data['order_code']),
    'product_title' => nv_htmlspecialchars($form_data['product_title']),
    'shoe_size' => nv_htmlspecialchars($form_data['shoe_size']),
    'customer_name' => nv_htmlspecialchars($form_data['customer_name']),
    'customer_phone' => nv_htmlspecialchars($form_data['customer_phone']),
    'warranty_months' => $form_data['warranty_months'],
    'note' => nv_htmlspecialchars(str_replace('<br />', "\n", $form_data['note'])),
    'status_1' => $form_data['status'] === 1 ? 'selected="selected"' : '',
    'status_0' => $form_data['status'] === 0 ? 'selected="selected"' : ''
]);

if ($form_data['id'] > 0) {
    $xtpl->parse('main.cancel_edit');
}

foreach ($shop_products as $sp_title) {
    $xtpl->assign('SHOP_PRODUCT_TITLE', nv_htmlspecialchars($sp_title));
    $xtpl->parse('main.shop_product');
}

// Danh sach trang thai loc
$filters = [
    'all' => '-- Tất cả trạng thái --',
    'active' => $lang_module['status_active'],
    'expired' => $lang_module['status_expired'],
    'revoked' => $lang_module['status_revoked']
];
foreach ($filters as $fk => $fv) {
    $xtpl->assign('FILTER', [
        'key' => $fk,
        'title' => $fv,
        'selected' => ($filter_status === $fk) ? 'selected="selected"' : ''
    ]);
    $xtpl->parse('main.filter_status');
}

if ($error !== '') {
    $xtpl->assign('ERROR', $error);
    $xtpl->parse('main.error');
}
if ($success !== '') {
    $xtpl->assign('SUCCESS', $success);
    $xtpl->parse('main.success');
}

if (!empty($rows)) {
    foreach ($rows as $row) {
        if ((int) $row['status'] === 0) {
            $status_label = '<span class="label label-danger">' . $lang_module['status_revoked'] . '</span>';
        } elseif ((int) $row['expire_time'] < NV_CURRENTTIME) {
            $status_label = '<span class="label label-warning">' . $lang_module['status_expired'] . '</span>';
        } else {
            $status_label = '<span class="label label-success">' . $lang_module['status_active'] . '</span>';
        }

        $xtpl->assign('ROW', [
            'id' => $row['id'],
            'warranty_code' => nv_htmlspecialchars($row['warranty_code']),
            'order_code' => $row['order_code'] !== '' ? nv_htmlspecialchars($row['order_code']) : '<em>Cấp tay</em>',
            'product_title' => nv_htmlspecialchars($row['product_title']),
            'shoe_size' => nv_htmlspecialchars($row['shoe_size']),
            'customer_name' => nv_htmlspecialchars($row['customer_name']),
            'customer_phone' => nv_htmlspecialchars($row['customer_phone']),
            'start_time' => nv_date('d/m/Y', (int) $row['start_time']),
            'expire_time' => nv_date('d/m/Y', (int) $row['expire_time']),
            'status_label' => $status_label,
            'total_requests' => (int) $row['total_requests'],
            'edit_url' => NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;edit_id=' . $row['id'],
            'delete_url' => NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;delete_id=' . $row['id'] . '&amp;checkss=' . md5($row['id'] . NV_CHECK_SESSION)
        ]);
        $xtpl->parse('main.row');
    }
} else {
    $xtpl->parse('main.empty');
}

$page_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;q=' . urlencode($q) . '&amp;filter_status=' . urlencode($filter_status);
$generate_page = nv_generate_page($page_url, $num_items, $per_page, $page);
if ($generate_page !== '') {
    $xtpl->assign('GENERATE_PAGE', $generate_page);
    $xtpl->parse('main.generate_page');
}

$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';