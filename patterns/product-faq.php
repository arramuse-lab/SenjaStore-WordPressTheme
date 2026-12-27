<?php
/**
 * Title: Product & Shipping FAQ
 * Slug: senja-store/product-faq
 * Categories: senja-store
 * Description: Accessible expandable FAQ section for sizing, materials, shipping times, and return policy.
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
	<h2 class="wp-block-heading"><?php echo esc_html__( 'Frequently Asked Questions', 'senja-store' ); ?></h2>
	<!-- /wp:heading -->
	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php echo esc_html__( 'How long does shipping take and how can I track my order?', 'senja-store' ); ?></summary><!-- wp:paragraph -->
	<p><?php echo esc_html__( 'Orders confirmed before 2 PM are dispatched the same business day. A tracking link is emailed automatically once the courier scans your parcel.', 'senja-store' ); ?></p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->
	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php echo esc_html__( 'What is your return and exchange policy?', 'senja-store' ); ?></summary><!-- wp:paragraph -->
	<p><?php echo esc_html__( 'Unused items in original packaging can be exchanged or refunded within 30 days of delivery. Contact our support team with your order number to start a return.', 'senja-store' ); ?></p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->
	<!-- wp:details -->
	<details class="wp-block-details"><summary><?php echo esc_html__( 'Are product colours and dimensions accurate to what is shown?', 'senja-store' ); ?></summary><!-- wp:paragraph -->
	<p><?php echo esc_html__( 'Every item is measured manually and photographed in natural daylight. Minor tone variations can occur across individual screens and natural materials.', 'senja-store' ); ?></p>
	<!-- /wp:paragraph --></details>
	<!-- /wp:details -->
</div>
<!-- /wp:group -->
