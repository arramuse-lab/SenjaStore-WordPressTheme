<?php
/**
 * Chrome Lighthouse Agentic Browsing readiness for Senja Store.
 *
 * Implements:
 * - Dynamic /llms.txt Markdown site summary (llmstxt.org v2 specification)
 * - Dynamic /.well-known/ard.json Agentic Resource Discovery manifest (ARD v0.91)
 * - <link rel="ard"> discovery tag and robots.txt Agentmap directive
 * - Declarative WebMCP attributes on the WordPress comment form
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output ARD manifest discovery link in the document head.
 */
function senja_store_ard_head_link() {
	echo '<link rel="ard" href="' . esc_url( home_url( '/.well-known/ard.json' ) ) . '">' . "\n";
}
add_action( 'wp_head', 'senja_store_ard_head_link', 4 );

/**
 * Serve dynamic /llms.txt and /.well-known/ard.json endpoints cleanly.
 */
function senja_store_serve_agentic_endpoints() {
	if ( is_admin() || ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$request_uri = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	$path        = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
	$home_path   = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$rel_path    = '/' . ltrim( substr( $path, strlen( rtrim( $home_path, '/' ) ) ), '/' );

	if ( '/llms.txt' === $rel_path ) {
		senja_store_output_llms_txt();
		exit;
	}

	if ( '/.well-known/ard.json' === $rel_path ) {
		senja_store_output_ard_json();
		exit;
	}
}
add_action( 'parse_request', 'senja_store_serve_agentic_endpoints', 1 );

/**
 * Render a spec-compliant /llms.txt Markdown summary for AI agents.
 */
function senja_store_output_llms_txt() {
	$cached = get_transient( 'senja_store_llms_txt' );
	if ( false === $cached ) {
		$site_name = get_bloginfo( 'name' );
		$site_desc = get_bloginfo( 'description', 'display' );
		if ( '' === $site_desc ) {
			$site_desc = __( 'Clean WooCommerce storefront and editorial site powered by Senja Store.', 'senja-store' );
		}

		$lines   = array();
		$lines[] = '# ' . $site_name;
		$lines[] = '';
		$lines[] = '> ' . $site_desc;
		$lines[] = '';
		$lines[] = '## Key Pages';
		$lines[] = '';
		$lines[] = '- [Home](' . home_url( '/' ) . '): Storefront homepage with featured products, promotions, trust guarantees, and recent articles.';

		$pages = get_pages(
			array(
				'sort_column' => 'menu_order,post_title',
				'number'      => 10,
			)
		);
		foreach ( $pages as $page ) {
			$excerpt = has_excerpt( $page )
				? wp_strip_all_tags( get_the_excerpt( $page ) )
				: wp_trim_words( wp_strip_all_tags( strip_shortcodes( $page->post_content ) ), 18 );
			$suffix  = '' !== $excerpt ? ': ' . preg_replace( '/\s+/', ' ', $excerpt ) : '';
			$lines[] = '- [' . $page->post_title . '](' . get_permalink( $page ) . ')' . $suffix;
		}

		if ( class_exists( 'WooCommerce' ) ) {
			$lines[] = '';
			$lines[] = '## Storefront';
			$lines[] = '';
			if ( function_exists( 'wc_get_page_permalink' ) ) {
				$shop_url = wc_get_page_permalink( 'shop' );
				if ( $shop_url ) {
					$lines[] = '- [Shop Catalog](' . $shop_url . '): Browse all available products.';
				}
				$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';
				if ( $cart_url ) {
					$lines[] = '- [Shopping Cart](' . $cart_url . '): Review cart items and proceed to checkout.';
				}
			}
			$cats = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => false,
					'number'     => 10,
				)
			);
			if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) {
				foreach ( $cats as $cat ) {
					$link = get_term_link( $cat );
					if ( ! is_wp_error( $link ) ) {
						$lines[] = '- [Category: ' . $cat->name . '](' . $link . '): Products in the ' . $cat->name . ' category.';
					}
				}
			}
		}

		$recent_posts = get_posts(
			array(
				'numberposts' => 10,
				'post_status' => 'publish',
				'post_type'   => 'post',
			)
		);
		if ( ! empty( $recent_posts ) ) {
			$lines[] = '';
			$lines[] = '## Latest Articles';
			$lines[] = '';
			foreach ( $recent_posts as $post ) {
				$summary = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 20 );
				$lines[] = '- [' . $post->post_title . '](' . get_permalink( $post ) . '): ' . preg_replace( '/\s+/', ' ', $summary );
			}
		}

		$lines[] = '';
		$lines[] = '## Search and Agent Tools';
		$lines[] = '';
		$lines[] = '- Search URL: ' . home_url( '/?s={query}' );
		$lines[] = '- Declarative WebMCP Tools: `search_store` (search products and articles), `submit_comment` (comment on single posts).';
		$lines[] = '- ARD Manifest: ' . home_url( '/.well-known/ard.json' );
		$lines[] = '';

		$cached = implode( "\n", $lines );
		set_transient( 'senja_store_llms_txt', $cached, HOUR_IN_SECONDS );
	}

	status_header( 200 );
	header( 'Content-Type: text/markdown; charset=utf-8' );
	header( 'Cache-Control: public, max-age=3600' );
	header( 'X-Robots-Tag: noindex' );
	echo $cached; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Render an ARD v0.91 compliant /.well-known/ard.json manifest.
 */
