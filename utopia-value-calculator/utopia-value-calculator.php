<?php
/**
 * Plugin Name:       Utopia Value Business Valuation Calculator
 * Plugin URI:        https://utopiavalue.co/widget
 * Description:       Embed the free Utopia Value indicative business valuation calculator on any page or post with the [utopia_value_calculator] shortcode or the Utopia Value Calculator block.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Tested up to:      7.2
 * Requires PHP:      7.4
 * Author:            Utopia Capital
 * Author URI:        https://utopiavalue.co
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       utopia-value-calculator
 *
 * @package Utopia_Value_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UTOPIA_VALUE_CALC_VERSION', '1.0.0' );
define( 'UTOPIA_VALUE_CALC_PLUGIN_FILE', __FILE__ );
define( 'UTOPIA_VALUE_CALC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'UTOPIA_VALUE_CALC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'UTOPIA_VALUE_CALC_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

require_once UTOPIA_VALUE_CALC_PLUGIN_DIR . 'includes/class-utopia-value-calculator.php';

if ( is_admin() ) {
	require_once UTOPIA_VALUE_CALC_PLUGIN_DIR . 'includes/class-utopia-value-calculator-admin.php';
}

/**
 * Boot the plugin.
 *
 * @return void
 */
function utopia_value_calc_boot() {
	Utopia_Value_Calculator::instance()->register_hooks();

	if ( is_admin() ) {
		Utopia_Value_Calculator_Admin::instance()->register_hooks();
	}
}
add_action( 'plugins_loaded', 'utopia_value_calc_boot' );

/**
 * Add a Settings link on the Plugins screen.
 *
 * @param string[] $links Existing action links.
 * @return string[]
 */
function utopia_value_calc_plugin_action_links( $links ) {
	$settings_link = sprintf(
		'<a href="%1$s">%2$s</a>',
		esc_url( admin_url( 'options-general.php?page=utopia-value-calculator' ) ),
		esc_html__( 'Settings', 'utopia-value-calculator' )
	);
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . UTOPIA_VALUE_CALC_PLUGIN_BASENAME, 'utopia_value_calc_plugin_action_links' );
