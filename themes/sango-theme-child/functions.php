<?php
/**
 * SANGO Child Theme (pochizo) functions and definitions.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue child theme stylesheet after SANGO parent styles.
 */
add_action('wp_enqueue_scripts', function () {
    $style_path = get_stylesheet_directory() . '/style.css';
    $version    = file_exists($style_path) ? (string) filemtime($style_path) : '1.0.0';

    wp_enqueue_style(
        'pochizo-child-style',
        get_stylesheet_uri(),
        ['sng-stylesheet', 'sng-option'],
        $version
    );
}, 100);
