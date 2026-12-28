<?php
/**
 * Senja Store Customizer.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function senja_store_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'senja_store_home_panel',
		array(
			'title'      => esc_html__( 'Home Sections', 'senja-store' ),
			'priority'   => 30,
			'capability' => 'edit_theme_options',
		)
	);

	// Hero section.
	$wp_customize->add_section(
		'senja_hero_section',
		array(
			'title'      => esc_html__( 'Hero', 'senja-store' ),
			'panel'      => 'senja_store_home_panel',
			'priority'   => 10,
			'capability' => 'edit_theme_options',
		)
	);
	$wp_customize->add_setting(
		'senja_hero_show',
		array(
			'default'           => true,
			'sanitize_callback' => 'senja_store_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'senja_hero_show',
		array(
			'label'   => esc_html__( 'Show hero section', 'senja-store' ),
			'section' => 'senja_hero_section',
			'type'    => 'checkbox',
		)
	);
	$wp_customize->add_setting(
		'senja_hero_title',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'senja_hero_title',
		array(
			'label'   => esc_html__( 'Hero title', 'senja-store' ),
			'section' => 'senja_hero_section',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'senja_hero_subtitle',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'senja_hero_subtitle',
		array(
			'label'   => esc_html__( 'Hero subtitle', 'senja-store' ),
			'section' => 'senja_hero_section',
			'type'    => 'textarea',
		)
	);
	$wp_customize->add_setting(
		'senja_hero_button_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'senja_hero_button_text',
		array(
			'label'   => esc_html__( 'Hero button text', 'senja-store' ),
			'section' => 'senja_hero_section',
			'type'    => 'text',
		)
	);
	$wp_customize->add_setting(
		'senja_hero_button_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'senja_hero_button_url',
		array(
			'label'   => esc_html__( 'Hero button URL', 'senja-store' ),
			'section' => 'senja_hero_section',
			'type'    => 'url',
		)
	);
	$wp_customize->add_setting(
		'senja_hero_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'senja_hero_image',
			array(
				'label'       => esc_html__( 'Hero image', 'senja-store' ),
				'description' => esc_html__( 'Select a custom hero image. If empty, the static front page featured image is used when available.', 'senja-store' ),
				'section'     => 'senja_hero_section',
				'mime_type'   => 'image',
			)
		)
	);

	// Colours, Corners & Liquid Glass.
	$wp_customize->add_section(
		'senja_colours_section',
		array(
			'title'      => esc_html__( 'Colours, Corners & Liquid Glass', 'senja-store' ),
			'panel'      => 'senja_store_home_panel',
			'priority'   => 20,
			'capability' => 'edit_theme_options',
		)
	);

	$color_choices = array();
	foreach ( senja_store_get_color_presets() as $preset_key => $preset_data ) {
		$color_choices[ $preset_key ] = $preset_data['label'];
	}
	$wp_customize->add_setting(
		'senja_color_preset',
		array(
			'default'           => 'ocean',
			'sanitize_callback' => 'senja_store_sanitize_color_preset',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'senja_color_preset',
		array(
			'label'       => esc_html__( 'Colour theme preset', 'senja-store' ),
			'description' => esc_html__( 'Pick a curated palette or select Custom Colours to use the colour pickers below.', 'senja-store' ),
			'section'     => 'senja_colours_section',
			'type'        => 'select',
			'choices'     => $color_choices,
		)
	);

	$wp_customize->add_setting(
		'senja_primary_color',
		array(
			'default'           => '#0B79DF',
			'sanitize_callback' => 'senja_store_sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'senja_primary_color',
			array(
				'label'   => esc_html__( 'Primary colour', 'senja-store' ),
				'section' => 'senja_colours_section',
			)
		)
	);

	$wp_customize->add_setting(
		'senja_accent_color',
		array(
			'default'           => '#B45309',
			'sanitize_callback' => 'senja_store_sanitize_accent_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'senja_accent_color',
			array(
				'label'       => esc_html__( 'Accent colour (CTA & highlights)', 'senja-store' ),
				'description' => esc_html__( 'Used for primary hero CTA buttons, sale badges, and active highlights.', 'senja-store' ),
				'section'     => 'senja_colours_section',
			)
		)
	);

	$wp_customize->add_setting(
		'senja_bg_color',
		array(
			'default'           => '#F8FAFC',
			'sanitize_callback' => 'senja_store_sanitize_bg_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'senja_bg_color',
			array(
				'label'   => esc_html__( 'Canvas background colour', 'senja-store' ),
				'section' => 'senja_colours_section',
			)
		)
	);

	// Rounded theme picker.
	$radius_choices = array();
	foreach ( senja_store_get_radius_presets() as $radius_key => $radius_data ) {
		$radius_choices[ $radius_key ] = $radius_data['label'];
	}
	$wp_customize->add_setting(
		'senja_border_radius',
		array(
			'default'           => 'subtle',
			'sanitize_callback' => 'senja_store_sanitize_radius_preset',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'senja_border_radius',
		array(
			'label'       => esc_html__( 'Rounded corner style', 'senja-store' ),
			'description' => esc_html__( 'Adjust corner roundness across cards, hero panels, inputs, and buttons.', 'senja-store' ),
			'section'     => 'senja_colours_section',
			'type'        => 'select',
			'choices'     => $radius_choices,
		)
	);

	// Liquid Glass master switch + presets & sliders.
	$wp_customize->add_setting(
		'senja_glass_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'senja_store_sanitize_checkbox',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'senja_glass_enabled',
		array(
			'label'       => esc_html__( 'Enable Liquid Glass surfaces', 'senja-store' ),
			'description' => esc_html__( 'Turn off for crisp solid editorial surfaces with zero backdrop blur overhead.', 'senja-store' ),
			'section'     => 'senja_colours_section',
			'type'        => 'checkbox',
		)
	);

	$glass_choices = array();
	foreach ( senja_store_get_glass_presets() as $preset_key => $preset_data ) {
		$glass_choices[ $preset_key ] = $preset_data['label'];
	}
	$wp_customize->add_setting(
		'senja_glass_preset',
		array(
			'default'           => 'ocean',
			'sanitize_callback' => 'senja_store_sanitize_glass_preset',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'senja_glass_preset',
		array(
			'label'       => esc_html__( 'Liquid Glass colour preset', 'senja-store' ),
			'description' => esc_html__( 'Choose a curated Liquid Glass palette or pick Custom Liquid Glass to use the colour pickers below.', 'senja-store' ),
			'section'     => 'senja_colours_section',
			'type'        => 'select',
			'choices'     => $glass_choices,
		)
	);

	$wp_customize->add_setting(
		'senja_glass_tint_color',
		array(
			'default'           => '#F0F9FF',
			'sanitize_callback' => 'senja_store_sanitize_glass_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'senja_glass_tint_color',
			array(
				'label'       => esc_html__( 'Liquid Glass surface tint', 'senja-store' ),
				'description' => esc_html__( 'Light tint for frosted glass panels (keep light for WCAG AA text contrast).', 'senja-store' ),
				'section'     => 'senja_colours_section',
			)
		)
	);

	$wp_customize->add_setting(
		'senja_glass_glow_primary',
		array(
			'default'           => '#0284C7',
			'sanitize_callback' => 'senja_store_sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'senja_glass_glow_primary',
			array(
				'label'   => esc_html__( 'Liquid Glass ambient glow 1', 'senja-store' ),
				'section' => 'senja_colours_section',
			)
		)
	);

	$wp_customize->add_setting(
		'senja_glass_glow_secondary',
		array(
			'default'           => '#06B6D4',
			'sanitize_callback' => 'senja_store_sanitize_glass_secondary_color',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'senja_glass_glow_secondary',
			array(
				'label'   => esc_html__( 'Liquid Glass ambient glow 2', 'senja-store' ),
				'section' => 'senja_colours_section',
			)
		)
	);

	$wp_customize->add_setting(
		'senja_glass_opacity',
		array(
			'default'           => 74,
			'sanitize_callback' => 'senja_store_sanitize_glass_opacity',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'senja_glass_opacity',
		array(
			'label'       => esc_html__( 'Liquid Glass surface opacity (%)', 'senja-store' ),
			'section'     => 'senja_colours_section',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 45,
				'max'  => 95,
				'step' => 5,
			),
		)
	);

	$wp_customize->add_setting(
		'senja_glass_blur',
		array(
			'default'           => 14,
			'sanitize_callback' => 'senja_store_sanitize_glass_blur',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'senja_glass_blur',
		array(
			'label'       => esc_html__( 'Liquid Glass blur strength (px)', 'senja-store' ),
			'section'     => 'senja_colours_section',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 28,
				'step' => 2,
			),
		)
	);

	$wp_customize->add_setting(
		'senja_announcement_text',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'senja_announcement_text',
		array(
			'label'       => esc_html__( 'Announcement bar text', 'senja-store' ),
			'description' => esc_html__( 'Leave empty to hide the announcement bar.', 'senja-store' ),
			'section'     => 'senja_colours_section',
			'type'        => 'text',
		)
	);

	// Home section toggles.
	$wp_customize->add_section(
		'senja_home_toggles_section',
		array(
			'title'      => esc_html__( 'Show or hide sections', 'senja-store' ),
			'panel'      => 'senja_store_home_panel',
			'priority'   => 30,
			'capability' => 'edit_theme_options',
		)
	);
	$toggles = array(
		'senja_show_categories'    => esc_html__( 'Show categories', 'senja-store' ),
		'senja_show_products'      => esc_html__( 'Show featured products', 'senja-store' ),
		'senja_show_promos'        => esc_html__( 'Show promo cards', 'senja-store' ),
		'senja_show_trust'         => esc_html__( 'Show trust bar', 'senja-store' ),
		'senja_show_blog'          => esc_html__( 'Show latest posts', 'senja-store' ),
		'senja_show_footer_credit' => esc_html__( 'Show footer theme credit', 'senja-store' ),
	);
	foreach ( $toggles as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => true,
				'sanitize_callback' => 'senja_store_sanitize_checkbox',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'senja_home_toggles_section',
				'type'    => 'checkbox',
			)
		);
	}
}
add_action( 'customize_register', 'senja_store_customize_register' );
