<?php
/**
 * Plugin Name: Create2be – Divi Form Enhancements
 * Description: Améliorations visuelles et messages de validation FR/NL/EN des formulaires Divi. Ne modifie pas la validation ni l'envoi.
 * Version: 1.1.0
 * Author: Create2be
 * Author URI: https://create2.be/
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Tested up to: 7.2
 * Update URI: https://github.com/Create2be/create2be-divi-form-enhancements
 * Text Domain: create2be-divi-form-enhancements
 */
if (!defined('ABSPATH')) { exit; }
require_once __DIR__ . '/updates.php';
add_action('wp_enqueue_scripts', static function () {
    // Divi Theme, child themes and standalone Divi Builder.
    $theme = wp_get_theme();
    if (strtolower($theme->get_template()) !== 'divi' && !defined('ET_BUILDER_VERSION') && !function_exists('et_builder_init')) {
        return;
    }
    if (function_exists('et_fb_is_enabled') && et_fb_is_enabled()) { return; }
    // Enqueue on Divi front-end pages: Theme Builder layouts may contain forms
    // outside post_content. CSS is scoped and JS exits if no form exists.
    $url = plugin_dir_url(__FILE__) . 'assets/';
    wp_enqueue_style('c2b-divi-form-enhancements', $url . 'forms.css', array(), '1.1.0');
    wp_enqueue_script('c2b-divi-form-enhancements', $url . 'forms.js', array(), '1.1.0', true);
}, 30);
