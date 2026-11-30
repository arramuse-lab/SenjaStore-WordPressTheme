<?php
/**
 * The template for displaying the sidebar.
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'senja-store' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
