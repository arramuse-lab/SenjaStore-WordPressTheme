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

	remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
	add_action( 'woocommerce_before_single_product_summary', 'senja_store_woocommerce_product_slideshow', 20 );
}
add_action( 'init', 'senja_store_register_woocommerce_wrappers', 20 );

/**
 * Collect photo slides for a WooCommerce product (featured + gallery + variation images).
 *
 * @param WC_Product $product Product instance.
 * @return array<int, array<string, mixed>>
 */
function senja_store_get_wc_product_gallery_slides( $product ) {
	if ( ! is_object( $product ) || ! method_exists( $product, 'get_image_id' ) ) {
		return array();
	}

	$slides = array();
	$seen   = array();

	$add_image = static function ( $attachment_id, $sku = '', $caption_override = '' ) use ( &$slides, &$seen, $product ) {
		$attachment_id = absint( $attachment_id );
		if ( ! $attachment_id ) {
			return;
		}
		$full = wp_get_attachment_image_src( $attachment_id, 'large' );
		if ( ! $full || empty( $full[0] ) ) {
			return;
		}
		$url = (string) $full[0];
		if ( isset( $seen[ $url ] ) ) {
			// Attach variant SKU mapping to existing slide if not yet set.
			if ( '' !== $sku && '' === $slides[ $seen[ $url ] ]['sku'] ) {
				$slides[ $seen[ $url ] ]['sku'] = $sku;
			}
			return;
		}
		$thumb   = wp_get_attachment_image_src( $attachment_id, 'thumbnail' );
		$alt     = trim( (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) );
		$title   = method_exists( $product, 'get_name' ) ? (string) $product->get_name() : '';
		$caption = '' !== $caption_override ? $caption_override : trim( (string) wp_get_attachment_caption( $attachment_id ) );

		$seen[ $url ] = count( $slides );
		$slides[]     = array(
			'url'     => $url,
			'thumb'   => ( $thumb && ! empty( $thumb[0] ) ) ? (string) $thumb[0] : $url,
			'alt'     => '' !== $alt ? $alt : $title,
			'caption' => $caption,
			'width'   => ! empty( $full[1] ) ? absint( $full[1] ) : 800,
			'height'  => ! empty( $full[2] ) ? absint( $full[2] ) : 600,
			'sku'     => $sku,
		);
	};

	$main_sku = method_exists( $product, 'get_sku' ) ? trim( (string) $product->get_sku() ) : '';
	$add_image( $product->get_image_id(), $main_sku );

	if ( method_exists( $product, 'get_gallery_image_ids' ) ) {
		foreach ( (array) $product->get_gallery_image_ids() as $gal_id ) {
			$add_image( $gal_id );
		}
	}

	if ( method_exists( $product, 'is_type' ) && $product->is_type( 'variable' ) && method_exists( $product, 'get_children' ) && function_exists( 'wc_get_product' ) ) {
		foreach ( array_slice( (array) $product->get_children(), 0, 8 ) as $var_id ) {
			$variation = wc_get_product( $var_id );
			if ( $variation && is_object( $variation ) && method_exists( $variation, 'get_image_id' ) ) {
				$var_img = $variation->get_image_id();
				$var_sku = method_exists( $variation, 'get_sku' ) ? trim( (string) $variation->get_sku() ) : '';
				if ( $var_img ) {
					$add_image( $var_img, $var_sku );
				}
			}
		}
	}

	if ( empty( $slides ) ) {
		$fallback_url = function_exists( 'wc_placeholder_img_src' )
			? wc_placeholder_img_src( 'large' )
			: get_template_directory_uri() . '/assets/images/placeholder.jpg';
		$slides[]     = array(
			'url'     => $fallback_url,
			'thumb'   => $fallback_url,
			'alt'     => method_exists( $product, 'get_name' ) ? (string) $product->get_name() : __( 'Product photo', 'senja-store' ),
			'caption' => '',
			'width'   => 800,
			'height'  => 600,
			'sku'     => $main_sku,
		);
	}

	return array_slice( $slides, 0, 10 );
}

/**
 * Output Shopee-style photo slideshow on WooCommerce single product pages.
 */
function senja_store_woocommerce_product_slideshow() {
	global $product;
	if ( ! $product || ! is_object( $product ) ) {
		return;
	}
	$slides = senja_store_get_wc_product_gallery_slides( $product );
	echo '<div class="woocommerce-product-gallery senja-wc-gallery-wrap">';
	senja_store_render_photo_slideshow(
		$slides,
		array(
			'label' => method_exists( $product, 'get_name' ) ? (string) $product->get_name() : __( 'Product photo gallery', 'senja-store' ),
		)
	);
	echo '</div>';
}

