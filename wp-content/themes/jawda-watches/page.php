<?php
/**
 * Generic page template.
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
		<?php while (have_posts()) : ?>
			<?php the_post(); ?>
			<article class="jw-panel">
				<h1><?php the_title(); ?></h1>
				<div class="jw-muted">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</section>

<?php
get_footer();
