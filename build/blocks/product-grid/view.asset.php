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
	'version' => '85632f6f06b33141ccc5',
	'type' => 'module'
);
