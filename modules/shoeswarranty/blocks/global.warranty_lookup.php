<?php

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

if (!nv_function_exists('nv_block_shoes_warranty_lookup')) {
    function nv_block_shoes_warranty_lookup($block_config)
    {
        global $site_mods, $global_config;

        $mod_name = !empty($block_config['module']) ? $block_config['module'] : '';
        if (empty($mod_name) || !isset($site_mods[$mod_name])) {
            foreach ($site_mods as $m_key => $m_val) {
                if ($m_val['module_file'] === 'shoes-warranty') {
                    $mod_name = $m_key;
                    break;
                }
            }
        }
        if (empty($mod_name)) {
            $mod_name = 'shoeswarranty';
        }

        $note = !empty($block_config['title_note']) ? nv_htmlspecialchars($block_config['title_note']) : 'Nhập Mã đơn hàng, Mã thẻ BH hoặc SĐT để kiểm tra';
        $mod_file = isset($site_mods[$mod_name]['module_file']) ? $site_mods[$mod_name]['module_file'] : 'shoes-warranty';

        $tpl_dir = NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $mod_file;
        if (!file_exists($tpl_dir . '/block_lookup.tpl')) {
            $tpl_dir = NV_ROOTDIR . '/themes/shopgiay/modules/' . $mod_file;
        }

        if (file_exists($tpl_dir . '/block_lookup.tpl')) {
            $xtpl = new XTemplate('block_lookup.tpl', $tpl_dir);
            $xtpl->assign('FORM_ACTION', NV_BASE_SITEURL . 'index.php');
            $xtpl->assign('NV_LANG_VARIABLE', NV_LANG_VARIABLE);
            $xtpl->assign('NV_LANG_DATA', NV_LANG_DATA);
            $xtpl->assign('NV_NAME_VARIABLE', NV_NAME_VARIABLE);
            $xtpl->assign('MODULE_NAME', $mod_name);
            $xtpl->assign('NOTE', $note);
            $xtpl->parse('main');
            return $xtpl->text('main');
        }

        return '<div style="background:#fff; border:1px solid #e5e5e5; border-top:3px solid #ff3e3e; padding:12px; border-radius:4px;">'
            . '<p style="font-size:12px; color:#555; margin-bottom:8px;">' . $note . '</p>'
            . '<form action="' . NV_BASE_SITEURL . 'index.php" method="get">'
            . '<input type="hidden" name="' . NV_LANG_VARIABLE . '" value="' . NV_LANG_DATA . '">'
            . '<input type="hidden" name="' . NV_NAME_VARIABLE . '" value="' . nv_htmlspecialchars($mod_name) . '">'
            . '<div class="form-group" style="margin-bottom:8px;">'
            . '<input type="text" name="q" class="form-control input-sm" placeholder="Mã đơn / Mã thẻ / SĐT..." required>'
            . '</div>'
            . '<button type="submit" class="btn btn-sm btn-block" style="background:#111111; color:#fff;">'
            . '<i class="fa fa-shield"></i> Kiểm tra bảo hành'
            . '</button>'
            . '</form></div>';
    }
}

if (defined('NV_SYSTEM')) {
    $content = nv_block_shoes_warranty_lookup($block_config);
}