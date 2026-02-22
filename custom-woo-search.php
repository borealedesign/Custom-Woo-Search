<?php
/**
 * Plugin Name: Custom Woo Search
 * Plugin URI:  https://github.com/borealedesign/Custom-Woo-Search/
 * Description: Widget Elementor per ricerca prodotti WooCommerce con anteprima dropdown personalizzabile.
 * Version:     1.0.0
 * Author:      Boreale Design
 * Author URI:  https://borealedesign.com
 * Text Domain: custom-woo-search
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH'))
    exit;

define('BWS_VERSION', '1.0.0');
define('BWS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('BWS_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Load Elementor widget
 */
add_action('elementor/widgets/register', function ($widgets_manager) {
    require_once BWS_PLUGIN_DIR . 'includes/widget-smart-search.php';
    $widgets_manager->register(new \Boreale\WooSearch\Widget_Smart_Search());
});

/**
 * Register frontend CSS and JS
 */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'custom-woo-search',
        BWS_PLUGIN_URL . 'assets/css/smart-search.css',
        [],
        BWS_VERSION
    );
    wp_enqueue_script(
        'custom-woo-search',
        BWS_PLUGIN_URL . 'assets/js/smart-search.js',
        ['jquery'],
        BWS_VERSION,
        true
    );
    wp_localize_script('custom-woo-search', 'BWS_Ajax', [
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('bws_search_nonce'),
    ]);
});

/**
 * AJAX Endpoint – search products, categories, tags
 */
add_action('wp_ajax_bws_live_search', 'bws_live_search_handler');
add_action('wp_ajax_nopriv_bws_live_search', 'bws_live_search_handler');

function bws_live_search_handler()
{
    check_ajax_referer('bws_search_nonce', 'nonce');

    $term = sanitize_text_field(wp_unslash($_POST['term'] ?? ''));
    $settings = isset($_POST['settings']) ? (array) $_POST['settings'] : [];

    $search_products = !empty($settings['search_products']) && $settings['search_products'] === 'yes';
    $search_categories = !empty($settings['search_categories']) && $settings['search_categories'] === 'yes';
    $search_tags = !empty($settings['search_tags']) && $settings['search_tags'] === 'yes';
    $max_results = isset($settings['max_results']) ? absint($settings['max_results']) : 4;

    if (strlen($term) < 3) {
        wp_send_json_success([]);
    }

    $results = [];
    $remaining = $max_results;

    // ── Products ──────────────────────────────────────────────────
    if ($search_products && $remaining > 0) {
        $query = new WP_Query([
            'post_type' => 'product',
            'post_status' => 'publish',
            's' => $term,
            'posts_per_page' => $remaining,
            'fields' => 'ids',
        ]);
        foreach ($query->posts as $pid) {
            $product = wc_get_product($pid);
            if (!$product)
                continue;
            $results[] = [
                'type' => 'product',
                'label' => $product->get_name(),
                'url' => get_permalink($pid),
                'thumb' => get_the_post_thumbnail_url($pid, 'thumbnail') ?: wc_placeholder_img_src('thumbnail'),
                'price' => $product->get_price_html(),
            ];
            $remaining--;
        }
    }

    // ── Categories ─────────────────────────────────────────────────
    if ($search_categories && $remaining > 0) {
        $cats = get_terms([
            'taxonomy' => 'product_cat',
            'search' => $term,
            'hide_empty' => true,
            'number' => $remaining,
        ]);
        if (!is_wp_error($cats)) {
            foreach ($cats as $cat) {
                $results[] = [
                    'type' => 'category',
                    'label' => $cat->name,
                    'url' => get_term_link($cat),
                    'thumb' => '',
                    'price' => '',
                ];
                $remaining--;
            }
        }
    }

    // ── Tags ───────────────────────────────────────────────────────
    if ($search_tags && $remaining > 0) {
        $tags = get_terms([
            'taxonomy' => 'product_tag',
            'search' => $term,
            'hide_empty' => true,
            'number' => $remaining,
        ]);
        if (!is_wp_error($tags)) {
            foreach ($tags as $tag) {
                $results[] = [
                    'type' => 'tag',
                    'label' => $tag->name,
                    'url' => get_term_link($tag),
                    'thumb' => '',
                    'price' => '',
                ];
                $remaining--;
            }
        }
    }

    wp_send_json_success($results);
}
