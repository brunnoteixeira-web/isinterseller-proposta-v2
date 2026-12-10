  </main>

  <!-- 10. RODAPÉ ENXUTO -->
  <footer class="footer">
    <div class="container">
      <div class="footer__top">
        <a href="<?php echo esc_url( isi_site_url() ); ?>" class="brand" aria-label="IS Interseller">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-is.png' ) ); ?>" alt="IS Interseller" class="brand__img brand__img--footer" width="197" height="28" />
        </a>

        <div class="footer__links">
          <a href="<?php echo esc_url( isi_site_url( 'empresariais' ) ); ?>">Seguros Empresariais</a>
          <a href="<?php echo esc_url( isi_site_url( 'metodologia' ) ); ?>">Metodologia</a>
          <a href="<?php echo esc_url( isi_site_url( 'para-voce' ) ); ?>">Seguros para Você</a>
          <a href="<?php echo esc_url( isi_site_url( 'sobre' ) ); ?>">Sobre a IS</a>
          <a href="<?php echo esc_url( isi_blog_url() ); ?>">Blog</a>
          <a href="https://areadocliente.isinterseller.com.br/" target="_blank" rel="noopener">Área do Cliente</a>
          <a href="<?php echo esc_url( home_url( '/privacidade.html' ) ); ?>">Privacidade</a>
        </div>

        <div class="footer__socials" aria-label="Redes Sociais">
          <a href="https://www.facebook.com/isinterseller" target="_blank" rel="noopener" class="social-link" aria-label="Facebook IS Interseller">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
          </a>
          <a href="https://www.instagram.com/isinterseller/" target="_blank" rel="noopener" class="social-link" aria-label="Instagram IS Interseller">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a href="https://www.linkedin.com/company/isinterseller/" target="_blank" rel="noopener" class="social-link" aria-label="LinkedIn IS Interseller">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z"/></svg>
          </a>
        </div>
      </div>

      <div class="footer__bottom">
        <span>© 1993–<?php echo esc_html( gmdate( 'Y' ) ); ?> IS Interseller — Consultoria Boutique em Benefícios e Seguros</span>
        <span>Todos os direitos reservados. SUSEP nº 202064186 · CNPJ 71.733.836/0001-43</span>
      </div>
    </div>
  </footer>


<?php wp_footer(); ?>
</body>
</html>
