<?php
if (!defined('ABSPATH')) {
    exit;
}

class GTryOn_Frontend_TryOn {
    public static function init() {
        add_action('woocommerce_after_single_product_summary', [__CLASS__, 'render_tryon_block'], 12);
    }

    public static function render_tryon_block() {
        global $product;
        if (!$product || 'product' !== get_post_type($product->get_id())) {
            return;
        }
        $enabled = get_post_meta($product->get_id(), '_gtryon_enabled', true);
        $frame_image = get_post_meta($product->get_id(), '_gtryon_frame_image', true);
        $default_scale = (float) get_post_meta($product->get_id(), '_gtryon_default_scale', true);
        if ($enabled !== '1' || empty($frame_image)) {
            return;
        }

        wp_enqueue_style('gtryon-style');
        wp_enqueue_script('gtryon-script');

        $enable_facemesh = 0;
        if (class_exists('GTryOn_Admin_Settings')) {
            $enable_facemesh = (int) GTryOn_Admin_Settings::get_option('enable_facemesh', 0);
        }

        wp_localize_script('gtryon-script', 'GTRYON_DATA', [
            'frameImage' => esc_url($frame_image),
            'defaultScale' => $default_scale > 0 ? $default_scale : 1.0,
            'enableFaceMesh' => $enable_facemesh ? true : false,
        ]);

        echo '<div class="gtryon-container">';
        echo '<h3>' . esc_html__('جرّب النظارة الآن', 'gtryon') . '</h3>';
        echo '<div class="gtryon-stage">';
        echo '  <video class="gtryon-video" playsinline autoplay muted></video>';
        echo '  <canvas class="gtryon-canvas"></canvas>';
        echo '</div>';
        echo '<div class="gtryon-controls">';
        echo '  <label>' . esc_html__('المقياس', 'gtryon') . ' <input type="range" min="0.5" max="3" step="0.01" class="gtryon-scale" value="' . esc_attr($default_scale ? $default_scale : 1.0) . '"></label>';
        echo '  <label>' . esc_html__('الإزاحة الرأسية', 'gtryon') . ' <input type="range" min="-200" max="200" step="1" class="gtryon-offsetY" value="0"></label>';
        echo '</div>';
        echo '</div>';
    }
}

GTryOn_Frontend_TryOn::init();


