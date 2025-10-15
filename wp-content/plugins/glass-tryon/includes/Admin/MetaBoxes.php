<?php
if (!defined('ABSPATH')) {
    exit;
}

class GTryOn_Admin_MetaBoxes {
    public static function init() {
        add_action('add_meta_boxes', [__CLASS__, 'add_meta_box']);
        add_action('save_post_product', [__CLASS__, 'save_meta'], 10, 2);
        add_action('admin_enqueue_scripts', [__CLASS__, 'admin_assets']);
    }

    public static function admin_assets($hook) {
        if ($hook !== 'post.php' && $hook !== 'post-new.php') {
            return;
        }
        // لإتاحة اختيار الصورة من مكتبة الوسائط
        wp_enqueue_media();
    }

    public static function add_meta_box() {
        add_meta_box(
            'gtryon_meta',
            __('تجربة النظارات والعدسات', 'gtryon'),
            [__CLASS__, 'render_meta_box'],
            'product',
            'normal',
            'default'
        );
    }

    public static function render_meta_box($post) {
        wp_nonce_field('gtryon_meta_nonce', 'gtryon_meta_nonce_field');

        $enabled = get_post_meta($post->ID, '_gtryon_enabled', true);
        $frame_image = get_post_meta($post->ID, '_gtryon_frame_image', true);
        $default_scale = get_post_meta($post->ID, '_gtryon_default_scale', true);

        if ($default_scale === '') {
            $default_scale = '1.0';
        }

        echo '<p><label><input type="checkbox" name="gtryon_enabled" value="1" ' . checked('1', $enabled, false) . '> ' . esc_html__('تفعيل تجربة النظارات لهذا المنتج', 'gtryon') . '</label></p>';

        echo '<p><label>' . esc_html__('رابط صورة الإطار الشفافة (PNG)', 'gtryon') . '</label><br />';
        echo '<input type="text" name="gtryon_frame_image" id="gtryon_frame_image" value="' . esc_attr($frame_image) . '" style="width:70%" /> ';
        echo '<button class="button" id="gtryon_select_image">' . esc_html__('اختيار من الوسائط', 'gtryon') . '</button></p>';

        echo '<p><label>' . esc_html__('مقياس افتراضي للإطار', 'gtryon') . '</label><br />';
        echo '<input type="number" step="0.01" min="0.1" max="5" name="gtryon_default_scale" value="' . esc_attr($default_scale) . '" /></p>';

        ?>
        <script type="text/javascript">
        (function($){
            $(function(){
                var frameField = $('#gtryon_frame_image');
                $('#gtryon_select_image').on('click', function(e){
                    e.preventDefault();
                    var frame;
                    if (frame) { frame.open(); return; }
                    frame = wp.media({
                        title: '<?php echo esc_js(__('اختر صورة الإطار', 'gtryon')); ?>',
                        button: { text: '<?php echo esc_js(__('تعيين', 'gtryon')); ?>' },
                        multiple: false
                    });
                    frame.on('select', function(){
                        var attachment = frame.state().get('selection').first().toJSON();
                        frameField.val(attachment.url);
                    });
                    frame.open();
                });
            });
        })(jQuery);
        </script>
        <?php
    }

    public static function save_meta($post_id, $post) {
        if (!isset($_POST['gtryon_meta_nonce_field']) || !wp_verify_nonce($_POST['gtryon_meta_nonce_field'], 'gtryon_meta_nonce')) {
            return;
        }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        $enabled = isset($_POST['gtryon_enabled']) ? '1' : '0';
        $frame_image = isset($_POST['gtryon_frame_image']) ? esc_url_raw($_POST['gtryon_frame_image']) : '';
        $default_scale = isset($_POST['gtryon_default_scale']) ? sanitize_text_field($_POST['gtryon_default_scale']) : '1.0';

        update_post_meta($post_id, '_gtryon_enabled', $enabled);
        update_post_meta($post_id, '_gtryon_frame_image', $frame_image);
        update_post_meta($post_id, '_gtryon_default_scale', $default_scale);
    }
}

GTryOn_Admin_MetaBoxes::init();


