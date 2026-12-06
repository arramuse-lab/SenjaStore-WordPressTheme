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

/**
 * Collect unique photo slides for a singular post from featured image,
 * Gutenberg gallery/image blocks, classic galleries, and attached images.
 *
 * @param int $post_id Post ID. Defaults to current post.
 * @return array<int, array<string, mixed>>
 */
function senja_store_get_post_gallery_slides( $post_id = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	if ( ! $post_id ) {
		return array();
	}

	$slides = array();
	$seen   = array();

	$add_attachment = static function ( $attachment_id ) use ( &$slides, &$seen ) {
		$attachment_id = absint( $attachment_id );
		if ( ! $attachment_id ) {
			return;
		}
		$full = wp_get_attachment_image_src( $attachment_id, 'large' );
		if ( ! $full || empty( $full[0] ) ) {
			return;
		}
		$url = (string) $full[0];
		if ( isset( $seen[ $url ] ) ) {
			return;
		}
		$seen[ $url ] = true;
		$thumb        = wp_get_attachment_image_src( $attachment_id, 'thumbnail' );
		$alt          = trim( (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) );
		if ( '' === $alt ) {
			$alt = trim( (string) get_the_title( $attachment_id ) );
		}
		$caption = trim( (string) wp_get_attachment_caption( $attachment_id ) );
		$slides[] = array(
			'url'     => $url,
			'thumb'   => ( $thumb && ! empty( $thumb[0] ) ) ? (string) $thumb[0] : $url,
			'alt'     => $alt,
			'caption' => $caption,
			'width'   => ! empty( $full[1] ) ? absint( $full[1] ) : 800,
			'height'  => ! empty( $full[2] ) ? absint( $full[2] ) : 600,
			'sku'     => '',
		);
	};

	$thumb_id = get_post_thumbnail_id( $post_id );
	if ( $thumb_id ) {
		$add_attachment( $thumb_id );
	}

	$content = (string) get_post_field( 'post_content', $post_id );
	if ( '' !== $content && function_exists( 'parse_blocks' ) ) {
		$collect_blocks = static function ( $blocks ) use ( &$collect_blocks, $add_attachment, &$slides, &$seen ) {
			foreach ( (array) $blocks as $block ) {
				if ( empty( $block['blockName'] ) ) {
					continue;
				}
				if ( 'core/image' === $block['blockName'] ) {
					if ( ! empty( $block['attrs']['id'] ) ) {
						$add_attachment( $block['attrs']['id'] );
					} elseif ( ! empty( $block['innerHTML'] ) && preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $block['innerHTML'], $m ) ) {
						$img_url = esc_url_raw( $m[1] );
						if ( '' !== $img_url && ! isset( $seen[ $img_url ] ) ) {
							$seen[ $img_url ] = true;
							$alt              = '';
							if ( preg_match( '/alt=["\']([^"\']*)["\']/i', $block['innerHTML'], $alt_m ) ) {
								$alt = wp_strip_all_tags( $alt_m[1] );
							}
							$slides[] = array(
								'url'     => $img_url,
								'thumb'   => $img_url,
								'alt'     => $alt,
								'caption' => '',
								'width'   => 800,
								'height'  => 600,
								'sku'     => '',
							);
						}
					}
				} elseif ( 'core/gallery' === $block['blockName'] && ! empty( $block['attrs']['ids'] ) ) {
					foreach ( (array) $block['attrs']['ids'] as $gal_id ) {
						$add_attachment( $gal_id );
					}
				}
				if ( ! empty( $block['innerBlocks'] ) ) {
					$collect_blocks( $block['innerBlocks'] );
				}
			}
		};
		$collect_blocks( parse_blocks( $content ) );
	}

	if ( function_exists( 'get_post_galleries' ) ) {
		$galleries = get_post_galleries( $post_id, false );
		foreach ( (array) $galleries as $gallery ) {
			if ( ! empty( $gallery['ids'] ) ) {
				foreach ( explode( ',', (string) $gallery['ids'] ) as $gal_id ) {
					$add_attachment( $gal_id );
				}
			} elseif ( ! empty( $gallery['src'] ) ) {
				foreach ( (array) $gallery['src'] as $src ) {
					$img_url = esc_url_raw( (string) $src );
					if ( '' !== $img_url && ! isset( $seen[ $img_url ] ) ) {
						$seen[ $img_url ] = true;
						$slides[]         = array(
							'url'     => $img_url,
							'thumb'   => $img_url,
							'alt'     => senja_store_get_post_title( $post_id ),
							'caption' => '',
							'width'   => 800,
							'height'  => 600,
							'sku'     => '',
						);
					}
				}
			}
		}
	}

	if ( count( $slides ) < 2 && function_exists( 'get_attached_media' ) ) {
		$attached = get_attached_media( 'image', $post_id );
		foreach ( (array) $attached as $att ) {
			if ( count( $slides ) >= 8 ) {
				break;
			}
			$add_attachment( $att->ID );
		}
	}

	return array_slice( $slides, 0, 8 );
}

