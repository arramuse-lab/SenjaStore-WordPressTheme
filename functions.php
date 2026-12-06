<?php
/**
 * Senja Store functions and definitions.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SENJA_STORE_VERSION', '1.2.3' );

/**
 * Get a theme option with a default value.
 *
 * @param string $key      Option key.
 * @param mixed  $fallback Default value.
 * @return mixed
 */
function senja_store_get_option( $key, $fallback = '' ) {
	$defaults = array(
		'senja_hero_show'            => true,
		'senja_hero_slideshow'       => true,
		'senja_hero_autoplay'        => 5,
		'senja_hero_title'           => '',
		'senja_hero_subtitle'        => '',
		'senja_hero_button_text'     => '',
		'senja_hero_button_url'      => '',
		'senja_primary_color'        => '#0066DC',
		'senja_glass_preset'         => 'senja',
		'senja_glass_tint_color'     => '#FFFFFF',
		'senja_glass_glow_primary'   => '#007AFF',
		'senja_glass_glow_secondary' => '#EC4899',
		'senja_glass_opacity'        => 78,
		'senja_glass_blur'           => 22,
		'senja_show_categories'      => true,
		'senja_show_products'        => true,
		'senja_show_product_sku'     => true,
		'senja_show_promos'          => true,
		'senja_show_trust'           => true,
		'senja_show_blog'            => true,
		'senja_announcement_text'    => '',
	);
	if ( isset( $defaults[ $key ] ) ) {
		$fallback = $defaults[ $key ];
	}
	return get_theme_mod( $key, $fallback );
}

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $checked Input value.
 * @return bool
 */
function senja_store_sanitize_checkbox( $checked ) {
	return ! empty( $checked );
}

/**
 * Sanitize hero slideshow autoplay interval (0 to 12 seconds, 0 = manual).
 *
 * @param mixed $value Input seconds.
 * @return int
 */
function senja_store_sanitize_hero_autoplay( $value ) {
	return min( 12, absint( $value ) );
}

/**
 * Sanitize a hex colour.
 *
 * @param string $color Input colour.
 * @return string
 */
function senja_store_sanitize_hex_color( $color ) {
	$sanitized = sanitize_hex_color( $color );
	return $sanitized ? $sanitized : '#0066DC';
}

/**
 * Sanitize the Liquid Glass surface tint colour (defaults to white).
 *
 * @param string $color Input colour.
 * @return string
 */
function senja_store_sanitize_glass_color( $color ) {
	$sanitized = sanitize_hex_color( $color );
	return $sanitized ? $sanitized : '#FFFFFF';
}

/**
 * Sanitize the Liquid Glass secondary ambient colour (defaults to soft rose).
 *
 * @param string $color Input colour.
 * @return string
 */
function senja_store_sanitize_glass_secondary_color( $color ) {
	$sanitized = sanitize_hex_color( $color );
	return $sanitized ? $sanitized : '#EC4899';
}

/**
 * Return available Liquid Glass palette presets.
 *
 * @return array
 */
