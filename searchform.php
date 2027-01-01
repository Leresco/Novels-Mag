<?php
/**
 * Accessible search form.
 * @package Novels_Mag
 */
?>
<form role="search" method="get" class="nm-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
 <label class="screen-reader-text" for="nm-search-field"><?php esc_html_e( 'Search for:', 'novels-mag' ); ?></label>
 <input id="nm-search-field" type="search" class="search-field" placeholder="<?php esc_attr_e( 'Search articles, topics and authors…', 'novels-mag' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
 <button type="submit"><?php esc_html_e( 'Search', 'novels-mag' ); ?></button>
</form>
