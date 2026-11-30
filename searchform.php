<?php
/**
 * The search form.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$GLOBALS['senja_store_search_form_count'] = isset( $GLOBALS['senja_store_search_form_count'] ) ? (int) $GLOBALS['senja_store_search_form_count'] + 1 : 1;
$senja_search_id                          = wp_unique_id( 'senja-search-' );
$senja_is_primary                         = ( 1 === $GLOBALS['senja_store_search_form_count'] );
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo $senja_is_primary ? ' toolname="search_store" tooldescription="' . esc_attr__( 'Search products and articles in the store by keyword', 'senja-store' ) . '" toolautosubmit' : ''; ?>>
	<label for="<?php echo esc_attr( $senja_search_id ); ?>">
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'senja-store' ); ?></span>
		<input id="<?php echo esc_attr( $senja_search_id ); ?>" type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search products&hellip;', 'placeholder', 'senja-store' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s"<?php echo $senja_is_primary ? ' toolparamtitle="query" toolparamdescription="' . esc_attr__( 'Keywords to search for products or articles', 'senja-store' ) . '"' : ''; ?>>
	</label>
	<input type="submit" class="search-submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'senja-store' ); ?>">
</form>