function senja_store_output_ard_json() {
	$host = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
	if ( '' === $host || false === strpos( $host, '.' ) ) {
		$host = 'localhost.localdomain';
	}

	$site_name = get_bloginfo( 'name' );
	$site_desc = get_bloginfo( 'description', 'display' );
	if ( '' === $site_desc ) {
		$site_desc = __( 'Online storefront and editorial site built with Senja Store.', 'senja-store' );
	}

	$manifest = array(
		'entries' => array(
			array(
				'identifier'            => 'urn:air:' . $host . ':store:webmcp-tools',
				'displayName'           => $site_name . ' WebMCP Storefront Tools',
				'description'           => $site_desc . ' Exposes declarative and imperative WebMCP browser tools for product search, page summaries, and comments.',
				'type'                  => 'application/agent-card+json',
				'data'                  => array(
					'name'      => $site_name,
					'url'       => home_url( '/' ),
					'llmsTxt'   => home_url( '/llms.txt' ),
					'searchUrl' => home_url( '/?s={query}' ),
					'tools'     => array( 'search_store', 'get_page_summary', 'submit_comment' ),
				),
				'representativeQueries' => array(
					'Search products in ' . $site_name,
					'Browse featured products and categories on ' . $site_name,
					'Read latest articles and product guides from ' . $site_name,
				),
			),
		),
	);

	status_header( 200 );
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Cache-Control: public, max-age=3600' );
	header( 'Access-Control-Allow-Origin: *' );
	echo wp_json_encode( $manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Invalidate cached /llms.txt whenever content or Customizer settings change.
 */
function senja_store_flush_llms_cache() {
	delete_transient( 'senja_store_llms_txt' );
}
add_action( 'save_post', 'senja_store_flush_llms_cache' );
add_action( 'customize_save_after', 'senja_store_flush_llms_cache' );

/**
 * Add Declarative WebMCP toolparamdescription metadata to WordPress comment form inputs.
 *
 * @param array $defaults Default comment form arguments.
 * @return array
 */
function senja_store_webmcp_comment_form_defaults( $defaults ) {
	if ( isset( $defaults['comment_field'] ) ) {
		$defaults['comment_field'] = str_replace(
			'<textarea ',
			'<textarea toolparamdescription="' . esc_attr__( 'The text of your comment on this post', 'senja-store' ) . '" ',
			$defaults['comment_field']
		);
	}
	return $defaults;
}
add_filter( 'comment_form_defaults', 'senja_store_webmcp_comment_form_defaults' );

/**
 * Annotate the WordPress comment <form> with Declarative WebMCP attributes
 * without toolautosubmit so a human always confirms before posting.
 */
function senja_store_comment_form_webmcp_start() {
	ob_start();
}

/**
 * Inject toolname and tooldescription on the buffered comment form and flush it.
 */
function senja_store_comment_form_webmcp_end() {
	$html = ob_get_clean();
	if ( false === $html ) {
		return;
	}
	$attrs = sprintf(
		' toolname="submit_comment" tooldescription="%s"',
		esc_attr__( 'Submit a reader comment on the current article (requires user confirmation)', 'senja-store' )
	);
	$html  = preg_replace( '/(<form\b[^>]*id="commentform"[^>]*)(>)/i', '$1' . $attrs . '$2', $html, 1 );
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'comment_form_before', 'senja_store_comment_form_webmcp_start', 1 );
add_action( 'comment_form_after', 'senja_store_comment_form_webmcp_end', 99 );
