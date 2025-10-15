<?php
if (!defined('ABSPATH')) { exit; }
get_header('');
?>
<main class="site-main woocommerce">
	<header class="archive-header" style="padding:16px 0;border-bottom:1px solid #eee;">
		<h1 class="archive-title"><?php woocommerce_page_title(); ?></h1>
	</header>
	<div class="products-archive" style="padding:16px 0;">
		<?php if (woocommerce_product_loop()) { ?>
			<?php woocommerce_product_loop_start(); ?>
				<?php while (have_posts()) { the_post(); ?>
					<?php wc_get_template_part('content', 'product'); ?>
				<?php } ?>
			<?php woocommerce_product_loop_end(); ?>
			<?php do_action('woocommerce_after_shop_loop'); ?>
		<?php } else { ?>
			<?php do_action('woocommerce_no_products_found'); ?>
		<?php } ?>
	</div>
</main>
<?php get_footer(''); ?>
