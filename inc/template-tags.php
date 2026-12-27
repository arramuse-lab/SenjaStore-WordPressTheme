<?php
/**
 * Template tags for Senja Store.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print the post date and author.
 */
function senja_store_posted_on() {
	$author_name = trim( (string) get_the_author() );
	$author_id   = (int) get_the_author_meta( 'ID' );
	$byline_html = '';

	if ( '' !== $author_name && $author_id > 0 ) {
		$byline_html = ' <span class="byline">' . sprintf(
			/* translators: %s: post author. */
			esc_html__( 'by %s', 'senja-store' ),
			'<a href="' . esc_url( get_author_posts_url( $author_id ) ) . '">' . esc_html( $author_name ) . '</a>'
		) . '</span>';
	}

	if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
		printf(
			'<span class="posted-on"><time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated screen-reader-text" datetime="%3$s">%4$s</time></span>%5$s',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() ),
			$byline_html // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above via esc_url and esc_html.
		);
		return;
	}

	printf(
		'<span class="posted-on"><time class="entry-date published updated" datetime="%1$s">%2$s</time></span>%3$s',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		$byline_html // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above via esc_url and esc_html.
	);
}

/**
 * Print the post footer (categories, tags, comments link).
 */
function senja_store_entry_footer() {
	if ( 'post' === get_post_type() ) {
		$categories_list = get_the_category_list( esc_html__( ', ', 'senja-store' ) );
		if ( $categories_list ) {
			/* translators: %1$s: list of categories. */
			printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'senja-store' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'senja-store' ) );
		if ( $tags_list ) {
			/* translators: %1$s: list of tags. */
			printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'senja-store' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
	if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
		echo '<span class="comments-link">';
		comments_popup_link(
			esc_html__( 'Leave a comment', 'senja-store' ),
			esc_html__( '1 Comment', 'senja-store' ),
			esc_html__( '% Comments', 'senja-store' )
		);
		echo '</span>';
	}
	edit_post_link(
		esc_html__( 'Edit', 'senja-store' ),
		'<span class="edit-link">',
		'</span>'
	);
}

/**
 * Display the post thumbnail with LCP fetchpriority on singular views.
 *
 * @param bool|null $is_singular Whether the current context is the main singular entry.
 * @param bool      $is_lcp      Whether the singular thumbnail is the above-the-fold LCP image.
 */
function senja_store_post_thumbnail( $is_singular = null, $is_lcp = true ) {
	if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
		return;
	}
	if ( null === $is_singular ) {
		$is_singular = is_singular() && ! is_front_page() && ( (int) get_queried_object_id() === (int) get_the_ID() );
	}
	if ( $is_singular ) {
		$attrs = array(
			'loading'  => $is_lcp ? 'eager' : 'lazy',
			'decoding' => 'async',
		);
		if ( $is_lcp ) {
			$attrs['fetchpriority'] = 'high';
		}
		echo '<div class="post-thumbnail">';
		the_post_thumbnail( 'large', $attrs );
		echo '</div>';
	} else {
		echo '<a class="post-thumbnail" href="' . esc_url( get_permalink() ) . '" aria-hidden="true" tabindex="-1">';
		the_post_thumbnail(
			'post-thumbnail',
			array(
				'alt'      => '',
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
		echo '</a>';
	}
}

/**
 * Return a crisp, monochrome inline SVG icon (1.5px stroke, currentColor).
 *
 * @param string $name Icon identifier.
 * @param int    $size Width and height in pixels.
 * @return string Safe inline SVG markup, or empty string if unknown.
 */
function senja_store_icon( $name, $size = 24 ) {
	$size  = max( 14, min( 48, absint( $size ) ) );
	$paths = array(
		'truck'          => '<path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h1"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
		'shield-check'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
		'rotate-ccw'     => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
		'message-circle' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
		'user'           => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
		'shopping-bag'   => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
		'map-pin'        => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'clock'          => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="senja-svg-icon senja-svg-icon--%1$s" aria-hidden="true" focusable="false" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">%3$s</svg>',
		esc_attr( $name ),
		$size,
		$paths[ $name ]
	);
}

