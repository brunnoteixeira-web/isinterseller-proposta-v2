<?php
/**
 * Páginas do WordPress (ex.: Política de Privacidade).
 */
get_header();

while ( have_posts() ) :
	the_post();
	?>
<article <?php post_class( 'post post--page' ); ?>>
  <header class="post-hero">
    <div class="container"><div class="post-hero__inner">
      <h1 class="post-hero__title"><?php the_title(); ?></h1>
    </div></div>
  </header>
  <div class="container">
    <div class="entry-content">
      <?php the_content(); ?>
    </div>
  </div>
</article>
	<?php
endwhile;

get_footer();
