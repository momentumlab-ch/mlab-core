<?php
/**
 * Plugins page: one row per MomentumLab plugin with a switch that installs, activates or deactivates it.
 *
 * @package mlab-core
 */

use MomentumLab\Core\Client;
use MomentumLab\Core\Product_Info;
use MomentumLab\Core\Row;

defined( 'ABSPATH' ) || exit;

/**
 * The plugins of the catalog with everything the pages need to show them.
 *
 * @param array $catalog Result of Client::catalog().
 * @return array<int,array<string,mixed>>
 */
function mlab_core_plugin_rows( array $catalog ): array {
	$installed_plugins = get_plugins();
	$rows              = array();
	foreach ( $catalog['products'] as $product ) {
		$file      = Row::safe_main_file( (string) ( $product['main_file'] ?? '' ) );
		$installed = isset( $installed_plugins[ $file ] );
		$active    = $installed && is_plugin_active( $file );
		$have      = $installed ? (string) ( $installed_plugins[ $file ]['Version'] ?? '' ) : '';
		$rows[]    = array(
			'product'   => $product,
			'info'      => Product_Info::of( $product ),
			'installed' => $installed,
			'active'    => $active,
			'state'     => Row::state( $product, $installed, $active ),
			'have'      => $have,
			'update'    => $installed && ! empty( $product['unlocked'] ) && '' !== $have && version_compare( (string) ( $product['version'] ?? '' ), $have, '>' ),
			'expired'   => Row::loses_updates( $product, $installed ),
		);
	}
	return $rows;
}

/**
 * Filter from the address: all, active or available (not installed yet).
 */
