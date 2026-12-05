<?php
/**
 * The blog index template.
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
				if ( have_posts() ) :
					$senja_blog_title = single_post_title( '', false );
					if ( '' === trim( (string) $senja_blog_title ) ) {
						$senja_blog_title = __( 'Blog', 'senja-store' );
					}
					?>
					<header class="page-header">
						<h1 class="page-title"><?php echo esc_html( $senja_blog_title ); ?></h1>
					</header>
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;
					the_posts_navigation();
				else :
					get_template_part( 'template-parts/content', 'none' );
				endif;
				?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</main>

<?php
get_footer();
