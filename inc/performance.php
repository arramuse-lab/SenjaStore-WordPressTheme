<?php
/**
 * Core Web Vitals and PageSpeed optimizations for Senja Store.
 *
 * Implements LCP image preloading and fetchpriority, non-render-blocking font
 * loading with preconnect resource hints, legacy head bloat cleanup, and
 * efficient script/image loading strategies.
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
	if ( is_front_page() && senja_store_get_option( 'senja_hero_show', true ) ) {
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
 * Remove legacy WordPress head clutter and emoji scripts to lower TBT and payload size.
 */
function senja_store_cleanup_wp_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
}
add_action( 'init', 'senja_store_cleanup_wp_head' );

/**
 * Remove emoji DNS prefetch entry added by core.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type Relation type.
 * @return array
 */
function senja_store_disable_emoji_dns_prefetch( $urls, $relation_type ) {
	if ( 'dns-prefetch' !== $relation_type ) {
		return $urls;
	}
	return array_filter(
		$urls,
		function ( $url ) {
			$href = is_array( $url ) ? ( isset( $url['href'] ) ? (string) $url['href'] : '' ) : (string) $url;
			return '' === $href || false === strpos( $href, 's.w.org/images/core/emoji' );
		}
	);
}
add_filter( 'wp_resource_hints', 'senja_store_disable_emoji_dns_prefetch', 10, 2 );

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
