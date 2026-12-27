<?php
/**
 * Title: Local Store & Pickup Info
 * Slug: senja-store/local-store-info
 * Categories: senja-store
 * Description: Storefront address, opening hours, and in-store pickup details aligned with local search listings.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"className":"is-style-senja-liquid-glass","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-senja-liquid-glass">
	<!-- wp:heading {"level":2} -->
	<h2 class="wp-block-heading"><?php echo esc_html__( 'Visit Our Store & Local Pickup', 'senja-store' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Store Address', 'senja-store' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Jl. Kemang Raya No. 42, Jakarta Selatan 12730', 'senja-store' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Keep your street address, phone number, and hours identical to your Google Business Profile for consistent local search visibility.', 'senja-store' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Opening Hours', 'senja-store' ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:list -->
			<ul class="wp-block-list"><!-- wp:list-item -->
			<li><?php echo esc_html__( 'Monday – Friday: 09:00 – 20:00', 'senja-store' ); ?></li>
			<!-- /wp:list-item --><!-- wp:list-item -->
			<li><?php echo esc_html__( 'Saturday – Sunday: 10:00 – 21:00', 'senja-store' ); ?></li>
			<!-- /wp:list-item --><!-- wp:list-item -->
			<li><?php echo esc_html__( 'In-Store Pickup: Ready in 2 hours', 'senja-store' ); ?></li>
			<!-- /wp:list-item --></ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
