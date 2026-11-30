<?php
/**
 * Technical SEO, Open Graph, Breadcrumbs, and Schema.org JSON-LD markup.
 *
 * Follows Google Structured Data and Semrush Schema Markup best practices:
 * outputs clean JSON-LD matched to page intent (Organization, WebSite with
 * SearchAction, BlogPosting/Article, WebPage, CollectionPage, BreadcrumbList,
 * and WooCommerce Merchant Listing enhancements) and automatically yields when
 * a dedicated SEO plugin is active to prevent duplicate tags.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detect whether a major SEO plugin is active so the theme avoids duplicate meta/schema.
 *
 * @return bool
 */
function senja_store_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Build a concise, plain-text meta description (up to 160 characters) for the current view.
 *
 * @return string
 */
function senja_store_get_meta_description() {
	$description = '';

	if ( is_front_page() ) {
		$hero_sub    = senja_store_get_option( 'senja_hero_subtitle', '' );
		$description = '' !== $hero_sub ? $hero_sub : get_bloginfo( 'description', 'display' );
		if ( '' === $description ) {
			$description = __( 'Shop quality products for your home, style and daily life with fast delivery and easy returns.', 'senja-store' );
		}
	} elseif ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			if ( has_excerpt( $post ) ) {
				$description = get_the_excerpt( $post );
			} else {
				$description = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
			}
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term_desc   = term_description();
		$description = $term_desc ? wp_strip_all_tags( $term_desc ) : sprintf(
			/* translators: 1: archive term name, 2: site name. */
			__( 'Browse %1$s at %2$s.', 'senja-store' ),
			single_term_title( '', false ),
			get_bloginfo( 'name' )
		);
	} elseif ( is_search() ) {
		$description = sprintf(
			/* translators: 1: search query, 2: site name. */
			__( 'Search results for "%1$s" on %2$s.', 'senja-store' ),
			get_search_query(),
			get_bloginfo( 'name' )
		);
	} elseif ( is_archive() ) {
		$description = wp_strip_all_tags( get_the_archive_title() ) . ' - ' . get_bloginfo( 'name' );
	} else {
		$description = get_bloginfo( 'description', 'display' );
	}

	$description = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $description ) ) );
	if ( function_exists( 'mb_strlen' ) && mb_strlen( $description ) > 160 ) {
		$description = rtrim( mb_substr( $description, 0, 157 ) ) . '...';
	} elseif ( strlen( $description ) > 160 ) {
		$description = rtrim( substr( $description, 0, 157 ) ) . '...';
	}

	return $description;
}

/**
 * Determine the canonical URL for the current request (including non-singular views).
 *
 * @return string
 */
function senja_store_get_current_canonical_url() {
	if ( is_singular() ) {
		return (string) wp_get_canonical_url();
	}

	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		$url        = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		$link = $term ? get_term_link( $term ) : '';
		$url  = is_wp_error( $link ) ? '' : (string) $link;
	} elseif ( is_author() ) {
		$url = get_author_posts_url( (int) get_queried_object_id() );
	} elseif ( is_post_type_archive() ) {
		$url = (string) get_post_type_archive_link( get_query_var( 'post_type' ) );
	} elseif ( is_year() ) {
		$url = get_year_link( (int) get_query_var( 'year' ) );
	} elseif ( is_month() ) {
		$url = get_month_link( (int) get_query_var( 'year' ), (int) get_query_var( 'monthnum' ) );
	} elseif ( is_day() ) {
		$url = get_day_link( (int) get_query_var( 'year' ), (int) get_query_var( 'monthnum' ), (int) get_query_var( 'day' ) );
	} else {
		$url = '';
	}

	if ( '' === $url ) {
		return '';
	}

	$paged = max( 1, (int) get_query_var( 'paged' ) );
	if ( $paged > 1 ) {
		$url = get_pagenum_link( $paged );
	}

	return (string) $url;
}

/**
 * Output meta description, non-singular canonical URL, robots hint, and Open Graph / Twitter tags.
 */
