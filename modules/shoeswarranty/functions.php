<?php

if (!defined('NV_SYSTEM')) {
    exit('Stop!!!');
}

define('NV_IS_MOD_SHOES_WARRANTY', true);

if (!defined('NV_SW_TABLE_CARDS')) {
    define('NV_SW_TABLE_CARDS', $db_config['prefix'] . '_' . $module_data . '_cards');
    define('NV_SW_TABLE_REQUESTS', $db_config['prefix'] . '_' . $module_data . '_requests');
    define('NV_SW_TABLE_CONFIG', $db_config['prefix'] . '_' . $module_data . '_config');
}

/**
 * Lay cau hinh module phia Frontend
 *
 * @return array
 */
function nv_sw_get_front_config()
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
        // Fallback mac dinh
    }

    return $defaults;
}