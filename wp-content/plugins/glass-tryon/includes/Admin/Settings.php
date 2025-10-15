<?php
if (!defined('ABSPATH')) { exit; }

class GTryOn_Admin_Settings {
	public static function init(){
		add_action('admin_menu', [__CLASS__, 'add_menu']);
		add_action('admin_init', [__CLASS__, 'register_settings']);
	}

	public static function add_menu(){
		add_submenu_page(
			'woocommerce',
			__('إعدادات تجربة النظارات', 'gtryon'),
			__('تجربة النظارات', 'gtryon'),
			'manage_woocommerce',
			'gtryon-settings',
			[__CLASS__, 'render_page']
		);
	}

	public static function register_settings(){
		register_setting('gtryon_options_group', 'gtryon_options', [
			'sanitize_callback' => [__CLASS__, 'sanitize_options']
		]);

		add_settings_section('gtryon_prices', __('تسعير العدسات', 'gtryon'), '__return_false', 'gtryon-settings');
		add_settings_field('price_bluecut', __('سعر إضافة بلوكت (SAR)', 'gtryon'), [__CLASS__, 'field_price_bluecut'], 'gtryon-settings', 'gtryon_prices');
		add_settings_field('price_photochromic', __('سعر إضافة فوتوكروميك (SAR)', 'gtryon'), [__CLASS__, 'field_price_photochromic'], 'gtryon-settings', 'gtryon_prices');

		add_settings_section('gtryon_features', __('الميزات', 'gtryon'), '__return_false', 'gtryon-settings');
		add_settings_field('enable_facemesh', __('تفعيل FaceMesh (تجريبي)', 'gtryon'), [__CLASS__, 'field_enable_facemesh'], 'gtryon-settings', 'gtryon_features');
	}

	public static function sanitize_options($opts){
		$opts = is_array($opts) ? $opts : [];
		$opts['price_bluecut'] = isset($opts['price_bluecut']) ? floatval($opts['price_bluecut']) : 0;
		$opts['price_photochromic'] = isset($opts['price_photochromic']) ? floatval($opts['price_photochromic']) : 0;
		$opts['enable_facemesh'] = !empty($opts['enable_facemesh']) ? 1 : 0;
		return $opts;
	}

	public static function get_option($key, $default = 0){
		$opts = get_option('gtryon_options', []);
		return isset($opts[$key]) ? $opts[$key] : $default;
	}

	public static function field_price_bluecut(){
		$value = esc_attr(self::get_option('price_bluecut', 80));
		echo '<input type="number" step="0.01" name="gtryon_options[price_bluecut]" value="'.$value.'" />';
	}

	public static function field_price_photochromic(){
		$value = esc_attr(self::get_option('price_photochromic', 150));
		echo '<input type="number" step="0.01" name="gtryon_options[price_photochromic]" value="'.$value.'" />';
	}

	public static function field_enable_facemesh(){
		$checked = self::get_option('enable_facemesh', 0) ? 'checked' : '';
		echo '<label><input type="checkbox" name="gtryon_options[enable_facemesh]" value="1" '.$checked.'> ' . esc_html__('تفعيل تحسين الموضع عبر FaceMesh', 'gtryon') . '</label>';
	}

	public static function render_page(){
		echo '<div class="wrap"><h1>'.esc_html__('إعدادات تجربة النظارات', 'gtryon').'</h1>';
		echo '<form method="post" action="options.php">';
		settings_fields('gtryon_options_group');
		do_settings_sections('gtryon-settings');
		submit_button();
		echo '</form></div>';
	}
}

GTryOn_Admin_Settings::init();