function senja_store_get_glass_presets() {
	return array(
		'senja'      => array(
			'label' => __( 'Flash Crystal Glass (iOS Blue & Pastel Refraction)', 'senja-store' ),
			'tint'  => '#FFFFFF',
			'glow1' => '#007AFF',
			'glow2' => '#EC4899',
			'glow3' => '#34D399',
			'glow4' => '#38BDF8',
			'base'  => '#edf0f5',
		),
		'ocean'      => array(
			'label' => __( 'Arctic Sky Glass (Blue & Cyan)', 'senja-store' ),
			'tint'  => '#FFFFFF',
			'glow1' => '#0284C7',
			'glow2' => '#38BDF8',
			'glow3' => '#22D3EE',
			'glow4' => '#0EA5E9',
			'base'  => '#eef4fa',
		),
		'rose'       => array(
			'label' => __( 'Blossom Crystal Glass (Rose & Sky)', 'senja-store' ),
			'tint'  => '#FFFFFF',
			'glow1' => '#EC4899',
			'glow2' => '#FB7185',
			'glow3' => '#38BDF8',
			'glow4' => '#F472B6',
			'base'  => '#f4eff4',
		),
		'terracotta' => array(
			'label' => __( 'Warm Horizon Glass (Amber & Rose)', 'senja-store' ),
			'tint'  => '#FFFFFF',
			'glow1' => '#F59E0B',
			'glow2' => '#FB923C',
			'glow3' => '#F472B6',
			'glow4' => '#38BDF8',
			'base'  => '#f5f2ed',
		),
		'emerald'    => array(
			'label' => __( 'Mint Breeze Glass (Emerald & Sky)', 'senja-store' ),
			'tint'  => '#FFFFFF',
			'glow1' => '#10B981',
			'glow2' => '#34D399',
			'glow3' => '#38BDF8',
			'glow4' => '#14B8A6',
			'base'  => '#edf5f3',
		),
		'custom'     => array(
			'label' => __( 'Custom Liquid Glass', 'senja-store' ),
			'tint'  => '#FFFFFF',
			'glow1' => '#007AFF',
			'glow2' => '#EC4899',
			'glow3' => '#34D399',
			'glow4' => '#38BDF8',
			'base'  => '#edf0f5',
		),
	);
}

/**
 * Sanitize Liquid Glass preset selection.
 *
 * @param string $preset Preset key.
 * @return string
 */
function senja_store_sanitize_glass_preset( $preset ) {
	$preset = sanitize_key( (string) $preset );
	if ( 'lavender' === $preset ) {
		$preset = 'senja';
	}
	$presets = senja_store_get_glass_presets();
	return isset( $presets[ $preset ] ) ? $preset : 'senja';
}

/**
 * Sanitize Liquid Glass panel opacity (45 to 95 percent).
 *
 * @param mixed $value Input opacity percentage.
 * @return int
 */
function senja_store_sanitize_glass_opacity( $value ) {
	return max( 45, min( 95, absint( $value ) ) );
}

/**
 * Sanitize Liquid Glass backdrop blur radius (0 to 28 px).
 *
 * @param mixed $value Input blur radius.
 * @return int
 */
function senja_store_sanitize_glass_blur( $value ) {
	return max( 0, min( 28, absint( $value ) ) );
}

/**
 * Convert a sanitized hex colour to an "r, g, b" triplet string.
 *
 * @param string $hex      Hex colour.
 * @param string $fallback Fallback hex colour.
 * @return string
 */
function senja_store_hex_to_rgb_string( $hex, $fallback = '#FFFFFF' ) {
	$clean = sanitize_hex_color( $hex );
	if ( ! $clean ) {
		$clean = $fallback;
	}
	$clean = ltrim( $clean, '#' );
	if ( 3 === strlen( $clean ) ) {
		$clean = $clean[0] . $clean[0] . $clean[1] . $clean[1] . $clean[2] . $clean[2];
	}
	return sprintf(
		'%d, %d, %d',
		hexdec( substr( $clean, 0, 2 ) ),
		hexdec( substr( $clean, 2, 2 ) ),
		hexdec( substr( $clean, 4, 2 ) )
	);
}

/**
 * Darken a hex colour by a multiplier for accessible hover/link contrast.
 *
 * @param string $hex    Hex colour string (#RGB or #RRGGBB).
 * @param float  $factor Multiplier between 0 and 1.
 * @return string
 */
