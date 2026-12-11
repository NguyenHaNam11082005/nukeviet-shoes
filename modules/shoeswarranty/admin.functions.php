<?php

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE') or !defined('NV_IS_MODADMIN')) {
    exit('Stop!!!');
}

define('NV_IS_FILE_ADMIN', true);

$allow_func = [
    'main',
    'requests',
    'config'
];

if (!defined('NV_SW_TABLE_CARDS')) {
    define('NV_SW_TABLE_CARDS', $db_config['prefix'] . '_' . $module_data . '_cards');
    define('NV_SW_TABLE_REQUESTS', $db_config['prefix'] . '_' . $module_data . '_requests');
    define('NV_SW_TABLE_CONFIG', $db_config['prefix'] . '_' . $module_data . '_config');
}

/**
 * Lay cau hinh module shoes_warranty
 *
 * @return array
 */
function nv_sw_get_config()
{
    global $db;

    $defaults = [
        'warranty_months' => 12,
        'exchange_days' => 7,
        'auto_issue' => 1,
        'hotline' => '0988.123.456'
    ];

    try {
        $stmt = $db->query('SELECT config_name, config_value FROM ' . NV_SW_TABLE_CONFIG);
        while ($row = $stmt->fetch()) {
            $defaults[$row['config_name']] = $row['config_value'];
        }
    } catch (PDOException $e) {
        // Giu gia tri mac dinh neu bang chua ton tai
    }

    return $defaults;
}

/**
 * Sinh ma the bao hanh duy nhat dang BH-YYYY-XXXX
 *
 * @return string
 */
function nv_sw_generate_code()
{
    global $db;

    $year = date('Y', NV_CURRENTTIME);
    for ($i = 0; $i < 10; $i++) {
        $code = 'BH-' . $year . '-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 6));
        $stmt = $db->prepare('SELECT id FROM ' . NV_SW_TABLE_CARDS . ' WHERE warranty_code = :code LIMIT 1');
        $stmt->execute([':code' => $code]);
        if (!$stmt->fetch()) {
            return $code;
        }
    }

    return 'BH-' . $year . '-' . NV_CURRENTTIME;
}