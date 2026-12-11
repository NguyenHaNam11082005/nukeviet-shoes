<?php

if (!defined('NV_IS_FILE_MODULES')) {
    exit('Stop!!!');
}

$sql_drop_module = [];
$sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $db_config['prefix'] . '_' . $module_data . '_requests';
$sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $db_config['prefix'] . '_' . $module_data . '_cards';
$sql_drop_module[] = 'DROP TABLE IF EXISTS ' . $db_config['prefix'] . '_' . $module_data . '_config';

$sql_create_module = $sql_drop_module;

$sql_create_module[] = 'CREATE TABLE ' . $db_config['prefix'] . '_' . $module_data . '_cards (
    id int(11) unsigned NOT NULL AUTO_INCREMENT,
    warranty_code varchar(50) NOT NULL,
    order_id int(11) unsigned NOT NULL DEFAULT 0,
    order_code varchar(50) NOT NULL DEFAULT "",
    product_id int(11) unsigned NOT NULL DEFAULT 0,
    product_title varchar(255) NOT NULL DEFAULT "",
    shoe_size varchar(30) NOT NULL DEFAULT "",
    customer_name varchar(150) NOT NULL DEFAULT "",
    customer_phone varchar(30) NOT NULL DEFAULT "",
    start_time int(11) unsigned NOT NULL DEFAULT 0,
    expire_time int(11) unsigned NOT NULL DEFAULT 0,
    status tinyint(2) NOT NULL DEFAULT 1 COMMENT "1: Hieu luc, 0: Da khoa/Huy",
    note text,
    created_at int(11) unsigned NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY warranty_code (warranty_code),
    KEY idx_order_code (order_code),
    KEY idx_customer_phone (customer_phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

$sql_create_module[] = 'CREATE TABLE ' . $db_config['prefix'] . '_' . $module_data . '_requests (
    id int(11) unsigned NOT NULL AUTO_INCREMENT,
    card_id int(11) unsigned NOT NULL,
    request_type varchar(30) NOT NULL DEFAULT "exchange_size" COMMENT "exchange_size | repair",
    target_size varchar(30) NOT NULL DEFAULT "",
    reason text NOT NULL,
    evidence_image varchar(255) NOT NULL DEFAULT "",
    admin_note text,
    status tinyint(2) NOT NULL DEFAULT 0 COMMENT "0: Cho duyet, 1: Da duyet, 2: Hoan tat, 3: Tu choi",
    created_at int(11) unsigned NOT NULL DEFAULT 0,
    updated_at int(11) unsigned NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_card_id (card_id),
    KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

$sql_create_module[] = 'CREATE TABLE ' . $db_config['prefix'] . '_' . $module_data . '_config (
    config_name varchar(50) NOT NULL,
    config_value varchar(255) NOT NULL DEFAULT "",
    PRIMARY KEY (config_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $module_data . "_config (config_name, config_value) VALUES
    ('warranty_months', '12'),
    ('exchange_days', '7'),
    ('auto_issue', '1'),
    ('hotline', '0988.123.456')";