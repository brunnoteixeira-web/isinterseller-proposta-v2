<?php
/**
 * Artigo do blog.
 */
get_header();

while ( have_posts() ) :
	the_post();
	$isi_cat   = isi_primary_category();
	$isi_url   = get_permalink();
	$isi_title = get_the_title();
	?>

<article <?php post_class( 'post' ); ?>>
  <header class="post-hero">
    <div class="container"><div class="post-hero__inner">
      <nav class="breadcrumb" aria-label="Você está em">
        <a href="<?php echo esc_url( isi_site_url() ); ?>">Início</a>
        <span aria-hidden="true">›</span>
        <a href="<?php echo esc_url( isi_blog_url() ); ?>">Blog</a>
        <?php if ( $isi_cat ) : ?>
          <span aria-hidden="true">›</span>
          <a href="<?php echo esc_url( get_category_link( $isi_cat ) ); ?>"><?php echo esc_html( $isi_cat->name ); ?></a>
        <?php endif; ?>
      </nav>

      <h1 class="post-hero__title"><?php the_title(); ?></h1>

      <div class="post-meta">
        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j \d\e F \d\e Y' ) ); ?></time>
        <span aria-hidden="true">·</span>
        <span><?php echo esc_html( isi_reading_time() ); ?> min de leitura</span>
        <?php if ( $isi_cat ) : ?>
          <span aria-hidden="true">·</span>
          <a href="<?php echo esc_url( get_category_link( $isi_cat ) ); ?>"><?php echo esc_html( $isi_cat->name ); ?></a>
        <?php endif; ?>
      </div>
    </div></div>
  </header>

  <?php if ( has_post_thumbnail() ) : ?>
    <div class="container">
      <figure class="post-cover">
        <?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
      </figure>
    </div>
  <?php endif; ?>

  <div class="container">
    <div class="entry-content">
      <?php
      the_content();
      wp_link_pages(
          array(
              'before' => '<nav class="page-links" aria-label="Páginas do artigo">',
              'after'  => '</nav>',
          )
      );
      ?>
    </div>

    <div class="post-share">
      <span class="post-share__label">Compartilhe:</span>
      <a class="post-share__link" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( $isi_title . ' ' . $isi_url ) ); ?>" target="_blank" rel="noopener">WhatsApp</a>
      <a class="post-share__link" href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $isi_url ) ); ?>" target="_blank" rel="noopener">LinkedIn</a>
      <a class="post-share__link" href="<?php echo esc_url( 'mailto:?subject=' . rawurlencode( $isi_title ) . '&body=' . rawurlencode( $isi_url ) ); ?>">E-mail</a>
    </div>
  </div>
</article>

	<?php
	get_template_part( 'template-parts/cta' );

	// Artigos relacionados: mesma categoria; se não houver, os mais recentes.
	$isi_related_args = array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $isi_cat ) {
		$isi_related_args['cat'] = $isi_cat->term_id;
	}
	$isi_related = new WP_Query( $isi_related_args );
	if ( ! $isi_related->have_posts() && $isi_cat ) {
		unset( $isi_related_args['cat'] );
		$isi_related = new WP_Query( $isi_related_args );
	}

	if ( $isi_related->have_posts() ) :
		?>
<section class="blog-related" aria-labelledby="related-title">
  <div class="container">
    <div class="section-head blog-related__head">
      <span class="kicker">Continue lendo</span>
      <h2 class="section-title" id="related-title">Outros artigos para o RH</h2>
    </div>
    <div class="blog-grid blog-grid--archive">
		<?php
		while ( $isi_related->have_posts() ) :
			$isi_related->the_post();
			get_template_part( 'template-parts/card' );
		endwhile;
		wp_reset_postdata();
		?>
    </div>
  </div>
</section>
		<?php
	endif;

endwhile;

get_footer();