/**
 * Estimate reading time in minutes for a post.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function senja_store_get_reading_time( $post_id = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$content = wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) );
	$words   = str_word_count( $content );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Render a Shopee-style interactive photo slideshow with thumbnail rail,
 * counter badge, prev/next buttons, swipe support, and accessible zoom trigger.
 *
 * @param array<int, array<string, mixed>> $slides Slide items (url, thumb, alt, caption, width, height, sku).
 * @param array<string, mixed>             $args   Optional display arguments.
 */
function senja_store_render_photo_slideshow( $slides, $args = array() ) {
	$slides = array_values(
		array_filter(
			(array) $slides,
			static function ( $item ) {
				return is_array( $item ) && ! empty( $item['url'] );
			}
		)
	);
	if ( empty( $slides ) ) {
		return;
	}

	$total      = count( $slides );
	$aria_label = ! empty( $args['label'] ) ? (string) $args['label'] : __( 'Product photo gallery', 'senja-store' );
	$extra_cls  = ! empty( $args['class'] ) ? ' ' . sanitize_html_class( $args['class'] ) : '';
	?>
	<div class="senja-pdp-gallery<?php echo esc_attr( $extra_cls ); ?>" data-senja-slideshow role="region" aria-roledescription="<?php esc_attr_e( 'carousel', 'senja-store' ); ?>" aria-label="<?php echo esc_attr( $aria_label ); ?>">
		<div class="senja-pdp-stage">
			<div class="senja-pdp-track" data-senja-slide-track>
				<?php foreach ( $slides as $idx => $slide ) : ?>
					<?php
					$is_first = ( 0 === $idx );
					$alt      = ! empty( $slide['alt'] ) ? (string) $slide['alt'] : $aria_label;
					$caption  = ! empty( $slide['caption'] ) ? (string) $slide['caption'] : '';
					$width    = ! empty( $slide['width'] ) ? absint( $slide['width'] ) : 800;
					$height   = ! empty( $slide['height'] ) ? absint( $slide['height'] ) : 600;
					$sku_attr = ! empty( $slide['sku'] ) ? (string) $slide['sku'] : '';
					?>
					<figure
						class="senja-pdp-slide<?php echo $is_first ? ' is-active' : ''; ?>"
						data-senja-slide="<?php echo esc_attr( (string) $idx ); ?>"
						<?php if ( '' !== $sku_attr ) : ?>
							data-slide-sku="<?php echo esc_attr( $sku_attr ); ?>"
						<?php endif; ?>
						<?php echo $is_first ? '' : 'hidden'; ?>
					>
						<img
							src="<?php echo esc_url( $slide['url'] ); ?>"
							alt="<?php echo esc_attr( $alt ); ?>"
							width="<?php echo esc_attr( (string) $width ); ?>"
							height="<?php echo esc_attr( (string) $height ); ?>"
							loading="<?php echo $is_first ? 'eager' : 'lazy'; ?>"
							decoding="async"
							<?php echo $is_first ? 'fetchpriority="high"' : ''; ?>
						>
						<?php if ( '' !== $caption ) : ?>
							<figcaption class="senja-pdp-caption"><?php echo esc_html( $caption ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endforeach; ?>
			</div>

			<?php if ( $total > 1 ) : ?>
				<button type="button" class="senja-pdp-nav senja-pdp-nav--prev" data-senja-slide-prev aria-label="<?php esc_attr_e( 'Previous photo', 'senja-store' ); ?>">
					<span aria-hidden="true">&lsaquo;</span>
				</button>
				<button type="button" class="senja-pdp-nav senja-pdp-nav--next" data-senja-slide-next aria-label="<?php esc_attr_e( 'Next photo', 'senja-store' ); ?>">
					<span aria-hidden="true">&rsaquo;</span>
				</button>
			<?php endif; ?>

			<div class="senja-pdp-stage-meta">
				<?php if ( $total > 1 ) : ?>
					<span class="senja-pdp-counter" data-senja-slide-counter aria-hidden="true"><?php echo esc_html( '1 / ' . $total ); ?></span>
				<?php endif; ?>
				<button type="button" class="senja-pdp-zoom" data-senja-zoom-btn aria-label="<?php esc_attr_e( 'Zoom photo', 'senja-store' ); ?>">
					<?php esc_html_e( 'Zoom', 'senja-store' ); ?>
				</button>
			</div>
		</div>

		<?php if ( $total > 1 ) : ?>
			<div class="senja-pdp-thumbs" role="tablist" aria-label="<?php esc_attr_e( 'Photo thumbnails', 'senja-store' ); ?>">
				<?php foreach ( $slides as $idx => $slide ) : ?>
					<?php
					$is_first  = ( 0 === $idx );
					$thumb_url = ! empty( $slide['thumb'] ) ? (string) $slide['thumb'] : (string) $slide['url'];
					$thumb_alt = ! empty( $slide['caption'] ) ? (string) $slide['caption'] : ( ! empty( $slide['alt'] ) ? (string) $slide['alt'] : sprintf( /* translators: %d: photo number. */ __( 'Photo %d', 'senja-store' ), $idx + 1 ) );
					$sku_attr  = ! empty( $slide['sku'] ) ? (string) $slide['sku'] : '';
					?>
					<button
						type="button"
						role="tab"
						class="senja-pdp-thumb<?php echo $is_first ? ' is-active' : ''; ?>"
						data-senja-slide-thumb="<?php echo esc_attr( (string) $idx ); ?>"
						<?php if ( '' !== $sku_attr ) : ?>
							data-slide-sku="<?php echo esc_attr( $sku_attr ); ?>"
						<?php endif; ?>
						aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>"
						aria-label="<?php echo esc_attr( sprintf( /* translators: 1: photo index, 2: photo description. */ __( 'View photo %1$d: %2$s', 'senja-store' ), $idx + 1, $thumb_alt ) ); ?>"
					>
						<img src="<?php echo esc_url( $thumb_url ); ?>" alt="" width="120" height="90" loading="lazy" decoding="async">
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<span class="screen-reader-text" aria-live="polite" data-senja-slide-status></span>
	</div>
	<?php
}

/**
 * Build dynamic slides for the homepage New Collection hero slideshow.
 *
 * Pulls live WooCommerce featured/latest products when WooCommerce is active,
 * or combines Customizer hero copy with standalone showcase products & latest
 * posts when running without WooCommerce.
 *
 * @param string $fallback_shop_url Fallback CTA destination URL.
 * @return array
 */
function senja_store_get_hero_slides( $fallback_shop_url = '' ) {
	if ( '' === $fallback_shop_url ) {
		$fallback_shop_url = home_url( '/' );
	}

	$custom_title = trim( (string) senja_store_get_option( 'senja_hero_title', '' ) );
	$hero_title   = '' !== $custom_title ? $custom_title : __( 'Everyday essentials, beautifully made', 'senja-store' );

	$custom_sub = trim( (string) senja_store_get_option( 'senja_hero_subtitle', '' ) );
	$hero_sub   = '' !== $custom_sub ? $custom_sub : __( 'Shop quality products for your home, style and daily life — with fast delivery and easy returns.', 'senja-store' );

	$custom_btn = trim( (string) senja_store_get_option( 'senja_hero_button_text', '' ) );
	$hero_btn   = '' !== $custom_btn ? $custom_btn : __( 'Shop Now', 'senja-store' );

	$custom_url = trim( (string) senja_store_get_option( 'senja_hero_button_url', '' ) );
	$hero_url   = '' !== $custom_url ? $custom_url : $fallback_shop_url;

	$default_slide = array(
		'badge'      => __( 'New Collection', 'senja-store' ),
		'tab_label'  => __( 'Featured Edit', 'senja-store' ),
		'title'      => $hero_title,
		'subtitle'   => $hero_sub,
		'btn_text'   => $hero_btn,
		'btn_url'    => $hero_url,
		'price'      => '',
		'sku'        => '',
		'image_url'  => '',
		'image_alt'  => $hero_title,
	);

	if ( ! senja_store_get_option( 'senja_hero_slideshow', true ) ) {
		return array( $default_slide );
	}

	$slides = array();

	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_products' ) ) {
		if ( '' !== $custom_title ) {
			$slides[] = $default_slide;
		}
		$wc_products = wc_get_products(
			array(
				'status'   => 'publish',
				'limit'    => 4,
				'featured' => true,
				'orderby'  => 'date',
				'order'    => 'DESC',
			)
		);
		if ( empty( $wc_products ) ) {
			$wc_products = wc_get_products(
				array(
					'status'  => 'publish',
					'limit'   => 4,
					'orderby' => 'date',
					'order'   => 'DESC',
				)
			);
		}
		foreach ( $wc_products as $wc_product ) {
			if ( count( $slides ) >= 4 || ! is_a( $wc_product, 'WC_Product' ) ) {
				break;
			}
			$img_id    = $wc_product->get_image_id();
			$img_url   = $img_id ? (string) wp_get_attachment_image_url( $img_id, 'large' ) : '';
			$terms     = get_the_terms( $wc_product->get_id(), 'product_cat' );
			$cat_name  = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : __( 'New Collection', 'senja-store' );
			$short_txt = wp_strip_all_tags( (string) $wc_product->get_short_description() );
			if ( '' === $short_txt ) {
				$short_txt = wp_trim_words( wp_strip_all_tags( (string) $wc_product->get_description() ), 22 );
			}
			if ( '' === $short_txt ) {
				$short_txt = $hero_sub;
			}
			$slides[] = array(
				'badge'     => sprintf( /* translators: %s: product category name. */ __( 'New Collection · %s', 'senja-store' ), $cat_name ),
				'tab_label' => wp_trim_words( $wc_product->get_name(), 3, '' ),
				'title'     => $wc_product->get_name(),
				'subtitle'  => $short_txt,
				'btn_text'  => __( 'View Product', 'senja-store' ),
				'btn_url'   => (string) get_permalink( $wc_product->get_id() ),
				'price'     => wp_strip_all_tags( (string) $wc_product->get_price_html() ),
				'sku'       => (string) $wc_product->get_sku(),
				'image_url' => $img_url,
				'image_alt' => $wc_product->get_name(),
			);
		}
	}

	if ( count( $slides ) < 2 ) {
		if ( empty( $slides ) ) {
			$slides[] = $default_slide;
		}
		if ( function_exists( 'senja_store_get_sample_products' ) ) {
			$samples = senja_store_get_sample_products();
			foreach ( $samples as $item ) {
				if ( count( $slides ) >= 4 ) {
					break;
				}
				$first = $item['variants'][0];
				$url   = add_query_arg(
					array(
						'senja_product' => rawurlencode( $item['slug'] ),
						'sku'           => rawurlencode( $first['sku'] ),
					),
					home_url( '/' )
				);
				$slides[] = array(
					'badge'     => sprintf( /* translators: %s: collection category name. */ __( 'New Collection · %s', 'senja-store' ), $item['category'] ),
					'tab_label' => wp_trim_words( $item['title'], 3, '' ),
					'title'     => $item['title'],
					'subtitle'  => $item['short_desc'],
					'btn_text'  => __( 'View Product', 'senja-store' ),
					'btn_url'   => $url,
					'price'     => $first['price'],
					'sku'       => $first['sku'],
					'image_url' => '',
					'image_alt' => $item['title'],
				);
			}
		}
	}

	return ! empty( $slides ) ? $slides : array( $default_slide );
}


