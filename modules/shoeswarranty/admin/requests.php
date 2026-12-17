<?php

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$page_title = $lang_module['requests_title'];
$base_req_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=requests';

$success = '';

// 1. Xoa yeu cau
$delete_id = $nv_Request->get_int('delete_id', 'get', 0);
$delete_checkss = $nv_Request->get_title('checkss', 'get', '');
if ($delete_id > 0 and $delete_checkss === md5($delete_id . NV_CHECK_SESSION)) {
    $stmt = $db->prepare('DELETE FROM ' . NV_SW_TABLE_REQUESTS . ' WHERE id = :id');
    $stmt->execute([':id' => $delete_id]);
    nv_redirect_location($base_req_url . '&msg=deleted');
}

// 2. Xu ly duyet / cap nhat trang thai yeu cau
if ($nv_Request->isset_request('update_request', 'post')) {
    $post_checkss = $nv_Request->get_title('checkss', 'post', '');
    if ($post_checkss === NV_CHECK_SESSION) {
        $req_id = $nv_Request->get_int('req_id', 'post', 0);
        $new_status = $nv_Request->get_int('status', 'post', 0);
        $admin_note = $nv_Request->get_textarea('admin_note', '', 'br');

        if ($req_id > 0 and in_array($new_status, [0, 1, 2, 3], true)) {
            $stmt = $db->prepare('UPDATE ' . NV_SW_TABLE_REQUESTS . ' SET status = :status, admin_note = :admin_note, updated_at = :updated_at WHERE id = :id');
            $stmt->execute([
                ':status' => $new_status,
                ':admin_note' => $admin_note,
                ':updated_at' => NV_CURRENTTIME,
                ':id' => $req_id
            ]);

            // Neu la yeu cau Doi Size va trang thai da Hoan tat -> cap nhat Size moi vao The bao hanh
            if ($new_status === 2) {
                $stmt_r = $db->prepare('SELECT card_id, request_type, target_size FROM ' . NV_SW_TABLE_REQUESTS . ' WHERE id = :id');
                $stmt_r->execute([':id' => $req_id]);
                $req_info = $stmt_r->fetch();
                if ($req_info and $req_info['request_type'] === 'exchange_size' and !empty($req_info['target_size'])) {
                    $stmt_c = $db->prepare('UPDATE ' . NV_SW_TABLE_CARDS . ' SET shoe_size = :new_size WHERE id = :card_id');
                    $stmt_c->execute([
                        ':new_size' => $req_info['target_size'],
                        ':card_id' => (int) $req_info['card_id']
                    ]);
                }
            }

            nv_redirect_location($base_req_url . '&msg=saved');
        }
    }
}

$msg = $nv_Request->get_title('msg', 'get', '');
if ($msg === 'saved') {
    $success = 'Đã cập nhật trạng thái yêu cầu thành công!';
} elseif ($msg === 'deleted') {
    $success = $lang_module['delete_success'];
}

// Lay ban ghi dang mo form xu ly (neu bam nut Xu ly)
$process_id = $nv_Request->get_int('process_id', 'get', 0);
$process_row = null;
if ($process_id > 0) {
    $stmt_p = $db->prepare('SELECT r.*, c.warranty_code, c.order_code, c.product_title, c.shoe_size, c.customer_name, c.customer_phone
        FROM ' . NV_SW_TABLE_REQUESTS . ' r
        INNER JOIN ' . NV_SW_TABLE_CARDS . ' c ON r.card_id = c.id
        WHERE r.id = :id');
    $stmt_p->execute([':id' => $process_id]);
    $process_row = $stmt_p->fetch();
}

// 3. Bo loc & danh sach yeu cau
$q = $nv_Request->get_title('q', 'get', '');
$filter_status = $nv_Request->get_int('filter_status', 'get', -1);
$filter_type = $nv_Request->get_title('filter_type', 'get', 'all');
$page = max(1, $nv_Request->get_int('page', 'get', 1));
$per_page = 15;

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(c.warranty_code LIKE :q1 OR c.order_code LIKE :q2 OR c.customer_name LIKE :q3 OR c.customer_phone LIKE :q4 OR r.reason LIKE :q5)';
    $q_like = '%' . $q . '%';
    $params[':q1'] = $q_like;
    $params[':q2'] = $q_like;
    $params[':q3'] = $q_like;
    $params[':q4'] = $q_like;
    $params[':q5'] = $q_like;
}
if ($filter_status >= 0 and $filter_status <= 3) {
    $where[] = 'r.status = :status';
    $params[':status'] = $filter_status;
}
if (in_array($filter_type, ['exchange_size', 'repair'], true)) {
    $where[] = 'r.request_type = :type';
    $params[':type'] = $filter_type;
}

