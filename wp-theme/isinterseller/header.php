<?php
/**
 * Cabeçalho: mesma barra superior e menu do site institucional.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <!-- google-tag:inicio | Google Analytics 4 (G-HPP25SLRCY). Removida automaticamente no ambiente de teste -->
  <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WTSV2ZZ9"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
  </script>
  <!-- google-tag:fim -->
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#0D2240" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

  <!-- 1. BARRA INSTITUCIONAL SUPERIOR (TOPBAR) -->
  <div class="topbar">
    <div class="container topbar__inner">
      <div class="topbar__info">
        <span class="topbar__item">Consultoria Boutique em Benefícios e Seguros • Desde 1993</span>
        <span class="topbar__divider" aria-hidden="true"></span>
        <a href="tel:+551132971111" class="topbar__item topbar__hide-sm">(11) 3297-1111</a>
        <span class="topbar__divider" aria-hidden="true"></span>
        <a href="https://wa.me/5511974943297" target="_blank" rel="noopener" class="topbar__item topbar__hide-sm" aria-label="WhatsApp (11) 97494-3297">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
          (11) 97494-3297
        </a>
        <span class="topbar__divider" aria-hidden="true"></span>
        <a href="mailto:contato@isinterseller.com.br" class="topbar__item topbar__hide-sm">contato@isinterseller.com.br</a>
      </div>
      <a href="https://areadocliente.isinterseller.com.br/" target="_blank" rel="noopener" class="topbar__portal-link">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        Área do Cliente (RH)
      </a>
    </div>
  </div>

  <!-- 2. MENU SUPERIOR -->
  <header class="header">
    <div class="container header__inner">
      <a href="<?php echo esc_url( isi_site_url() ); ?>" class="brand" aria-label="IS Interseller — Início">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-is.png' ) ); ?>" alt="IS Interseller" class="brand__img" width="183" height="26" />
      </a>

      <nav class="nav" id="main-nav" aria-label="Navegação principal">
        <a href="<?php echo esc_url( isi_site_url( 'empresariais' ) ); ?>" class="nav__link">Seguros Empresariais</a>
        <a href="<?php echo esc_url( isi_site_url( 'metodologia' ) ); ?>" class="nav__link">Metodologia</a>
        <a href="<?php echo esc_url( isi_site_url( 'para-voce' ) ); ?>" class="nav__link">Seguros para Você</a>
        <a href="<?php echo esc_url( isi_site_url( 'sobre' ) ); ?>" class="nav__link">Sobre a IS</a>
        <a href="<?php echo esc_url( isi_blog_url() ); ?>" class="nav__link"<?php echo ( is_home() || is_singular( 'post' ) || is_archive() || is_search() ) ? ' aria-current="page"' : ''; ?>>Blog</a>
        <a href="<?php echo esc_url( isi_site_url( 'contato' ) ); ?>" class="nav__link">Contato</a>
      </nav>

      <div class="header__actions">
        <a href="https://wa.me/5511974943297?text=Ol%C3%A1%2C%20gostaria%20de%20falar%20com%20um%20especialista%20da%20IS%20Interseller." target="_blank" rel="noopener" class="btn-primary btn-primary--sm" id="header-cta">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.6 5.96L0 24l6.29-1.65a11.88 11.88 0 0 0 5.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.18-3.47-8.42zM12.07 21.8h-.01a9.89 9.89 0 0 1-5.05-1.38l-.36-.22-3.73.98 1-3.64-.24-.37a9.86 9.86 0 0 1-1.52-5.25c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.13 1.03 7 2.9a9.84 9.84 0 0 1 2.9 7c0 5.46-4.44 9.88-9.9 9.88zm5.43-7.42c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z"/></svg>
          Falar com Especialista
        </a>
        <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="main-nav">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main id="conteudo">
