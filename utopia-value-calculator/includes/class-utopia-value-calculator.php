<?php
/**
 * Core plugin class: settings defaults, sanitisation, shortcode and block rendering.
 *
 * @package Utopia_Value_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the Utopia Value calculator embed.
 */
class Utopia_Value_Calculator {

	/**
	 * Option name storing the plugin settings.
	 */
	const OPTION_NAME = 'utopia_value_calc_settings';

	/**
	 * URL of the embeddable calculator on utopiavalue.co.
	 */
	const EMBED_URL = 'https://utopiavalue.co/embed';

	/**
	 * Minimum iframe height in pixels.
	 */
	const MIN_HEIGHT = 400;

	/**
	 * Maximum iframe height in pixels.
	 */
	const MAX_HEIGHT = 1600;

	/**
	 * Singleton instance.
	 *
	 * @var Utopia_Value_Calculator|null
	 */
	private static $instance = null;

	/**
	 * Whether the front-end stylesheet has been enqueued during this request.
	 *
	 * @var bool
	 */
	private $frontend_style_enqueued = false;

	/**
	 * Get the singleton instance.
	 *
	 * @return Utopia_Value_Calculator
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
		add_shortcode( 'utopia_value_calculator', array( $this, 'render_shortcode' ) );
		add_action( 'init', array( $this, 'register_block' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
	}

	/**
	 * Currencies supported by the live embed (verified against utopiavalue.co).
	 *
	 * @return string[]
	 */
	public static function get_currencies() {
		return array(
			'USD',
			'EUR',
			'GBP',
			'AUD',
			'NZD',
			'CAD',
			'SGD',
			'HKD',
			'JPY',
			'CNY',
			'INR',
			'AED',
			'SAR',
			'ZAR',
			'NGN',
			'KES',
			'BRL',
			'MXN',
			'ARS',
			'CLP',
			'COP',
			'CHF',
			'SEK',
			'NOK',
			'DKK',
			'PLN',
			'CZK',
			'HUF',
			'TRY',
			'ILS',
			'THB',
			'MYR',
			'IDR',
			'PHP',
			'VND',
			'KRW',
			'TWD',
			'PKR',
			'BDT',
			'EGP',
			'MAD',
			'GHS',
			'TZS',
			'UGX',
			'RON',
			'BGN',
			'HRK',
			'ISK',
			'QAR',
			'KWD',
			'OMR',
			'BHD',
		);
	}

	/**
	 * Industries supported by the live embed.
	 *
	 * @return array<string,string> Industry slug => label.
	 */
	public static function get_industries() {
		return array(
			'software'              => __( 'Software / SaaS', 'utopia-value-calculator' ),
			'ecommerce'             => __( 'E-commerce', 'utopia-value-calculator' ),
			'professional_services' => __( 'Professional services', 'utopia-value-calculator' ),
			'healthcare'            => __( 'Healthcare & medical', 'utopia-value-calculator' ),
			'manufacturing'         => __( 'Manufacturing', 'utopia-value-calculator' ),
			'construction'          => __( 'Construction & trades', 'utopia-value-calculator' ),
			'retail'                => __( 'Retail', 'utopia-value-calculator' ),
			'hospitality'           => __( 'Hospitality & food', 'utopia-value-calculator' ),
			'logistics'             => __( 'Transport & logistics', 'utopia-value-calculator' ),
			'agriculture'           => __( 'Agriculture', 'utopia-value-calculator' ),
			'real_estate'           => __( 'Real estate services', 'utopia-value-calculator' ),
			'education'             => __( 'Education & training', 'utopia-value-calculator' ),
			'media'                 => __( 'Media & marketing', 'utopia-value-calculator' ),
			'financial_services'    => __( 'Financial services', 'utopia-value-calculator' ),
			'other'                 => __( 'Other', 'utopia-value-calculator' ),
		);
	}

	/**
	 * Themes supported by the live embed. The embed has no "auto" theme.
	 *
	 * @return string[]
	 */
	public static function get_themes() {
		return array( 'light', 'dark' );
	}

	/**
	 * Built-in defaults. These mirror the live embed defaults
	 * (currency USD, industry hospitality, theme light).
	 *
	 * @return array<string,mixed>
	 */
	public static function get_builtin_defaults() {
		return array(
			'currency'         => 'USD',
			'industry'         => 'hospitality',
			'theme'            => 'light',
			'height'           => 820,
			'show_attribution' => false,
		);
	}