function mlab_core_plugins_filter(): string {
	$filter = isset( $_GET['filter'] ) ? sanitize_key( wp_unslash( $_GET['filter'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filter.
	return in_array( $filter, array( 'active', 'available' ), true ) ? $filter : 'all';
}

/**
 * Whether a row belongs to the chosen filter.
 *
 * @param array  $row    Row from mlab_core_plugin_rows().
 * @param string $filter all, active or available.
 */
function mlab_core_plugin_matches( array $row, string $filter ): bool {
	if ( 'active' === $filter ) {
		return (bool) $row['active'];
	}
	return 'available' !== $filter || ! $row['installed'];
}

/**
 * Prints the filter links.
 *
 * @param string $current Current filter.
 */
function mlab_core_render_filters( string $current ): void {
	$filters = array(
		'all'       => __( 'All', 'mlab-core' ),
		'active'    => __( 'Active', 'mlab-core' ),
		'available' => __( 'Available', 'mlab-core' ),
	);
	echo '<nav class="mlab-filters" aria-label="' . esc_attr__( 'Filter plugins', 'mlab-core' ) . '">';
	foreach ( $filters as $key => $label ) {
		$url = 'all' === $key ? mlab_core_page_url( 'mlab-core-plugins' ) : add_query_arg( 'filter', $key, mlab_core_page_url( 'mlab-core-plugins' ) );
		printf( '<a href="%s"%s>%s</a>', esc_url( $url ), $key === $current ? ' aria-current="page"' : '', esc_html( $label ) );
	}
	echo '</nav>';
}

/**
 * Plain words for the state of a plugin.
 *
 * @param array $row Row from mlab_core_plugin_rows().
 */
function mlab_core_plugin_status_text( array $row ): string {
	if ( $row['active'] ) {
		return __( 'Active', 'mlab-core' );
	}
	if ( $row['installed'] ) {
		return __( 'Installed, switched off', 'mlab-core' );
	}
	return 'request' === $row['state'] ? __( 'Not included in your license', 'mlab-core' ) : __( 'Not installed yet', 'mlab-core' );
}

/**
 * Prints the switch: a submit button inside the form of its action.
 *
 * @param array $row Row from mlab_core_plugin_rows().
 */
function mlab_core_render_switch( array $row ): void {
	$actions              = array(
		'install'    => array( 'mlab_core_install', 'install_plugins' ),
		'activate'   => array( 'mlab_core_activate', 'activate_plugins' ),
		'deactivate' => array( 'mlab_core_deactivate', 'activate_plugins' ),
	);
	list( $action, $cap ) = $actions[ $row['state'] ];
	$name                 = $row['info']['name'];
	/* translators: %s: plugin name */
	$label = 'deactivate' === $row['state'] ? sprintf( __( 'Switch off %s', 'mlab-core' ), $name ) : sprintf( __( 'Switch on %s', 'mlab-core' ), $name );
	mlab_core_form_open( $action, (string) $row['product']['slug'] );
	printf(
		'<button type="submit" class="mlab-switch" role="switch" aria-checked="%s" aria-label="%s"%s></button></form>',
		$row['active'] ? 'true' : 'false',
		esc_attr( $label ),
		current_user_can( $cap ) ? '' : ' disabled'
	);
}

/**
 * Prints the strips under the row: update ready, or no more updates.
 *
 * @param array $row Row from mlab_core_plugin_rows().
 */
function mlab_core_render_strips( array $row ): void {
	if ( $row['update'] ) {
		/* translators: %s: version number */
		$text = sprintf( __( 'Update to %s ready', 'mlab-core' ), (string) $row['product']['version'] );
		echo '<p class="mlab-strip is-info"><span>' . esc_html( $text ) . '</span> <a href="' . esc_url( admin_url( 'update-core.php' ) ) . '">' . esc_html__( 'Update now', 'mlab-core' ) . '</a></p>';
	}
	if ( $row['expired'] ) {
		echo '<p class="mlab-strip is-warn"><span>' . esc_html__( 'No more updates: this unlock has expired. The plugin keeps running.', 'mlab-core' ) . '</span> <a href="' . esc_url( (string) mlab_core_option( 'contact_url' ) ) . '">' . esc_html__( 'Renew', 'mlab-core' ) . '</a></p>';
	}
}

/**
 * Prints the switch, or the contact button for a plugin the license does not include.
 *
 * @param array $row Row from mlab_core_plugin_rows().
 */
function mlab_core_render_plugin_control( array $row ): void {
	if ( 'request' !== $row['state'] ) {
		mlab_core_render_switch( $row );
		return;
	}
	echo '<a class="button" href="' . esc_url( (string) mlab_core_option( 'contact_url' ) ) . '">' . esc_html__( 'Ask MomentumLab', 'mlab-core' ) . '<span class="screen-reader-text">: ' . esc_html( $row['info']['name'] ) . '</span></a>';
}

/**
 * Prints one plugin as a row of the list.
 *
 * @param array $row Row from mlab_core_plugin_rows().
 */
function mlab_core_render_plugin( array $row ): void {
	$info    = $row['info'];
	$version = '' !== $row['have'] ? $row['have'] : (string) ( $row['product']['version'] ?? '' );
	$class   = 'mlab-plugin' . ( $row['active'] ? ' is-active' : '' ) . ( 'request' === $row['state'] ? ' is-request' : '' );
	echo '<li class="' . esc_attr( $class ) . '"><span class="mlab-plugin__icon dashicons dashicons-' . esc_attr( $info['icon'] ) . '" aria-hidden="true"></span>';
	echo '<div class="mlab-plugin__text"><h2>' . esc_html( $info['short'] ) . '</h2>';
	if ( '' !== $info['description'] ) {
		echo '<p>' . esc_html( $info['description'] ) . '</p>';
	}
	echo '</div><div class="mlab-plugin__meta"><span>' . esc_html( mlab_core_plugin_status_text( $row ) ) . '</span>';
	if ( '' !== $version ) {
		/* translators: %s: version number */
		echo '<span>' . esc_html( sprintf( __( 'Version %s', 'mlab-core' ), $version ) ) . '</span>';
	}
	echo '</div><div class="mlab-plugin__control">';
	mlab_core_render_plugin_control( $row );
	echo '</div>';
	mlab_core_render_strips( $row );
	echo '</li>';
}

/**
 * Prints the list, or one sentence when the filter leaves nothing.
 *
 * @param array[] $rows   Rows that match the filter.
 * @param string  $filter all, active or available.
 */
function mlab_core_render_plugin_list( array $rows, string $filter ): void {
	if ( $rows ) {
		echo '<ul class="mlab-plugins">';
		array_walk( $rows, static fn( array $row ) => mlab_core_render_plugin( $row ) );
		echo '</ul>';
		return;
	}
	$texts = array(
		'all'       => __( 'No plugins to show. Press "Reload list" to try again.', 'mlab-core' ),
		'active'    => __( 'No plugin is switched on yet.', 'mlab-core' ),
		'available' => __( 'All plugins are already installed.', 'mlab-core' ),
	);
	echo '<div class="mlab-card"><p class="mlab-empty">' . esc_html( $texts[ $filter ] ) . '</p></div>';
}

/**
 * Prints the "Reload list" button.
 */
function mlab_core_render_reload_button(): void {
	mlab_core_form_open( 'mlab_core_refresh' );
	echo '<button type="submit" class="button">' . esc_html__( 'Reload list', 'mlab-core' ) . '</button></form>';
}

/**
 * Prints the plugins page.
 */
function mlab_core_render_plugins(): void {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	$catalog = ( new Client() )->catalog();
	$filter  = mlab_core_plugins_filter();
	mlab_core_page_open( __( 'Plugins', 'mlab-core' ), __( 'Switch on installs and activates. Switching off only deactivates; nothing is deleted.', 'mlab-core' ), 'mlab_core_render_reload_button', 'mlab-core--list' );
	if ( '' !== $catalog['error'] ) {
		echo '<div class="notice notice-warning inline"><p>' . esc_html( $catalog['error'] ) . '</p></div>';
	}
	mlab_core_render_filters( $filter );
	$rows = array_filter( mlab_core_plugin_rows( $catalog ), static fn( array $row ): bool => mlab_core_plugin_matches( $row, $filter ) );
	mlab_core_render_plugin_list( $rows, $filter );
	mlab_core_page_close();
}
