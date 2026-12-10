<?php
/**
 * Card de artigo usado na lista do blog, categorias, busca e relacionados.
 */
$isi_cat = isi_primary_category();
?>
<article <?php post_class( 'blog-card blog-card--media' ); ?>>
  <a href="<?php the_permalink(); ?>" class="blog-card__thumb" tabindex="-1" aria-hidden="true">
    <?php if ( has_post_thumbnail() ) : ?>
      <?php the_post_thumbnail( 'isi-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
    <?php else : ?>
      <span class="blog-card__thumb-fallback">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-is.png' ) ); ?>" alt="" width="140" height="20" loading="lazy" />
      </span>
    <?php endif; ?>
  </a>
  <div class="blog-card__body">
    <div class="blog-card__meta">
      <?php if ( $isi_cat ) : ?>
        <span><?php echo esc_html( $isi_cat->name ); ?></span>
        <span aria-hidden="true">•</span>
      <?php endif; ?>
      <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></time>
    </div>
    <h3 class="blog-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p class="blog-card__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
  </div>
  <a href="<?php the_permalink(); ?>" class="blog-card__link">Ler artigo <span aria-hidden="true">→</span><span class="screen-reader-text">: <?php the_title(); ?></span></a>
</article>
