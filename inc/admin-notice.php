<?php
/**
 * WordPress.org Section 6-compliant dismissible SEO companion onboarding notice.
 *
 * - Zero redirect on activation
 * - Zero bundled plugin ZIPs or silent auto-installs
 * - Permanently dismissible per user with nonce + capability verification
 * - Auto-hides when Senja Store Companion or any of the 5 major SEO plugins is active
 *
 * @package Senja_Store
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the list of supported major WordPress.org SEO plugins and their active checks.
 *
 * @return array
 */
function senja_store_get_compatible_seo_plugins() {
	return array(
		'wordpress-seo'     => array(
			'name'   => 'Yoast SEO',
			'active' => defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ),
		),
		'seo-by-rank-math'  => array(
			'name'   => 'Rank Math SEO',
			'active' => defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ),
		),
		'all-in-one-seo-pack' => array(
			'name'   => 'All in One SEO',
			'active' => defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ),
		),
		'wp-seopress'       => array(
			'name'   => 'SEOPress',
			'active' => defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ),
		),
		'autodescription'   => array(
			'name'   => 'The SEO Framework',
			'active' => defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' ),
		),
	);
}

/**
 * Return current SEO companion & SEO plugin detection status.
 *
 * @return array
 */
function senja_store_get_seo_companion_status() {
	$companion_file      = 'companion-for-senja-store/companion-for-senja-store.php';
	$companion_active    = defined( 'COMPANION_SENJA_VERSION' ) || defined( 'SENJA_COMPANION_VERSION' );
	$companion_installed = defined( 'WP_PLUGIN_DIR' ) && file_exists( WP_PLUGIN_DIR . '/' . $companion_file );
	$seo_plugin_name     = '';

	foreach ( senja_store_get_compatible_seo_plugins() as $senja_plugin ) {
		if ( ! empty( $senja_plugin['active'] ) ) {
			$seo_plugin_name = $senja_plugin['name'];
			break;
		}
	}

	return array(
		'companion_active'    => $companion_active,
		'companion_installed' => $companion_installed,
		'companion_file'      => $companion_file,
		'seo_plugin_name'     => $seo_plugin_name,
	);
}

/**
 * Handle permanent dismissal of the SEO companion onboarding notice.
 */
function senja_store_dismiss_onboarding_notice() {
	if ( ! is_admin() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	if ( empty( $_GET['senja_dismiss_seo_notice'] ) || empty( $_GET['_wpnonce'] ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'senja_store_dismiss_seo_notice' ) ) {
		return;
	}
	update_user_meta( get_current_user_id(), 'senja_store_seo_notice_dismissed', '1' );
	wp_safe_redirect( remove_query_arg( array( 'senja_dismiss_seo_notice', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'senja_store_dismiss_onboarding_notice' );

/**
 * Reset notice dismissal cleanly when switching back to Senja Store.
 */
function senja_store_reset_onboarding_notice() {
	$user_id = get_current_user_id();
	if ( $user_id > 0 ) {
		delete_user_meta( $user_id, 'senja_store_seo_notice_dismissed' );
	}
}
add_action( 'after_switch_theme', 'senja_store_reset_onboarding_notice' );

/**
 * Display a dismissible onboarding notice guiding users to Customizer & WP.org SEO plugins.
 */
function senja_store_render_onboarding_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	if ( '1' === get_user_meta( get_current_user_id(), 'senja_store_seo_notice_dismissed', true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && ! in_array( $screen->id, array( 'dashboard', 'themes', 'plugins' ), true ) ) {
		return;
	}

	$status = senja_store_get_seo_companion_status();
	if ( $status['companion_active'] || '' !== $status['seo_plugin_name'] ) {
		return;
	}

	$customize_url = admin_url( 'customize.php' );
	$dismiss_url   = wp_nonce_url(
		add_query_arg( 'senja_dismiss_seo_notice', '1' ),
		'senja_store_dismiss_seo_notice'
	);
	$seo_search    = admin_url( 'plugin-install.php?s=seo&tab=search&type=term' );
	?>
	<div class="notice notice-info">
		<p>
			<strong><?php esc_html_e( 'Welcome to Senja Store!', 'senja-store' ); ?></strong>
			<?php esc_html_e( 'Customize your Liquid Glass colours and interactive Product SKU display in the Customizer. For meta tags, Schema.org JSON-LD, and SKU search, activate Digitaluna SEO Commerce or any WordPress.org SEO plugin.', 'senja-store' ); ?>
		</p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( $customize_url ); ?>"><?php esc_html_e( 'Open Customizer', 'senja-store' ); ?></a>
			<?php if ( $status['companion_installed'] && current_user_can( 'activate_plugins' ) ) : ?>
				<?php
				$activate_url = wp_nonce_url(
					admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $status['companion_file'] ) ),
					'activate-plugin_' . $status['companion_file']
				);
				?>
				<a class="button button-secondary" href="<?php echo esc_url( $activate_url ); ?>"><?php esc_html_e( 'Activate Digitaluna SEO Commerce', 'senja-store' ); ?></a>
			<?php elseif ( current_user_can( 'install_plugins' ) ) : ?>
				<a class="button button-secondary" href="<?php echo esc_url( $seo_search ); ?>"><?php esc_html_e( 'Browse SEO Plugins on WordPress.org', 'senja-store' ); ?></a>
			<?php endif; ?>
			<a class="button-link" style="margin-left:8px;" href="<?php echo esc_url( $dismiss_url ); ?>"><?php esc_html_e( 'Dismiss', 'senja-store' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'senja_store_render_onboarding_notice' );