function senja_store_darken_hex_color( $hex, $factor = 0.82 ) {
	$hex = ltrim( senja_store_sanitize_hex_color( $hex ), '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$r = max( 0, min( 255, (int) round( hexdec( substr( $hex, 0, 2 ) ) * $factor ) ) );
	$g = max( 0, min( 255, (int) round( hexdec( substr( $hex, 2, 2 ) ) * $factor ) ) );
	$b = max( 0, min( 255, (int) round( hexdec( substr( $hex, 4, 2 ) ) * $factor ) ) );
	return sprintf( '#%02x%02x%02x', $r, $g, $b );
}

/**
 * Theme setup.
 */
function senja_store_setup() {
	load_theme_textdomain( 'senja-store', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'custom-background' );
	add_theme_support(
		'custom-header',
		array(
			'width'       => 1600,
			'height'      => 420,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support(
		'starter-content',
		array(
			'posts'      => array(
				'about'   => array(
					'post_type'    => 'page',
					'post_title'   => _x( 'About', 'Theme starter content', 'senja-store' ),
					'post_content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Senja Store curates warm, functional objects designed for everyday living.', 'senja-store' ) . '</p><!-- /wp:paragraph -->',
				),
				'contact' => array(
					'post_type'    => 'page',
					'post_title'   => _x( 'Contact', 'Theme starter content', 'senja-store' ),
					'post_content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Have a question about an order or product? Reach out and our team will be glad to help.', 'senja-store' ) . '</p><!-- /wp:paragraph -->',
				),
				'blog',
			),
			'theme_mods' => array(
				'senja_hero_title'        => __( 'Everyday essentials, beautifully made', 'senja-store' ),
				'senja_hero_subtitle'     => __( 'Shop quality products for your home, style and daily life — with fast delivery and easy returns.', 'senja-store' ),
				'senja_hero_button_text'  => __( 'Shop Now', 'senja-store' ),
				'senja_announcement_text' => __( 'Free shipping on orders over $50', 'senja-store' ),
				'senja_glass_preset'      => 'senja',
			),
			'nav_menus'  => array(
				'primary' => array(
					'name'  => __( 'Primary Menu', 'senja-store' ),
					'items' => array(
						'link_home',
						'page_about',
						'page_blog',
						'page_contact',
					),
				),
				'footer'  => array(
					'name'  => __( 'Footer Menu', 'senja-store' ),
					'items' => array(
						'link_home',
						'page_about',
						'page_contact',
					),
				),
			),
		)
	);
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 800,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'max_rows'        => 6,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'senja-store' ),
			'footer'  => esc_html__( 'Footer Menu', 'senja-store' ),
		)
	);
}
add_action( 'after_setup_theme', 'senja_store_setup' );

/**
 * Register custom block pattern category.
 */
function senja_store_register_pattern_categories() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'senja-store',
			array(
				'label' => esc_html__( 'Senja Store', 'senja-store' ),
			)
		);
	}
}
add_action( 'init', 'senja_store_register_pattern_categories' );

/**
 * Register custom Liquid Glass block styles for core blocks.
 */
function senja_store_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}
	register_block_style(
		'core/group',
		array(
			'name'  => 'senja-liquid-glass',
			'label' => esc_html__( 'Liquid Glass Card', 'senja-store' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'senja-glass-outline',
			'label' => esc_html__( 'Liquid Glass Outline', 'senja-store' ),
		)
	);
}
add_action( 'init', 'senja_store_register_block_styles' );

/**
 * Set the content width.
 */
function senja_store_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'senja_store_content_width', 1200 );
}
add_action( 'after_setup_theme', 'senja_store_content_width', 0 );

/**
 * Register widget areas.
 */
