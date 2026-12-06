<?php
/**
 * The template for displaying all single posts.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main" tabindex="-1">
	<div class="senja-content-wrap">
		<div class="site-content">
			<div id="primary-content">
				<?php
				senja_store_breadcrumbs();
				while ( have_posts() ) :
					the_post();
					$senja_embed_reviews = ( 'post' === get_post_type() );
					get_template_part(
						'template-parts/content',
						get_post_type(),
						array(
							'embed_reviews' => $senja_embed_reviews,
						)
					);
					the_post_navigation(
						array(
							'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'senja-store' ) . '</span> <span class="nav-title">%title</span>',
							'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'senja-store' ) . '</span> <span class="nav-title">%title</span>',
						)
					);
					if ( ! $senja_embed_reviews && ( comments_open() || get_comments_number() ) ) {
						comments_template();
					}
				endwhile;
				?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</main>

<?php
get_footer();
