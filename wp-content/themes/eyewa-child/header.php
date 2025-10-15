<?php
if (!defined('ABSPATH')) { exit; }
?><!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo('charset'); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<div class="header-inner" style="display:flex;align-items:center;justify-content:space-between;gap:16px;padding:12px 16px;">
		<div class="header-left" style="display:flex;align-items:center;gap:12px;">
			<button class="menu-toggle" aria-label="القائمة" style="display:none;">☰</button>
			<div class="site-branding">
				<?php if (function_exists('the_custom_logo') && has_custom_logo()) { the_custom_logo(); } else { ?>
					<a href="<?php echo esc_url(home_url('/')); ?>" class="site-title"><?php bloginfo('name'); ?></a>
				<?php } ?>
			</div>
		</div>
		<nav class="primary-nav" aria-label="التنقل الرئيسي">
			<?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'menu']); ?>
		</nav>
		<div class="header-right" style="display:flex;align-items:center;gap:12px;">
			<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
				<input type="search" class="search-field" placeholder="ابحثي..." value="<?php echo get_search_query(); ?>" name="s" />
			</form>
			<?php if (class_exists('WooCommerce')) { ?>
				<a class="header-cart" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="السلة">
					<span class="cart-count"><?php echo WC()->cart ? intval(WC()->cart->get_cart_contents_count()) : 0; ?></span>
				</a>
			<?php } ?>
		</div>
	</div>
</header>
<div id="content" class="site-content">
