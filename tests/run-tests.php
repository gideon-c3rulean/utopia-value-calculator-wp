<?php
/**
 * Automated test suite for Utopia Value Business Valuation Calculator.
 * Run: php tests/run-tests.php
 */

require __DIR__ . '/wp-mocks.php';

$plugin_dir = dirname( __DIR__ ) . '/utopia-value-calculator';
require $plugin_dir . '/utopia-value-calculator.php';
utopia_value_calc_boot();
foreach ( array( 'init', 'admin_menu', 'admin_init', 'wp_enqueue_scripts' ) as $hook ) {
	foreach ( $GLOBALS['uvc_actions'][ $hook ] ?? array() as $cb ) { call_user_func( $cb ); }
}

$GLOBALS['uvc_pass'] = 0;
$GLOBALS['uvc_fail'] = 0;
$GLOBALS['uvc_failures'] = array();

function t_ok( $cond, $name ) {
	if ( $cond ) {
		$GLOBALS['uvc_pass']++;
	} else {
		$GLOBALS['uvc_fail']++;
		$GLOBALS['uvc_failures'][] = $name;
		echo "FAIL: {$name}\n";
	}
}
function t_eq( $expected, $actual, $name ) {
	t_ok( $expected === $actual, $name . ' (expected ' . var_export( $expected, true ) . ', got ' . var_export( $actual, true ) . ')' );
}

function reset_options( $settings = null ) {
	$GLOBALS['uvc_options'] = array();
	if ( null !== $settings ) {
		$GLOBALS['uvc_options']['utopia_value_calc_settings'] = $settings;
	}
}
function sc( $atts = array() ) {
	return call_user_func( $GLOBALS['uvc_shortcodes']['utopia_value_calculator'], $atts );
}
function blk( $attrs ) {
	$cb = null;
	foreach ( $GLOBALS['uvc_blocks'] as $args ) { $cb = $args['render_callback']; }
	return call_user_func( $cb, $attrs );
}
function iframe_src( $html ) {
	preg_match( '/<iframe[^>]*\ssrc="([^"]*)"/', $html, $m );
	return isset( $m[1] ) ? html_entity_decode( $m[1], ENT_QUOTES ) : null;
}
function iframe_height( $html ) {
	preg_match( '/<iframe[^>]*\sheight="([^"]*)"/', $html, $m );
	return isset( $m[1] ) ? $m[1] : null;
}

$C = 'Utopia_Value_Calculator';

// --- Registration -----------------------------------------------------------
t_ok( isset( $GLOBALS['uvc_shortcodes']['utopia_value_calculator'] ), 'shortcode registered' );
t_ok( 1 === count( $GLOBALS['uvc_blocks'] ), 'block registered' );
t_ok( false !== strpos( implode( ',', array_keys( $GLOBALS['uvc_blocks'] ) ), 'blocks/calculator' ), 'block registered from blocks/calculator metadata' );
t_ok( isset( $GLOBALS['uvc_options_page'] ) && 'manage_options' === $GLOBALS['uvc_options_page']['cap'], 'settings page registered with manage_options' );
t_ok( isset( $GLOBALS['uvc_options_page'] ) && 'utopia-value-calculator' === $GLOBALS['uvc_options_page']['slug'], 'settings page slug' );
$reg = $GLOBALS['uvc_registered_settings']['utopia_value_calc_settings'] ?? null;
t_ok( $reg && array( 'Utopia_Value_Calculator', 'sanitize_settings' ) === $reg['args']['sanitize_callback'], 'setting registered with sanitize callback' );
$links = utopia_value_calc_plugin_action_links( array( '<a>Deactivate</a>' ) );
t_ok( 2 === count( $links ) && false !== strpos( $links[0], 'page=utopia-value-calculator' ), 'settings link added to plugin row' );

// --- Defaults ---------------------------------------------------------------
reset_options();
$html = sc();
t_eq( 'https://utopiavalue.co/embed?currency=USD&industry=hospitality&theme=light', iframe_src( $html ), 'default shortcode iframe URL' );
t_eq( '820', iframe_height( $html ), 'default height 820' );
t_ok( false === strpos( $html, 'utopia-value-calc__attribution' ), 'attribution off by default' );
t_ok( false === strpos( $html, 'Powered by' ), 'no powered-by text by default' );
t_ok( false !== strpos( $html, 'loading="lazy"' ), 'iframe lazy loads' );
t_ok( false !== strpos( $html, 'title="Utopia Value indicative business valuation calculator"' ), 'iframe has accessible title' );
t_ok( false !== strpos( $html, 'width="100%"' ), 'iframe width 100%' );
t_ok( false !== strpos( $html, 'class="utopia-value-calc utopia-value-calc--light"' ), 'wrapper class' );
t_ok( ! empty( $GLOBALS['uvc_styles']['utopia-value-calculator']['enqueued'] ), 'front-end stylesheet enqueued on render' );

