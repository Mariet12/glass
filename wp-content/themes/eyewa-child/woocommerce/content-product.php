<?php
if (!defined('ABSPATH')) { exit; }

global $product;
if (empty($product) || !$product->is_visible()) { return; }
?>
<li <?php wc_product_class('eyewa-card', $product); ?> style="list-style:none;">
	<a href="<?php the_permalink(); ?>" class="woocommerce-LoopProduct-link woocommerce-loop-product__link" style="display:block;text-decoration:none;">
		<?php do_action('woocommerce_before_shop_loop_item_title'); // image ?>
		<h2 class="woocommerce-loop-product__title" style="font-size:1rem;line-height:1.4;margin:8px 0;"><?php the_title(); ?></h2>
	</a>
	<?php do_action('woocommerce_after_shop_loop_item_title'); // price, rating ?>
	<div class="eyewa-card-actions" style="margin-top:8px;display:flex;gap:8px;">
		<?php woocommerce_template_loop_add_to_cart(); ?>
	</div>
</li>
