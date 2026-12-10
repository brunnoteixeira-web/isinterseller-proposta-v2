<?php
/**
 * Formulário de busca do blog.
 */
$isi_search_id = 'busca-' . wp_unique_id();
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
  <label class="screen-reader-text" for="<?php echo esc_attr( $isi_search_id ); ?>">Buscar no blog</label>
  <input type="search" id="<?php echo esc_attr( $isi_search_id ); ?>" class="search-form__input" placeholder="Buscar artigos…" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
  <input type="hidden" name="post_type" value="post" />
  <button type="submit" class="search-form__button" aria-label="Buscar">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
  </button>
</form>
