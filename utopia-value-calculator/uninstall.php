<?php
/**
 * Uninstall cleanup for Utopia Value Business Valuation Calculator.
 *
 * @package Utopia_Value_Calculator
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete the plugin option on the current site.
 *
 * @return void
 */
function utopia_value_calc_uninstall_site() {
	delete_option( 'utopia_value_calc_settings' );
}

if ( is_multisite() ) {
	$utopia_value_calc_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $utopia_value_calc_site_ids as $utopia_value_calc_site_id ) {
		switch_to_blog( (int) $utopia_value_calc_site_id );
		utopia_value_calc_uninstall_site();
		restore_current_blog();
	}
	unset( $utopia_value_calc_site_ids, $utopia_value_calc_site_id );
} else {
	utopia_value_calc_uninstall_site();
}
