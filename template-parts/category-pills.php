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
	$senja_categories = array(
		array(
			'name'    => esc_html__( 'All Products', 'senja-store' ),
			'url'     => esc_url( home_url( '/' ) ),
			'current' => false,
		),
		array(
			'name'    => esc_html__( 'New Arrivals', 'senja-store' ),
			'url'     => esc_url( home_url( '/' ) ),
			'current' => false,
		),
		array(
			'name'    => esc_html__( 'Best Sellers', 'senja-store' ),
			'url'     => esc_url( home_url( '/' ) ),
			'current' => false,
		),
		array(
			'name'    => esc_html__( 'Sale', 'senja-store' ),
			'url'     => esc_url( home_url( '/' ) ),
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
