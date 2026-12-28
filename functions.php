<?php
/**
 * Senja Store functions and definitions.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SENJA_STORE_VERSION', '1.3.1' );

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
		'senja_hero_title'           => '',
		'senja_hero_subtitle'        => '',
		'senja_hero_button_text'     => '',
		'senja_hero_button_url'      => '',
		'senja_hero_image'           => 0,
		'senja_color_preset'         => 'ocean',
		'senja_primary_color'        => '#0B79DF',
		'senja_accent_color'         => '#B45309',
		'senja_bg_color'             => '#F8FAFC',
		'senja_border_radius'        => 'subtle',
		'senja_glass_enabled'        => true,
		'senja_glass_preset'         => 'ocean',
		'senja_glass_tint_color'     => '#F0F9FF',
		'senja_glass_glow_primary'   => '#0284C7',
		'senja_glass_glow_secondary' => '#06B6D4',
		'senja_glass_opacity'        => 74,
		'senja_glass_blur'           => 14,
		'senja_show_categories'      => true,
		'senja_show_products'        => true,
		'senja_show_promos'          => true,
		'senja_show_trust'           => true,
		'senja_show_blog'            => true,
		'senja_show_footer_credit'   => true,
		'senja_announcement_text'    => '',
	);
	if ( isset( $defaults[ $key ] ) ) {
		$fallback = $defaults[ $key ];
	}
	return get_theme_mod( $key, $fallback );
}

/**
 * Resolve the hero image attachment ID from the Customizer or static front page featured image.
 *
 * @return int Attachment ID, or 0 if no custom image is set.
 */
