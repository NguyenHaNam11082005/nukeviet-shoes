<?php

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$module_version = [
    'name' => 'Shoes Warranty',
    'modfuncs' => 'main,request',
    'submenu' => 'main,request',
    'change_submenu' => 0,
    'is_sysmod' => 0,
    'virtual' => 1,
    'version' => '4.6.02',
    'date' => 'Fri, 11 Dec 2026 22:00:00 GMT',
    'author' => 'Shop Giay Chinh Hang Team',
    'uploads_dir' => [isset($module_upload) ? $module_upload : 'shoes_warranty'],
    'note' => 'Module Bao hanh dien tu va Doi Size giay tich hop Module Shops'
];