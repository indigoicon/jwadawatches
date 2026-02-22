<?php
/**
 * Front page template.
 *
 * @package JwadaWatches
 */

get_header();
?>

<section class="hero">
	<h1><?php esc_html_e( 'Timeless Watches for Every Moment', 'jwadawatches' ); ?></h1>
	<p>
		<?php esc_html_e( 'Welcome to JwadaWatches. This starter homepage gives you a clean structure you can customize with your own products, photos, and copy in the WordPress admin.', 'jwadawatches' ); ?>
	</p>
	<a class="button" href="<?php echo esc_url( admin_url() ); ?>">
		<?php esc_html_e( 'Open Dashboard', 'jwadawatches' ); ?>
	</a>
</section>

<section>
	<h2><?php esc_html_e( 'Featured Collections', 'jwadawatches' ); ?></h2>
	<div class="grid">
		<article class="card">
			<h3><?php esc_html_e( 'Classic Leather', 'jwadawatches' ); ?></h3>
			<p><?php esc_html_e( 'Elegant pieces designed for everyday sophistication.', 'jwadawatches' ); ?></p>
		</article>
		<article class="card">
			<h3><?php esc_html_e( 'Modern Steel', 'jwadawatches' ); ?></h3>
			<p><?php esc_html_e( 'Minimal and durable watch styles with bold finishes.', 'jwadawatches' ); ?></p>
		</article>
		<article class="card">
			<h3><?php esc_html_e( 'Sport Edition', 'jwadawatches' ); ?></h3>
			<p><?php esc_html_e( 'Performance focused designs built for active lifestyles.', 'jwadawatches' ); ?></p>
		</article>
	</div>
</section>

<?php
get_footer();