/**
 * Ensure WooCommerce single product pages always show structured Description,
 * Details & Specs, and Reviews tabs.
 *
 * @param array $tabs Existing WooCommerce product tabs.
 * @return array
 */
function senja_store_customize_wc_product_tabs( $tabs ) {
	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['title'] = __( 'Description', 'senja-store' );
	}
	if ( ! isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information'] = array(
			'title'    => __( 'Details', 'senja-store' ),
			'priority' => 20,
			'callback' => 'senja_store_wc_product_details_tab',
		);
	} else {
		$tabs['additional_information']['title'] = __( 'Details', 'senja-store' );
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'senja_store_customize_wc_product_tabs', 20 );

/**
 * Render fallback Details specification table when a WooCommerce product
 * has no custom attributes configured yet.
 */
function senja_store_wc_product_details_tab() {
	global $product;
	if ( ! $product || ! is_object( $product ) ) {
		return;
	}
	$sku        = method_exists( $product, 'get_sku' ) ? trim( (string) $product->get_sku() ) : '';
	$stock      = senja_store_get_product_stock_badge( $product );
	$categories = function_exists( 'wc_get_product_category_list' ) ? wc_get_product_category_list( $product->get_id(), ', ' ) : '';
	$weight     = method_exists( $product, 'has_weight' ) && $product->has_weight() && function_exists( 'wc_format_weight' ) ? wc_format_weight( $product->get_weight() ) : '';
	$dimensions = method_exists( $product, 'has_dimensions' ) && $product->has_dimensions() && function_exists( 'wc_format_dimensions' ) ? wc_format_dimensions( $product->get_dimensions( false ) ) : '';
	?>
	<h2><?php esc_html_e( 'Product Details', 'senja-store' ); ?></h2>
	<table class="woocommerce-product-attributes shop_attributes senja-spec-table">
		<tbody>
			<?php if ( '' !== $sku ) : ?>
				<tr>
					<th scope="row"><?php esc_html_e( 'SKU', 'senja-store' ); ?></th>
					<td><code class="senja-sku-code" data-senja-spec-sku><?php echo esc_html( $sku ); ?></code></td>
				</tr>
			<?php endif; ?>
			<tr>
				<th scope="row"><?php esc_html_e( 'Availability', 'senja-store' ); ?></th>
				<td><?php echo esc_html( $stock['label'] ); ?></td>
			</tr>
			<?php if ( $categories ) : ?>
				<tr>
					<th scope="row"><?php esc_html_e( 'Category', 'senja-store' ); ?></th>
					<td><?php echo wp_kses_post( $categories ); ?></td>
				</tr>
			<?php endif; ?>
			<?php if ( '' !== $weight ) : ?>
				<tr>
					<th scope="row"><?php esc_html_e( 'Weight', 'senja-store' ); ?></th>
					<td><?php echo esc_html( $weight ); ?></td>
				</tr>
			<?php endif; ?>
			<?php if ( '' !== $dimensions ) : ?>
				<tr>
					<th scope="row"><?php esc_html_e( 'Dimensions', 'senja-store' ); ?></th>
					<td><?php echo esc_html( $dimensions ); ?></td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>
	<?php
}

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
 * Return standalone showcase products with interactive multi-SKU variants,
 * photo slides, descriptions, specification tables, and sample preview reviews
 * (displayed on the front page when WooCommerce is not active).
 *
 * @return array
 */
