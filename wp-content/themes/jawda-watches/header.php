<?php
/**
 * Theme header.
 *
 * @package JawdaWatches
 */

if (!defined('ABSPATH')) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="jw-announcement">
	<?php esc_html_e('Free shipping across UAE + 2-year international warranty', 'jawda-watches'); ?>
</div>

<header class="jw-site-header">
	<div class="jw-container jw-header-inner">
		<a class="jw-logo" href="<?php echo esc_url(home_url('/')); ?>">
			<?php if (has_custom_logo()) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="jw-brand">Jawda <em>Watches</em></span>
			<?php endif; ?>
		</a>

		<button class="jw-nav-toggle" aria-label="<?php esc_attr_e('Open menu', 'jawda-watches'); ?>" aria-expanded="false" aria-controls="jw-main-nav">
			<span></span>
		</button>

		<nav id="jw-main-nav" class="jw-main-nav" aria-label="<?php esc_attr_e('Primary menu', 'jawda-watches'); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'jw-menu',
					'fallback_cb'    => 'jawda_watches_fallback_menu',
				)
			);
			?>
		</nav>

		<a class="jw-header-cta" href="<?php echo esc_url(jawda_watches_get_shop_url()); ?>">
			<?php esc_html_e('Shop Now', 'jawda-watches'); ?>
		</a>
	</div>
</header>

<main class="jw-main-content">
