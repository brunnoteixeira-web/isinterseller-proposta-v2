<?php
/**
 * Página com o endereço /blog/: mostra a lista de artigos mesmo antes de
 * "Página de posts" ser definida em Configurações › Leitura (útil na prévia do tema).
 */
get_header();

global $wp_query;
$isi_original_query = $wp_query;
$isi_paged          = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
$wp_query = new WP_Query(
	array(
		'post_type'   => 'post',
		'post_status' => 'publish',
		'paged'          => $isi_paged,
		'posts_per_page' => ISI_POSTS_PER_PAGE,
	)
);

get_template_part( 'template-parts/listing' );

// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
$wp_query = $isi_original_query;
wp_reset_postdata();

get_footer();
