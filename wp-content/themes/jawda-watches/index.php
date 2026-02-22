<?php
/**
 * Main template fallback.
 *
 * @package JawdaWatches
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>

<section class="jw-section">
	<div class="jw-container">
		<p class="jw-eyebrow"><?php esc_html_e('Jawda Journal', 'jawda-watches'); ?></p>
		<h1><?php esc_html_e('Latest Updates', 'jawda-watches'); ?></h1>

		<?php if (have_posts()) : ?>
			<div class="jw-panel">
				<?php while (have_posts()) : ?>
					<?php the_post(); ?>
					<article <?php post_class(); ?> style="margin-bottom: 1.4rem;">
						<h2 style="margin-bottom: 0.35rem;">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="jw-muted" style="margin: 0;"><?php the_excerpt(); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<div class="jw-panel">
				<p class="jw-muted"><?php esc_html_e('No content published yet. Add your pages and products from the WordPress admin.', 'jawda-watches'); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
