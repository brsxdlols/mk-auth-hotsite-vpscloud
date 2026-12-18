<?php
if(PHP_SAPI!=='cli')exit;
require __DIR__.'/../theme/root/vpscloud-admin-prepend.php';
function prependCheck($ok,$label){if(!$ok)throw new RuntimeException($label);echo 'PASS '.$label.PHP_EOL;}
$directory=sys_get_temp_dir().'/vpscloud-prepend-test-'.bin2hex(random_bytes(6));
mkdir($directory,0700);
$filename=ini_get('user_ini.filename');
if(!$filename)throw new RuntimeException('user_ini.filename indisponível para teste');
$ini=$directory.'/'.$filename;
$previous=$directory.'/previous.php';
try {
    prependCheck(vpscloud_admin_user_prepend($directory,__FILE__)==='','sem user.ini não inventa hook');
    file_put_contents($previous,"<?php\n");
    file_put_contents($ini,'auto_prepend_file = "'.$previous.'"');
    prependCheck(vpscloud_admin_user_prepend($directory,__FILE__)===$previous,'preserva hook absoluto de outro módulo');
    file_put_contents($ini,'auto_prepend_file = "previous.php"');
    prependCheck(vpscloud_admin_user_prepend($directory,__FILE__)===$previous,'preserva hook relativo de outro módulo');
    file_put_contents($ini,'auto_prepend_file = "'.__FILE__.'"');
    prependCheck(vpscloud_admin_user_prepend($directory,__FILE__)==='','evita recursão do próprio carregador');
    file_put_contents($ini,'auto_prepend_file = "none"');
    prependCheck(vpscloud_admin_user_prepend($directory,__FILE__)==='','respeita prepend desativado');
} finally {
    if(is_file($ini))unlink($ini);
    if(is_file($previous))unlink($previous);
    rmdir($directory);
}
