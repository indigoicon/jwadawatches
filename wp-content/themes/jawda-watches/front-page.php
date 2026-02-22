<?php
/**
 * Front page template.
 *
 * @package JawdaWatches
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();

$shop_url  = jawda_watches_get_shop_url();
$products  = jawda_watches_get_products(6);
$fallbacks = jawda_watches_get_sample_products();
?>

<section class="jw-hero">
	<div class="jw-container jw-hero-grid">
		<div>
			<p class="jw-eyebrow"><?php esc_html_e('Jawda Watches', 'jawda-watches'); ?></p>
			<h1><?php esc_html_e('Luxury Timepieces for Everyday Prestige', 'jawda-watches'); ?></h1>
			<p>
				<?php esc_html_e('Build your signature look with premium watches inspired by timeless craftsmanship and modern design. Jawda delivers statement pieces for work, travel, and special occasions.', 'jawda-watches'); ?>
			</p>
			<div class="jw-hero-actions">
				<a class="jw-btn" href="<?php echo esc_url($shop_url); ?>"><?php esc_html_e('Shop Collection', 'jawda-watches'); ?></a>
				<a class="jw-btn jw-btn-secondary" href="<?php echo esc_url(home_url('/#about')); ?>"><?php esc_html_e('Our Story', 'jawda-watches'); ?></a>
			</div>
		</div>

		<div class="jw-hero-card">
			<img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?auto=format&fit=crop&w=1400&q=80" alt="<?php esc_attr_e('Jawda luxury watch', 'jawda-watches'); ?>">
			<div class="jw-hero-meta">
				<div>
					<strong>50m</strong>
					<span class="jw-muted"><?php esc_html_e('Water Resistance', 'jawda-watches'); ?></span>
				</div>
				<div>
					<strong>316L</strong>
					<span class="jw-muted"><?php esc_html_e('Stainless Steel', 'jawda-watches'); ?></span>
				</div>
				<div>
					<strong>2-Year</strong>
					<span class="jw-muted"><?php esc_html_e('Warranty Included', 'jawda-watches'); ?></span>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="collections" class="jw-section">
	<div class="jw-container">
		<div class="jw-section-heading">
			<div>
				<p class="jw-eyebrow"><?php esc_html_e('Collections', 'jawda-watches'); ?></p>
				<h2><?php esc_html_e('Choose Your Jawda Style', 'jawda-watches'); ?></h2>
			</div>
			<a href="<?php echo esc_url($shop_url); ?>" class="jw-btn jw-btn-secondary"><?php esc_html_e('View All', 'jawda-watches'); ?></a>
		</div>

		<div class="jw-collection-grid">
			<article class="jw-collection-card">
				<div class="jw-collection-image" style="background-image:url('https://images.unsplash.com/photo-1612817159949-195b6eb9e31a?auto=format&fit=crop&w=1100&q=80');"></div>
				<div class="jw-collection-content">
					<h3><?php esc_html_e('Classic Series', 'jawda-watches'); ?></h3>
					<p class="jw-muted"><?php esc_html_e('Clean, minimal faces crafted for formal elegance.', 'jawda-watches'); ?></p>
				</div>
			</article>
			<article class="jw-collection-card">
				<div class="jw-collection-image" style="background-image:url('https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?auto=format&fit=crop&w=1100&q=80');"></div>
				<div class="jw-collection-content">
					<h3><?php esc_html_e('Sport Series', 'jawda-watches'); ?></h3>
					<p class="jw-muted"><?php esc_html_e('Built for movement with durable cases and bold dials.', 'jawda-watches'); ?></p>
				</div>
			</article>
			<article class="jw-collection-card">
				<div class="jw-collection-image" style="background-image:url('https://images.unsplash.com/photo-1508057198894-247b23fe5ade?auto=format&fit=crop&w=1100&q=80');"></div>
				<div class="jw-collection-content">
					<h3><?php esc_html_e('Limited Edition', 'jawda-watches'); ?></h3>
					<p class="jw-muted"><?php esc_html_e('Premium finishes for collectors and watch enthusiasts.', 'jawda-watches'); ?></p>
				</div>
			</article>
		</div>
	</div>
</section>

<section class="jw-section">
	<div class="jw-container">
		<div class="jw-section-heading">
			<div>
				<p class="jw-eyebrow"><?php esc_html_e('Featured Pieces', 'jawda-watches'); ?></p>
				<h2><?php esc_html_e('Top Picks from Jawda Watches', 'jawda-watches'); ?></h2>
			</div>
		</div>

		<div class="jw-product-grid">
			<?php if (!empty($products)) : ?>
				<?php foreach ($products as $product) : ?>
					<?php
					$thumb_url = get_the_post_thumbnail_url($product->get_id(), 'large');
					if (empty($thumb_url)) {
						$thumb_url = 'https://images.unsplash.com/photo-1522312346375-d1a52e2b99b3?auto=format&fit=crop&w=900&q=80';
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
							<p class="jw-muted"><?php esc_html_e('Precision-crafted watch case with premium movement.', 'jawda-watches'); ?></p>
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
				<?php foreach (array_slice($fallbacks, 0, 6) as $item) : ?>
					<article class="jw-product-card">
						<span class="jw-badge"><?php echo esc_html($item['badge']); ?></span>
						<div class="jw-product-thumb" style="background-image:url('<?php echo esc_url($item['image']); ?>');"></div>
						<div class="jw-product-content">
							<h3><?php echo esc_html($item['name']); ?></h3>
							<p class="jw-price"><?php echo esc_html($item['price']); ?></p>
							<p class="jw-muted"><?php echo esc_html($item['description']); ?></p>
							<div class="jw-product-actions">
								<a class="jw-btn jw-btn-secondary" href="<?php echo esc_url($shop_url); ?>"><?php esc_html_e('View', 'jawda-watches'); ?></a>
								<a class="jw-btn" href="<?php echo esc_url($shop_url); ?>"><?php esc_html_e('Shop Now', 'jawda-watches'); ?></a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="jw-section" id="about">
	<div class="jw-container jw-about-grid">
		<div class="jw-panel">
			<p class="jw-eyebrow"><?php esc_html_e('Our Promise', 'jawda-watches'); ?></p>
			<h2><?php esc_html_e('Designed for Confidence. Built to Last.', 'jawda-watches'); ?></h2>
			<p class="jw-muted">
				<?php esc_html_e('Jawda Watches blends modern engineering and refined design for customers who value reliability and elevated style. Every piece is quality-tested and delivered in premium packaging.', 'jawda-watches'); ?>
			</p>
			<div class="jw-promise-grid">
				<div class="jw-promise-item">
					<h3><?php esc_html_e('Fast Delivery', 'jawda-watches'); ?></h3>
					<p class="jw-muted"><?php esc_html_e('Dispatched quickly across UAE and GCC.', 'jawda-watches'); ?></p>
				</div>
				<div class="jw-promise-item">
					<h3><?php esc_html_e('Easy Returns', 'jawda-watches'); ?></h3>
					<p class="jw-muted"><?php esc_html_e('Straightforward return support if needed.', 'jawda-watches'); ?></p>
				</div>
				<div class="jw-promise-item">
					<h3><?php esc_html_e('Secure Checkout', 'jawda-watches'); ?></h3>
					<p class="jw-muted"><?php esc_html_e('Trusted payment methods for peace of mind.', 'jawda-watches'); ?></p>
				</div>
				<div class="jw-promise-item">
					<h3><?php esc_html_e('Dedicated Support', 'jawda-watches'); ?></h3>
					<p class="jw-muted"><?php esc_html_e('Help from the Jawda team whenever required.', 'jawda-watches'); ?></p>
				</div>
			</div>
		</div>

		<div class="jw-panel">
			<p class="jw-eyebrow"><?php esc_html_e('Customer Voice', 'jawda-watches'); ?></p>
			<p class="jw-quote">
				"<?php esc_html_e('The finish quality and fit are incredible. Jawda feels far more premium than watches in the same price range.', 'jawda-watches'); ?>"
			</p>
			<p class="jw-muted">- <?php esc_html_e('Ahmed R.', 'jawda-watches'); ?></p>
		</div>
	</div>
</section>

<section class="jw-section">
	<div class="jw-container">
		<div class="jw-newsletter">
			<p class="jw-eyebrow"><?php esc_html_e('Join the Club', 'jawda-watches'); ?></p>
			<h2><?php esc_html_e('Get launches and exclusive Jawda offers first', 'jawda-watches'); ?></h2>
			<p class="jw-muted"><?php esc_html_e('Subscribe to receive early access to limited collections and seasonal discounts.', 'jawda-watches'); ?></p>
			<form class="jw-newsletter-form" method="post" action="#">
				<input type="email" placeholder="<?php esc_attr_e('Enter your email', 'jawda-watches'); ?>" aria-label="<?php esc_attr_e('Email address', 'jawda-watches'); ?>">
				<button type="submit" class="jw-btn"><?php esc_html_e('Subscribe', 'jawda-watches'); ?></button>
			</form>
		</div>
	</div>
</section>

<?php
get_footer();