function senja_store_output_seo_meta() {
	if ( senja_store_has_seo_plugin() ) {
		return;
	}

	$description = senja_store_get_meta_description();
	if ( '' !== $description ) {
		echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
	}

	// WordPress core prints rel="canonical" on singular pages; cover archives and front page too.
	$canonical = senja_store_get_current_canonical_url();
	if ( ! is_singular() && '' !== $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	}

	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	}

	// Open Graph and Twitter Card tags.
	$og_type = is_singular( 'post' ) ? 'article' : 'website';
	if ( function_exists( 'is_product' ) && is_product() ) {
		$og_type = 'product';
	}
	$og_title = wp_get_document_title();
	$og_url   = '' !== $canonical ? $canonical : home_url( '/' );

	echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $og_title ) . '">' . "\n";
	if ( '' !== $description ) {
		echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $og_url ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";

	$image_url    = '';
	$image_width  = 0;
	$image_height = 0;
	if ( is_singular() && has_post_thumbnail() ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id(), 'large' );
		if ( $img ) {
			$image_url    = $img[0];
			$image_width  = (int) $img[1];
			$image_height = (int) $img[2];
		}
	} elseif ( has_custom_logo() ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		$img     = $logo_id ? wp_get_attachment_image_src( $logo_id, 'full' ) : false;
		if ( $img ) {
			$image_url    = $img[0];
			$image_width  = (int) $img[1];
			$image_height = (int) $img[2];
		}
	} else {
		$image_url    = get_template_directory_uri() . '/assets/images/placeholder.jpg';
		$image_width  = 800;
		$image_height = 600;
	}

	if ( '' !== $image_url ) {
		echo '<meta property="og:image" content="' . esc_url( $image_url ) . '">' . "\n";
		if ( $image_width > 0 && $image_height > 0 ) {
			echo '<meta property="og:image:width" content="' . esc_attr( (string) $image_width ) . '">' . "\n";
			echo '<meta property="og:image:height" content="' . esc_attr( (string) $image_height ) . '">' . "\n";
		}
	}

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $og_title ) . '">' . "\n";
	if ( '' !== $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
	}
	if ( '' !== $image_url ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image_url ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'senja_store_output_seo_meta', 5 );

/**
 * Build breadcrumb items for both visible navigation and BreadcrumbList JSON-LD.
 *
 * @return array List of arrays with 'name' and 'url' keys.
 */
function senja_store_get_breadcrumb_items() {
	if ( is_front_page() ) {
		return array();
	}

	$items = array(
		array(
			'name' => __( 'Home', 'senja-store' ),
			'url'  => home_url( '/' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		if ( $posts_page > 0 ) {
			$items[] = array(
				'name' => get_the_title( $posts_page ),
				'url'  => get_permalink( $posts_page ),
			);
		}
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			$cat_link = get_category_link( $cats[0]->term_id );
			if ( ! is_wp_error( $cat_link ) ) {
				$items[] = array(
					'name' => $cats[0]->name,
					'url'  => $cat_link,
				);
			}
		}
		$items[] = array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		);
	} elseif ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'name' => get_the_title( $ancestor_id ),
				'url'  => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		);
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$link    = get_term_link( $term );
			$items[] = array(
				'name' => $term->name,
				'url'  => is_wp_error( $link ) ? '' : (string) $link,
			);
		}
	} elseif ( is_search() ) {
		$items[] = array(
			'name' => sprintf(
				/* translators: %s: search query. */
				__( 'Search: %s', 'senja-store' ),
				get_search_query()
			),
			'url'  => '',
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_archive_title() ),
			'url'  => senja_store_get_current_canonical_url(),
		);
	} elseif ( is_404() ) {
		$items[] = array(
			'name' => __( 'Not Found', 'senja-store' ),
			'url'  => '',
		);
	}

	return $items;
}

/**
 * Render semantic, accessible breadcrumb navigation matching BreadcrumbList JSON-LD.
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

/**
 * Output Schema.org JSON-LD graph matched precisely to the current page type.
 *
 * Follows Semrush & Google Structured Data best practices:
 * - Organization / OnlineStore + WebSite (with SearchAction)
 * - Article (BlogPosting) on blog posts with headline, image, author, publisher, dates
 * - WebPage / AboutPage / ContactPage on pages
 * - CollectionPage on archives
 * - BreadcrumbList matching visible breadcrumbs
 */
