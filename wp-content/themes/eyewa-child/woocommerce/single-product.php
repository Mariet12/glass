<?php
if (!defined('ABSPATH')) { exit; }
get_header('');
?>
<main class="site-main woocommerce">
	<?php while (have_posts()) { the_post(); ?>
		<div id="product-<?php the_ID(); ?>" <?php wc_product_class('single-product', get_the_ID()); ?>>
			<div class="product-top" style="display:grid;grid-template-columns:1.1fr 0.9fr;gap:24px;align-items:start;">
				<div class="images">
					<?php do_action('woocommerce_before_single_product_summary'); ?>
				</div>
				<div class="summary entry-summary">
					<?php the_title('<h1 class="product_title entry-title">','</h1>'); ?>
					<?php do_action('woocommerce_single_product_summary'); ?>
				</div>
			</div>
			<div class="tryon-area" style="margin-top:20px;">
				<?php // Block injected by plugin under summary via hook ?>
				<?php do_action('woocommerce_after_single_product_summary'); ?>
			</div>
			<?php do_action('woocommerce_after_single_product'); ?>
		</div>
	<?php } ?>
</main>
<?php get_footer(''); ?>
