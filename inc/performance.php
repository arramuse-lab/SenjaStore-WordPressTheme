<?php
/**
 * Core Web Vitals and PageSpeed presentation optimizations for Senja Store.
 *
 * Implements self-hosted WOFF2 font preloading, LCP hero/featured image
 * preloading with fetchpriority, async image decoding, and WebP placeholder
 * picture rendering.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Preload self-hosted WOFF2 fonts so they arrive within the first paint window.
 */
function senja_store_preload_local_fonts() {
	$fonts_dir = get_template_directory() . '/assets/fonts/';
	$fonts_uri = get_template_directory_uri() . '/assets/fonts/';
	$files     = array( 'plus-jakarta-sans-latin.woff2', 'fraunces-latin.woff2' );

	foreach ( $files as $file ) {
		if ( file_exists( $fonts_dir . $file ) ) {
			printf(
				'<link rel="preload" as="font" href="%s" type="font/woff2" crossorigin>' . "\n",
				esc_url( $fonts_uri . $file )
			);
		}
	}
}
add_action( 'wp_head', 'senja_store_preload_local_fonts', 1 );

/**
 * Preload the Largest Contentful Paint (LCP) image on the front page and singular views.
 */
function senja_store_preload_lcp_image() {
	if ( is_front_page() && ! is_paged() && senja_store_get_option( 'senja_hero_show', true ) ) {
		$hero_image_id = senja_store_get_hero_image_id();
		if ( $hero_image_id > 0 ) {
			$src = wp_get_attachment_image_url( $hero_image_id, 'large' );
			if ( $src ) {
				$srcset = wp_get_attachment_image_srcset( $hero_image_id, 'large' );
				$sizes  = wp_get_attachment_image_sizes( $hero_image_id, 'large' );
				echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '"';
				if ( $srcset ) {
					echo ' imagesrcset="' . esc_attr( $srcset ) . '"';
				}
				if ( $sizes ) {
					echo ' imagesizes="' . esc_attr( $sizes ) . '"';
				}
				echo ' fetchpriority="high">' . "\n";
				return;
			}
		}

		$webp_path = get_template_directory() . '/assets/images/placeholder.webp';
		if ( file_exists( $webp_path ) ) {
			printf(
				'<link rel="preload" as="image" href="%s" type="image/webp" fetchpriority="high">' . "\n",
				esc_url( get_template_directory_uri() . '/assets/images/placeholder.webp' )
			);
		} else {
			printf(
				'<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n",
				esc_url( get_template_directory_uri() . '/assets/images/placeholder.jpg' )
			);
		}
		return;
	}

	if ( is_singular() && ! post_password_required() && ! is_attachment() && has_post_thumbnail() ) {
		if ( is_front_page() ) {
			$front_content = (string) get_post_field( 'post_content', get_queried_object_id() );
			if ( '' === trim( $front_content ) ) {
				return;
			}
		}
		$image_size = ( function_exists( 'is_product' ) && is_product() ) ? 'woocommerce_single' : 'large';
		$thumb_id   = get_post_thumbnail_id();
		$src        = wp_get_attachment_image_url( $thumb_id, $image_size );
		if ( ! $src ) {
			return;
		}
		$srcset = wp_get_attachment_image_srcset( $thumb_id, $image_size );
		$sizes  = wp_get_attachment_image_sizes( $thumb_id, $image_size );
		echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '"';
		if ( $srcset ) {
			echo ' imagesrcset="' . esc_attr( $srcset ) . '"';
		}
		if ( $sizes ) {
			echo ' imagesizes="' . esc_attr( $sizes ) . '"';
		}
		echo ' fetchpriority="high">' . "\n";
	}
}
add_action( 'wp_head', 'senja_store_preload_lcp_image', 2 );

/**
 * Ensure attachment images always declare async decoding for smoother main-thread rendering.
 *
 * @param array $attr Attachment image attributes.
 * @return array
 */
function senja_store_attachment_image_attributes( $attr ) {
	if ( empty( $attr['decoding'] ) ) {
		$attr['decoding'] = 'async';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'senja_store_attachment_image_attributes' );

/**
 * Render the hero image (Customizer selection, front page featured image, or neutral placeholder).
 *
 * @param string $fallback_alt Fallback alt text when using the placeholder or an image without alt text.
 */
function senja_store_hero_image( $fallback_alt ) {
	$hero_image_id = senja_store_get_hero_image_id();
	if ( $hero_image_id > 0 ) {
		$attrs = array(
			'loading'       => 'eager',
			'decoding'      => 'async',
			'fetchpriority' => 'high',
		);
		$existing_alt = trim( (string) get_post_meta( $hero_image_id, '_wp_attachment_image_alt', true ) );
		if ( '' === $existing_alt ) {
			$attrs['alt'] = $fallback_alt;
		}
		echo wp_get_attachment_image( $hero_image_id, 'large', false, $attrs );
		return;
	}
	senja_store_placeholder_picture( $fallback_alt, true );
}

/**
 * Render an optimized placeholder picture element (WebP with JPEG fallback).
 *
 * @param string $alt       Image alt text.
 * @param bool   $is_lcp    Whether this image is the above-the-fold LCP element.
 */
function senja_store_placeholder_picture( $alt, $is_lcp = false ) {
	$base_uri  = get_template_directory_uri() . '/assets/images/';
	$base_path = get_template_directory() . '/assets/images/';
	$has_webp  = file_exists( $base_path . 'placeholder.webp' );
	$loading   = $is_lcp ? 'eager' : 'lazy';
	$priority  = $is_lcp ? ' fetchpriority="high"' : '';

	echo '<picture>';
	if ( $has_webp ) {
		echo '<source srcset="' . esc_url( $base_uri . 'placeholder.webp' ) . '" type="image/webp">';
	}
	echo '<img src="' . esc_url( $base_uri . 'placeholder.jpg' ) . '" alt="' . esc_attr( $alt ) . '" width="800" height="600" loading="' . esc_attr( $loading ) . '" decoding="async"' . $priority . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</picture>';
}