function senja_store_get_hero_image_id() {
	$hero_image_id = absint( senja_store_get_option( 'senja_hero_image', 0 ) );
	if ( $hero_image_id > 0 && wp_attachment_is_image( $hero_image_id ) ) {
		return $hero_image_id;
	}
	if ( 'page' === get_option( 'show_on_front' ) ) {
		$front_id = (int) get_option( 'page_on_front' );
		if ( $front_id > 0 && has_post_thumbnail( $front_id ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $front_id );
			if ( $thumb_id > 0 && wp_attachment_is_image( $thumb_id ) ) {
				return $thumb_id;
			}
		}
	}
	return 0;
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
 * Sanitize a hex colour.
 *
 * @param string $color Input colour.
 * @return string
 */
function senja_store_sanitize_hex_color( $color ) {
	$sanitized = sanitize_hex_color( $color );
	return $sanitized ? $sanitized : '#0B79DF';
}

/**
 * Sanitize the accent hex colour (defaults to warm amber).
 *
 * @param string $color Input colour.
 * @return string
 */
function senja_store_sanitize_accent_color( $color ) {
	$sanitized = sanitize_hex_color( $color );
	return $sanitized ? $sanitized : '#B45309';
}

/**
 * Sanitize the page canvas background hex colour.
 *
 * @param string $color Input colour.
 * @return string
 */
function senja_store_sanitize_bg_color( $color ) {
	$sanitized = sanitize_hex_color( $color );
	return $sanitized ? $sanitized : '#F8FAFC';
}

/**
 * Return curated storefront colour presets.
 *
 * @return array
 */
function senja_store_get_color_presets() {
	return array(
		'ocean'      => array(
			'label'   => __( 'Ocean Blue & Amber (Default)', 'senja-store' ),
			'primary' => '#0B79DF',
			'accent'  => '#B45309',
			'bg'      => '#F8FAFC',
		),
		'senja'      => array(
			'label'   => __( 'Senja Teal & Amber', 'senja-store' ),
			'primary' => '#0F766E',
			'accent'  => '#B45309',
			'bg'      => '#F8FAF9',
		),
		'terracotta' => array(
			'label'   => __( 'Terracotta Sunset & Sage', 'senja-store' ),
			'primary' => '#B45309',
			'accent'  => '#0F766E',
			'bg'      => '#FDF9F6',
		),
		'olive'      => array(
			'label'   => __( 'Olive Moss & Ochre', 'senja-store' ),
			'primary' => '#3F6212',
			'accent'  => '#B45309',
			'bg'      => '#F9FAF7',
		),
		'espresso'   => array(
			'label'   => __( 'Espresso Clay & Warm Gold', 'senja-store' ),
			'primary' => '#573B26',
			'accent'  => '#B45309',
			'bg'      => '#FAF8F5',
		),
		'custom'     => array(
			'label'   => __( 'Custom Colours', 'senja-store' ),
			'primary' => '#0B79DF',
			'accent'  => '#B45309',
			'bg'      => '#F8FAFC',
		),
	);
}

/**
 * Sanitize colour palette preset selection.
 *
 * @param string $preset Preset key.
 * @return string
 */
function senja_store_sanitize_color_preset( $preset ) {
	$preset  = sanitize_key( (string) $preset );
	$presets = senja_store_get_color_presets();
	return isset( $presets[ $preset ] ) ? $preset : 'ocean';
}

/**
 * Return available rounded corner presets (Rounded Theme Picker).
 *
 * @return array
 */
function senja_store_get_radius_presets() {
	return array(
		'sharp'    => array(
			'label' => __( 'Sharp (0px — Editorial Grid)', 'senja-store' ),
			'sm'    => '0px',
			'base'  => '0px',
			'lg'    => '0px',
			'btn'   => '0px',
			'input' => '0px',
		),
		'subtle'   => array(
			'label' => __( 'Subtle (8px — Crisp Retail, Default)', 'senja-store' ),
			'sm'    => '6px',
			'base'  => '8px',
			'lg'    => '12px',
			'btn'   => '8px',
			'input' => '8px',
		),
		'balanced' => array(
			'label' => __( 'Balanced (14px — Modern Store)', 'senja-store' ),
			'sm'    => '10px',
			'base'  => '14px',
			'lg'    => '20px',
			'btn'   => '12px',
			'input' => '10px',
		),
		'soft'     => array(
			'label' => __( 'Soft (20px — Signature Rounded)', 'senja-store' ),
			'sm'    => '14px',
			'base'  => '20px',
			'lg'    => '28px',
			'btn'   => '999px',
			'input' => '14px',
		),
		'pill'     => array(
			'label' => __( 'Pill (28px — Organic Rounded)', 'senja-store' ),
			'sm'    => '18px',
			'base'  => '28px',
			'lg'    => '36px',
			'btn'   => '999px',
			'input' => '999px',
		),
	);
}

/**
 * Sanitize rounded corner preset selection.
 *
 * @param string $preset Preset key.
 * @return string
 */
function senja_store_sanitize_radius_preset( $preset ) {
	$preset  = sanitize_key( (string) $preset );
	$presets = senja_store_get_radius_presets();
	return isset( $presets[ $preset ] ) ? $preset : 'subtle';
}

/**
 * Sanitize the Liquid Glass surface tint colour (defaults to cool frost).
 *
 * @param string $color Input colour.
 * @return string
 */
function senja_store_sanitize_glass_color( $color ) {
	$sanitized = sanitize_hex_color( $color );
	return $sanitized ? $sanitized : '#F0F9FF';
}

/**
 * Sanitize the Liquid Glass secondary ambient glow colour (defaults to cyan).
 *
 * @param string $color Input colour.
 * @return string
 */
function senja_store_sanitize_glass_secondary_color( $color ) {
	$sanitized = sanitize_hex_color( $color );
	return $sanitized ? $sanitized : '#06B6D4';
}

/**
 * Return available Liquid Glass palette presets.
 *
 * @return array
 */
function senja_store_get_glass_presets() {
	return array(
		'ocean'    => array(
			'label' => __( 'Ocean Mist (Cobalt & Cyan — Default)', 'senja-store' ),
			'tint'  => '#F0F9FF',
			'glow1' => '#0284C7',
			'glow2' => '#06B6D4',
			'base'  => array( '#e0f2fe', '#f8fafc', '#ecfeff' ),
		),
		'senja'    => array(
			'label' => __( 'Senja (Teal & Amber)', 'senja-store' ),
			'tint'  => '#FFFFFF',
			'glow1' => '#0F766E',
			'glow2' => '#F59E0B',
			'base'  => array( '#eef6f3', '#f8faf9', '#fdf6e8' ),
		),
		'rose'     => array(
			'label' => __( 'Blossom Glass (Rose & Peach)', 'senja-store' ),
			'tint'  => '#FFF5F7',
			'glow1' => '#E11D48',
			'glow2' => '#FB923C',
			'base'  => array( '#ffe4e6', '#fffbfb', '#ffedd5' ),
		),
		'lavender' => array(
			'label' => __( 'Twilight Glass (Violet & Indigo)', 'senja-store' ),
			'tint'  => '#F8F7FF',
			'glow1' => '#7C3AED',
			'glow2' => '#6366F1',
			'base'  => array( '#ede9fe', '#faf9ff', '#e0e7ff' ),
		),
		'emerald'  => array(
			'label' => __( 'Forest Dew (Emerald & Mint)', 'senja-store' ),
			'tint'  => '#F0FDF4',
			'glow1' => '#059669',
			'glow2' => '#14B8A6',
			'base'  => array( '#d1fae5', '#f7fdf9', '#ccfbf1' ),
		),
		'custom'   => array(
			'label' => __( 'Custom Liquid Glass', 'senja-store' ),
			'tint'  => '#F0F9FF',
			'glow1' => '#0284C7',
			'glow2' => '#06B6D4',
			'base'  => array( '#e0f2fe', '#f8fafc', '#ecfeff' ),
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
	$preset  = sanitize_key( (string) $preset );
	$presets = senja_store_get_glass_presets();
	return isset( $presets[ $preset ] ) ? $preset : 'ocean';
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
				'senja_hero_title'       => __( 'Everyday essentials, beautifully made', 'senja-store' ),
				'senja_hero_subtitle'    => __( 'Shop quality products for your home, style and daily life — with fast delivery and easy returns.', 'senja-store' ),
				'senja_hero_button_text' => __( 'Shop Now', 'senja-store' ),
				'senja_color_preset'     => 'ocean',
				'senja_border_radius'    => 'subtle',
				'senja_glass_preset'     => 'ocean',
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
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'senja_store_scripts' );

/**
 * Output colour, rounded corner, and Liquid Glass design tokens as inline CSS.
 */
function senja_store_inline_css() {
	$color_preset_key = senja_store_sanitize_color_preset( senja_store_get_option( 'senja_color_preset', 'ocean' ) );
	$color_presets    = senja_store_get_color_presets();

	if ( 'ocean' !== $color_preset_key && 'custom' !== $color_preset_key && isset( $color_presets[ $color_preset_key ] ) ) {
		$primary = $color_presets[ $color_preset_key ]['primary'];
		$accent  = $color_presets[ $color_preset_key ]['accent'];
		$bg_hex  = $color_presets[ $color_preset_key ]['bg'];
	} else {
		$primary = senja_store_sanitize_hex_color( senja_store_get_option( 'senja_primary_color', '#0B79DF' ) );
		$accent  = senja_store_sanitize_accent_color( senja_store_get_option( 'senja_accent_color', '#B45309' ) );
		$bg_hex  = senja_store_sanitize_bg_color( senja_store_get_option( 'senja_bg_color', '#F8FAFC' ) );
	}

	$radius_key     = senja_store_sanitize_radius_preset( senja_store_get_option( 'senja_border_radius', 'subtle' ) );
	$radius_presets = senja_store_get_radius_presets();
	$radius         = isset( $radius_presets[ $radius_key ] ) ? $radius_presets[ $radius_key ] : $radius_presets['subtle'];

	$glass_enabled = (bool) senja_store_get_option( 'senja_glass_enabled', true );
	$preset        = senja_store_sanitize_glass_preset( senja_store_get_option( 'senja_glass_preset', 'ocean' ) );
	$presets       = senja_store_get_glass_presets();
	$opacity       = senja_store_sanitize_glass_opacity( senja_store_get_option( 'senja_glass_opacity', 74 ) );
	$blur          = senja_store_sanitize_glass_blur( senja_store_get_option( 'senja_glass_blur', 14 ) );

	if ( 'ocean' !== $preset && 'custom' !== $preset && isset( $presets[ $preset ] ) ) {
		$tint_hex  = $presets[ $preset ]['tint'];
		$glow1_hex = $presets[ $preset ]['glow1'];
		$glow2_hex = $presets[ $preset ]['glow2'];
		$base_grad = $presets[ $preset ]['base'];
	} else {
		$tint_hex  = senja_store_sanitize_glass_color( senja_store_get_option( 'senja_glass_tint_color', '#F0F9FF' ) );
		$glow1_hex = senja_store_sanitize_hex_color( senja_store_get_option( 'senja_glass_glow_primary', '#0284C7' ) );
		$glow2_hex = senja_store_sanitize_glass_secondary_color( senja_store_get_option( 'senja_glass_glow_secondary', '#06B6D4' ) );
		$base_grad = $presets['ocean']['base'];
	}

	$tint_rgb  = senja_store_hex_to_rgb_string( $tint_hex, '#F0F9FF' );
	$glow1_rgb = senja_store_hex_to_rgb_string( $glow1_hex, '#0284C7' );
	$glow2_rgb = senja_store_hex_to_rgb_string( $glow2_hex, '#06B6D4' );

	$alpha_strong = round( $opacity / 100, 2 );
	$alpha_base   = round( max( 0.35, ( $opacity - 12 ) / 100 ), 2 );
	$alpha_soft   = round( max( 0.25, ( $opacity - 26 ) / 100 ), 2 );

	$vars = array(
		'--senja-primary:' . $primary,
		'--senja-primary-rgb:' . senja_store_hex_to_rgb_string( $primary, '#0B79DF' ),
	);
	if ( '#0b79df' !== strtolower( $primary ) ) {
		$vars[] = '--senja-primary-dark:' . senja_store_darken_hex_color( $primary, 0.82 );
		$vars[] = '--senja-footer-bg:' . senja_store_darken_hex_color( $primary, 0.52 );
	}
	if ( '#b45309' !== strtolower( $accent ) ) {
		$vars[] = '--senja-accent:' . $accent;
		$vars[] = '--senja-accent-2:' . senja_store_darken_hex_color( $accent, 0.88 );
		$vars[] = '--senja-accent-rgb:' . senja_store_hex_to_rgb_string( $accent, '#B45309' );
	}
	if ( '#f8fafc' !== strtolower( $bg_hex ) ) {
		$vars[] = '--senja-bg:' . $bg_hex;
	}

	if ( 'subtle' !== $radius_key ) {
		$vars[] = '--senja-radius-sm:' . $radius['sm'];
		$vars[] = '--senja-radius:' . $radius['base'];
		$vars[] = '--senja-radius-lg:' . $radius['lg'];
		$vars[] = '--senja-radius-btn:' . $radius['btn'];
		$vars[] = '--senja-radius-input:' . $radius['input'];
	}

	if ( ! $glass_enabled ) {
		$vars[] = '--senja-glass-bg:#ffffff';
		$vars[] = '--senja-glass-bg-strong:#ffffff';
		$vars[] = '--senja-glass-bg-soft:#ffffff';
		$vars[] = '--senja-glass-border:#e5e7eb';
		$vars[] = '--senja-glass-border-soft:#e5e7eb';
		$vars[] = '--senja-glass-blur:none';
		$vars[] = '--senja-glass-shadow:0 1px 3px rgba(15,23,42,0.06),0 1px 2px rgba(15,23,42,0.04)';
		$vars[] = '--senja-glass-shadow-lg:0 10px 30px rgba(15,23,42,0.08),0 1px 2px rgba(15,23,42,0.04)';
	} else {
		$is_default_glass = (
			'ocean' === $preset
			&& '#f0f9ff' === strtolower( $tint_hex )
			&& '#0284c7' === strtolower( $glow1_hex )
			&& '#06b6d4' === strtolower( $glow2_hex )
			&& 74 === $opacity
			&& 14 === $blur
		);
		if ( ! $is_default_glass ) {
			$vars[] = '--senja-glass-bg:rgba(' . $tint_rgb . ',' . $alpha_base . ')';
			$vars[] = '--senja-glass-bg-strong:rgba(' . $tint_rgb . ',' . $alpha_strong . ')';
			$vars[] = '--senja-glass-bg-soft:rgba(' . $tint_rgb . ',' . $alpha_soft . ')';
			$vars[] = '--senja-glass-blur:blur(' . $blur . 'px) saturate(150%)';
			$vars[] = '--senja-glass-teal:rgba(' . $glow1_rgb . ',0.16)';
			$vars[] = '--senja-glass-amber:rgba(' . $glow2_rgb . ',0.18)';
			$vars[] = '--senja-glass-shadow:0 8px 32px rgba(' . $glow1_rgb . ',0.12),inset 0 1px 0 rgba(255,255,255,0.75)';
			$vars[] = '--senja-glass-shadow-lg:0 20px 48px rgba(' . $glow1_rgb . ',0.16),inset 0 1px 0 rgba(255,255,255,0.8),inset 0 -1px 0 rgba(255,255,255,0.25)';
			$vars[] = '--senja-mesh-1:rgba(' . $glow1_rgb . ',0.38)';
			$vars[] = '--senja-mesh-1-soft:rgba(' . $glow1_rgb . ',0.24)';
			$vars[] = '--senja-mesh-2:rgba(' . $glow2_rgb . ',0.34)';
			$vars[] = '--senja-mesh-2-soft:rgba(' . $glow2_rgb . ',0.22)';
			$vars[] = '--senja-mesh-base-start:' . $base_grad[0];
			$vars[] = '--senja-mesh-base-mid:' . $base_grad[1];
			$vars[] = '--senja-mesh-base-end:' . $base_grad[2];
		}
	}

	wp_add_inline_style( 'senja-store-style', ':root{' . implode( ';', $vars ) . ';}' );
}
add_action( 'wp_enqueue_scripts', 'senja_store_inline_css', 15 );

/**
 * Enqueue Customizer live preview script for instant colour, corner radius, and Liquid Glass updates.
 */
function senja_store_customize_preview_js() {
	$use_min = ! defined( 'SCRIPT_DEBUG' ) || ! SCRIPT_DEBUG;
	$js_uri  = ( $use_min && file_exists( get_template_directory() . '/assets/js/customizer-preview.min.js' ) )
		? get_template_directory_uri() . '/assets/js/customizer-preview.min.js'
		: get_template_directory_uri() . '/assets/js/customizer-preview.js';

	wp_enqueue_script(
		'senja-store-customizer-preview',
		$js_uri,
		array( 'customize-preview' ),
		SENJA_STORE_VERSION,
		true
	);
	wp_localize_script(
		'senja-store-customizer-preview',
		'senjaStorePreviewConfig',
		array(
			'colorPresets'  => senja_store_get_color_presets(),
			'radiusPresets' => senja_store_get_radius_presets(),
			'glassPresets'  => senja_store_get_glass_presets(),
		)
	);
}
add_action( 'customize_preview_init', 'senja_store_customize_preview_js' );

/**
 * Wrap WooCommerce shop and product templates in Senja Store's layout containers.
 */
function senja_store_woocommerce_wrapper_start() {
	echo '<main id="primary" class="site-main"><div class="senja-content-wrap"><div class="site-content"><div id="primary-content">';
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
 * Add theme state and WooCommerce body classes.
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
	if ( ! senja_store_get_option( 'senja_glass_enabled', true ) ) {
		$classes[] = 'senja-solid-surface';
	}
	$radius_key = senja_store_sanitize_radius_preset( senja_store_get_option( 'senja_border_radius', 'subtle' ) );
	$classes[]  = 'senja-radius-' . $radius_key;
	return $classes;
}
add_filter( 'body_class', 'senja_store_body_classes' );

require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/performance.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';
