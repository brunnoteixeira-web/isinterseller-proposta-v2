<?php
/**
 * Lista de artigos: blog, categorias, tags e busca.
 */

// A categoria genérica "Blog" funciona como a lista principal do blog.
$isi_generic_archive = is_category() && isi_is_generic_category( get_queried_object() );

if ( is_search() ) {
	$isi_kicker = 'Busca no blog';
	/* translators: termo pesquisado */
	$isi_title = sprintf( 'Resultados para “%s”', get_search_query() );
	$isi_lead  = '';
} elseif ( is_archive() && ! $isi_generic_archive ) {
	$isi_kicker = 'Conteúdos para o RH';
	$isi_title  = wp_strip_all_tags( get_the_archive_title() );
	$isi_lead   = wp_strip_all_tags( get_the_archive_description() );
} else {
	$isi_kicker = 'Conteúdos para o RH';
	$isi_title  = 'Benefícios em pauta';
	$isi_lead   = 'Artigos sobre plano de saúde empresarial, gestão de benefícios, seguros e saúde corporativa para apoiar as decisões do RH.';
}

$isi_current_cat = ( is_category() && ! $isi_generic_archive ) ? get_queried_object_id() : 0;
$isi_categories  = get_categories(
	array(
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 8,
		'hide_empty' => true,
		'exclude'    => isi_generic_category_ids(),
	)
);
?>

<section class="blog-hero">
  <div class="container blog-hero__inner">
    <div class="blog-hero__text">
      <span class="kicker"><?php echo esc_html( $isi_kicker ); ?></span>
      <h1 class="blog-hero__title"><?php echo esc_html( $isi_title ); ?></h1>
      <?php if ( $isi_lead ) : ?>
        <p class="section-lead"><?php echo esc_html( $isi_lead ); ?></p>
      <?php endif; ?>
    </div>
    <div class="blog-hero__search">
      <?php get_search_form(); ?>
    </div>
  </div>

  <?php if ( ! is_search() && ! empty( $isi_categories ) ) : ?>
    <div class="container">
      <nav class="blog-chips" aria-label="Categorias do blog">
        <a href="<?php echo esc_url( isi_blog_url() ); ?>" class="blog-chip<?php echo $isi_current_cat ? '' : ' is-active'; ?>"<?php echo $isi_current_cat ? '' : ' aria-current="page"'; ?>>Todos</a>
        <?php foreach ( $isi_categories as $isi_cat_item ) : ?>
          <?php $isi_active = ( $isi_current_cat === (int) $isi_cat_item->term_id ); ?>
          <a href="<?php echo esc_url( get_category_link( $isi_cat_item ) ); ?>" class="blog-chip<?php echo $isi_active ? ' is-active' : ''; ?>"<?php echo $isi_active ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $isi_cat_item->name ); ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  <?php endif; ?>
</section>

<section class="blog-list">
  <div class="container">
    <?php if ( have_posts() ) : ?>
      <div class="blog-grid blog-grid--archive">
        <?php
        while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/card' );
		endwhile;
		?>
      </div>
      <?php isi_pagination(); ?>
    <?php else : ?>
      <div class="blog-empty">
        <h2>Nenhum artigo encontrado</h2>
        <p>Tente outra palavra na busca ou veja todos os artigos do blog.</p>
        <a href="<?php echo esc_url( isi_blog_url() ); ?>" class="btn-primary">Ver todos os artigos</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php get_template_part( 'template-parts/cta' ); ?>
