<?php
/**
 * Site footer template.
 *
 * @package JwadaWatches
 */
?>
</main>
<footer class="site-footer">
	<p>
		&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
		<?php bloginfo( 'name' ); ?>.
		<?php esc_html_e( 'Built with WordPress.', 'jwadawatches' ); ?>
	</p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