$where_sql = !empty($where) ? ' WHERE ' . implode(' AND ', $where) : '';

$stmt_count = $db->prepare('SELECT COUNT(*) FROM ' . NV_SW_TABLE_REQUESTS . ' r INNER JOIN ' . NV_SW_TABLE_CARDS . ' c ON r.card_id = c.id' . $where_sql);
$stmt_count->execute($params);
$num_items = (int) $stmt_count->fetchColumn();

$offset = ($page - 1) * $per_page;
$sql_list = 'SELECT r.*, c.warranty_code, c.order_code, c.product_title, c.shoe_size, c.customer_name, c.customer_phone
    FROM ' . NV_SW_TABLE_REQUESTS . ' r
    INNER JOIN ' . NV_SW_TABLE_CARDS . ' c ON r.card_id = c.id' . $where_sql . '
    ORDER BY r.status ASC, r.id DESC
    LIMIT ' . $per_page . ' OFFSET ' . $offset;
$stmt_list = $db->prepare($sql_list);
$stmt_list->execute($params);
$rows = $stmt_list->fetchAll();

// 4. Render XTemplate
$xtpl = new XTemplate('requests.tpl', NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file);
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('NV_BASE_ADMINURL', NV_BASE_ADMINURL);
$xtpl->assign('NV_LANG_VARIABLE', NV_LANG_VARIABLE);
$xtpl->assign('NV_LANG_DATA', NV_LANG_DATA);
$xtpl->assign('NV_NAME_VARIABLE', NV_NAME_VARIABLE);
$xtpl->assign('NV_OP_VARIABLE', NV_OP_VARIABLE);
$xtpl->assign('MODULE_NAME', $module_name);
$xtpl->assign('CHECKSS', NV_CHECK_SESSION);
$xtpl->assign('FORM_ACTION', NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=requests');
$xtpl->assign('Q', nv_htmlspecialchars($q));

if ($success !== '') {
    $xtpl->assign('SUCCESS', $success);
    $xtpl->parse('main.success');
}

// Hien thi khung xu ly duyet yeu cau neu dang chon
if ($process_row) {
    if ($process_row['request_type'] === 'exchange_size') {
        if ((int) $process_row['status'] === 2) {
            $type_text = $lang_module['req_type_exchange'] . ' (Đã đổi sang Size ' . nv_htmlspecialchars($process_row['target_size']) . ')';
        } else {
            $type_text = $lang_module['req_type_exchange'] . ' (Size ' . nv_htmlspecialchars($process_row['shoe_size']) . ' -> Size ' . nv_htmlspecialchars($process_row['target_size']) . ')';
        }
    } else {
        $type_text = $lang_module['req_type_repair'];
    }

    $xtpl->assign('PROC', [
        'id' => $process_row['id'],
        'warranty_code' => nv_htmlspecialchars($process_row['warranty_code']),
        'product_title' => nv_htmlspecialchars($process_row['product_title']),
        'customer_name' => nv_htmlspecialchars($process_row['customer_name']),
        'customer_phone' => nv_htmlspecialchars($process_row['customer_phone']),
        'type_text' => $type_text,
        'reason' => $process_row['reason'],
        'admin_note' => nv_htmlspecialchars(str_replace('<br />', "\n", (string) $process_row['admin_note'])),
        'st_0' => (int) $process_row['status'] === 0 ? 'selected="selected"' : '',
        'st_1' => (int) $process_row['status'] === 1 ? 'selected="selected"' : '',
        'st_2' => (int) $process_row['status'] === 2 ? 'selected="selected"' : '',
        'st_3' => (int) $process_row['status'] === 3 ? 'selected="selected"' : ''
    ]);
    $xtpl->parse('main.process_box');
}

// Filter options
$status_options = [
    -1 => '-- Tất cả trạng thái --',
    0 => $lang_module['req_status_0'],
    1 => $lang_module['req_status_1'],
    2 => $lang_module['req_status_2'],
    3 => $lang_module['req_status_3']
];
foreach ($status_options as $sk => $sv) {
    $xtpl->assign('FSTATUS', [
        'key' => $sk,
        'title' => $sv,
        'selected' => ($filter_status === $sk) ? 'selected="selected"' : ''
    ]);
    $xtpl->parse('main.filter_status');
}

$type_options = [
    'all' => '-- Tất cả loại YC --',
    'exchange_size' => $lang_module['req_type_exchange'],
    'repair' => $lang_module['req_type_repair']
];
foreach ($type_options as $tk => $tv) {
    $xtpl->assign('FTYPE', [
        'key' => $tk,
        'title' => $tv,
        'selected' => ($filter_type === $tk) ? 'selected="selected"' : ''
    ]);
    $xtpl->parse('main.filter_type');
}

$status_badges = [
    0 => '<span class="label label-warning">' . $lang_module['req_status_0'] . '</span>',
    1 => '<span class="label label-info">' . $lang_module['req_status_1'] . '</span>',
    2 => '<span class="label label-success">' . $lang_module['req_status_2'] . '</span>',
    3 => '<span class="label label-danger">' . $lang_module['req_status_3'] . '</span>'
];

if (!empty($rows)) {
    foreach ($rows as $row) {
        if ($row['request_type'] === 'exchange_size') {
            if ((int) $row['status'] === 2) {
                $size_detail = '<small>Đã đổi sang <strong>Size ' . nv_htmlspecialchars($row['target_size']) . '</strong></small>';
            } else {
                $size_detail = '<small>Size ' . nv_htmlspecialchars($row['shoe_size']) . ' &rarr; <strong>Size ' . nv_htmlspecialchars($row['target_size']) . '</strong></small>';
            }
            $type_badge = '<span class="label label-primary">' . $lang_module['req_type_exchange'] . '</span><br>' . $size_detail;
        } else {
            $type_badge = '<span class="label label-default">' . $lang_module['req_type_repair'] . '</span>';
        }

        $img_html = '';
        if (!empty($row['evidence_image'])) {
            $img_url = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $row['evidence_image'];
            $img_html = '<br><a href="' . $img_url . '" target="_blank" class="btn btn-xs btn-default"><i class="fa fa-image"></i> Xem ảnh</a>';
        }

        $xtpl->assign('ROW', [
            'id' => $row['id'],
            'warranty_code' => nv_htmlspecialchars($row['warranty_code']),
            'order_code' => nv_htmlspecialchars($row['order_code']),
            'product_title' => nv_htmlspecialchars($row['product_title']),
            'customer_name' => nv_htmlspecialchars($row['customer_name']),
            'customer_phone' => nv_htmlspecialchars($row['customer_phone']),
            'type_badge' => $type_badge,
            'reason' => $row['reason'] . $img_html,
            'admin_note' => !empty($row['admin_note']) ? $row['admin_note'] : '<em class="text-muted">Chưa phản hồi</em>',
            'status_badge' => $status_badges[(int) $row['status']] ?? '',
            'created_at' => nv_date('d/m/Y H:i', (int) $row['created_at']),
            'process_url' => NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=requests&amp;process_id=' . $row['id'],
            'delete_url' => NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=requests&amp;delete_id=' . $row['id'] . '&amp;checkss=' . md5($row['id'] . NV_CHECK_SESSION)
        ]);
        $xtpl->parse('main.row');
    }
} else {
    $xtpl->parse('main.empty');
}

$page_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=requests&amp;q=' . urlencode($q) . '&amp;filter_status=' . $filter_status . '&amp;filter_type=' . urlencode($filter_type);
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