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
		if ( $senja_is_singular_view ) {
			the_title( '<h1 class="entry-title">', '</h1>' );
		} else {
			the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
		}
		if ( 'post' === get_post_type() ) :
			?>
			<div class="entry-meta">
				<?php senja_store_posted_on(); ?>
			</div>
		<?php endif; ?>
	</header>

	<?php senja_store_post_thumbnail( $senja_is_singular_view ); ?>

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

	<?php
	ob_start();
	senja_store_entry_footer();
	$senja_entry_footer = trim( (string) ob_get_clean() );
	if ( '' !== $senja_entry_footer ) :
		?>
		<footer class="entry-footer">
			<?php echo $senja_entry_footer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in senja_store_entry_footer(). ?>
		</footer>
	<?php endif; ?>
</article>
