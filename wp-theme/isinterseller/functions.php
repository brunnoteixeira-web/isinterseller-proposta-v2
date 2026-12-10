<?php
/**
 * IS Interseller: funções do tema do blog.
 * Compatível com PHP 7.2+ (sem sintaxe exclusiva do PHP 8).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ISI_VERSION', '1.0.6' );
define( 'ISI_POSTS_PER_PAGE', 12 ); // divisível por 3, 2 e 1: sem lacunas no computador, tablet e celular

/**
 * Recursos do tema.
 */
function isi_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	add_image_size( 'isi-card', 720, 405, true );
	add_image_size( 'isi-hero', 1200, 675, true );
}
add_action( 'after_setup_theme', 'isi_setup' );

/**
 * Estilos e scripts.
 */
function isi_assets() {
	wp_enqueue_style(
		'isi-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Nunito+Sans:opsz,wght@6..12,400;6..12,600;6..12,700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'isi-site', get_theme_file_uri( 'assets/css/site.css' ), array( 'isi-fonts' ), ISI_VERSION );
	wp_enqueue_style( 'isi-blog', get_theme_file_uri( 'assets/css/blog.css' ), array( 'isi-site' ), ISI_VERSION );
	wp_enqueue_script( 'isi-theme', get_theme_file_uri( 'assets/js/theme.js' ), array(), ISI_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'isi_assets' );

/**
 * Conexão antecipada com o Google Fonts.
 */
function isi_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'isi_resource_hints', 10, 2 );

/**
 * Favicon do tema, usado só se o "Ícone do site" não estiver definido no WordPress.
 */
function isi_favicon_fallback() {
	if ( has_site_icon() ) {
		return;
	}
	$img = get_theme_file_uri( 'assets/img/' );
	echo '<link rel="icon" href="' . esc_url( $img . 'favicon-32.png' ) . '" sizes="32x32" type="image/png" />' . "\n";
	echo '<link rel="icon" href="' . esc_url( $img . 'icon-192.png' ) . '" sizes="192x192" type="image/png" />' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $img . 'apple-touch-icon.png' ) . '" />' . "\n";
}
add_action( 'wp_head', 'isi_favicon_fallback', 5 );

/**
 * Resumo dos cards.
 */
function isi_excerpt_length() {
	return 26;
}
add_filter( 'excerpt_length', 'isi_excerpt_length', 99 );

function isi_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'isi_excerpt_more' );

/**
 * Endereço do site institucional (home) e de suas seções.
 */
function isi_site_url( $anchor = '' ) {
	$url = home_url( '/' );
	if ( $anchor ) {
		$url .= '#' . ltrim( $anchor, '#' );
	}
	return $url;
}

/**
 * Endereço da lista do blog (página definida em Configurações › Leitura).
 */
function isi_blog_url() {
	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id ) {
		return get_permalink( $page_id );
	}
	return home_url( '/blog/' );
}

/**
 * Categoria principal do post (ignora "Sem categoria").
 */
function isi_primary_category( $post_id = null ) {
	$cats = get_the_category( $post_id );
	if ( empty( $cats ) ) {
		return null;
	}
	foreach ( $cats as $cat ) {
		if ( ! isi_is_generic_category( $cat ) ) {
			return $cat;
		}
	}
	return null;
}

/**
 * Categorias genéricas que não acrescentam informação ("Sem categoria", "Blog").
 */
function isi_is_generic_category( $cat ) {
	$generic = array( 'sem-categoria', 'uncategorized', 'blog' );
	return in_array( $cat->slug, $generic, true ) || 'blog' === strtolower( trim( $cat->name ) );
}

/**
 * IDs das categorias genéricas, para não aparecerem nos filtros da lista.
 */
function isi_generic_category_ids() {
	$ids = array( (int) get_option( 'default_category' ) );
	foreach ( get_categories( array( 'hide_empty' => false ) ) as $cat ) {
		if ( isi_is_generic_category( $cat ) ) {
			$ids[] = (int) $cat->term_id;
		}
	}
	return array_values( array_unique( $ids ) );
}

/**
 * Tempo estimado de leitura, em minutos.
 */
function isi_reading_time( $post_id = null ) {
	$content = get_post_field( 'post_content', $post_id );
	$text    = trim( wp_strip_all_tags( strip_shortcodes( $content ) ) );
	$words   = $text ? count( preg_split( '/\s+/u', $text ) ) : 0;
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Paginação da lista do blog.
 */
function isi_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => '← Anteriores',
			'next_text'          => 'Próximos →',
			'screen_reader_text' => 'Navegação entre páginas do blog',
		)
	);
}

/**
 * Remove o prefixo "Categoria:" dos títulos de arquivo.
 */
function isi_archive_title( $title ) {
	if ( is_category() || is_tag() ) {
		return single_term_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'isi_archive_title' );

/**
 * 12 artigos por página na lista do blog, categorias e busca.
 */
function isi_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() || $query->is_archive() || $query->is_search() ) {
		$query->set( 'posts_per_page', ISI_POSTS_PER_PAGE );
	}
}
add_action( 'pre_get_posts', 'isi_posts_per_page' );
