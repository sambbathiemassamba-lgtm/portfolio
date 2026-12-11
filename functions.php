<?php
/**
 * Bathie Portfolio — thème WordPress
 */
function bathie_portfolio_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    register_nav_menus(array('primary' => __('Menu principal', 'bathie-portfolio')));
}
add_action('after_setup_theme', 'bathie_portfolio_setup');

function bathie_portfolio_assets() {
    wp_enqueue_style('bathie-portfolio-style', get_template_directory_uri() . '/assets/css/style.css', array(), '1.0.1');
    wp_enqueue_script('bathie-portfolio-script', get_template_directory_uri() . '/assets/js/script.js', array(), '1.0.1', true);
}
add_action('wp_enqueue_scripts', 'bathie_portfolio_assets');

if (!function_exists('bathie_e')) {
    function bathie_e($s): string { return esc_html((string) $s); }
}
if (!function_exists('bathie_u')) {
    function bathie_u($s): string { return esc_url((string) $s); }
}


function bathie_portfolio_data() {
    static $cache = null;

    if ($cache !== null) {
        return $cache;
    }

    $data = require get_template_directory() . '/data.php';

    // CV servi depuis le dossier du thème.
    $data['cv'] = get_template_directory_uri() . '/assets/documents/cv.pdf';

    // Photo servie depuis le dossier du thème.
    if (!empty($data['photo']) && strpos($data['photo'], 'http') !== 0) {
        $data['photo'] = get_template_directory_uri() . '/' . ltrim($data['photo'], '/');
    }

    // Certifications servies depuis le dossier du thème.
    if (!empty($data['certifs'])) {
        foreach ($data['certifs'] as &$certif) {
            if (
                !empty($certif['link']) &&
                strpos($certif['link'], 'http') !== 0
            ) {
                $certif['link'] = get_template_directory_uri() . '/' . ltrim($certif['link'], '/');
            }
        }

        unset($certif);
    }

    $cache = $data;

    return $data;
}

