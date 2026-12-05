<?php
/**
 * Presentational WooCommerce layout wrappers and interactive Product SKU UI.
 *
 * Strictly theme-territory presentation:
 * - Layout containers and AJAX cart count fragments
 * - Interactive SKU badges, variant SKU swatches, and 1-click Copy SKU controls
 *   for WooCommerce loops, single product pages, and standalone showcase cards
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wrap WooCommerce shop and product templates in Senja Store's layout containers.
 */
function senja_store_woocommerce_wrapper_start() {
	echo '<main id="primary" class="site-main" tabindex="-1"><div class="senja-content-wrap"><div class="site-content"><div id="primary-content">';
}

/**
 * Close WooCommerce layout containers and render the sidebar.
 */
function senja_store_woocommerce_wrapper_end() {
	echo '</div>';
	get_sidebar();
	echo '</div></div></main>';
}

/**
 * Replace default WooCommerce content wrappers after WooCommerce registers its hooks.
 */
function senja_store_register_woocommerce_wrappers() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	add_action( 'woocommerce_before_main_content', 'senja_store_woocommerce_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'senja_store_woocommerce_wrapper_end', 10 );
}
add_action( 'init', 'senja_store_register_woocommerce_wrappers', 20 );

/**
 * Refresh the header cart count via WooCommerce AJAX cart fragments.
 *
 * @param array $fragments Cart fragments.
 * @return array
 */