t_ok( false !== strpos( sc( '' ), '<iframe' ), 'shortcode with empty string atts renders' );

// --- Currencies -------------------------------------------------------------
t_eq( 52, count( $C::get_currencies() ), '52 supported currencies' );
foreach ( $C::get_currencies() as $cur ) {
	reset_options();
	t_eq( $cur, ( parse_url( iframe_src( sc( array( 'currency' => $cur ) ) ), PHP_URL_QUERY ) ? ( function ( $u ) { parse_str( parse_url( $u, PHP_URL_QUERY ), $q ); return $q['currency']; } )( iframe_src( sc( array( 'currency' => $cur ) ) ) ) : null ), "currency {$cur} accepted" );
}
reset_options();
t_ok( false !== strpos( iframe_src( sc( array( 'currency' => 'aud' ) ) ), 'currency=AUD' ), 'lowercase currency normalised' );
t_ok( false !== strpos( iframe_src( sc( array( 'currency' => ' gbp ' ) ) ), 'currency=GBP' ), 'currency trimmed' );
foreach ( array( 'XYZ', 'BTC', 'US', 'USDD', '123', 'AUD,GBP' ) as $bad ) {
	t_ok( false !== strpos( iframe_src( sc( array( 'currency' => $bad ) ) ), 'currency=USD' ), "invalid currency {$bad} falls back to default" );
}
reset_options( array( 'currency' => 'NZD' ) );
t_ok( false !== strpos( iframe_src( sc( array( 'currency' => 'XYZ' ) ) ), 'currency=NZD' ), 'invalid currency falls back to saved default' );
t_ok( false !== strpos( iframe_src( sc() ), 'currency=NZD' ), 'saved default currency used' );

// --- Themes -----------------------------------------------------------------
foreach ( array( 'light', 'dark', 'DARK', ' dark ' ) as $theme ) {
	reset_options();
	$expect = strtolower( trim( $theme ) );
	$out = sc( array( 'theme' => $theme ) );
	t_ok( false !== strpos( iframe_src( $out ), 'theme=' . $expect ), "theme {$theme} accepted" );
	t_ok( false !== strpos( $out, 'utopia-value-calc--' . $expect ), "theme {$theme} wrapper class" );
}
foreach ( array( 'auto', 'blue', 'dark;x', '1' ) as $bad ) {
	reset_options();
	t_ok( false !== strpos( iframe_src( sc( array( 'theme' => $bad ) ) ), 'theme=light' ), "invalid theme {$bad} falls back" );
}

// --- Industries -------------------------------------------------------------
foreach ( array_keys( $C::get_industries() ) as $ind ) {
	reset_options();
	t_ok( false !== strpos( iframe_src( sc( array( 'industry' => $ind ) ) ), 'industry=' . $ind ), "industry {$ind} accepted" );
}
reset_options();
t_ok( false !== strpos( iframe_src( sc( array( 'industry' => 'Retail' ) ) ), 'industry=retail' ), 'industry case-insensitive' );
t_ok( false !== strpos( iframe_src( sc( array( 'industry' => 'banking' ) ) ), 'industry=hospitality' ), 'invalid industry falls back' );

// --- Heights ----------------------------------------------------------------
reset_options();
foreach ( array( '400' => '400', '720' => '720', '1600' => '1600', '399' => '400', '1' => '400', '1601' => '1600', '99999' => '1600', '850' => '850' ) as $in => $exp ) {
	t_eq( $exp, iframe_height( sc( array( 'height' => (string) $in ) ) ), "height {$in} -> {$exp}" );
}
foreach ( array( '-50', 'abc', '0', '72.5', '7e2', '800px', '  ', '+900' ) as $bad ) {
	$h = iframe_height( sc( array( 'height' => $bad ) ) );
	t_ok( in_array( $h, array( '820' ), true ), "invalid height '" . $bad . "' falls back to 820 (got {$h})" );
}
reset_options( array( 'height' => 900 ) );
t_eq( '900', iframe_height( sc( array( 'height' => 'abc' ) ) ), 'invalid height falls back to saved default' );

