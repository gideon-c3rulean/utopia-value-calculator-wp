/**
 * Utopia Value Calculator block editor script.
 *
 * Human-readable source. No build step is required.
 * Uses the WordPress global APIs: wp.blocks, wp.blockEditor, wp.components,
 * wp.element and wp.i18n.
 */
( function ( blocks, blockEditor, components, element, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var RangeControl = components.RangeControl;
	var ToggleControl = components.ToggleControl;

	var CURRENCIES = [
		'USD', 'EUR', 'GBP', 'AUD', 'NZD', 'CAD', 'SGD', 'HKD', 'JPY', 'CNY',
		'INR', 'AED', 'SAR', 'ZAR', 'NGN', 'KES', 'BRL', 'MXN', 'ARS', 'CLP',
		'COP', 'CHF', 'SEK', 'NOK', 'DKK', 'PLN', 'CZK', 'HUF', 'TRY', 'ILS',
		'THB', 'MYR', 'IDR', 'PHP', 'VND', 'KRW', 'TWD', 'PKR', 'BDT', 'EGP',
		'MAD', 'GHS', 'TZS', 'UGX', 'RON', 'BGN', 'HRK', 'ISK', 'QAR', 'KWD',
		'OMR', 'BHD'
	];

	var INDUSTRIES = [
		{ value: 'software', label: __( 'Software / SaaS', 'utopia-value-calculator' ) },
		{ value: 'ecommerce', label: __( 'E-commerce', 'utopia-value-calculator' ) },
		{ value: 'professional_services', label: __( 'Professional services', 'utopia-value-calculator' ) },
		{ value: 'healthcare', label: __( 'Healthcare & medical', 'utopia-value-calculator' ) },
		{ value: 'manufacturing', label: __( 'Manufacturing', 'utopia-value-calculator' ) },
		{ value: 'construction', label: __( 'Construction & trades', 'utopia-value-calculator' ) },
		{ value: 'retail', label: __( 'Retail', 'utopia-value-calculator' ) },
		{ value: 'hospitality', label: __( 'Hospitality & food', 'utopia-value-calculator' ) },
		{ value: 'logistics', label: __( 'Transport & logistics', 'utopia-value-calculator' ) },
		{ value: 'agriculture', label: __( 'Agriculture', 'utopia-value-calculator' ) },
		{ value: 'real_estate', label: __( 'Real estate services', 'utopia-value-calculator' ) },
		{ value: 'education', label: __( 'Education & training', 'utopia-value-calculator' ) },
		{ value: 'media', label: __( 'Media & marketing', 'utopia-value-calculator' ) },
		{ value: 'financial_services', label: __( 'Financial services', 'utopia-value-calculator' ) },
		{ value: 'other', label: __( 'Other', 'utopia-value-calculator' ) }
	];

	var SITE_DEFAULT = { value: '', label: __( 'Use site default', 'utopia-value-calculator' ) };

	function currencyOptions() {
		return [ SITE_DEFAULT ].concat(
			CURRENCIES.map( function ( code ) {
				return { value: code, label: code };
			} )
		);
	}

	function industryLabel( value ) {
		for ( var i = 0; i < INDUSTRIES.length; i++ ) {
			if ( INDUSTRIES[ i ].value === value ) {
				return INDUSTRIES[ i ].label;
			}
		}
		return '';
	}

	function Edit( props ) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var blockProps = useBlockProps( { className: 'utopia-value-calc-editor' } );

		var summary = [
			attributes.currency || __( 'site default currency', 'utopia-value-calculator' ),
			attributes.industry ? industryLabel( attributes.industry ) : __( 'site default industry', 'utopia-value-calculator' ),
			attributes.theme ? attributes.theme : __( 'site default theme', 'utopia-value-calculator' ),
			attributes.height ? attributes.height + 'px' : __( 'site default height', 'utopia-value-calculator' )
		].join( ' · ' );

		var inspector = el(
			InspectorControls,
			null,
			el(
				PanelBody,
				{ title: __( 'Calculator settings', 'utopia-value-calculator' ), initialOpen: true },
				el( SelectControl, {
					label: __( 'Currency', 'utopia-value-calculator' ),
					value: attributes.currency || '',
					options: currencyOptions(),
					onChange: function ( value ) {
						setAttributes( { currency: value } );
					}
				} ),
				el( SelectControl, {
					label: __( 'Industry', 'utopia-value-calculator' ),
					value: attributes.industry || '',
					options: [ SITE_DEFAULT ].concat( INDUSTRIES ),
					onChange: function ( value ) {
						setAttributes( { industry: value } );
					}
				} ),
				el( SelectControl, {
					label: __( 'Theme', 'utopia-value-calculator' ),
					value: attributes.theme || '',
					options: [
						SITE_DEFAULT,
						{ value: 'light', label: __( 'Light', 'utopia-value-calculator' ) },
						{ value: 'dark', label: __( 'Dark', 'utopia-value-calculator' ) }
					],
					onChange: function ( value ) {
						setAttributes( { theme: value } );
					}
				} ),
				el( RangeControl, {
					label: __( 'Height (pixels)', 'utopia-value-calculator' ),
					value: attributes.height,
					min: 400,
					max: 1600,
					step: 10,
					allowReset: true,
					onChange: function ( value ) {
						setAttributes( { height: typeof value === 'number' ? value : undefined } );
					}
				} ),
				el( ToggleControl, {
					label: __( 'Show "Powered by Utopia Value" link', 'utopia-value-calculator' ),
					help: __( 'Optional. When unchanged, the setting under Settings → Utopia Value applies (off by default).', 'utopia-value-calculator' ),
					checked: attributes.showAttribution === true,
					onChange: function ( value ) {
						setAttributes( { showAttribution: !! value } );
					}
				} )
			)
		);

		var preview = el(
			'div',
			blockProps,
			el(
				'div',
				{ className: 'utopia-value-calc-editor__preview' },
				el( 'strong', { className: 'utopia-value-calc-editor__title' }, __( 'Utopia Value Calculator', 'utopia-value-calculator' ) ),
				el( 'span', { className: 'utopia-value-calc-editor__summary' }, summary ),
				el(
					'span',
					{ className: 'utopia-value-calc-editor__note' },
					__( 'The interactive calculator from utopiavalue.co is shown here on the published page.', 'utopia-value-calculator' )
				)
			)
		);

		return el( element.Fragment, null, inspector, preview );
	}

	blocks.registerBlockType( 'utopia-value/calculator', {
		edit: Edit,
		save: function () {
			// Rendered on the server by the plugin's render_callback.
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n );
