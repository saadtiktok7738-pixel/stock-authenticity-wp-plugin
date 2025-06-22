<?php
/**
 * Plugin Name: Stock Photo Authenticity widgets
 * Description: Shortcodes that embed the FaceSeek reverse face search and AI / deepfake detector widgets.
 * Version: 0.1.0
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

function stock_authenticity_wp_plugin_ref() {
    $ref = get_option('stock_authenticity_wp_plugin_ref', 'YOURCODE');
    return preg_replace('/[^A-Za-z0-9_-]/', '', (string) $ref);
}

function stock_authenticity_wp_plugin_render($src, $url, $text) {
    $out  = '<script src="' . esc_url($src) . '" data-ref="' . esc_attr(stock_authenticity_wp_plugin_ref()) . '"></script>';
    $out .= '<p style="font:12px/1.4 sans-serif;text-align:center;margin:6px 0">Powered by <a href="' . esc_url($url) . '" target="_blank" rel="noopener">FaceSeek</a> &mdash; ' . $text . '</p>';
    return $out;
}

add_shortcode('face_search_widget', function () {
    return stock_authenticity_wp_plugin_render('https://www.faceseek.online/widget.js', 'https://www.faceseek.online/face-search', 'free reverse face search');
});

add_shortcode('ai_detector_widget', function () {
    return stock_authenticity_wp_plugin_render('https://www.faceseek.online/ai-widget.js', 'https://www.faceseek.online/ai-image-detector', 'free AI &amp; deepfake detector');
});

add_action('admin_init', function () {
    register_setting('stock_authenticity_wp_plugin_group', 'stock_authenticity_wp_plugin_ref', array('type' => 'string', 'sanitize_callback' => 'sanitize_text_field'));
});

add_action('admin_menu', function () {
    add_options_page('FaceSeek widgets', 'FaceSeek widgets', 'manage_options', 'stock_authenticity_wp_plugin', function () {
        ?>
        <div class="wrap">
            <h1>FaceSeek widgets</h1>
            <form method="post" action="options.php">
                <?php settings_fields('stock_authenticity_wp_plugin_group'); ?>
                <p>
                    <label for="stock_authenticity_wp_plugin_ref">Referral code</label><br>
                    <input id="stock_authenticity_wp_plugin_ref" name="stock_authenticity_wp_plugin_ref" type="text" value="<?php echo esc_attr(stock_authenticity_wp_plugin_ref()); ?>">
                </p>
                <p>Use <code>[face_search_widget]</code> or <code>[ai_detector_widget]</code> in any post or page.</p>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    });
});
