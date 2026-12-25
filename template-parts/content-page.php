<?php
/**
 * Template part for displaying pages.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$senja_heading_tag    = ( ! empty( $args['heading_level'] ) && 'h2' === $args['heading_level'] ) ? 'h2' : 'h1';
$senja_is_lcp         = isset( $args['is_lcp'] ) ? (bool) $args['is_lcp'] : true;
$senja_show_thumbnail = isset( $args['show_thumbnail'] ) ? (bool) $args['show_thumbnail'] : true;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title( '<' . $senja_heading_tag . ' class="entry-title">', '</' . $senja_heading_tag . '>' ); ?>
	</header>

	<?php
	if ( $senja_show_thumbnail ) {
		senja_store_post_thumbnail( true, $senja_is_lcp );
	}
	?>

	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'senja-store' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="entry-footer">
			<?php
			edit_post_link(
				esc_html__( 'Edit', 'senja-store' ),
				'<span class="edit-link">',
				'</span>'
			);
			?>
		</footer>
	<?php endif; ?>
</article>
