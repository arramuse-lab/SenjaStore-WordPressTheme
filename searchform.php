<?php
/**
 * The search form.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$senja_search_id          = wp_unique_id( 'senja-search-' );
$senja_search_placeholder = class_exists( 'WooCommerce' )
	? _x( 'Search products&hellip;', 'placeholder', 'senja-store' )
	: _x( 'Search&hellip;', 'placeholder', 'senja-store' );
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $senja_search_id ); ?>">
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'senja-store' ); ?></span>
		<input id="<?php echo esc_attr( $senja_search_id ); ?>" type="search" class="search-field" placeholder="<?php echo esc_attr( $senja_search_placeholder ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
	</label>
	<input type="submit" class="search-submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'senja-store' ); ?>">
</form>
