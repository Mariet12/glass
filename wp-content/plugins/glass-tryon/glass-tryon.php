<?php
/**
 * Plugin Name: Glass Try-On & Lens Selection
 * Description: تجربة نظارات 2D مع اختيار العدسات لووكومرس.
 * Version: 0.1.0
 * Author: Project Team
 * License: GPLv2 or later
 * Text Domain: gtryon
 */

if (!defined('ABSPATH')) {
	exit;
}

define('GTRYON_VERSION', '0.1.0');
define('GTRYON_PLUGIN_FILE', __FILE__);
define('GTRYON_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GTRYON_PLUGIN_URL', plugin_dir_url(__FILE__));

register_activation_hook(__FILE__, function () {
	if (!class_exists('WooCommerce')) {
		deactivate_plugins(plugin_basename(__FILE__));
		wp_die(__('هذه الإضافة تتطلب تفعيل WooCommerce أولاً.', 'gtryon'));
	}
});

add_action('init', function () {
	load_plugin_textdomain('gtryon', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

// تضمين الملفات (الإعدادات أولاً)
require_once GTRYON_PLUGIN_DIR . 'includes/Admin/Settings.php';
require_once GTRYON_PLUGIN_DIR . 'includes/Admin/MetaBoxes.php';
require_once GTRYON_PLUGIN_DIR . 'includes/Frontend/TryOn.php';
require_once GTRYON_PLUGIN_DIR . 'includes/Frontend/Lenses.php';
require_once GTRYON_PLUGIN_DIR . 'includes/Frontend/Prescription.php';

// تسجيل الأصول للاستخدام في صفحة المنتج
add_action('wp_enqueue_scripts', function () {
	if (!function_exists('is_product') || !is_product()) {
		return;
	}
	wp_register_style('gtryon-style', GTRYON_PLUGIN_URL . 'assets/css/tryon.css', [], GTRYON_VERSION);
	wp_register_script('gtryon-script', GTRYON_PLUGIN_URL . 'assets/js/tryon.js', [], GTRYON_VERSION, true);
});


