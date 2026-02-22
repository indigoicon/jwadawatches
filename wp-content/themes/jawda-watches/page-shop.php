<?php
/**
 * Shop page template.
 *
 * @package JawdaWatches
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();

$products  = jawda_watches_get_products(12);
$fallbacks = jawda_watches_get_sample_products();
?>

<section class="jw-shop-hero">
	<div class="jw-container">
		<p class="jw-eyebrow"><?php esc_html_e('Shop Jawda', 'jawda-watches'); ?></p>
		<h1><?php esc_html_e('Discover Your Next Signature Watch', 'jawda-watches'); ?></h1>
		<p class="jw-muted">
			<?php esc_html_e('Premium wristwear inspired by modern Arabic elegance. Browse best sellers, new launches, and limited drops.', 'jawda-watches'); ?>
		</p>
		<div class="jw-filter-row">
			<span class="jw-filter-chip"><?php esc_html_e('All', 'jawda-watches'); ?></span>
			<span class="jw-filter-chip"><?php esc_html_e('Classic', 'jawda-watches'); ?></span>
			<span class="jw-filter-chip"><?php esc_html_e('Sport', 'jawda-watches'); ?></span>
			<span class="jw-filter-chip"><?php esc_html_e('Limited', 'jawda-watches'); ?></span>
			<span class="jw-filter-chip"><?php esc_html_e('Best Sellers', 'jawda-watches'); ?></span>
		</div>
	</div>
</section>

<section class="jw-section" style="padding-top: 1rem;">
	<div class="jw-container">
		<div class="jw-product-grid">
			<?php if (!empty($products)) : ?>
				<?php foreach ($products as $product) : ?>
					<?php
					$thumb_url = get_the_post_thumbnail_url($product->get_id(), 'large');
					if (empty($thumb_url)) {
						$thumb_url = 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?auto=format&fit=crop&w=900&q=80';
					}
					?>
					<article class="jw-product-card">
						<?php if ($product->is_on_sale()) : ?>
							<span class="jw-badge"><?php esc_html_e('Sale', 'jawda-watches'); ?></span>
						<?php endif; ?>
						<div class="jw-product-thumb" style="background-image:url('<?php echo esc_url($thumb_url); ?>');"></div>
						<div class="jw-product-content">
							<h3><?php echo esc_html($product->get_name()); ?></h3>
							<p class="jw-price"><?php echo wp_kses_post($product->get_price_html()); ?></p>
							<p class="jw-muted"><?php esc_html_e('Luxury finish, durable case, and dependable movement.', 'jawda-watches'); ?></p>
							<div class="jw-product-actions">
								<a class="jw-btn jw-btn-secondary" href="<?php echo esc_url(get_permalink($product->get_id())); ?>">
									<?php esc_html_e('Details', 'jawda-watches'); ?>
								</a>
								<?php if ($product->is_purchasable() && $product->is_in_stock()) : ?>
									<a class="jw-btn" href="<?php echo esc_url($product->add_to_cart_url()); ?>">
										<?php echo esc_html($product->add_to_cart_text()); ?>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			<?php else : ?>
				<?php foreach ($fallbacks as $item) : ?>
					<article class="jw-product-card">
						<span class="jw-badge"><?php echo esc_html($item['badge']); ?></span>
						<div class="jw-product-thumb" style="background-image:url('<?php echo esc_url($item['image']); ?>');"></div>
						<div class="jw-product-content">
							<h3><?php echo esc_html($item['name']); ?></h3>
							<p class="jw-price"><?php echo esc_html($item['price']); ?></p>
							<p class="jw-muted"><?php echo esc_html($item['description']); ?></p>
							<div class="jw-product-actions">
								<a class="jw-btn jw-btn-secondary" href="#"><?php esc_html_e('Details', 'jawda-watches'); ?></a>
								<a class="jw-btn" href="#"><?php esc_html_e('Add to Cart', 'jawda-watches'); ?></a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
