<?php
/**
 * The front page template for Senja Store.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main">
	<div class="senja-container">

		<?php
		$senja_is_posts_front = ( 'posts' === get_option( 'show_on_front' ) );
		$senja_is_paged       = is_paged();
		$senja_hero_show      = (bool) senja_store_get_option( 'senja_hero_show', true );
		$senja_show_products  = (bool) senja_store_get_option( 'senja_show_products', true );
		$senja_shop_url       = ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : '';
		$senja_fallback_shop  = $senja_shop_url ? $senja_shop_url : home_url( '/' );
		?>

		<?php if ( ! $senja_is_paged && $senja_hero_show ) : ?>
			<?php
			$senja_hero_title = senja_store_get_option( 'senja_hero_title', '' );
			if ( '' === $senja_hero_title ) {
				$senja_hero_title = __( 'Everyday essentials, beautifully made', 'senja-store' );
			}
			$senja_hero_subtitle = senja_store_get_option( 'senja_hero_subtitle', '' );
			if ( '' === $senja_hero_subtitle ) {
				$senja_hero_subtitle = __( 'Shop quality products for your home, style and daily life — with fast delivery and easy returns.', 'senja-store' );
			}
			$senja_hero_button_text = senja_store_get_option( 'senja_hero_button_text', '' );
			if ( '' === $senja_hero_button_text ) {
				$senja_hero_button_text = __( 'Shop Now', 'senja-store' );
			}
			$senja_hero_button_url = senja_store_get_option( 'senja_hero_button_url', '' );
			if ( '' === $senja_hero_button_url ) {
				$senja_hero_button_url = $senja_fallback_shop;
			}
			?>
			<section class="senja-hero" aria-label="<?php esc_attr_e( 'Featured', 'senja-store' ); ?>">
				<div class="senja-hero-inner">
					<div>
						<p class="senja-hero-eyebrow"><?php esc_html_e( 'New collection', 'senja-store' ); ?></p>
						<h1 class="senja-hero-title"><?php echo esc_html( $senja_hero_title ); ?></h1>
						<p><?php echo esc_html( $senja_hero_subtitle ); ?></p>
						<div class="senja-hero-actions">
							<a class="senja-btn senja-btn--amber" href="<?php echo esc_url( $senja_hero_button_url ); ?>"><?php echo esc_html( $senja_hero_button_text ); ?></a>
							<?php if ( $senja_show_products ) : ?>
								<a class="senja-btn senja-btn--outline" href="#senja-featured-products"><?php esc_html_e( 'Browse Categories', 'senja-store' ); ?></a>
							<?php endif; ?>
						</div>
					</div>
					<div class="senja-hero-visual">
						<?php senja_store_placeholder_picture( __( 'Featured products', 'senja-store' ), true ); ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! $senja_is_paged && $senja_show_products ) : ?>
			<section id="senja-featured-products" class="senja-section" aria-label="<?php esc_attr_e( 'Featured products', 'senja-store' ); ?>">
				<div class="senja-section-head">
					<h2><?php esc_html_e( 'Featured Products', 'senja-store' ); ?></h2>
					<?php if ( $senja_shop_url ) : ?>
						<a href="<?php echo esc_url( $senja_shop_url ); ?>"><?php esc_html_e( 'View all products', 'senja-store' ); ?> &rarr;</a>
					<?php endif; ?>
				</div>
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<?php
					$senja_products_html = do_shortcode( '[products limit="4" columns="4" visibility="featured"]' );
					if ( false === strpos( $senja_products_html, '<li' ) ) {
						$senja_products_html = do_shortcode( '[products limit="4" columns="4" orderby="date" order="DESC"]' );
					}
					echo $senja_products_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				<?php else : ?>
					<div class="senja-product-grid">
						<?php for ( $senja_i = 1; $senja_i <= 4; $senja_i++ ) : ?>
							<?php
							$senja_sample_title = sprintf(
								/* translators: %d: sample product number. */
								__( 'Sample Product %d', 'senja-store' ),
								absint( $senja_i )
							);
							?>
							<article class="senja-product-card">
								<?php senja_store_placeholder_picture( $senja_sample_title, false ); ?>
								<h3><?php echo esc_html( $senja_sample_title ); ?></h3>
								<span class="price"><?php esc_html_e( '$24.00', 'senja-store' ); ?></span>
								<a class="senja-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
									<?php esc_html_e( 'View Product', 'senja-store' ); ?><span class="screen-reader-text">: <?php echo esc_html( $senja_sample_title ); ?></span>
								</a>
							</article>
						<?php endfor; ?>
					</div>
					<p><?php esc_html_e( 'Install WooCommerce to show real products here.', 'senja-store' ); ?></p>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<?php if ( ! $senja_is_paged && senja_store_get_option( 'senja_show_promos', true ) ) : ?>
			<section class="senja-section" aria-label="<?php esc_attr_e( 'Promotions', 'senja-store' ); ?>">
				<h2 class="screen-reader-text"><?php esc_html_e( 'Promotions', 'senja-store' ); ?></h2>
				<div class="senja-promos">
					<div class="senja-promo senja-promo--teal">
						<h3><?php esc_html_e( 'Made for everyday living', 'senja-store' ); ?></h3>
						<p><?php esc_html_e( 'Thoughtful designs, honest materials and prices that make sense.', 'senja-store' ); ?></p>
						<a href="<?php echo esc_url( $senja_fallback_shop ); ?>"><?php esc_html_e( 'Explore the collection', 'senja-store' ); ?> &rarr;</a>
					</div>
					<div class="senja-promo senja-promo--amber">
						<h3><?php esc_html_e( 'New this season', 'senja-store' ); ?></h3>
						<p><?php esc_html_e( 'Fresh arrivals, updated weekly.', 'senja-store' ); ?></p>
						<a href="<?php echo esc_url( $senja_fallback_shop ); ?>"><?php esc_html_e( 'See what is new', 'senja-store' ); ?> &rarr;</a>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! $senja_is_paged && senja_store_get_option( 'senja_show_trust', true ) ) : ?>
			<section class="senja-section" aria-label="<?php esc_attr_e( 'Why shop with us', 'senja-store' ); ?>">
				<h2 class="screen-reader-text"><?php esc_html_e( 'Why shop with us', 'senja-store' ); ?></h2>
				<div class="senja-trust">
					<div class="senja-trust-item">
						<span class="senja-trust-icon" aria-hidden="true">&#128666;</span>
						<h3><?php esc_html_e( 'Fast Delivery', 'senja-store' ); ?></h3>
						<p><?php esc_html_e( 'Free shipping on orders over $50', 'senja-store' ); ?></p>
					</div>
					<div class="senja-trust-item">
						<span class="senja-trust-icon" aria-hidden="true">&#128272;</span>
						<h3><?php esc_html_e( 'Secure Payments', 'senja-store' ); ?></h3>
						<p><?php esc_html_e( 'Encrypted checkout you can trust', 'senja-store' ); ?></p>
					</div>
					<div class="senja-trust-item">
						<span class="senja-trust-icon" aria-hidden="true">&#8635;</span>
						<h3><?php esc_html_e( 'Easy Returns', 'senja-store' ); ?></h3>
						<p><?php esc_html_e( '30-day hassle-free returns', 'senja-store' ); ?></p>
					</div>
					<div class="senja-trust-item">
						<span class="senja-trust-icon" aria-hidden="true">&#9742;</span>
						<h3><?php esc_html_e( 'Helpful Support', 'senja-store' ); ?></h3>
						<p><?php esc_html_e( 'We are here to help, every day', 'senja-store' ); ?></p>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $senja_is_posts_front ) : ?>
			<section class="senja-section" aria-label="<?php esc_attr_e( 'Latest posts', 'senja-store' ); ?>">
				<div class="senja-section-head">
					<h2><?php esc_html_e( 'Latest Posts', 'senja-store' ); ?></h2>
				</div>
				<?php if ( have_posts() ) : ?>
					<div class="senja-post-grid">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content', get_post_type(), array( 'is_card' => true ) );
						endwhile;
						?>
					</div>
					<?php the_posts_navigation(); ?>
				<?php else : ?>
					<p><?php esc_html_e( 'No posts yet. Publish your first post to see it here.', 'senja-store' ); ?></p>
				<?php endif; ?>
			</section>
		<?php elseif ( senja_store_get_option( 'senja_show_blog', true ) ) : ?>
			<section class="senja-section" aria-label="<?php esc_attr_e( 'Latest posts', 'senja-store' ); ?>">
				<div class="senja-section-head">
					<h2><?php esc_html_e( 'Latest Posts', 'senja-store' ); ?></h2>
					<?php
					$senja_posts_page_id = (int) get_option( 'page_for_posts' );
					if ( $senja_posts_page_id > 0 ) :
						$senja_posts_page_url = get_permalink( $senja_posts_page_id );
						if ( $senja_posts_page_url ) :
							?>
							<a href="<?php echo esc_url( $senja_posts_page_url ); ?>"><?php esc_html_e( 'View all posts', 'senja-store' ); ?> &rarr;</a>
							<?php
						endif;
					endif;
					?>
				</div>
				<?php
				$senja_blog_query = new WP_Query(
					array(
						'posts_per_page'      => 3,
						'post_status'         => 'publish',
						'ignore_sticky_posts' => true,
					)
				);
				if ( $senja_blog_query->have_posts() ) :
					?>
					<div class="senja-post-grid">
						<?php
						while ( $senja_blog_query->have_posts() ) :
							$senja_blog_query->the_post();
							get_template_part( 'template-parts/content', get_post_type(), array( 'is_card' => true ) );
						endwhile;
						?>
					</div>
					<?php
					wp_reset_postdata();
				else :
					?>
					<p><?php esc_html_e( 'No posts yet. Publish your first post to see it here.', 'senja-store' ); ?></p>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<?php
		if ( ! $senja_is_posts_front && have_posts() ) :
			while ( have_posts() ) :
				the_post();
				if ( '' !== trim( get_the_content() ) ) {
					get_template_part(
						'template-parts/content',
						'page',
						array(
							'heading_level' => $senja_hero_show ? 'h2' : 'h1',
							'is_lcp'        => ! $senja_hero_show,
						)
					);
				}
			endwhile;
		endif;
		?>

	</div>
</main>

<?php
get_footer();
