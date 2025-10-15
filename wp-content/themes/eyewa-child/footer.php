<?php
if (!defined('ABSPATH')) { exit; }
?>
	</div><!-- #content -->
	<footer class="site-footer" style="border-top:1px solid #eee;background:#fff;">
		<div class="footer-widgets" style="display:grid;gap:16px;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));padding:24px 16px;">
			<?php if (is_active_sidebar('footer-1')) dynamic_sidebar('footer-1'); ?>
			<?php if (is_active_sidebar('footer-2')) dynamic_sidebar('footer-2'); ?>
			<?php if (is_active_sidebar('footer-3')) dynamic_sidebar('footer-3'); ?>
		</div>
		<div class="site-info" style="text-align:center;padding:12px;color:#666;">
			<?php echo esc_html(get_bloginfo('name')); ?> — <?php echo date('Y'); ?>
		</div>
	</footer>
	<?php wp_footer(); ?>
</body>
</html>