function senja_store_get_sample_products() {
	$placeholder = get_template_directory_uri() . '/assets/images/placeholder.jpg';
	return array(
		array(
			'slug'        => 'amber-cedarwood-soy-candle',
			'title'       => __( 'Amber Cedarwood Soy Candle', 'senja-store' ),
			'category'    => __( 'Home & Living', 'senja-store' ),
			'short_desc'  => __( 'Hand-poured natural soy wax in thick amber apothecary glass with a solid oak lid and warm cedarwood aroma.', 'senja-store' ),
			'description' => array(
				__( 'Crafted in small batches using clean-burning vegetable soy wax and cotton wicks, this candle fills living spaces with layered notes of warm amber resin, dry cedarwood, and subtle vanilla bean.', 'senja-store' ),
				__( 'Trim the cotton wick to 5 mm before each lighting and allow the melt pool to reach the jar edge on the first burn for an even, soot-free 45 to 70 hour burn time.', 'senja-store' ),
			),
			'specs'       => array(
				__( 'Brand', 'senja-store' )         => 'Senja Store',
				__( 'Category', 'senja-store' )      => __( 'Home & Living', 'senja-store' ),
				__( 'Material', 'senja-store' )      => __( '100% Soy Wax, Amber Glass, Solid Oak Lid', 'senja-store' ),
				__( 'Burn Time', 'senja-store' )     => __( '45–70 hours depending on size', 'senja-store' ),
				__( 'Return Policy', 'senja-store' ) => __( '30-day hassle-free returns', 'senja-store' ),
			),
			'slides'      => array(
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Amber Cedarwood Soy Candle — 200g Jar front view', 'senja-store' ),
					'caption' => __( '200g Amber Jar (SNJ-CND-200)', 'senja-store' ),
					'sku'     => 'SNJ-CND-200',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Amber Cedarwood Soy Candle — 400g Double Wick edition', 'senja-store' ),
					'caption' => __( '400g Double Wick (SNJ-CND-400)', 'senja-store' ),
					'sku'     => 'SNJ-CND-400',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Amber Cedarwood Soy Candle — solid oak lid and braided cotton wick detail', 'senja-store' ),
					'caption' => __( 'Solid Oak Lid & Cotton Wick Detail', 'senja-store' ),
					'sku'     => '',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Amber Cedarwood Soy Candle — gift box packaging', 'senja-store' ),
					'caption' => __( 'Recyclable Kraft Gift Packaging', 'senja-store' ),
					'sku'     => '',
				),
			),
			'variants'    => array(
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
			'slug'        => 'woven-rattan-sunset-lamp',
			'title'       => __( 'Woven Rattan Sunset Lamp', 'senja-store' ),
			'category'    => __( 'Lighting', 'senja-store' ),
			'short_desc'  => __( 'Hand-woven natural rattan shade engineered to diffuse soft 2700K golden-hour shadows across desks and bedside tables.', 'senja-store' ),
			'description' => array(
				__( 'Each shade is woven by hand from sustainably harvested Indonesian rattan cane over a powder-coated steel frame, projecting gentle geometric patterns onto surrounding walls.', 'senja-store' ),
				__( 'Compatible with standard E27 LED warm-white bulbs up to 12W and fitted with a braided linen power cord and inline rocker switch.', 'senja-store' ),
			),
			'specs'       => array(
				__( 'Brand', 'senja-store' )         => 'Senja Store',
				__( 'Category', 'senja-store' )      => __( 'Lighting', 'senja-store' ),
				__( 'Material', 'senja-store' )      => __( 'Natural Rattan, Steel Frame, Linen Cord', 'senja-store' ),
				__( 'Dimensions', 'senja-store' )    => '24 × 24 × 34 cm',
				__( 'Socket', 'senja-store' )        => 'E27 LED (max 12W, 2700K recommended)',
				__( 'Return Policy', 'senja-store' ) => __( '30-day hassle-free returns', 'senja-store' ),
			),
			'slides'      => array(
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Woven Rattan Sunset Lamp — Warm Natural finish', 'senja-store' ),
					'caption' => __( 'Warm Natural Finish (SNJ-LMP-NAT)', 'senja-store' ),
					'sku'     => 'SNJ-LMP-NAT',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Woven Rattan Sunset Lamp — Smoked Amber finish', 'senja-store' ),
					'caption' => __( 'Smoked Amber Finish (SNJ-LMP-AMB)', 'senja-store' ),
					'sku'     => 'SNJ-LMP-AMB',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Woven Rattan Sunset Lamp — hand-woven lattice detail', 'senja-store' ),
					'caption' => __( 'Hand-Woven Lattice Texture', 'senja-store' ),
					'sku'     => '',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Woven Rattan Sunset Lamp — lit bedside ambiance', 'senja-store' ),
					'caption' => __( 'Warm 2700K Ambient Glow', 'senja-store' ),
					'sku'     => '',
				),
			),
			'variants'    => array(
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
			'slug'        => 'matte-sand-ceramic-vase',
			'title'       => __( 'Matte Sand Ceramic Vase', 'senja-store' ),
			'category'    => __( 'Decor', 'senja-store' ),
			'short_desc'  => __( 'Wheel-thrown stoneware ceramic vase finished in tactile mineral glaze for dried botanicals or fresh stems.', 'senja-store' ),
			'description' => array(
				__( 'High-fired stoneware gives every vase a reassuring weighted base and waterproof glazed interior, while the exterior retains a raw mineral sand matte touch.', 'senja-store' ),
				__( 'Designed to pair effortlessly with pampas stems, eucalyptus branches, or stand alone as a sculptural centerpiece on shelving and dining tables.', 'senja-store' ),
			),
			'specs'       => array(
				__( 'Brand', 'senja-store' )         => 'Senja Store',
				__( 'Category', 'senja-store' )      => __( 'Decor', 'senja-store' ),
				__( 'Material', 'senja-store' )      => __( 'High-Fired Stoneware Ceramic', 'senja-store' ),
				__( 'Dimensions', 'senja-store' )    => '14 × 14 × 24 cm',
				__( 'Weight', 'senja-store' )        => '1.15 kg',
				__( 'Return Policy', 'senja-store' ) => __( '30-day hassle-free returns', 'senja-store' ),
			),
			'slides'      => array(
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Matte Sand Ceramic Vase — Sand Matte glaze', 'senja-store' ),
					'caption' => __( 'Sand Matte Glaze (SNJ-VSE-SND)', 'senja-store' ),
					'sku'     => 'SNJ-VSE-SND',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Matte Sand Ceramic Vase — Deep Teal glaze', 'senja-store' ),
					'caption' => __( 'Deep Teal Glaze (SNJ-VSE-TEL)', 'senja-store' ),
					'sku'     => 'SNJ-VSE-TEL',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Matte Sand Ceramic Vase — rim and stoneware texture close-up', 'senja-store' ),
					'caption' => __( 'Tactile Mineral Glaze Detail', 'senja-store' ),
					'sku'     => '',
				),
			),
			'variants'    => array(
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
			'slug'        => 'organic-linen-market-tote',
			'title'       => __( 'Organic Linen Market Tote', 'senja-store' ),
			'category'    => __( 'Fashion', 'senja-store' ),
			'short_desc'  => __( 'Heavyweight 320 gsm European flax linen carryall with reinforced wide shoulder straps and interior zip pocket.', 'senja-store' ),
			'description' => array(
				__( 'Built for farmers markets, daily commutes, and weekend errands, our heavyweight organic linen softens with every wash while holding a clean structured drape.', 'senja-store' ),
				__( 'Fits a 14-inch laptop, water bottle, and notebooks comfortably with double-stitched seams and a discreet brass snap closure.', 'senja-store' ),
			),
			'specs'       => array(
				__( 'Brand', 'senja-store' )         => 'Senja Store',
				__( 'Category', 'senja-store' )      => __( 'Fashion', 'senja-store' ),
				__( 'Material', 'senja-store' )      => __( '320 gsm Organic Flax Linen, Brass Snap', 'senja-store' ),
				__( 'Dimensions', 'senja-store' )    => '42 × 36 × 13 cm',
				__( 'Care', 'senja-store' )          => __( 'Cold gentle wash, line dry in shade', 'senja-store' ),
				__( 'Return Policy', 'senja-store' ) => __( '30-day hassle-free returns', 'senja-store' ),
			),
			'slides'      => array(
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Organic Linen Market Tote — Oatmeal colorway', 'senja-store' ),
					'caption' => __( 'Oatmeal Linen (SNJ-TOT-OAT)', 'senja-store' ),
					'sku'     => 'SNJ-TOT-OAT',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Organic Linen Market Tote — Forest Moss colorway', 'senja-store' ),
					'caption' => __( 'Forest Moss Linen (SNJ-TOT-MOS)', 'senja-store' ),
					'sku'     => 'SNJ-TOT-MOS',
				),
				array(
					'url'     => $placeholder,
					'thumb'   => $placeholder,
					'alt'     => __( 'Organic Linen Market Tote — interior pocket and stitching detail', 'senja-store' ),
					'caption' => __( 'Reinforced Seams & Interior Pocket', 'senja-store' ),
					'sku'     => '',
				),
			),
			'variants'    => array(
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

/**
 * Look up a standalone showcase product by its slug.
 *
 * @param string $slug Product slug.
 * @return array|null
 */
function senja_store_get_sample_product_by_slug( $slug ) {
	$slug = sanitize_key( (string) $slug );
	if ( '' === $slug ) {
		return null;
	}
	foreach ( senja_store_get_sample_products() as $item ) {
		if ( isset( $item['slug'] ) && $item['slug'] === $slug ) {
			return $item;
		}
	}
	return null;
}

/**
 * Render the standalone Single Product Page view (when WooCommerce is not active)
 * featuring a Shopee-style photo slideshow, interactive SKU selector, and
 * Description / Details / Reviews tabs.
 *
 * @param array $item Showcase product item from senja_store_get_sample_products().
 */
function senja_store_render_sample_product_single( $item ) {
	$first      = $item['variants'][0];
	$base_url   = add_query_arg( 'senja_product', rawurlencode( $item['slug'] ), home_url( '/' ) );
	$direct_url = add_query_arg( 'sku', rawurlencode( $first['sku'] ), $base_url );
	$show_sku   = (bool) senja_store_get_option( 'senja_show_product_sku', true );
	$all_items  = senja_store_get_sample_products();
	?>
	<nav class="senja-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'senja-store' ); ?>">
		<ol>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'senja-store' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/#senja-featured-products' ) ); ?>"><?php esc_html_e( 'Products', 'senja-store' ); ?></a></li>
			<li aria-current="page"><?php echo esc_html( $item['title'] ); ?></li>
		</ol>
	</nav>

	<article class="senja-pdp-shell" data-senja-sku-widget data-senja-single-sku-panel>
		<div class="senja-pdp-top">
			<div class="senja-pdp-media">
				<?php
				senja_store_render_photo_slideshow(
					$item['slides'],
					array(
						'label' => $item['title'],
					)
				);
				?>
			</div>

			<div class="senja-pdp-summary">
				<p class="senja-pdp-category"><?php echo esc_html( $item['category'] ); ?></p>
				<h1 class="senja-pdp-title"><?php echo esc_html( $item['title'] ); ?></h1>
				<p class="senja-pdp-price price" data-senja-active-price><?php echo esc_html( $first['price'] ); ?></p>
				<p class="senja-pdp-short-desc"><?php echo esc_html( $item['short_desc'] ); ?></p>

				<?php if ( $show_sku ) : ?>
					<div class="senja-sku-panel">
						<div class="senja-sku-panel-head">
							<span class="senja-sku-tag">
								<span class="senja-sku-label"><?php esc_html_e( 'Product SKU:', 'senja-store' ); ?></span>
								<code class="senja-sku-code" data-senja-active-sku><?php echo esc_html( $first['sku'] ); ?></code>
							</span>
							<span class="senja-stock-pill senja-stock-pill--<?php echo esc_attr( $first['stock_state'] ); ?>" data-senja-stock-pill>
								<?php echo esc_html( $first['stock_label'] ); ?>
							</span>
						</div>

						<div class="senja-sku-chips" role="group" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product name. */ __( 'Select variant for %s', 'senja-store' ), $item['title'] ) ); ?>">
							<?php foreach ( $item['variants'] as $v_idx => $v ) : ?>
								<button
									type="button"
									class="senja-sku-chip"
									aria-pressed="<?php echo 0 === $v_idx ? 'true' : 'false'; ?>"
									data-senja-sku-chip
									data-sku="<?php echo esc_attr( $v['sku'] ); ?>"
									data-price="<?php echo esc_attr( $v['price'] ); ?>"
									data-stock="<?php echo esc_attr( $v['stock_label'] ); ?>"
									data-stock-state="<?php echo esc_attr( $v['stock_state'] ); ?>"
									data-url="<?php echo esc_url( add_query_arg( 'sku', rawurlencode( $v['sku'] ), $base_url ) ); ?>"
								>
									<?php echo esc_html( $v['label'] ); ?>
								</button>
							<?php endforeach; ?>
						</div>

						<div class="senja-sku-panel-actions">
							<button type="button" class="senja-sku-copy" data-senja-copy-sku="<?php echo esc_attr( $first['sku'] ); ?>">
								<?php esc_html_e( 'Copy SKU', 'senja-store' ); ?>
							</button>
							<button type="button" class="senja-sku-copy senja-sku-copy--ghost" data-senja-copy-url="<?php echo esc_url( $direct_url ); ?>">
								<?php esc_html_e( 'Copy SKU Link', 'senja-store' ); ?>
							</button>
						</div>
						<span class="screen-reader-text" aria-live="polite" data-senja-sku-status></span>
					</div>
				<?php endif; ?>

				<div class="senja-pdp-actions">
					<a class="senja-btn senja-btn--outline" href="<?php echo esc_url( home_url( '/#senja-featured-products' ) ); ?>">
						&larr; <?php esc_html_e( 'Back to Storefront', 'senja-store' ); ?>
					</a>
				</div>
				<p class="senja-pdp-note"><?php esc_html_e( 'Activate WooCommerce to enable live shopping cart, checkout, and verified customer reviews on this layout.', 'senja-store' ); ?></p>
			</div>
		</div>

		<div class="senja-pdp-tabs" data-senja-tabs>
			<div class="senja-pdp-tablist" role="tablist" aria-label="<?php esc_attr_e( 'Product information sections', 'senja-store' ); ?>">
				<button type="button" role="tab" id="senja-tab-desc" aria-controls="senja-panel-desc" aria-selected="true" class="senja-pdp-tab is-active" data-senja-tab="desc">
					<?php esc_html_e( 'Description', 'senja-store' ); ?>
				</button>
				<button type="button" role="tab" id="senja-tab-details" aria-controls="senja-panel-details" aria-selected="false" class="senja-pdp-tab" data-senja-tab="details">
					<?php esc_html_e( 'Details', 'senja-store' ); ?>
				</button>
				<button type="button" role="tab" id="senja-tab-reviews" aria-controls="senja-panel-reviews" aria-selected="false" class="senja-pdp-tab" data-senja-tab="reviews">
					<?php esc_html_e( 'Reviews', 'senja-store' ); ?>
				</button>
			</div>

			<section id="senja-panel-desc" role="tabpanel" aria-labelledby="senja-tab-desc" class="senja-pdp-panel" data-senja-tab-panel="desc">
				<h2><?php esc_html_e( 'Product Description', 'senja-store' ); ?></h2>
				<?php foreach ( $item['description'] as $para ) : ?>
					<p><?php echo esc_html( $para ); ?></p>
				<?php endforeach; ?>
			</section>

			<section id="senja-panel-details" role="tabpanel" aria-labelledby="senja-tab-details" class="senja-pdp-panel" data-senja-tab-panel="details">
				<h2><?php esc_html_e( 'Product Details & Specifications', 'senja-store' ); ?></h2>
				<table class="senja-spec-table">
					<tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Active SKU', 'senja-store' ); ?></th>
							<td><code class="senja-sku-code" data-senja-spec-sku><?php echo esc_html( $first['sku'] ); ?></code></td>
						</tr>
						<?php foreach ( $item['specs'] as $spec_label => $spec_val ) : ?>
							<tr>
								<th scope="row"><?php echo esc_html( $spec_label ); ?></th>
								<td><?php echo esc_html( $spec_val ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</section>

			<section id="senja-panel-reviews" role="tabpanel" aria-labelledby="senja-tab-reviews" class="senja-pdp-panel" data-senja-tab-panel="reviews">
				<h2><?php esc_html_e( 'Customer Reviews', 'senja-store' ); ?></h2>
				<p><?php esc_html_e( 'No customer reviews yet in standalone preview mode. Activate WooCommerce to collect verified buyer ratings and reviews directly in this tab.', 'senja-store' ); ?></p>
			</section>
		</div>
	</article>

	<section class="senja-section senja-pdp-related" aria-label="<?php esc_attr_e( 'More products', 'senja-store' ); ?>">
		<div class="senja-section-head">
			<h2><?php esc_html_e( 'More Products', 'senja-store' ); ?></h2>
			<a href="<?php echo esc_url( home_url( '/#senja-featured-products' ) ); ?>"><?php esc_html_e( 'View all', 'senja-store' ); ?> &rarr;</a>
		</div>
		<div class="senja-product-grid">
			<?php foreach ( $all_items as $rel ) : ?>
				<?php
				if ( $rel['slug'] === $item['slug'] ) {
					continue;
				}
				$rel_first = $rel['variants'][0];
				$rel_url   = add_query_arg(
					array(
						'senja_product' => rawurlencode( $rel['slug'] ),
						'sku'           => rawurlencode( $rel_first['sku'] ),
					),
					home_url( '/' )
				);
				?>
				<article class="senja-product-card">
					<a class="senja-card-media-link" href="<?php echo esc_url( $rel_url ); ?>">
						<?php senja_store_placeholder_picture( $rel['title'], false ); ?>
					</a>
					<h3><a href="<?php echo esc_url( $rel_url ); ?>"><?php echo esc_html( $rel['title'] ); ?></a></h3>
					<span class="price"><?php echo esc_html( $rel_first['price'] ); ?></span>
					<a class="senja-btn senja-btn--outline" href="<?php echo esc_url( $rel_url ); ?>"><?php esc_html_e( 'View Product', 'senja-store' ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}
