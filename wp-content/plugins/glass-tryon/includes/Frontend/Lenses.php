<?php
if (!defined('ABSPATH')) {
    exit;
}

class GTryOn_Frontend_Lenses {
    public static function init() {
        add_action('woocommerce_before_add_to_cart_button', [__CLASS__, 'render_lens_options']);
        add_filter('woocommerce_add_cart_item_data', [__CLASS__, 'add_cart_item_data'], 10, 3);
        add_filter('woocommerce_get_item_data', [__CLASS__, 'display_cart_item_data'], 10, 2);
        add_action('woocommerce_before_calculate_totals', [__CLASS__, 'adjust_cart_item_price'], 10);
    }

    public static function get_prices(){
        if (class_exists('GTryOn_Admin_Settings')){
            return [
                'clear' => 0,
                'bluecut' => floatval(GTryOn_Admin_Settings::get_option('price_bluecut', 80)),
                'photochromic' => floatval(GTryOn_Admin_Settings::get_option('price_photochromic', 150)),
            ];
        }
        return ['clear'=>0,'bluecut'=>80,'photochromic'=>150];
    }

    public static function render_lens_options() {
        global $product;
        if (!$product) { return; }
        $enabled = get_post_meta($product->get_id(), '_gtryon_enabled', true);
        if ($enabled !== '1') { return; }

        $prices = self::get_prices();
        $lens_types = [
            'clear' => ['label' => __('شفافة', 'gtryon'), 'price' => $prices['clear']],
            'bluecut' => ['label' => __('بلوكت', 'gtryon'), 'price' => $prices['bluecut']],
            'photochromic' => ['label' => __('فوتوكروميك', 'gtryon'), 'price' => $prices['photochromic']],
        ];

        echo '<div class="gtryon-lenses">';
        echo '<h4>' . esc_html__('اختر العدسات', 'gtryon') . '</h4>';
        echo '<select name="gtryon_lens_type" class="gtryon-lens-type">';
        foreach ($lens_types as $key => $opt) {
            echo '<option value="' . esc_attr($key) . '" data-price="' . esc_attr($opt['price']) . '">' . esc_html($opt['label']) . '</option>';
        }
        echo '</select>';
        echo '</div>';
    }

    public static function add_cart_item_data($cart_item_data, $product_id, $variation_id) {
        if (isset($_POST['gtryon_lens_type'])) {
            $cart_item_data['gtryon_lens_type'] = sanitize_text_field(wp_unslash($_POST['gtryon_lens_type']));
        }
        return $cart_item_data;
    }

    public static function display_cart_item_data($item_data, $cart_item) {
        if (isset($cart_item['gtryon_lens_type'])) {
            $labels = [
                'clear' => __('شفافة', 'gtryon'),
                'bluecut' => __('بلوكت', 'gtryon'),
                'photochromic' => __('فوتوكروميك', 'gtryon'),
            ];
            $item_data[] = [
                'name' => __('العدسات', 'gtryon'),
                'value' => $labels[$cart_item['gtryon_lens_type']] ?? $cart_item['gtryon_lens_type'],
            ];
        }
        return $item_data;
    }

    public static function adjust_cart_item_price($cart) {
        if (is_admin() && !defined('DOING_AJAX')) {
            return;
        }
        if (empty($cart->get_cart())) {
            return;
        }
        $prices = self::get_prices();
        foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
            if (!isset($cart_item['gtryon_lens_type'])) { continue; }
            $type = $cart_item['gtryon_lens_type'];
            $extra = isset($prices[$type]) ? floatval($prices[$type]) : 0;
            if ($extra > 0) {
                $product = $cart_item['data'];
                $base_price = (float) $product->get_price('edit');
                $product->set_price($base_price + $extra);
            }
        }
    }
}

GTryOn_Frontend_Lenses::init();