// --- XSS / injection --------------------------------------------------------
$payloads = array(
	'"><script>alert(1)</script>',
	"' onload='alert(1)",
	'javascript:alert(1)',
	'USD" onmouseover="alert(1)',
	'</iframe><img src=x onerror=alert(1)>',
	'USD&theme=dark"><script>',
	'%22%3E%3Cscript%3E',
);
foreach ( $payloads as $p ) {
	reset_options();
	foreach ( array( 'currency', 'industry', 'theme', 'height', 'show_attribution' ) as $attr ) {
		$out = sc( array( $attr => $p ) );
		t_ok( false === stripos( $out, '<script' ) && false === stripos( $out, 'onerror' ) && false === stripos( $out, 'onload=' ) && false === stripos( $out, 'onmouseover' ) && false === stripos( $out, '<img' ), "XSS payload in {$attr} not reflected: {$p}" );
		t_eq( 1, substr_count( $out, '<iframe' ), "single iframe for payload in {$attr}" );
		t_eq( 0, substr_count( $out, '</iframe><' ) - substr_count( $out, '</iframe></div>' ), "no breakout after iframe for payload in {$attr}" );
	}
}
reset_options( array( 'currency' => '"><script>alert(1)</script>', 'theme' => '<b>', 'height' => '<script>', 'industry' => 'x"y', 'show_attribution' => '<script>' ) );
$out = sc();
t_ok( false === stripos( $out, '<script' ) && false === stripos( $out, '<b>' ), 'malicious saved option values not reflected' );
t_eq( 'https://utopiavalue.co/embed?currency=USD&industry=hospitality&theme=light', iframe_src( $out ), 'malicious saved options fall back to defaults' );
t_ok( false === strpos( $out, 'attribution' ), 'malicious saved attribution does not enable link' );

// --- Attribution ------------------------------------------------------------
reset_options();
t_ok( false !== strpos( sc( array( 'show_attribution' => 'yes' ) ), 'Powered by Utopia Value' ), 'shortcode show_attribution=yes renders link' );
t_ok( false !== strpos( sc( array( 'show_attribution' => 'yes' ) ), 'rel="noopener"' ), 'attribution link has rel=noopener' );
foreach ( array( 'no', 'maybe', 'YES please', '2' ) as $v ) {
	t_ok( false === strpos( sc( array( 'show_attribution' => $v ) ), 'attribution__' ) && false === strpos( sc( array( 'show_attribution' => $v ) ), 'utopia-value-calc__attribution' ), "show_attribution={$v} does not render link" );
}
reset_options( array( 'show_attribution' => true ) );
t_ok( false !== strpos( sc(), 'utopia-value-calc__attribution' ), 'admin opt-in shows link' );
t_ok( false === strpos( sc( array( 'show_attribution' => 'no' ) ), 'utopia-value-calc__attribution' ), 'shortcode no overrides admin opt-in' );
reset_options( array( 'show_attribution' => false ) );
t_ok( false === strpos( sc(), 'utopia-value-calc__attribution' ), 'admin opt-out hides link' );
reset_options( array( 'show_attribution' => 'true' ) );
t_ok( false === strpos( sc(), 'utopia-value-calc__attribution' ), 'non-boolean truthy saved attribution stays off' );

// --- Block parity -----------------------------------------------------------
$cases = array(
	array(),
	array( 'currency' => 'AUD' ),
	array( 'currency' => 'gbp', 'theme' => 'dark', 'height' => 900 ),
	array( 'currency' => 'XXX', 'theme' => 'auto', 'height' => 99999, 'industry' => 'nope' ),
	array( 'height' => 100 ),
	array( 'industry' => 'retail' ),
	array( 'showAttribution' => true ),
	array( 'showAttribution' => false ),
	array( 'currency' => '"><script>' ),
);
foreach ( array( null, array( 'currency' => 'CAD', 'theme' => 'dark', 'show_attribution' => true, 'height' => 640 ) ) as $saved ) {
	foreach ( $cases as $i => $attrs ) {
		reset_options( $saved );
		$sc_atts = array();
		foreach ( array( 'currency', 'industry', 'theme', 'height' ) as $k ) {
			if ( isset( $attrs[ $k ] ) ) { $sc_atts[ $k ] = (string) $attrs[ $k ]; }
		}
		if ( isset( $attrs['showAttribution'] ) ) { $sc_atts['show_attribution'] = $attrs['showAttribution'] ? 'yes' : 'no'; }
		t_eq( sc( $sc_atts ), blk( $attrs ), "block parity case {$i} saved=" . ( $saved ? 'custom' : 'none' ) );
	}
}
reset_options();
t_ok( false === strpos( blk( array() ), 'utopia-value-calc__attribution' ), 'block attribution off by default' );
t_ok( false !== strpos( blk( array( 'showAttribution' => true ) ), 'utopia-value-calc__attribution' ), 'block showAttribution true shows link' );
t_ok( false !== strpos( blk( 'not-an-array' ), '<iframe' ), 'block with invalid attributes renders defaults' );

