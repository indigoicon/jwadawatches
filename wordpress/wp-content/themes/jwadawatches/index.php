<?php
/**
 * Main template file.
 *
 * @package JwadaWatches
 */

get_header();
?>

<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<article class="card">
			<h2>
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h2>
			<?php the_excerpt(); ?>
		</article>
	<?php endwhile; ?>
<?php else : ?>
	<article class="card">
		<h2><?php esc_html_e( 'Welcome to your new WordPress site', 'jwadawatches' ); ?></h2>
		<p><?php esc_html_e( 'Create a post or page from the dashboard to start publishing content.', 'jwadawatches' ); ?></p>
	</article>
<?php endif; ?>

<?php
get_footer();
