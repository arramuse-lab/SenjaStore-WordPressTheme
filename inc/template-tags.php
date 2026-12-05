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
 * Return a safe display title with an accessible fallback for untitled posts.
 *
 * @param int|WP_Post|null $post Optional post ID or object.
 * @return string
 */
function senja_store_get_post_title( $post = null ) {
	$title = trim( wp_strip_all_tags( (string) get_the_title( $post ) ) );
	return '' !== $title ? $title : __( '(Untitled)', 'senja-store' );
}

/**
 * Print the post date and author (using WordPress site date format).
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
		$time_html = sprintf(
			'<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated screen-reader-text" datetime="%3$s">%4$s</time>',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date( '' ) ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date( '' ) )
		);
	} else {
		$time_html = sprintf(
			'<time class="entry-date published updated" datetime="%1$s">%2$s</time>',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date( '' ) )
		);
	}

	if ( ! is_singular() || is_front_page() ) {
		$time_html = '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_html . '</a>';
	}

	printf(
		'<span class="posted-on">%1$s</span>%2$s',
		$time_html, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above via esc_url, esc_attr, and esc_html.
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
