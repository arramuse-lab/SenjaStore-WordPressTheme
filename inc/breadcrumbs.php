<?php
/**
 * Presentational breadcrumb navigation for Senja Store.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build breadcrumb items for visible navigation.
 *
 * @return array List of arrays with 'name' and 'url' keys.
 */
function senja_store_get_breadcrumb_items() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'name' => __( 'Home', 'senja-store' ),
			'url'  => home_url( '/' ),
		),
	);

	if ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		$blog_title = $posts_page > 0 ? wp_strip_all_tags( get_the_title( $posts_page ) ) : '';
		$items[]    = array(
			'name' => '' !== trim( $blog_title ) ? $blog_title : __( 'Blog', 'senja-store' ),
			'url'  => $posts_page > 0 ? (string) get_permalink( $posts_page ) : home_url( '/' ),
		);
	} elseif ( is_singular( 'post' ) ) {
		$post_id    = (int) get_queried_object_id();
		$posts_page = (int) get_option( 'page_for_posts' );
		if ( $posts_page > 0 ) {
			$items[] = array(
				'name' => wp_strip_all_tags( get_the_title( $posts_page ) ),
				'url'  => (string) get_permalink( $posts_page ),
			);
		}
		$cats = get_the_category( $post_id );
		if ( ! empty( $cats ) ) {
			$cat_link = get_category_link( $cats[0]->term_id );
			if ( ! is_wp_error( $cat_link ) ) {
				$items[] = array(
					'name' => wp_strip_all_tags( $cats[0]->name ),
					'url'  => (string) $cat_link,
				);
			}
		}
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_title( $post_id ) ),
			'url'  => (string) get_permalink( $post_id ),
		);
	} elseif ( is_page() ) {
		$page_id   = (int) get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $page_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'name' => wp_strip_all_tags( get_the_title( $ancestor_id ) ),
				'url'  => (string) get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_title( $page_id ) ),
			'url'  => (string) get_permalink( $page_id ),
		);
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link    = get_term_link( $term );
			$items[] = array(
				'name' => wp_strip_all_tags( $term->name ),
				'url'  => is_wp_error( $link ) ? '' : (string) $link,
			);
		}
	} elseif ( is_search() ) {
		$items[] = array(
			'name' => sprintf(
				/* translators: %s: search query. */
				__( 'Search: %s', 'senja-store' ),
				get_search_query( false )
			),
			'url'  => '',
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_archive_title() ),
			'url'  => '',
		);
	}

	return $items;
}

/**
 * Render semantic, accessible breadcrumb navigation.
 */
function senja_store_breadcrumbs() {
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		return;
	}
	$items = senja_store_get_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}

	$last_index = count( $items ) - 1;
	echo '<nav class="senja-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'senja-store' ) . '"><ol>';
	foreach ( $items as $index => $item ) {
		$is_last = ( $index === $last_index );
		echo '<li>';
		if ( ! $is_last && ! empty( $item['url'] ) ) {
			echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a>';
		} else {
			echo '<span aria-current="page">' . esc_html( $item['name'] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}
