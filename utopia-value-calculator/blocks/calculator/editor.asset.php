<?php
/**
 * Script dependencies and version for the block editor script.
 * Hand-written because the editor script has no build step.
 *
 * @package Utopia_Value_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'dependencies' => array(
		'wp-blocks',
		'wp-block-editor',
		'wp-components',
		'wp-element',
		'wp-i18n',
	),
	'version'      => '1.0.0',
);
