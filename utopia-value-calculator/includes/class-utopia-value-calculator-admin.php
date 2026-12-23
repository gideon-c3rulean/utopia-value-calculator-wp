<?php
/**
 * Admin settings page (Settings -> Utopia Value).
 *
 * @package Utopia_Value_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings page for the plugin.
 */
class Utopia_Value_Calculator_Admin {

	/**
	 * Settings page slug.
	 */
	const PAGE_SLUG = 'utopia-value-calculator';

	/**
	 * Settings group.
	 */
	const OPTION_GROUP = 'utopia_value_calc_settings_group';

	/**
	 * Singleton instance.
	 *
	 * @var Utopia_Value_Calculator_Admin|null
	 */
	private static $instance = null;

	/**
	 * Hook suffix of the settings page.
	 *
	 * @var string
	 */
	private $page_hook = '';

	/**
	 * Get the singleton instance.
	 *
	 * @return Utopia_Value_Calculator_Admin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
	}

	/**
	 * Add the settings page under Settings.
	 *
	 * @return void
	 */
	public function add_settings_page() {
		$this->page_hook = (string) add_options_page(
			__( 'Utopia Value Calculator', 'utopia-value-calculator' ),
			__( 'Utopia Value', 'utopia-value-calculator' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Register the setting with the Settings API.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			self::OPTION_GROUP,
			Utopia_Value_Calculator::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'Utopia_Value_Calculator', 'sanitize_settings' ),
				'default'           => Utopia_Value_Calculator::get_builtin_defaults(),
				'show_in_rest'      => false,
			)
		);
	}

	/**
	 * Enqueue admin styles only on this plugin's settings page.
	 *
	 * @param string $hook_suffix Current admin page hook suffix.
	 * @return void
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		if ( '' === $this->page_hook || $hook_suffix !== $this->page_hook ) {
			return;
		}
		wp_enqueue_style(
			'utopia-value-calculator-admin',
			UTOPIA_VALUE_CALC_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			UTOPIA_VALUE_CALC_VERSION
		);
	}

	/**
	 * Render a labelled <select>.
	 *
	 * @param string               $key     Setting key.
	 * @param array<string,string> $choices Value => label.
	 * @param string               $current Current value.
	 * @return void
	 */
	private function render_select( $key, $choices, $current ) {
		$name = Utopia_Value_Calculator::OPTION_NAME . '[' . $key . ']';
		printf( '<select id="utopia-value-calc-%1$s" name="%2$s">', esc_attr( $key ), esc_attr( $name ) );
		foreach ( $choices as $value => $label ) {
			printf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( $value ),
				selected( (string) $current, (string) $value, false ),
				esc_html( $label )
			);
		}
		echo '</select>';
	}

	/**
	 * Render the settings page.
	 *
	 * @return void
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'utopia-value-calculator' ) );
		}

		$settings   = Utopia_Value_Calculator::get_settings();
		$option     = Utopia_Value_Calculator::OPTION_NAME;
		$currencies = array_combine( Utopia_Value_Calculator::get_currencies(), Utopia_Value_Calculator::get_currencies() );
		$themes     = array(
			'light' => __( 'Light', 'utopia-value-calculator' ),
			'dark'  => __( 'Dark', 'utopia-value-calculator' ),
		);
		?>
		<div class="wrap utopia-value-calc-admin">
			<h1><?php echo esc_html__( 'Utopia Value Calculator', 'utopia-value-calculator' ); ?></h1>
			<p><?php echo esc_html__( 'Set the defaults used by the [utopia_value_calculator] shortcode and the Utopia Value Calculator block. Individual shortcodes and blocks can override these defaults.', 'utopia-value-calculator' ); ?></p>

			<form method="post" action="options.php">
				<?php settings_fields( self::OPTION_GROUP ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="utopia-value-calc-currency"><?php echo esc_html__( 'Default currency', 'utopia-value-calculator' ); ?></label></th>
						<td><?php $this->render_select( 'currency', $currencies, $settings['currency'] ); ?></td>
					</tr>
					<tr>
						<th scope="row"><label for="utopia-value-calc-industry"><?php echo esc_html__( 'Default industry', 'utopia-value-calculator' ); ?></label></th>
						<td><?php $this->render_select( 'industry', Utopia_Value_Calculator::get_industries(), $settings['industry'] ); ?></td>
					</tr>
					<tr>
						<th scope="row"><label for="utopia-value-calc-theme"><?php echo esc_html__( 'Theme', 'utopia-value-calculator' ); ?></label></th>
						<td><?php $this->render_select( 'theme', $themes, $settings['theme'] ); ?></td>
					</tr>
					<tr>
						<th scope="row"><label for="utopia-value-calc-height"><?php echo esc_html__( 'Height (pixels)', 'utopia-value-calculator' ); ?></label></th>
						<td>
							<input type="number" class="small-text" id="utopia-value-calc-height" name="<?php echo esc_attr( $option . '[height]' ); ?>" value="<?php echo esc_attr( (string) $settings['height'] ); ?>" min="<?php echo esc_attr( (string) Utopia_Value_Calculator::MIN_HEIGHT ); ?>" max="<?php echo esc_attr( (string) Utopia_Value_Calculator::MAX_HEIGHT ); ?>" step="1" />
							<p class="description"><?php echo esc_html__( 'Between 400 and 1600. The calculator is 600 pixels wide at most and fills narrower columns.', 'utopia-value-calculator' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php echo esc_html__( 'Attribution', 'utopia-value-calculator' ); ?></th>
						<td>
							<label for="utopia-value-calc-attribution">
								<input type="checkbox" id="utopia-value-calc-attribution" name="<?php echo esc_attr( $option . '[show_attribution]' ); ?>" value="1" <?php checked( $settings['show_attribution'], true ); ?> />
								<?php echo esc_html__( 'Show a "Powered by Utopia Value" link below the calculator (optional, off by default).', 'utopia-value-calculator' ); ?>
							</label>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>

			<h2><?php echo esc_html__( 'How to add the calculator', 'utopia-value-calculator' ); ?></h2>
			<p><?php echo esc_html__( 'In the block editor, add the "Utopia Value Calculator" block. In the Classic editor, or in a widget that accepts shortcodes, use the shortcode:', 'utopia-value-calculator' ); ?></p>
			<ul class="utopia-value-calc-admin__examples">
				<li><code>[utopia_value_calculator]</code></li>
				<li><code>[utopia_value_calculator currency="AUD" theme="light" height="720"]</code></li>
				<li><code>[utopia_value_calculator currency="GBP" industry="retail" theme="dark"]</code></li>
				<li><code>[utopia_value_calculator show_attribution="yes"]</code></li>
			</ul>
			<p><?php echo esc_html__( 'Shortcode attributes: currency, industry, theme (light or dark), height (400 to 1600) and show_attribution (yes or no).', 'utopia-value-calculator' ); ?></p>

			<div class="utopia-value-calc-admin__upgrades">
				<h2><?php echo esc_html__( 'White-label and broker upgrades', 'utopia-value-calculator' ); ?></h2>
				<p><?php echo esc_html__( 'This free plugin embeds the standard Utopia Value calculator. If you need more, Utopia offers:', 'utopia-value-calculator' ); ?></p>
				<ul>
					<li>
						<strong><?php echo esc_html__( 'Utopia.Broker Growth (A$199/mo) and Scale (A$399/mo)', 'utopia-value-calculator' ); ?></strong>
						<?php echo esc_html__( ' for business brokers who need white-label lead capture, AI valuations, teasers and information memoranda, and buyer matching.', 'utopia-value-calculator' ); ?>
						<a href="<?php echo esc_url( 'https://utopia.broker/pricing?utm_source=wordpress&utm_medium=plugin&utm_campaign=uv_wp_admin' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'See Utopia.Broker pricing', 'utopia-value-calculator' ); ?></a>
					</li>
					<li>
						<strong><?php echo esc_html__( 'Utopia Value Business API (US$199/mo)', 'utopia-value-calculator' ); ?></strong>
						<?php echo esc_html__( ' for custom white-label integrations.', 'utopia-value-calculator' ); ?>
						<a href="<?php echo esc_url( 'https://utopiavalue.co/pricing?utm_source=wordpress&utm_medium=plugin&utm_campaign=uv_wp_admin' ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'See Utopia Value pricing', 'utopia-value-calculator' ); ?></a>
					</li>
				</ul>
				<p class="description"><?php echo esc_html__( 'Prices exclude GST where applicable. The calculator gives an indicative range only and is not a formal valuation.', 'utopia-value-calculator' ); ?></p>
			</div>
		</div>
		<?php
	}
}