function senja_store_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'senja-store' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'senja-store' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer 1', 'senja-store' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Add widgets here.', 'senja-store' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer 2', 'senja-store' ),
			'id'            => 'footer-2',
			'description'   => esc_html__( 'Add widgets here.', 'senja-store' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer 3', 'senja-store' ),
			'id'            => 'footer-3',
			'description'   => esc_html__( 'Add widgets here.', 'senja-store' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'senja_store_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function senja_store_scripts() {
	$use_min   = ! defined( 'SCRIPT_DEBUG' ) || ! SCRIPT_DEBUG;
	$style_uri = ( $use_min && file_exists( get_template_directory() . '/style.min.css' ) )
		? get_template_directory_uri() . '/style.min.css'
		: get_template_directory_uri() . '/style.css';
	$js_uri    = ( $use_min && file_exists( get_template_directory() . '/assets/js/senja-store.min.js' ) )
		? get_template_directory_uri() . '/assets/js/senja-store.min.js'
		: get_template_directory_uri() . '/assets/js/senja-store.js';

	wp_enqueue_style( 'senja-store-style', $style_uri, array(), SENJA_STORE_VERSION );
	if ( is_child_theme() ) {
		wp_enqueue_style( 'senja-store-child-style', get_stylesheet_uri(), array( 'senja-store-style' ), SENJA_STORE_VERSION );
	}
	wp_enqueue_script(
		'senja-store-script',
		$js_uri,
		array(),
		SENJA_STORE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	$sku_i18n = array(
		'copied'        => __( 'Copied!', 'senja-store' ),
		'linkCopied'    => __( 'Link copied!', 'senja-store' ),
		/* translators: %s: product SKU code. */
		'skuActive'     => __( 'Selected SKU %s', 'senja-store' ),
		/* translators: %s: product SKU code. */
		'skuCopied'     => __( 'Copied SKU %s to clipboard.', 'senja-store' ),
		/* translators: 1: current photo number, 2: total photo count. */
		'slideStatus'   => __( 'Showing photo %1$d of %2$d', 'senja-store' ),
		/* translators: 1: slide number, 2: total slides, 3: slide title. */
		'heroStatus'    => __( 'Slide %1$d of %2$d: %3$s', 'senja-store' ),
		'heroPause'     => __( 'Pause', 'senja-store' ),
		'heroPlay'      => __( 'Play', 'senja-store' ),
		'closeLightbox' => __( 'Close photo preview', 'senja-store' ),
		'prevPhoto'     => __( 'Previous photo', 'senja-store' ),
		'nextPhoto'     => __( 'Next photo', 'senja-store' ),
	);
	wp_add_inline_script(
		'senja-store-script',
		'window.senjaStoreI18n = ' . wp_json_encode( $sku_i18n ) . ';',
		'before'
	);
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'senja_store_scripts' );

/**
 * Register public read-only query var for standalone showcase product detail view.
 *
 * @param array $vars Existing query vars.
 * @return array
 */
function senja_store_register_query_vars( $vars ) {
	$vars[] = 'senja_product';
	return $vars;
}
add_filter( 'query_vars', 'senja_store_register_query_vars' );

/**
 * Output the primary colour and Liquid Glass tokens as inline CSS.
 */
function senja_store_inline_css() {
	$primary = senja_store_sanitize_hex_color( senja_store_get_option( 'senja_primary_color', '#0066DC' ) );
	$preset  = senja_store_sanitize_glass_preset( senja_store_get_option( 'senja_glass_preset', 'senja' ) );
	$presets = senja_store_get_glass_presets();
	$opacity = senja_store_sanitize_glass_opacity( senja_store_get_option( 'senja_glass_opacity', 78 ) );
	$blur    = senja_store_sanitize_glass_blur( senja_store_get_option( 'senja_glass_blur', 22 ) );

	if ( 'senja' !== $preset && 'custom' !== $preset && isset( $presets[ $preset ] ) ) {
		$tint_hex  = $presets[ $preset ]['tint'];
		$glow1_hex = $presets[ $preset ]['glow1'];
		$glow2_hex = $presets[ $preset ]['glow2'];
		$glow3_hex = $presets[ $preset ]['glow3'];
		$glow4_hex = $presets[ $preset ]['glow4'];
		$base_bg   = $presets[ $preset ]['base'];
	} else {
		$tint_hex  = senja_store_sanitize_glass_color( senja_store_get_option( 'senja_glass_tint_color', '#FFFFFF' ) );
		$glow1_hex = senja_store_sanitize_hex_color( senja_store_get_option( 'senja_glass_glow_primary', '#007AFF' ) );
		$glow2_hex = senja_store_sanitize_glass_secondary_color( senja_store_get_option( 'senja_glass_glow_secondary', '#EC4899' ) );
		$glow3_hex = $presets['senja']['glow3'];
		$glow4_hex = $presets['senja']['glow4'];
		$base_bg   = $presets['senja']['base'];
	}

	$tint_rgb  = senja_store_hex_to_rgb_string( $tint_hex, '#FFFFFF' );
	$glow1_rgb = senja_store_hex_to_rgb_string( $glow1_hex, '#007AFF' );
	$glow2_rgb = senja_store_hex_to_rgb_string( $glow2_hex, '#EC4899' );
	$glow3_rgb = senja_store_hex_to_rgb_string( $glow3_hex, '#34D399' );
	$glow4_rgb = senja_store_hex_to_rgb_string( $glow4_hex, '#38BDF8' );

	$alpha_hi   = round( $opacity / 100, 2 );
	$alpha_mid  = round( max( 0.42, ( $opacity - 22 ) / 100 ), 2 );
	$alpha_end  = round( max( 0.52, ( $opacity - 6 ) / 100 ), 2 );
	$alpha_hdr  = round( max( 0.45, ( $opacity - 14 ) / 100 ), 2 );

	$vars = array(
		'--senja-primary:' . $primary,
	);
	if ( '#0066dc' !== strtolower( $primary ) ) {
		$vars[] = '--senja-primary-dark:' . senja_store_darken_hex_color( $primary, 0.84 );
		$vars[] = '--senja-accent:' . $primary;
		$vars[] = '--senja-accent-2:' . senja_store_darken_hex_color( $primary, 0.84 );
	}

	$is_default_glass = (
		'senja' === $preset
		&& '#ffffff' === strtolower( $tint_hex )
		&& '#007aff' === strtolower( $glow1_hex )
		&& '#ec4899' === strtolower( $glow2_hex )
		&& 78 === $opacity
		&& 22 === $blur
	);
	if ( ! $is_default_glass ) {
		$vars[] = '--senja-bg:' . $base_bg;
		$vars[] = '--senja-glass-bg:rgba(' . $tint_rgb . ',' . $alpha_mid . ')';
		$vars[] = '--senja-glass-bg-strong:rgba(' . $tint_rgb . ',' . $alpha_hi . ')';
		$vars[] = '--senja-glass-bg-header:rgba(' . $tint_rgb . ',' . $alpha_hdr . ')';
		$vars[] = '--senja-glass-pane:linear-gradient(148deg,rgba(' . $tint_rgb . ',' . $alpha_hi . ') 0%,rgba(' . $tint_rgb . ',' . $alpha_mid . ') 58%,rgba(' . $tint_rgb . ',' . $alpha_end . ') 100%)';
		$vars[] = '--senja-glass-blur:blur(' . $blur . 'px) saturate(195%) brightness(1.04)';
		$vars[] = '--senja-mesh-1:rgba(' . $glow1_rgb . ',0.14)';
		$vars[] = '--senja-mesh-2:rgba(' . $glow2_rgb . ',0.10)';
		$vars[] = '--senja-mesh-3:rgba(' . $glow3_rgb . ',0.10)';
		$vars[] = '--senja-mesh-4:rgba(' . $glow4_rgb . ',0.12)';
	}

	wp_add_inline_style( 'senja-store-style', ':root{' . implode( ';', $vars ) . ';}' );
}
add_action( 'wp_enqueue_scripts', 'senja_store_inline_css', 15 );

/**
 * Add a WooCommerce body class on the front page so shop styles apply.
 *
 * @param array $classes Body classes.
 * @return array
 */
function senja_store_body_classes( $classes ) {
	if ( class_exists( 'WooCommerce' ) && ( is_front_page() || is_home() ) ) {
		if ( ! in_array( 'woocommerce', $classes, true ) ) {
			$classes[] = 'woocommerce';
		}
		if ( ! in_array( 'woocommerce-page', $classes, true ) ) {
			$classes[] = 'woocommerce-page';
		}
	}
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'senja_store_body_classes' );

require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/performance.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';
require_once get_template_directory() . '/inc/woocommerce.php';
require_once get_template_directory() . '/inc/admin-notice.php';
