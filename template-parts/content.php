<?php
/**
 * Template part for displaying posts.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$senja_is_singular_view = empty( $args['is_card'] )
	&& is_singular()
	&& ! is_front_page()
	&& ( (int) get_queried_object_id() === (int) get_the_ID() );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php
		$senja_post_title = senja_store_get_post_title();
		if ( ! $senja_is_singular_view && is_sticky() ) :
			?>
			<span class="senja-sticky-badge"><?php esc_html_e( 'Featured', 'senja-store' ); ?></span>
			<?php
		endif;
		if ( $senja_is_singular_view ) {
			echo '<h1 class="entry-title">' . esc_html( $senja_post_title ) . '</h1>';
		} else {
			echo '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . esc_html( $senja_post_title ) . '</a></h2>';
		}
		if ( 'post' === get_post_type() ) :
			?>
			<div class="entry-meta">
				<?php senja_store_posted_on(); ?>
			</div>
		<?php endif; ?>
	</header>

	<?php
	$senja_post_slides   = ( $senja_is_singular_view && 'post' === get_post_type() ) ? senja_store_get_post_gallery_slides( get_the_ID() ) : array();
	$senja_embed_reviews = ! empty( $args['embed_reviews'] );
	if ( ! empty( $senja_post_slides ) ) {
		senja_store_render_photo_slideshow(
			$senja_post_slides,
			array(
				'label' => $senja_post_title,
				'class' => 'senja-post-gallery',
			)
		);
	} else {
		senja_store_post_thumbnail( $senja_is_singular_view );
	}
	?>

	<?php if ( $senja_is_singular_view && 'post' === get_post_type() ) : ?>
		<?php
		$senja_review_count = (int) get_comments_number();
		$senja_categories   = get_the_category_list( esc_html__( ', ', 'senja-store' ) );
		$senja_tags         = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'senja-store' ) );
		$senja_read_mins    = senja_store_get_reading_time( get_the_ID() );
		$senja_photo_count  = count( $senja_post_slides );
		?>
		<div class="senja-pdp-tabs senja-post-tabs" data-senja-tabs>
			<div class="senja-pdp-tablist" role="tablist" aria-label="<?php esc_attr_e( 'Post sections', 'senja-store' ); ?>">
				<button type="button" role="tab" id="senja-post-tab-desc" aria-controls="senja-post-panel-desc" aria-selected="true" class="senja-pdp-tab is-active" data-senja-tab="desc">
					<?php esc_html_e( 'Description', 'senja-store' ); ?>
				</button>
				<button type="button" role="tab" id="senja-post-tab-details" aria-controls="senja-post-panel-details" aria-selected="false" class="senja-pdp-tab" data-senja-tab="details">
					<?php esc_html_e( 'Details', 'senja-store' ); ?>
				</button>
				<button type="button" role="tab" id="senja-post-tab-reviews" aria-controls="senja-post-panel-reviews" aria-selected="false" class="senja-pdp-tab" data-senja-tab="reviews">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: number of reviews or comments. */
							__( 'Reviews (%d)', 'senja-store' ),
							$senja_review_count
						)
					);
					?>
				</button>
			</div>

			<section id="senja-post-panel-desc" role="tabpanel" aria-labelledby="senja-post-tab-desc" class="senja-pdp-panel" data-senja-tab-panel="desc">
				<div class="entry-content">
					<?php
					the_content(
						sprintf(
							wp_kses(
								/* translators: %s: Name of current post. Only visible to screen readers */
								__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'senja-store' ),
								array(
									'span' => array(
										'class' => array(),
									),
								)
							),
							esc_html( get_the_title() )
						)
					);
					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'senja-store' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>
				<footer class="entry-footer">
					<?php senja_store_entry_footer(); ?>
				</footer>
			</section>

			<section id="senja-post-panel-details" role="tabpanel" aria-labelledby="senja-post-tab-details" class="senja-pdp-panel" data-senja-tab-panel="details">
				<h2><?php esc_html_e( 'Details', 'senja-store' ); ?></h2>
				<table class="senja-spec-table">
					<tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Title', 'senja-store' ); ?></th>
							<td><?php echo esc_html( $senja_post_title ); ?></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Published', 'senja-store' ); ?></th>
							<td><?php echo esc_html( get_the_date( '' ) ); ?></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Updated', 'senja-store' ); ?></th>
							<td><?php echo esc_html( get_the_modified_date( '' ) ); ?></td>
						</tr>
						<?php if ( '' !== trim( (string) get_the_author() ) ) : ?>
							<tr>
								<th scope="row"><?php esc_html_e( 'Author', 'senja-store' ); ?></th>
								<td><?php echo esc_html( get_the_author() ); ?></td>
							</tr>
						<?php endif; ?>
						<?php if ( $senja_categories ) : ?>
							<tr>
								<th scope="row"><?php esc_html_e( 'Categories', 'senja-store' ); ?></th>
								<td><?php echo wp_kses_post( $senja_categories ); ?></td>
							</tr>
						<?php endif; ?>
						<?php if ( $senja_tags ) : ?>
							<tr>
								<th scope="row"><?php esc_html_e( 'Tags', 'senja-store' ); ?></th>
								<td><?php echo wp_kses_post( $senja_tags ); ?></td>
							</tr>
						<?php endif; ?>
						<tr>
							<th scope="row"><?php esc_html_e( 'Gallery Photos', 'senja-store' ); ?></th>
							<td>
								<?php
								echo esc_html(
									sprintf(
										/* translators: %d: photo count. */
										_n( '%d photo', '%d photos', $senja_photo_count, 'senja-store' ),
										$senja_photo_count
									)
								);
								?>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Reading Time', 'senja-store' ); ?></th>
							<td>
								<?php
								echo esc_html(
									sprintf(
										/* translators: %d: reading time in minutes. */
										_n( '%d minute', '%d minutes', $senja_read_mins, 'senja-store' ),
										$senja_read_mins
									)
								);
								?>
							</td>
						</tr>
					</tbody>
				</table>
			</section>

			<section id="senja-post-panel-reviews" role="tabpanel" aria-labelledby="senja-post-tab-reviews" class="senja-pdp-panel" data-senja-tab-panel="reviews">
				<?php
				if ( $senja_embed_reviews && ( comments_open() || get_comments_number() ) ) {
					comments_template();
				} else {
					echo '<p>' . esc_html__( 'Reviews and comments are currently closed for this entry.', 'senja-store' ) . '</p>';
				}
				?>
			</section>
		</div>
	<?php else : ?>
		<div class="entry-content">
			<?php
			if ( $senja_is_singular_view ) {
				the_content(
					sprintf(
						wp_kses(
							/* translators: %s: Name of current post. Only visible to screen readers */
							__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'senja-store' ),
							array(
								'span' => array(
									'class' => array(),
								),
							)
						),
						esc_html( get_the_title() )
					)
				);
				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'senja-store' ),
						'after'  => '</div>',
					)
				);
			} else {
				the_excerpt();
				printf(
					'<p><a class="senja-btn senja-btn--outline" href="%1$s">%2$s<span class="screen-reader-text"> %3$s</span></a></p>',
					esc_url( get_permalink() ),
					esc_html__( 'Read more', 'senja-store' ),
					sprintf(
						/* translators: %s: post title. */
						esc_html__( 'about %s', 'senja-store' ),
						esc_html( get_the_title() )
					)
				);
			}
			?>
		</div>

		<footer class="entry-footer">
			<?php senja_store_entry_footer(); ?>
		</footer>
	<?php endif; ?>
</article>