// --- Settings sanitisation --------------------------------------------------
$s = $C::sanitize_settings( array( 'currency' => 'aud', 'industry' => 'RETAIL', 'theme' => 'dark', 'height' => '640', 'show_attribution' => '1' ) );
t_eq( array( 'currency' => 'AUD', 'industry' => 'retail', 'theme' => 'dark', 'height' => 640, 'show_attribution' => true ), $s, 'settings sanitise valid input' );
$s = $C::sanitize_settings( array( 'currency' => 'BTC', 'industry' => 'x', 'theme' => 'auto', 'height' => '-50' ) );
t_eq( array( 'currency' => 'USD', 'industry' => 'hospitality', 'theme' => 'light', 'height' => 820, 'show_attribution' => false ), $s, 'settings invalid input -> defaults, attribution off when checkbox absent' );
t_eq( 1600, $C::sanitize_settings( array( 'height' => '99999' ) )['height'], 'settings height clamped high' );
t_eq( 400, $C::sanitize_settings( array( 'height' => '12' ) )['height'], 'settings height clamped low' );
t_eq( 820, $C::sanitize_settings( array( 'height' => 'abc' ) )['height'], 'settings non-numeric height default' );
t_eq( $C::get_builtin_defaults(), $C::sanitize_settings( 'garbage' ), 'settings non-array input -> defaults' );
t_eq( $C::get_builtin_defaults(), $C::sanitize_settings( null ), 'settings null input -> defaults' );
$s = $C::sanitize_settings( array( 'currency' => array( 'AUD' ), 'theme' => array( 'dark' ), 'height' => array( 5 ), 'show_attribution' => array( 1 ), 'evil_key' => '<script>' ) );
t_eq( array( 'currency' => 'USD', 'industry' => 'hospitality', 'theme' => 'light', 'height' => 820, 'show_attribution' => false ), $s, 'settings array-typed and unknown keys dropped' );
t_ok( false === $C::sanitize_settings( array( 'show_attribution' => '<script>' ) )['show_attribution'], 'settings invalid attribution value -> off' );

// --- Admin page -------------------------------------------------------------
$admin = Utopia_Value_Calculator_Admin::instance();
reset_options();
$GLOBALS['uvc_can'] = true;
ob_start();
$admin->render_settings_page();
$page = ob_get_clean();
t_ok( false !== strpos( $page, 'name="_wpnonce"' ), 'settings form includes nonce via settings_fields' );
t_ok( false !== strpos( $page, 'name="option_page" value="utopia_value_calc_settings_group"' ), 'settings form targets option group' );
t_ok( false !== strpos( $page, '[utopia_value_calculator]</code>' ), 'settings page shows base shortcode example' );
t_ok( false !== strpos( $page, '[utopia_value_calculator currency="AUD" theme="light" height="720"]' ), 'settings page shows attribute example' );
t_ok( false !== strpos( $page, 'https://utopia.broker/pricing?utm_source=wordpress&amp;utm_medium=plugin&amp;utm_campaign=uv_wp_admin' ), 'settings page broker upgrade link' );
t_ok( false !== strpos( $page, 'https://utopiavalue.co/pricing?utm_source=wordpress&amp;utm_medium=plugin&amp;utm_campaign=uv_wp_admin' ), 'settings page API upgrade link' );
t_ok( false === strpos( $page, 'id="utopia-value-calc-attribution" name="utopia_value_calc_settings[show_attribution]" value="1"  checked' ), 'attribution checkbox unchecked by default' );
t_ok( 52 === substr_count( $page, '<option value="' ) - 15 - 2, 'settings page lists 52 currencies' );
t_ok( false === stripos( $page, '<script' ), 'settings page has no inline scripts' );
t_ok( false === stripos( $page, '<style' ), 'settings page has no inline styles' );
$GLOBALS['uvc_can'] = false;
$died = false;
try { ob_start(); $admin->render_settings_page(); ob_end_clean(); } catch ( RuntimeException $e ) { ob_end_clean(); $died = true; }
t_ok( $died, 'settings page refuses users without manage_options' );
$GLOBALS['uvc_can'] = true;
$admin->enqueue_admin_assets( 'settings_page_utopia-value-calculator' );
t_ok( ! empty( $GLOBALS['uvc_styles']['utopia-value-calculator-admin']['enqueued'] ), 'admin css enqueued on plugin page' );
unset( $GLOBALS['uvc_styles']['utopia-value-calculator-admin'] );
$admin->enqueue_admin_assets( 'edit.php' );
t_ok( ! isset( $GLOBALS['uvc_styles']['utopia-value-calculator-admin'] ), 'admin css not loaded on other admin pages' );