	/**
	 * Sanitise a currency code against the allowlist.
	 *
	 * @param mixed  $value    Raw value.
	 * @param string $fallback Value to use when invalid.
	 * @return string
	 */
	public static function sanitize_currency( $value, $fallback = 'USD' ) {
		if ( ! is_scalar( $value ) ) {
			return $fallback;
		}
		$value = strtoupper( trim( (string) $value ) );
		return in_array( $value, self::get_currencies(), true ) ? $value : $fallback;
	}

	/**
	 * Sanitise an industry slug against the allowlist.
	 *
	 * @param mixed  $value    Raw value.
	 * @param string $fallback Value to use when invalid.
	 * @return string
	 */
	public static function sanitize_industry( $value, $fallback = 'hospitality' ) {
		if ( ! is_scalar( $value ) ) {
			return $fallback;
		}
		$value = strtolower( trim( (string) $value ) );
		return array_key_exists( $value, self::get_industries() ) ? $value : $fallback;
	}

	/**
	 * Sanitise a theme against the allowlist.
	 *
	 * @param mixed  $value    Raw value.
	 * @param string $fallback Value to use when invalid.
	 * @return string
	 */
	public static function sanitize_theme( $value, $fallback = 'light' ) {
		if ( ! is_scalar( $value ) ) {
			return $fallback;
		}
		$value = strtolower( trim( (string) $value ) );
		return in_array( $value, self::get_themes(), true ) ? $value : $fallback;
	}

	/**
	 * Sanitise a height: must be a positive integer; clamped to 400–1600.
	 * Non-numeric or non-positive values fall back to the default.
	 *
	 * @param mixed $value    Raw value.
	 * @param int   $fallback Value to use when invalid.
	 * @return int
	 */
	public static function sanitize_height( $value, $fallback = 820 ) {
		if ( is_bool( $value ) || ! is_scalar( $value ) ) {
			return (int) $fallback;
		}
		$value = trim( (string) $value );
		if ( ! preg_match( '/^\d+$/', $value ) ) {
			return (int) $fallback;
		}
		$height = (int) $value;
		if ( $height <= 0 ) {
			return (int) $fallback;
		}
		return max( self::MIN_HEIGHT, min( self::MAX_HEIGHT, $height ) );
	}

	/**
	 * Interpret a yes/no style value.
	 *
	 * @param mixed     $value    Raw value.
	 * @param bool|null $fallback Value to use when unrecognised.
	 * @return bool|null
	 */
	public static function sanitize_yes_no( $value, $fallback = null ) {
		if ( is_bool( $value ) ) {
			return $value;
		}
		if ( ! is_scalar( $value ) ) {
			return $fallback;
		}
		$value = strtolower( trim( (string) $value ) );
		if ( in_array( $value, array( 'yes', 'true', '1', 'on' ), true ) ) {
			return true;
		}
		if ( in_array( $value, array( 'no', 'false', '0', 'off', '' ), true ) ) {
			return false;
		}
		return $fallback;
	}

	/**
	 * Sanitise the settings array saved from the admin page.
	 *
	 * Unchecked checkboxes are absent from the submitted data, so a missing
	 * show_attribution is treated as disabled.
	 *
	 * @param mixed $input Raw submitted settings.
	 * @return array<string,mixed>
	 */
	public static function sanitize_settings( $input ) {
		$defaults = self::get_builtin_defaults();
		if ( ! is_array( $input ) ) {
			return $defaults;
		}

		$attribution = false;
		if ( isset( $input['show_attribution'] ) ) {
			$attribution = true === self::sanitize_yes_no( $input['show_attribution'], false );
		}

		return array(
			'currency'         => self::sanitize_currency( isset( $input['currency'] ) ? $input['currency'] : null, $defaults['currency'] ),
			'industry'         => self::sanitize_industry( isset( $input['industry'] ) ? $input['industry'] : null, $defaults['industry'] ),
			'theme'            => self::sanitize_theme( isset( $input['theme'] ) ? $input['theme'] : null, $defaults['theme'] ),
			'height'           => self::sanitize_height( isset( $input['height'] ) ? $input['height'] : null, $defaults['height'] ),
			'show_attribution' => $attribution,
		);
	}

