<?php
/**
 * Theme setup and asset loading.
 *
 * @package JwadaWatches
 */

function jwadawatches_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'jwadawatches' ),
		)
	);
}
add_action( 'after_setup_theme', 'jwadawatches_theme_setup' );

function jwadawatches_enqueue_assets() {
	wp_enqueue_style(
		'jwadawatches-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'jwadawatches_enqueue_assets' );
