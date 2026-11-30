<?php
/**
 * Category pill row shown under the header.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$senja_categories      = array();
$senja_current_term_id = is_tax( 'product_cat' ) ? (int) get_queried_object_id() : 0;
if ( class_exists( 'WooCommerce' ) ) {
	$senja_terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'number'     => 8,
		)
	);
	if ( ! is_wp_error( $senja_terms ) && ! empty( $senja_terms ) ) {
		foreach ( $senja_terms as $senja_term ) {
			$senja_term_link = get_term_link( $senja_term );
			if ( ! is_wp_error( $senja_term_link ) ) {
				$senja_categories[] = array(
					'name'    => $senja_term->name,
					'url'     => $senja_term_link,
					'current' => ( (int) $senja_term->term_id === $senja_current_term_id ),
				);
			}
		}
	}
}
if ( empty( $senja_categories ) ) {
	$senja_fallback_url = ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : '';
	if ( ! $senja_fallback_url ) {
		$senja_fallback_url = home_url( '/' );
	}
	$senja_categories = array(
		array(
			'name'    => __( 'All Products', 'senja-store' ),
			'url'     => $senja_fallback_url,
			'current' => false,
		),
		array(
			'name'    => __( 'New Arrivals', 'senja-store' ),
			'url'     => $senja_fallback_url,
			'current' => false,
		),
		array(
			'name'    => __( 'Best Sellers', 'senja-store' ),
			'url'     => $senja_fallback_url,
			'current' => false,
		),
		array(
			'name'    => __( 'Sale', 'senja-store' ),
			'url'     => $senja_fallback_url,
			'current' => false,
		),
	);
}
?>
<nav class="senja-category-pills" aria-label="<?php esc_attr_e( 'Product Categories', 'senja-store' ); ?>">
	<div class="senja-container">
		<ul>
			<?php foreach ( $senja_categories as $senja_category ) : ?>
				<li><a href="<?php echo esc_url( $senja_category['url'] ); ?>"<?php echo ! empty( $senja_category['current'] ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $senja_category['name'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</nav>
