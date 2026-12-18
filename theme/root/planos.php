<?php require_once __DIR__.'/vpscloud-meta.php'; try { vpscloud_meta_db(); ob_start('vpscloud_meta_html'); } catch(Throwable $e) { error_log($e->getMessage()); } ?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <base href="/">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#071b3a">
  <title><?php echo !empty($vpscloud_signup_page) ? "Escolha seu plano e cadastre-se" : "Todos os planos"; ?></title>
  <link rel="icon" href="mkfiles/logo.jpg?v=abgs2">
  <link rel="stylesheet" href="midias_vpscloud/css/modern-vpscloud.css?v=20260902-1">
  <link rel="stylesheet" href="midias_vpscloud/css/modern-vpscloud-v2.css?v=20261217-1">
</head>
<body id="topo">
  <header class="site-header">
    <div class="topbar"><div class="wrap live-info"><strong>Hoje é um excelente dia para navegar!</strong><div class="today"><span id="live-date">00/00/0000</span><time id="live-clock">00:00:00</time></div></div></div>
    <div class="nav wrap">
      <a class="brand" href="/#inicio"><span class="brand-frame"><img src="mkfiles/logo.jpg?v=abgs2" alt="Logo do provedor"></span><span data-name>Provedor de Internet</span></a>
      <button class="menu-btn" aria-label="Abrir menu" aria-expanded="false">☰</button>
      <nav><a href="/#inicio">Início</a><a href="/#beneficios">Experiências</a><a href="/planos.php">Planos</a><a href="/#atendimento">Contato</a><a href="/cadastro">Cadastro</a><a class="nav-cta" href="/central/">Central do Assinante</a></nav>
    </div>
  </header>

  <main><section class="section plans-section all-plans-section" id="todos-planos"><div class="wrap"><div class="section-head light"><h2><?php echo !empty($vpscloud_signup_page) ? "Escolha seu plano" : "Todos os planos"; ?></h2><p><?php echo !empty($vpscloud_signup_page) ? "Selecione uma opção para continuar o cadastro." : "Compare as opções e escolha o plano para você."; ?></p></div><div id="all-plans" class="all-plans-grid"></div></div></section><div class="catalog-contact"><a class="btn primary" href="/#atendimento">Falar com nossa equipe</a></div></main>

  <footer><div class="wrap footer-grid"><div class="footer-brand"><img src="mkfiles/logo.jpg?v=abgs2" alt="Logo"><strong data-name>Provedor de Internet</strong><p>Conectando pessoas e possibilidades.</p></div><div><b>Navegação</b><a href="/#inicio">Início</a><a href="/#beneficios">Experiências</a><a href="/planos.php">Planos</a></div><div><b>Atendimento</b><a data-phone-link><span data-phone></span></a><a data-email-link><span data-email></span></a><a data-whatsapp target="_blank">WhatsApp</a></div></div><div class="copyright"><div class="wrap copyright-row"><span>© <span id="year"></span> <span data-name>Provedor</span>. Todos os direitos reservados.</span><span class="footer-visitor">Seu IP: <b id="visitor-ip">carregando…</b><i></i>Você é o acesso nº <b id="visitor-count">—</b></span></div></div></footer>
  <a class="back-to-top" href="#topo" aria-label="Voltar ao topo"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 14 6-6 6 6M12 8v12"/></svg></a>
  <a class="floating-wa" data-whatsapp target="_blank" aria-label="WhatsApp">✆</a>
  <script src="midias_vpscloud/js/modern-vpscloud.js?v=20261217-1"></script>
<script src="/midias_vpscloud/js/signup-picker.js?v=20260912-1"></script></body></html>