// --- uninstall.php ----------------------------------------------------------
$GLOBALS['uvc_options'] = array( 'utopia_value_calc_settings' => array( 'currency' => 'AUD' ), 'other_plugin_option' => 1 );
define( 'WP_UNINSTALL_PLUGIN', true );
include $plugin_dir . '/uninstall.php';
t_ok( ! array_key_exists( 'utopia_value_calc_settings', $GLOBALS['uvc_options'] ), 'uninstall deletes plugin option' );
t_ok( array_key_exists( 'other_plugin_option', $GLOBALS['uvc_options'] ), 'uninstall leaves other options' );

// --- Static compliance checks -----------------------------------------------
$php_files = array();
$it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $plugin_dir, FilesystemIterator::SKIP_DOTS ) );
foreach ( $it as $f ) { if ( 'php' === $f->getExtension() ) { $php_files[] = $f->getPathname(); } }
sort( $php_files );
t_eq( 5, count( $php_files ), 'plugin contains 5 PHP files (main, core, admin, uninstall, editor.asset)' );
foreach ( $php_files as $f ) {
	$src = file_get_contents( $f );
	$rel = str_replace( $plugin_dir . '/', '', $f );
	$guard = false !== strpos( $src, "if ( ! defined( 'ABSPATH' ) ) {" ) || false !== strpos( $src, "if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {" );
	t_ok( $guard, "{$rel} has direct-access guard" );
	exec( 'php -l ' . escapeshellarg( $f ) . ' 2>&1', $lint_out, $lint_code );
	t_ok( 0 === $lint_code, "{$rel} passes php -l" );
	$lint_out = array();
	t_ok( ! preg_match( '/\b(eval|base64_decode|gzinflate|str_rot13|shell_exec|exec|system|passthru)\s*\(/', preg_replace( '#exec\( .php -l.*#', '', $src ) ), "{$rel} has no dangerous functions" );
	t_ok( ! preg_match( '/(sk|pk)_(live|test)_[A-Za-z0-9]+|AKIA[0-9A-Z]{16}|-----BEGIN [A-Z ]*PRIVATE KEY/', $src ), "{$rel} contains no secrets" );
	t_ok( ! preg_match( '/admin_notices|all_admin_notices/', $src ), "{$rel} registers no admin notices" );
	// Prefixed globals: function declarations and top-level defines.
	preg_match_all( '/^\s*function\s+([a-zA-Z0-9_]+)\s*\(/m', $src, $fns );
	foreach ( $fns[1] as $fn ) { t_ok( 0 === strpos( $fn, 'utopia_value_calc_' ), "{$rel} function {$fn} is prefixed" ); }
}
$main = file_get_contents( $plugin_dir . '/utopia-value-calculator.php' );
foreach ( array( 'Plugin Name:       Utopia Value Business Valuation Calculator', 'License:           GPLv2 or later', 'License URI:       https://www.gnu.org/licenses/gpl-2.0.html', 'Text Domain:       utopia-value-calculator', 'Requires at least: 6.0', 'Requires PHP:      7.4', 'Version:           1.0.0' ) as $h ) {
	t_ok( false !== strpos( $main, $h ), "plugin header contains '{$h}'" );
}
preg_match( '/Tested up to:\s+([0-9.]+)/', $main, $m );
$header_tested = $m[1] ?? '';
$lic = file_get_contents( $plugin_dir . '/LICENSE' );
t_ok( false !== strpos( $lic, 'GNU GENERAL PUBLIC LICENSE' ) && false !== strpos( $lic, 'Version 2, June 1991' ) && substr_count( $lic, "
" ) > 300, 'LICENSE is full GPLv2 text' );

$editor = file_get_contents( $plugin_dir . '/blocks/calculator/editor.js' );
t_ok( false === strpos( $editor, 'eval(' ) && max( array_map( 'strlen', explode( "\n", $editor ) ) ) < 200, 'editor.js is human-readable, not minified' );
t_ok( ! preg_match( '/https?:\/\//', preg_replace( '#/\*\*.*?\*/#s', '', $editor ) ), 'editor.js makes no external requests' );
foreach ( $C::get_currencies() as $cur ) { t_ok( false !== strpos( $editor, "'{$cur}'" ), "editor.js lists currency {$cur}" ); }
$block = json_decode( file_get_contents( $plugin_dir . '/blocks/calculator/block.json' ), true );
t_ok( is_array( $block ), 'block.json parses' );
t_eq( 3, $block['apiVersion'] ?? null, 'block.json apiVersion 3' );
t_eq( 'utopia-value/calculator', $block['name'] ?? null, 'block.json name' );
foreach ( array( 'currency', 'theme', 'height', 'showAttribution' ) as $a ) { t_ok( isset( $block['attributes'][ $a ] ), "block.json attribute {$a}" ); }
t_ok( ! isset( $block['attributes']['showAttribution']['default'] ) || false === $block['attributes']['showAttribution']['default'], 'block attribution not default-on' );
t_ok( file_exists( $plugin_dir . '/blocks/calculator/editor.asset.php' ), 'editor.asset.php present' );

foreach ( glob( $plugin_dir . '/assets/css/*.css' ) as $css ) {
	t_ok( true, basename( $css ) . ' exists' );
}
$core_src = file_get_contents( $plugin_dir . '/includes/class-utopia-value-calculator.php' );
t_ok( false === strpos( $core_src, '<style' ), 'no inline style tags in renderer' );
t_ok( false !== strpos( $core_src, "esc_url( \$src )" ), 'iframe src escaped with esc_url' );

// readme.txt
$readme = file_get_contents( $plugin_dir . '/readme.txt' );
t_ok( 0 === strpos( $readme, '=== Utopia Value Business Valuation Calculator ===' ), 'readme title line' );
foreach ( array( 'Contributors', 'Tags', 'Requires at least', 'Tested up to', 'Requires PHP', 'Stable tag', 'License' ) as $h ) {
	t_ok( 1 === preg_match( '/^' . preg_quote( $h, '/' ) . ':\s*\S/m', $readme ), "readme header {$h}" );
}
preg_match( '/^Tags:\s*(.+)$/m', $readme, $m );
$tags = array_filter( array_map( 'trim', explode( ',', $m[1] ?? '' ) ) );
t_ok( count( $tags ) <= 5 && count( $tags ) > 0, 'readme has 1-5 tags (' . count( $tags ) . ')' );
preg_match( '/^Stable tag:\s*(\S+)/m', $readme, $m );
t_eq( '1.0.0', $m[1] ?? '', 'readme stable tag 1.0.0' );
preg_match( '/Version:\s+(\S+)/', $main, $mv );
t_eq( $mv[1] ?? '', $m[1] ?? 'x', 'readme stable tag matches plugin version' );
preg_match( '/^Tested up to:\s*(\S+)/m', $readme, $m );
t_eq( $header_tested, $m[1] ?? '', 'readme tested-up-to matches plugin header' );
preg_match( '/^License:\s*(.+)$/m', $readme, $m );
t_eq( 'GPLv2 or later', trim( $m[1] ?? '' ), 'readme license GPLv2 or later' );
t_ok( false !== strpos( $readme, '== External services ==' ), 'readme has External services section' );
foreach ( array( 'https://utopiavalue.co', 'https://utopiavalue.co/terms', 'https://utopiavalue.co/privacy', '== Description ==', '== Installation ==', '== Frequently Asked Questions ==', '== Changelog ==' ) as $needle ) {
	t_ok( false !== strpos( $readme, $needle ), "readme contains {$needle}" );
}
t_ok( ! preg_match( '/testimonial|trusted by|\d[\d,]*\+? (users|customers|businesses)|as seen|rated|#1|guarantee/i', $readme ), 'readme has no testimonials, counts, badges or guarantees' );
t_ok( false !== strpos( $readme, 'not a formal valuation' ), 'readme keeps "not a formal valuation" wording' );

echo "\nPassed: {$GLOBALS['uvc_pass']}  Failed: {$GLOBALS['uvc_fail']}  Total: " . ( $GLOBALS['uvc_pass'] + $GLOBALS['uvc_fail'] ) . "\n";
exit( $GLOBALS['uvc_fail'] ? 1 : 0 );
