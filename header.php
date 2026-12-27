<?php
/**
 * The header for Senja Store.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'senja-store' ); ?></a>

<?php
$senja_store_announcement = trim( (string) senja_store_get_option( 'senja_announcement_text', '' ) );
$senja_has_primary_menu   = has_nav_menu( 'primary' );
$senja_use_site_title_h1  = false;
if ( is_front_page() && ( is_paged() || ! senja_store_get_option( 'senja_hero_show', true ) ) ) {
	if ( is_home() ) {
		$senja_use_site_title_h1 = true;
	} elseif ( 'page' === get_option( 'show_on_front' ) ) {
		$senja_front_id          = (int) get_option( 'page_on_front' );
		$senja_front_content     = $senja_front_id > 0 ? (string) get_post_field( 'post_content', $senja_front_id ) : '';
		$senja_use_site_title_h1 = ( '' === trim( $senja_front_content ) );
	}
}
?>
<?php if ( '' !== $senja_store_announcement ) : ?>
	<div class="senja-announcement"><p><?php echo esc_html( $senja_store_announcement ); ?></p></div>
<?php endif; ?>

<header id="masthead" class="site-header">
	<div class="senja-header-inner">
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			}
			?>
			<div class="site-branding-text">
				<?php if ( $senja_use_site_title_h1 ) : ?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<?php else : ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php endif; ?>
				<?php
				$senja_store_description = get_bloginfo( 'description', 'display' );
				if ( $senja_store_description ) {
					echo '<p class="site-description">' . esc_html( $senja_store_description ) . '</p>';
				}
				?>
			</div>
		</div>

		<div id="senja-header-search" class="senja-header-search">
			<?php get_search_form(); ?>
		</div>

		<div class="senja-header-actions">
			<button class="senja-search-toggle" type="button" aria-controls="senja-header-search" aria-expanded="false">
				<svg class="senja-icon-open" aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
				<svg class="senja-icon-close" aria-hidden="true" focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'senja-store' ); ?></span>
			</button>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<?php
				$senja_account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : '';
				if ( $senja_account_url ) :
					?>
					<a href="<?php echo esc_url( $senja_account_url ); ?>" aria-label="<?php esc_attr_e( 'My account', 'senja-store' ); ?>">
						<?php echo senja_store_icon( 'user', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG helper. ?>
					</a>
				<?php endif; ?>
				<?php
				$senja_cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';
				if ( $senja_cart_url ) :
					?>
					<a href="<?php echo esc_url( $senja_cart_url ); ?>">
						<?php echo senja_store_icon( 'shopping-bag', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG helper. ?>
						<span class="screen-reader-text"><?php esc_html_e( 'View cart, items:', 'senja-store' ); ?> </span>
						<?php $senja_store_cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0; ?>
						<span class="senja-cart-count"><?php echo esc_html( $senja_store_cart_count ); ?></span>
					</a>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( $senja_has_primary_menu ) : ?>
				<button class="senja-menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
					<svg class="senja-icon-open" aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
					<svg class="senja-icon-close" aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'senja-store' ); ?></span>
				</button>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $senja_has_primary_menu ) : ?>
		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'senja-store' ); ?>">
			<div class="senja-container">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'fallback_cb'    => false,
					)
				);
				?>
			</div>
		</nav>
	<?php endif; ?>
</header>

<?php if ( has_header_image() ) : ?>
	<div class="senja-custom-header">
		<div class="senja-container">
			<?php the_header_image_tag( array( 'class' => 'senja-custom-header-img' ) ); ?>
		</div>
	</div>
<?php endif; ?>

<?php
if ( senja_store_get_option( 'senja_show_categories', true ) ) {
	get_template_part( 'template-parts/category', 'pills' );
}
?>
