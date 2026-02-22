<?php
/**
 * Jawda Watches theme functions.
 *
 * @package JawdaWatches
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Theme setup.
 */
function jawda_watches_setup() {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support(
		'html5',
		array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support('woocommerce');

	register_nav_menus(
		array(
			'primary' => __('Primary Menu', 'jawda-watches'),
		)
	);
}
add_action('after_setup_theme', 'jawda_watches_setup');

/**
 * Enqueue front-end assets.
 */
function jawda_watches_enqueue_assets() {
	$theme = wp_get_theme();

	wp_enqueue_style(
		'jawda-watches-style',
		get_stylesheet_uri(),
		array(),
		$theme->get('Version')
	);

	wp_enqueue_script(
		'jawda-watches-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		$theme->get('Version'),
		true
	);
}
add_action('wp_enqueue_scripts', 'jawda_watches_enqueue_assets');

/**
 * Fallback menu when no menu is assigned.
 */
function jawda_watches_fallback_menu() {
	$items = array(
		array(
			'label' => __('Home', 'jawda-watches'),
			'url'   => home_url('/'),
		),
		array(
			'label' => __('Shop', 'jawda-watches'),
			'url'   => jawda_watches_get_shop_url(),
		),
		array(
			'label' => __('Collections', 'jawda-watches'),
			'url'   => home_url('/#collections'),
		),
		array(
			'label' => __('About', 'jawda-watches'),
			'url'   => home_url('/#about'),
		),
		array(
			'label' => __('Contact', 'jawda-watches'),
			'url'   => home_url('/#contact'),
		),
	);

	echo '<ul class="jw-menu">';
	foreach ($items as $item) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url($item['url']),
			esc_html($item['label'])
		);
	}
	echo '</ul>';
}

/**
 * Get shop URL.
 *
 * @return string
 */
function jawda_watches_get_shop_url() {
	if (class_exists('WooCommerce') && function_exists('wc_get_page_permalink')) {
		$shop_url = wc_get_page_permalink('shop');
		if (!empty($shop_url)) {
			return $shop_url;
		}
	}

	return home_url('/shop');
}

/**
 * Retrieve featured products.
 *
 * @param int $limit Product limit.
 * @return array
 */
function jawda_watches_get_products($limit = 6) {
	if (class_exists('WooCommerce') && function_exists('wc_get_products')) {
		return wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => $limit,
				'orderby' => 'date',
				'order'   => 'DESC',
			)
		);
	}

	return array();
}

/**
 * Sample products displayed before WooCommerce products are available.
 *
 * @return array
 */
function jawda_watches_get_sample_products() {
	return array(
		array(
			'name'        => __('Jawda Chrono Noir', 'jawda-watches'),
			'price'       => '$389',
			'description' => __('Polished black steel case with premium leather strap.', 'jawda-watches'),
			'image'       => 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?auto=format&fit=crop&w=900&q=80',
			'badge'       => __('Best Seller', 'jawda-watches'),
		),
		array(
			'name'        => __('Jawda Aurelia Gold', 'jawda-watches'),
			'price'       => '$459',
			'description' => __('Elegant gold-tone profile built for statement styling.', 'jawda-watches'),
			'image'       => 'https://images.unsplash.com/photo-1434056886845-dac89ffe9b56?auto=format&fit=crop&w=900&q=80',
			'badge'       => __('New Arrival', 'jawda-watches'),
		),
		array(
			'name'        => __('Jawda Horizon Blue', 'jawda-watches'),
			'price'       => '$349',
			'description' => __('Deep blue dial with luminous hands and sapphire glass.', 'jawda-watches'),
			'image'       => 'https://images.unsplash.com/photo-1547996160-81dfa63595aa?auto=format&fit=crop&w=900&q=80',
			'badge'       => __('Limited', 'jawda-watches'),
		),
		array(
			'name'        => __('Jawda Urban Silver', 'jawda-watches'),
			'price'       => '$299',
			'description' => __('Minimal silver design for everyday precision and comfort.', 'jawda-watches'),
			'image'       => 'https://images.unsplash.com/photo-1612817159949-195b6eb9e31a?auto=format&fit=crop&w=900&q=80',
			'badge'       => __('Classic', 'jawda-watches'),
		),
		array(
			'name'        => __('Jawda Desert Rose', 'jawda-watches'),
			'price'       => '$429',
			'description' => __('Rose-gold detailing crafted for modern luxury looks.', 'jawda-watches'),
			'image'       => 'https://images.unsplash.com/photo-1508057198894-247b23fe5ade?auto=format&fit=crop&w=900&q=80',
			'badge'       => __('Premium', 'jawda-watches'),
		),
		array(
			'name'        => __('Jawda Navigator GMT', 'jawda-watches'),
			'price'       => '$519',
			'description' => __('Travel-ready GMT movement with refined matte bezel.', 'jawda-watches'),
			'image'       => 'https://images.unsplash.com/photo-1522312346375-d1a52e2b99b3?auto=format&fit=crop&w=900&q=80',
			'badge'       => __('Collector', 'jawda-watches'),
		),
	);
}
