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
$senja_has_woo         = class_exists( 'WooCommerce' );
$senja_nav_label       = __( 'Categories', 'senja-store' );
$senja_current_term_id = is_tax( 'product_cat' ) ? (int) get_queried_object_id() : 0;

if ( $senja_has_woo ) {
	$senja_nav_label = __( 'Product Categories', 'senja-store' );
	$senja_terms     = get_terms(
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
} else {
	$senja_current_cat_id = is_category() ? (int) get_queried_object_id() : 0;
	$senja_post_cats      = get_categories(
		array(
			'hide_empty' => true,
			'number'     => 8,
		)
	);
	if ( ! empty( $senja_post_cats ) ) {
		foreach ( $senja_post_cats as $senja_cat ) {
			$senja_cat_link = get_category_link( $senja_cat->term_id );
			if ( ! is_wp_error( $senja_cat_link ) ) {
				$senja_categories[] = array(
					'name'    => $senja_cat->name,
					'url'     => $senja_cat_link,
					'current' => ( (int) $senja_cat->term_id === $senja_current_cat_id ),
				);
			}
		}
	}
}

if ( empty( $senja_categories ) ) {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	$senja_fallback_url = ( $senja_has_woo && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : '';
	if ( ! $senja_fallback_url ) {
		return;
	}
	$senja_categories = array(
		array(
			'name'    => __( 'All Products', 'senja-store' ),
			'url'     => $senja_fallback_url,
			'current' => false,
		),
	);
}
?>
<nav class="senja-category-pills" aria-label="<?php echo esc_attr( $senja_nav_label ); ?>">
	<div class="senja-container">
		<ul>
			<?php foreach ( $senja_categories as $senja_category ) : ?>
				<li><a href="<?php echo esc_url( $senja_category['url'] ); ?>"<?php echo ! empty( $senja_category['current'] ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $senja_category['name'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</nav>
