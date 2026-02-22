<?php
/**
 * Theme footer.
 *
 * @package JawdaWatches
 */

if (!defined('ABSPATH')) {
	exit;
}
?>
</main>

<footer id="contact" class="jw-site-footer">
	<div class="jw-container jw-footer-inner">
		<div>
			<div class="jw-brand">Jawda <em>Watches</em></div>
			<p class="jw-muted">
				<?php esc_html_e('Precision-crafted watches inspired by timeless Arabic elegance.', 'jawda-watches'); ?>
			</p>
		</div>

		<div class="jw-footer-links">
			<a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'jawda-watches'); ?></a>
			<a href="<?php echo esc_url(jawda_watches_get_shop_url()); ?>"><?php esc_html_e('Shop', 'jawda-watches'); ?></a>
			<a href="<?php echo esc_url(home_url('/#collections')); ?>"><?php esc_html_e('Collections', 'jawda-watches'); ?></a>
			<a href="<?php echo esc_url(home_url('/#about')); ?>"><?php esc_html_e('About', 'jawda-watches'); ?></a>
		</div>
	</div>

	<div class="jw-container" style="padding-bottom: 1.4rem;">
		<span class="jw-muted">&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php esc_html_e('Jawda Watches. All rights reserved.', 'jawda-watches'); ?></span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
