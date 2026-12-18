<?php
header('Cache-Control: no-store, max-age=0');
require_once __DIR__.'/vpscloud-db.php';
require_once __DIR__.'/vpscloud-layout.php';
try {
    $selected=vpscloud_selected_layout(vpscloud_db());
    if (isset(vpscloud_layouts()[$selected])) {
        $vpscloud_signup_page=true;
        require __DIR__.'/planos.php';
        exit;
    }
} catch (Throwable $e) {
    error_log('VPS CLOUD cadastro: '.$e->getMessage());
    http_response_code(503);
    echo 'Não foi possível carregar o cadastro. Tente novamente mais tarde.';
    exit;
}
// Other themes keep the native registration entrypoint and its original form.
if (is_file(__DIR__.'/cadastro.hhvm')) {
    $_SERVER['SCRIPT_FILENAME']=__DIR__.'/cadastro.hhvm';
    $_SERVER['PHP_SELF']='/cadastro.hhvm';
    require __DIR__.'/cadastro.hhvm';
    exit;
}
header('Location: /', true, 302);
