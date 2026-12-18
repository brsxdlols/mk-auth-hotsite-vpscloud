<?php
// A system-level prepend for this page only, preserving the existing user hook.
function vpscloud_admin_user_prepend($directory, $ownPath) {
    $filename=ini_get('user_ini.filename');
    if (!$filename) return '';
    $ini=rtrim($directory,'/').'/'.$filename;
    if (!is_readable($ini)) return '';
    $settings=parse_ini_file($ini, false, INI_SCANNER_NORMAL);
    if (!is_array($settings)) throw new RuntimeException('Configuração PHP administrativa inválida.');
    $file=trim((string)($settings['auto_prepend_file'] ?? ''));
    if ($file==='' || strtolower($file)==='none') return '';
    if ($file[0]!=='/') $file=rtrim($directory,'/').'/'.$file;
    if (realpath($file)===realpath($ownPath)
        || realpath($file)===realpath(__DIR__.'/vpscloud-admin-layout.php')) return '';
    return $file;
}
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '')==='hotsite_layout.hhvm') {
    $vpscloudPreviousPrepend=vpscloud_admin_user_prepend('/opt/mk-auth/admin',__FILE__);
    if ($vpscloudPreviousPrepend!=='') require_once $vpscloudPreviousPrepend;
    unset($vpscloudPreviousPrepend);
    require_once __DIR__.'/vpscloud-admin-layout.php';
}
