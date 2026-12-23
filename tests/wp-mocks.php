<?php
/**
 * Minimal WordPress core function mocks for unit testing the plugin outside WordPress.
 */

define( 'ABSPATH', sys_get_temp_dir() . '/' );

$GLOBALS['uvc_options']    = array();
$GLOBALS['uvc_shortcodes'] = array();
$GLOBALS['uvc_blocks']     = array();
$GLOBALS['uvc_styles']     = array();
$GLOBALS['uvc_actions']    = array();
$GLOBALS['uvc_can']        = true;
$GLOBALS['uvc_multisite']  = false;
$GLOBALS['uvc_sites']      = array();
$GLOBALS['uvc_switched']   = array();

function add_action( $hook, $cb, $prio = 10, $args = 1 ) { $GLOBALS['uvc_actions'][ $hook ][] = $cb; }
function add_filter( $hook, $cb, $prio = 10, $args = 1 ) { $GLOBALS['uvc_actions'][ $hook ][] = $cb; }
function is_admin() { return true; }
function plugin_dir_path( $f ) { return rtrim( dirname( $f ), '/' ) . '/'; }
function plugin_dir_url( $f ) { return 'https://example.test/wp-content/plugins/' . basename( dirname( $f ) ) . '/'; }
function plugin_basename( $f ) { return basename( dirname( $f ) ) . '/' . basename( $f ); }

function get_option( $name, $default = false ) { return array_key_exists( $name, $GLOBALS['uvc_options'] ) ? $GLOBALS['uvc_options'][ $name ] : $default; }
function delete_option( $name ) { $had = array_key_exists( $name, $GLOBALS['uvc_options'] ); unset( $GLOBALS['uvc_options'][ $name ] ); return $had; }
function add_option( $n, $v ) { $GLOBALS['uvc_options'][ $n ] = $v; }

function is_multisite() { return $GLOBALS['uvc_multisite']; }
function get_sites( $args = array() ) { return $GLOBALS['uvc_sites']; }
function switch_to_blog( $id ) { $GLOBALS['uvc_switched'][] = $id; $GLOBALS['uvc_current_blog'] = $id; }
function restore_current_blog() { array_pop( $GLOBALS['uvc_switched'] ); }

function add_shortcode( $tag, $cb ) { $GLOBALS['uvc_shortcodes'][ $tag ] = $cb; }
function shortcode_atts( $pairs, $atts, $shortcode = '' ) {
	$atts = (array) $atts;
	$out  = array();
	foreach ( $pairs as $name => $default ) {
		$out[ $name ] = array_key_exists( $name, $atts ) ? $atts[ $name ] : $default;
	}
	return $out;
}

function register_block_type( $path, $args = array() ) { $GLOBALS['uvc_blocks'][ $path ] = $args; return true; }

function wp_register_style( $h, $src = '', $deps = array(), $ver = false ) { $GLOBALS['uvc_styles'][ $h ] = array( 'src' => $src, 'enqueued' => false ); }
function wp_style_is( $h, $state = 'enqueued' ) {
	if ( ! isset( $GLOBALS['uvc_styles'][ $h ] ) ) { return false; }
	return 'registered' === $state ? true : $GLOBALS['uvc_styles'][ $h ]['enqueued'];
}
function wp_enqueue_style( $h, $src = '', $deps = array(), $ver = false ) {
	if ( ! isset( $GLOBALS['uvc_styles'][ $h ] ) ) { wp_register_style( $h, $src, $deps, $ver ); }
	$GLOBALS['uvc_styles'][ $h ]['enqueued'] = true;
}

function __( $t, $d = null ) { return $t; }
function esc_html__( $t, $d = null ) { return esc_html( $t ); }
function esc_attr__( $t, $d = null ) { return esc_attr( $t ); }
function esc_html( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $url, $protocols = null, $context = 'display' ) {
	$url = (string) $url;
	if ( preg_match( '~^\s*(javascript|data|vbscript):~i', $url ) ) { return ''; }
	$url = str_replace( array( '"', "'", '<', '>', ' ' ), array( '%22', '%27', '%3C', '%3E', '%20' ), $url );
	return str_replace( '&', '&amp;', str_replace( '&amp;', '&', $url ) );
}
function add_query_arg( ...$args ) {
	if ( is_array( $args[0] ) ) { $pairs = $args[0]; $uri = $args[1]; } else { $pairs = array( $args[0] => $args[1] ); $uri = $args[2]; }
	$parts = explode( '?', $uri, 2 );
	$query = array();
	if ( isset( $parts[1] ) ) { parse_str( $parts[1], $query ); }
	foreach ( $pairs as $k => $v ) { $query[ $k ] = $v; }
	return $parts[0] . ( $query ? '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ) : '' );
}
function absint( $v ) { return abs( (int) $v ); }
function selected( $a, $b, $echo = true ) { $r = ( (string) $a === (string) $b ) ? ' selected="selected"' : ''; if ( $echo ) { echo $r; } return $r; }
function checked( $a, $b, $echo = true ) { $r = ( $a == $b ) ? ' checked="checked"' : ''; if ( $echo ) { echo $r; } return $r; }
function current_user_can( $cap ) { return $GLOBALS['uvc_can']; }
function wp_die( $msg = '' ) { throw new RuntimeException( 'wp_die: ' . $msg ); }
function admin_url( $p = '' ) { return 'https://example.test/wp-admin/' . $p; }
function add_options_page( $pt, $mt, $cap, $slug, $cb ) { $GLOBALS['uvc_options_page'] = compact( 'pt', 'mt', 'cap', 'slug', 'cb' ); return 'settings_page_' . $slug; }
function register_setting( $group, $name, $args = array() ) { $GLOBALS['uvc_registered_settings'][ $name ] = array( 'group' => $group, 'args' => $args ); }
function settings_fields( $group ) { echo '<input type="hidden" name="option_page" value="' . esc_attr( $group ) . '" /><input type="hidden" name="_wpnonce" value="mock" />'; }
function submit_button() { echo '<input type="submit" class="button button-primary" value="Save Changes" />'; }
