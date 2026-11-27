<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
return array(
	'dependencies' => array(
		'@wordpress/interactivity',
		array(
			'id' => '@wordpress/interactivity-router',
			'import' => 'dynamic'
		)
	),
	'version' => 'df45a09c8e0e624916ae',
	'type' => 'module'
);
