<?php
if (!defined('ABSPATH')) { exit; }

class GTryOn_Frontend_Prescription {
	public static function init(){
		add_action('woocommerce_before_add_to_cart_button', [__CLASS__, 'render_fields'], 20);
		add_filter('woocommerce_add_cart_item_data', [__CLASS__, 'add_cart_item_data'], 10, 3);
		add_filter('woocommerce_get_item_data', [__CLASS__, 'display_cart_item_data'], 10, 2);
		add_action('woocommerce_checkout_create_order_line_item', [__CLASS__, 'save_to_order_items'], 10, 4);
	}

	public static function render_fields(){
		global $product; if (!$product) return;
		$enabled = get_post_meta($product->get_id(), '_gtryon_enabled', true);
		if ($enabled !== '1') return;
		echo '<div class="gtryon-rx">';
		echo '<h4>'.esc_html__('الوصفة الطبية للعدسات (اختياري)', 'gtryon').'</h4>';
		echo '<div class="gtryon-rx-grid">';
		self::field('od_sph', __('OD SPH', 'gtryon'));
		self::field('od_cyl', __('OD CYL', 'gtryon'));
		self::field('od_axis', __('OD AXIS', 'gtryon'));
		self::field('os_sph', __('OS SPH', 'gtryon'));
		self::field('os_cyl', __('OS CYL', 'gtryon'));
		self::field('os_axis', __('OS AXIS', 'gtryon'));
		self::field('pd', __('PD', 'gtryon'));
		echo '</div>';
		echo '</div>';
	}

	private static function field($name, $label){
		echo '<p><label>'.esc_html($label).' <input type="text" name="gtryon_rx['.esc_attr($name).']" pattern="[-+]?\d+(\.\d+)?" /></label></p>';
	}

	public static function add_cart_item_data($cart_item_data, $product_id, $variation_id){
		if (!empty($_POST['gtryon_rx']) && is_array($_POST['gtryon_rx'])){
			$rx = array_map('sanitize_text_field', wp_unslash($_POST['gtryon_rx']));
			$cart_item_data['gtryon_rx'] = $rx;
		}
		return $cart_item_data;
	}

	public static function display_cart_item_data($item_data, $cart_item){
		if (isset($cart_item['gtryon_rx']) && is_array($cart_item['gtryon_rx'])){
			$item_data[] = [
				'name' => __('الوصفة الطبية', 'gtryon'),
				'value' => self::rx_to_string($cart_item['gtryon_rx'])
			];
		}
		return $item_data;
	}

	public static function save_to_order_items($item, $cart_item_key, $values, $order){
		if (isset($values['gtryon_rx'])){
			$item->add_meta_data('Prescription', self::rx_to_string($values['gtryon_rx']), true);
		}
		if (isset($values['gtryon_lens_type'])){
			$item->add_meta_data('Lens Type', sanitize_text_field($values['gtryon_lens_type']), true);
		}
	}

	private static function rx_to_string($rx){
		$parts = [];
		foreach (['od_sph','od_cyl','od_axis','os_sph','os_cyl','os_axis','pd'] as $k){
			if (!empty($rx[$k])){ $parts[] = $k.': '.$rx[$k]; }
		}
		return implode(' | ', $parts);
	}
}

GTryOn_Frontend_Prescription::init();