function senja_store_cart_fragments( $fragments ) {
	$count                          = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	$fragments['.senja-cart-count'] = '<span class="senja-cart-count">' . esc_html( $count ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'senja_store_cart_fragments' );

/**
 * Return human-readable stock label and CSS state modifier for a WooCommerce product.
 *
 * @param WC_Product $product Product or variation instance.
 * @return array{label:string,state:string}
 */
function senja_store_get_product_stock_badge( $product ) {
	if ( ! is_object( $product ) || ! method_exists( $product, 'is_in_stock' ) ) {
		return array(
			'label' => __( 'In stock', 'senja-store' ),
			'state' => 'in',
		);
	}
	if ( ! $product->is_in_stock() ) {
		return array(
			'label' => __( 'Out of stock', 'senja-store' ),
			'state' => 'out',
		);
	}
	if ( method_exists( $product, 'managing_stock' ) && $product->managing_stock() ) {
		$qty = (int) $product->get_stock_quantity();
		if ( $qty > 0 && $qty <= 5 ) {
			return array(
				'label' => sprintf(
					/* translators: %d: remaining units in stock. */
					__( 'Only %d left', 'senja-store' ),
					$qty
				),
				'state' => 'low',
			);
		}
	}
	return array(
		'label' => __( 'In stock', 'senja-store' ),
		'state' => 'in',
	);
}

/**
 * Collect interactive variation SKU entries for a WooCommerce variable product.
 *
 * @param WC_Product $product Variable product instance.
 * @param int        $limit   Maximum chips to render on cards/panels.
 * @return array
 */
function senja_store_get_variation_sku_items( $product, $limit = 4 ) {
	if ( ! is_object( $product ) || ! method_exists( $product, 'is_type' ) || ! $product->is_type( 'variable' ) ) {
		return array();
	}
	if ( ! method_exists( $product, 'get_children' ) || ! function_exists( 'wc_get_product' ) ) {
		return array();
	}

	$items        = array();
	$parent_sku   = trim( (string) $product->get_sku() );
	$parent_link  = (string) get_permalink( $product->get_id() );
	$children_ids = array_slice( (array) $product->get_children(), 0, max( 1, absint( $limit ) ) );

	foreach ( $children_ids as $variation_id ) {
		$variation = wc_get_product( $variation_id );
		if ( ! $variation || ! is_object( $variation ) ) {
			continue;
		}
		$sku = trim( (string) $variation->get_sku() );
		if ( '' === $sku ) {
			$sku = '' !== $parent_sku ? $parent_sku . '-' . absint( $variation_id ) : 'SKU-' . absint( $variation_id );
		}

		$attrs      = method_exists( $variation, 'get_variation_attributes' ) ? (array) $variation->get_variation_attributes() : array();
		$attr_parts = array();
		$attr_map   = array();
		foreach ( $attrs as $attr_key => $attr_val ) {
			$clean_val = trim( (string) $attr_val );
			if ( '' !== $clean_val ) {
				$attr_parts[]          = ucwords( str_replace( array( '-', '_' ), ' ', $clean_val ) );
				$attr_map[ $attr_key ] = $clean_val;
			}
		}
		$label = ! empty( $attr_parts ) ? implode( ' / ', $attr_parts ) : $sku;
		$stock = senja_store_get_product_stock_badge( $variation );
		$price = method_exists( $variation, 'get_price_html' ) ? wp_strip_all_tags( (string) $variation->get_price_html() ) : '';

		$items[] = array(
			'id'          => absint( $variation_id ),
			'label'       => $label,
			'sku'         => $sku,
			'price'       => trim( $price ),
			'stock_label' => $stock['label'],
			'stock_state' => $stock['state'],
			'url'         => add_query_arg( 'sku', rawurlencode( $sku ), $parent_link ),
			'attrs'       => $attr_map,
		);
	}

	return $items;
}

/**
 * Render an interactive SKU bar & variant chips on WooCommerce product loop cards.
 */
function senja_store_loop_product_sku() {
	if ( ! senja_store_get_option( 'senja_show_product_sku', true ) ) {
		return;
	}
	global $product;
	if ( ! $product || ! is_object( $product ) || ! method_exists( $product, 'get_sku' ) ) {
		return;
	}

	$variants = senja_store_get_variation_sku_items( $product, 4 );
	$sku      = ! empty( $variants ) ? $variants[0]['sku'] : trim( (string) $product->get_sku() );
	if ( '' === $sku ) {
		return;
	}

	$stock = ! empty( $variants )
		? array(
			'label' => $variants[0]['stock_label'],
			'state' => $variants[0]['stock_state'],
		)
		: senja_store_get_product_stock_badge( $product );
	?>
	<div class="senja-sku-bar" data-senja-sku-widget>
		<div class="senja-sku-row">
			<span class="senja-sku-tag">
				<span class="senja-sku-label"><?php esc_html_e( 'SKU:', 'senja-store' ); ?></span>
				<code class="senja-sku-code" data-senja-active-sku><?php echo esc_html( $sku ); ?></code>
			</span>
			<button
				type="button"
				class="senja-sku-copy"
				data-senja-copy-sku="<?php echo esc_attr( $sku ); ?>"
				aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product SKU code. */ __( 'Copy SKU %s', 'senja-store' ), $sku ) ); ?>"
			>
				<?php esc_html_e( 'Copy', 'senja-store' ); ?>
			</button>
			<span class="senja-stock-pill senja-stock-pill--<?php echo esc_attr( $stock['state'] ); ?>" data-senja-stock-pill>
				<?php echo esc_html( $stock['label'] ); ?>
			</span>
		</div>

		<?php if ( count( $variants ) > 1 ) : ?>
			<div class="senja-sku-chips" role="group" aria-label="<?php esc_attr_e( 'Select product SKU variant', 'senja-store' ); ?>">
				<?php foreach ( $variants as $senja_v_idx => $senja_variant ) : ?>
					<button
						type="button"
						class="senja-sku-chip"
						aria-pressed="<?php echo 0 === $senja_v_idx ? 'true' : 'false'; ?>"
						data-senja-sku-chip
						data-sku="<?php echo esc_attr( $senja_variant['sku'] ); ?>"
						data-price="<?php echo esc_attr( $senja_variant['price'] ); ?>"
						data-stock="<?php echo esc_attr( $senja_variant['stock_label'] ); ?>"
						data-stock-state="<?php echo esc_attr( $senja_variant['stock_state'] ); ?>"
						data-url="<?php echo esc_url( $senja_variant['url'] ); ?>"
					>
						<?php echo esc_html( $senja_variant['label'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="screen-reader-text" aria-live="polite" data-senja-sku-status></span>
	</div>
	<?php
}
add_action( 'woocommerce_after_shop_loop_item_title', 'senja_store_loop_product_sku', 7 );

/**
 * Render an interactive SKU & variant quick-spec panel on single WooCommerce product pages.
 */
function senja_store_single_product_sku_panel() {
	if ( ! senja_store_get_option( 'senja_show_product_sku', true ) ) {
		return;
	}
	global $product;
	if ( ! $product || ! is_object( $product ) || ! method_exists( $product, 'get_sku' ) ) {
		return;
	}

	$variants = senja_store_get_variation_sku_items( $product, 8 );
	$sku      = ! empty( $variants ) ? $variants[0]['sku'] : trim( (string) $product->get_sku() );
	if ( '' === $sku ) {
		return;
	}

	$stock      = ! empty( $variants )
		? array(
			'label' => $variants[0]['stock_label'],
			'state' => $variants[0]['stock_state'],
		)
		: senja_store_get_product_stock_badge( $product );
	$direct_url = add_query_arg( 'sku', rawurlencode( $sku ), (string) get_permalink( $product->get_id() ) );
	?>
	<div class="senja-sku-panel" data-senja-sku-widget data-senja-single-sku-panel>
		<div class="senja-sku-panel-head">
			<span class="senja-sku-tag">
				<span class="senja-sku-label"><?php esc_html_e( 'Product SKU:', 'senja-store' ); ?></span>
				<code class="senja-sku-code" data-senja-active-sku><?php echo esc_html( $sku ); ?></code>
			</span>
			<span class="senja-stock-pill senja-stock-pill--<?php echo esc_attr( $stock['state'] ); ?>" data-senja-stock-pill>
				<?php echo esc_html( $stock['label'] ); ?>
			</span>
		</div>

		<?php if ( ! empty( $variants ) ) : ?>
			<div class="senja-sku-chips" role="group" aria-label="<?php esc_attr_e( 'Quick switch product SKU variant', 'senja-store' ); ?>">
				<?php foreach ( $variants as $senja_v_idx => $senja_variant ) : ?>
					<button
						type="button"
						class="senja-sku-chip"
						aria-pressed="<?php echo 0 === $senja_v_idx ? 'true' : 'false'; ?>"
						data-senja-sku-chip
						data-sku="<?php echo esc_attr( $senja_variant['sku'] ); ?>"
						data-price="<?php echo esc_attr( $senja_variant['price'] ); ?>"
						data-stock="<?php echo esc_attr( $senja_variant['stock_label'] ); ?>"
						data-stock-state="<?php echo esc_attr( $senja_variant['stock_state'] ); ?>"
						data-url="<?php echo esc_url( $senja_variant['url'] ); ?>"
						data-attrs="<?php echo esc_attr( wp_json_encode( $senja_variant['attrs'] ) ); ?>"
					>
						<?php echo esc_html( $senja_variant['label'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="senja-sku-panel-actions">
			<button
				type="button"
				class="senja-sku-copy"
				data-senja-copy-sku="<?php echo esc_attr( $sku ); ?>"
			>
				<?php esc_html_e( 'Copy SKU', 'senja-store' ); ?>
			</button>
			<button
				type="button"
				class="senja-sku-copy senja-sku-copy--ghost"
				data-senja-copy-url="<?php echo esc_url( $direct_url ); ?>"
			>
				<?php esc_html_e( 'Copy SKU Link', 'senja-store' ); ?>
			</button>
		</div>
		<span class="screen-reader-text" aria-live="polite" data-senja-sku-status></span>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'senja_store_single_product_sku_panel', 25 );

/**
 * Return standalone showcase products with interactive multi-SKU variants
 * (displayed on the front page when WooCommerce is not active).
 *
 * @return array
 */
function senja_store_get_sample_products() {
	return array(
		array(
			'title'    => __( 'Amber Cedarwood Soy Candle', 'senja-store' ),
			'variants' => array(
				array(
					'label'       => __( '200g Jar', 'senja-store' ),
					'sku'         => 'SNJ-CND-200',
					'price'       => '$24.00',
					'stock_label' => __( 'In stock', 'senja-store' ),
					'stock_state' => 'in',
				),
				array(
					'label'       => __( '400g Double Wick', 'senja-store' ),
					'sku'         => 'SNJ-CND-400',
					'price'       => '$38.00',
					'stock_label' => __( 'Only 3 left', 'senja-store' ),
					'stock_state' => 'low',
				),
			),
		),
		array(
			'title'    => __( 'Woven Rattan Sunset Lamp', 'senja-store' ),
			'variants' => array(
				array(
					'label'       => __( 'Warm Natural', 'senja-store' ),
					'sku'         => 'SNJ-LMP-NAT',
					'price'       => '$68.00',
					'stock_label' => __( 'In stock', 'senja-store' ),
					'stock_state' => 'in',
				),
				array(
					'label'       => __( 'Smoked Amber', 'senja-store' ),
					'sku'         => 'SNJ-LMP-AMB',
					'price'       => '$74.00',
					'stock_label' => __( 'Only 2 left', 'senja-store' ),
					'stock_state' => 'low',
				),
			),
		),
		array(
			'title'    => __( 'Matte Sand Ceramic Vase', 'senja-store' ),
			'variants' => array(
				array(
					'label'       => __( 'Sand Matte', 'senja-store' ),
					'sku'         => 'SNJ-VSE-SND',
					'price'       => '$36.00',
					'stock_label' => __( 'In stock', 'senja-store' ),
					'stock_state' => 'in',
				),
				array(
					'label'       => __( 'Deep Teal', 'senja-store' ),
					'sku'         => 'SNJ-VSE-TEL',
					'price'       => '$39.00',
					'stock_label' => __( 'In stock', 'senja-store' ),
					'stock_state' => 'in',
				),
			),
		),
		array(
			'title'    => __( 'Organic Linen Market Tote', 'senja-store' ),
			'variants' => array(
				array(
					'label'       => __( 'Oatmeal', 'senja-store' ),
					'sku'         => 'SNJ-TOT-OAT',
					'price'       => '$38.00',
					'stock_label' => __( 'In stock', 'senja-store' ),
					'stock_state' => 'in',
				),
				array(
					'label'       => __( 'Forest Moss', 'senja-store' ),
					'sku'         => 'SNJ-TOT-MOS',
					'price'       => '$42.00',
					'stock_label' => __( 'Out of stock', 'senja-store' ),
					'stock_state' => 'out',
				),
			),
		),
	);
}