	/**
	 * Get the saved settings merged with built-in defaults and re-sanitised.
	 *
	 * @return array<string,mixed>
	 */
	public static function get_settings() {
		$saved = get_option( self::OPTION_NAME, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		$merged = array_merge( self::get_builtin_defaults(), $saved );

		return array(
			'currency'         => self::sanitize_currency( $merged['currency'] ),
			'industry'         => self::sanitize_industry( $merged['industry'] ),
			'theme'            => self::sanitize_theme( $merged['theme'] ),
			'height'           => self::sanitize_height( $merged['height'] ),
			'show_attribution' => true === $merged['show_attribution'],
		);
	}

	/**
	 * Register (but do not enqueue) the front-end stylesheet.
	 *
	 * @return void
	 */
	public function register_assets() {
		wp_register_style(
			'utopia-value-calculator',
			UTOPIA_VALUE_CALC_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			UTOPIA_VALUE_CALC_VERSION
		);
	}

	/**
	 * Enqueue the front-end stylesheet when the calculator is rendered.
	 *
	 * @return void
	 */
	private function enqueue_frontend_style() {
		if ( $this->frontend_style_enqueued ) {
			return;
		}
		if ( ! wp_style_is( 'utopia-value-calculator', 'registered' ) ) {
			$this->register_assets();
		}
		wp_enqueue_style( 'utopia-value-calculator' );
		$this->frontend_style_enqueued = true;
	}

	/**
	 * Register the Gutenberg block.
	 *
	 * @return void
	 */
	public function register_block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		register_block_type(
			UTOPIA_VALUE_CALC_PLUGIN_DIR . 'blocks/calculator',
			array(
				'render_callback' => array( $this, 'render_block' ),
			)
		);
	}

	/**
	 * Shortcode callback for [utopia_value_calculator].
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public function render_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'currency'         => '',
				'industry'         => '',
				'theme'            => '',
				'height'           => '',
				'show_attribution' => '',
			),
			is_array( $atts ) ? $atts : array(),
			'utopia_value_calculator'
		);

		return $this->render_calculator( $atts );
	}

	/**
	 * Block render callback. Reuses the shortcode renderer.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render_block( $attributes ) {
		$attributes = is_array( $attributes ) ? $attributes : array();

		$atts = array(
			'currency' => isset( $attributes['currency'] ) ? $attributes['currency'] : '',
			'industry' => isset( $attributes['industry'] ) ? $attributes['industry'] : '',
			'theme'    => isset( $attributes['theme'] ) ? $attributes['theme'] : '',
			'height'   => isset( $attributes['height'] ) ? $attributes['height'] : '',
		);

		if ( array_key_exists( 'showAttribution', $attributes ) && is_bool( $attributes['showAttribution'] ) ) {
			$atts['show_attribution'] = $attributes['showAttribution'] ? 'yes' : 'no';
		} else {
			$atts['show_attribution'] = '';
		}

		return $this->render_calculator( $atts );
	}

	/**
	 * Build the calculator markup.
	 *
	 * Empty attribute values inherit the saved settings.
	 *
	 * @param array<string,mixed> $atts Attributes.
	 * @return string
	 */
	public function render_calculator( $atts ) {
		$settings = self::get_settings();

		$currency = '' === (string) $atts['currency'] ? $settings['currency'] : self::sanitize_currency( $atts['currency'], $settings['currency'] );
		$industry = '' === (string) $atts['industry'] ? $settings['industry'] : self::sanitize_industry( $atts['industry'], $settings['industry'] );
		$theme    = '' === (string) $atts['theme'] ? $settings['theme'] : self::sanitize_theme( $atts['theme'], $settings['theme'] );
		$height   = '' === (string) $atts['height'] ? $settings['height'] : self::sanitize_height( $atts['height'], $settings['height'] );

		$show_attribution = (bool) $settings['show_attribution'];
		if ( isset( $atts['show_attribution'] ) && '' !== (string) $atts['show_attribution'] ) {
			$explicit = self::sanitize_yes_no( $atts['show_attribution'], null );
			if ( null !== $explicit ) {
				$show_attribution = $explicit;
			}
		}

		$src = add_query_arg(
			array(
				'currency' => $currency,
				'industry' => $industry,
				'theme'    => $theme,
			),
			self::EMBED_URL
		);

		$this->enqueue_frontend_style();

		$classes = 'utopia-value-calc utopia-value-calc--' . $theme;

		$html  = '<div class="' . esc_attr( $classes ) . '">';
		$html .= sprintf(
			'<iframe class="utopia-value-calc__frame" src="%1$s" title="%2$s" width="100%%" height="%3$d" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>',
			esc_url( $src ),
			esc_attr__( 'Utopia Value indicative business valuation calculator', 'utopia-value-calculator' ),
			(int) $height
		);

		if ( $show_attribution ) {
			$html .= sprintf(
				'<p class="utopia-value-calc__attribution"><a href="%1$s" target="_blank" rel="noopener">%2$s</a></p>',
				esc_url( 'https://utopiavalue.co/?utm_source=wordpress&utm_medium=plugin&utm_campaign=uv_wp_attribution' ),
				esc_html__( 'Powered by Utopia Value', 'utopia-value-calculator' )
			);
		}

		$html .= '</div>';

		return $html;
	}
}
