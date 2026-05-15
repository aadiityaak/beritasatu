<?php

defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
	$theme = wp_get_theme();
	$version = $theme->get('Version');

	wp_enqueue_style(
		'beritasatu-child',
		get_stylesheet_uri(),
		array('wsbase-styles'),
		$version
	);
}, 20);