function senja_store_output_json_ld() {
	if ( senja_store_has_seo_plugin() ) {
		return;
	}

	$home_url  = trailingslashit( home_url( '/' ) );
	$site_name = get_bloginfo( 'name' );
	$site_desc = get_bloginfo( 'description', 'display' );
	$org_id    = $home_url . '#organization';
	$site_id   = $home_url . '#website';

	$org_schema = array(
		'@type' => class_exists( 'WooCommerce' ) ? 'OnlineStore' : 'Organization',
		'@id'   => $org_id,
		'name'  => $site_name,
		'url'   => $home_url,
	);
	if ( '' !== $site_desc ) {
		$org_schema['description'] = $site_desc;
	}
	if ( has_custom_logo() ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		$logo    = $logo_id ? wp_get_attachment_image_src( $logo_id, 'full' ) : false;
		if ( $logo ) {
			$org_schema['logo'] = array(
				'@type'  => 'ImageObject',
				'url'    => $logo[0],
				'width'  => (int) $logo[1],
				'height' => (int) $logo[2],
			);
		}
	}

	$website_schema = array(
		'@type'           => 'WebSite',
		'@id'             => $site_id,
		'url'             => $home_url,
		'name'            => $site_name,
		'inLanguage'      => get_bloginfo( 'language' ),
		'publisher'       => array( '@id' => $org_id ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => $home_url . '?s={search_term_string}',
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	$graph = array( $org_schema, $website_schema );

	// BreadcrumbList matching visible breadcrumbs.
	$breadcrumbs = senja_store_get_breadcrumb_items();
	if ( count( $breadcrumbs ) >= 2 ) {
		$list_elements = array();
		foreach ( $breadcrumbs as $pos => $crumb ) {
			$entry = array(
				'@type'    => 'ListItem',
				'position' => $pos + 1,
				'name'     => $crumb['name'],
			);
			if ( ! empty( $crumb['url'] ) ) {
				$entry['item'] = $crumb['url'];
			}
			$list_elements[] = $entry;
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => senja_store_get_current_canonical_url() . '#breadcrumb',
			'itemListElement' => $list_elements,
		);
	}

	// Page-specific primary entity (avoid duplicating WooCommerce's native Product schema).
	if ( is_singular( 'post' ) ) {
		$post      = get_queried_object();
		$permalink = get_permalink( $post );
		$author_id = (int) $post->post_author;
		$article   = array(
			'@type'            => 'BlogPosting',
			'@id'              => $permalink . '#article',
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => $permalink,
			),
			'headline'         => get_the_title( $post ),
			'description'      => senja_store_get_meta_description(),
			'datePublished'    => get_the_date( DATE_W3C, $post ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
			'inLanguage'       => get_bloginfo( 'language' ),
			'wordCount'        => str_word_count( wp_strip_all_tags( $post->post_content ) ),
			'author'           => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', $author_id ),
				'url'   => get_author_posts_url( $author_id ),
			),
			'publisher'        => array( '@id' => $org_id ),
		);
		$cats      = get_the_category( $post->ID );
		if ( ! empty( $cats ) ) {
			$article['articleSection'] = wp_list_pluck( $cats, 'name' );
		}
		if ( has_post_thumbnail( $post ) ) {
			$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'large' );
			if ( $img ) {
				$article['image'] = array(
					'@type'  => 'ImageObject',
					'url'    => $img[0],
					'width'  => (int) $img[1],
					'height' => (int) $img[2],
				);
			}
		}
		$graph[] = $article;
	} elseif ( is_page() && ! is_front_page() ) {
		$post      = get_queried_object();
		$slug      = $post instanceof WP_Post ? $post->post_name : '';
		$page_type = 'WebPage';
		if ( false !== stripos( $slug, 'about' ) || false !== stripos( $slug, 'tentang' ) ) {
			$page_type = 'AboutPage';
		} elseif ( false !== stripos( $slug, 'contact' ) || false !== stripos( $slug, 'kontak' ) ) {
			$page_type = 'ContactPage';
		}
		$graph[] = array(
			'@type'       => $page_type,
			'@id'         => get_permalink( $post ) . '#webpage',
			'url'         => get_permalink( $post ),
			'name'        => get_the_title( $post ),
			'description' => senja_store_get_meta_description(),
			'inLanguage'  => get_bloginfo( 'language' ),
			'isPartOf'    => array( '@id' => $site_id ),
		);
	} elseif ( is_archive() && ( ! function_exists( 'is_product' ) || ! is_product() ) ) {
		$archive_url = senja_store_get_current_canonical_url();
		$graph[]     = array(
			'@type'       => 'CollectionPage',
			'@id'         => $archive_url . '#collection',
			'url'         => $archive_url,
			'name'        => wp_strip_all_tags( get_the_archive_title() ),
			'description' => senja_store_get_meta_description(),
			'inLanguage'  => get_bloginfo( 'language' ),
			'isPartOf'    => array( '@id' => $site_id ),
		);
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'senja_store_output_json_ld', 6 );

/**
 * Enrich WooCommerce native Product Merchant Listing schema with return policy
 * and itemCondition matching visible storefront trust bar details.
 *
 * @param array      $markup  Existing WooCommerce product schema.
 * @param WC_Product $product Product object.
 * @return array
 */
function senja_store_enrich_wc_product_schema( $markup, $product ) {
	if ( empty( $markup['brand'] ) ) {
		$markup['brand'] = array(
			'@type' => 'Brand',
			'name'  => get_bloginfo( 'name' ),
		);
	}

	if ( ! empty( $markup['offers'] ) && is_array( $markup['offers'] ) ) {
		$return_policy = array(
			'@type'                => 'MerchantReturnPolicy',
			'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
			'merchantReturnDays'   => 30,
			'returnMethod'         => 'https://schema.org/ReturnByMail',
			'returnFees'           => 'https://schema.org/FreeReturn',
		);

		foreach ( $markup['offers'] as $idx => $offer ) {
			if ( is_array( $offer ) && isset( $offer['@type'] ) ) {
				if ( empty( $offer['itemCondition'] ) ) {
					$markup['offers'][ $idx ]['itemCondition'] = 'https://schema.org/NewCondition';
				}
				if ( empty( $offer['hasMerchantReturnPolicy'] ) && senja_store_get_option( 'senja_show_trust', true ) ) {
					$markup['offers'][ $idx ]['hasMerchantReturnPolicy'] = $return_policy;
				}
			}
		}
	}

	unset( $product );
	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'senja_store_enrich_wc_product_schema', 10, 2 );
