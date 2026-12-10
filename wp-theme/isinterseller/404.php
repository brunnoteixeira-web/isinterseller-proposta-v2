<?php
/**
 * Página não encontrada.
 */
get_header();
?>
<section class="blog-hero blog-hero--404">
  <div class="container blog-hero__inner">
    <div class="blog-hero__text">
      <span class="kicker">Erro 404</span>
      <h1 class="blog-hero__title">Página não encontrada</h1>
      <p class="section-lead">O endereço pode ter mudado. Procure o assunto no blog ou volte para a página inicial.</p>
      <div class="blog-404__actions">
        <a href="<?php echo esc_url( isi_site_url() ); ?>" class="btn-primary">Ir para a página inicial</a>
        <a href="<?php echo esc_url( isi_blog_url() ); ?>" class="blog-404__link">Ver o blog →</a>
      </div>
    </div>
    <div class="blog-hero__search">
      <?php get_search_form(); ?>
    </div>
  </div>
</section>
<?php
get_footer();
