<?php

defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/footer.php';
if (is_admin()) {
	require_once __DIR__ . '/inc/admin/home.php';
}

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
