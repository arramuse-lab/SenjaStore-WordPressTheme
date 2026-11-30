<?php
/**
 * The search form.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$senja_search_id = wp_unique_id( 'senja-search-' );
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" toolname="search_store" tooldescription="<?php esc_attr_e( 'Search products and articles in the store by keyword', 'senja-store' ); ?>" toolautosubmit>
	<label for="<?php echo esc_attr( $senja_search_id ); ?>">
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'senja-store' ); ?></span>
		<input id="<?php echo esc_attr( $senja_search_id ); ?>" type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search products&hellip;', 'placeholder', 'senja-store' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" toolparamtitle="query" toolparamdescription="<?php esc_attr_e( 'Keywords to search for products or articles', 'senja-store' ); ?>">
	</label>
	<input type="submit" class="search-submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'senja-store' ); ?>">
</form>
