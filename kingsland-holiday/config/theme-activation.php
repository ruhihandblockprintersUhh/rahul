<?php
// Theme activation logic

// Hook into after_switch_theme to run activation code
add_action('after_switch_theme', 'kingsland_theme_activate');

function kingsland_theme_activate() {
    // Set default options if not already set
    if (get_option('kingsland_theme_activated') !== 'yes') {
        update_option('kingsland_theme_option', 'default_value');
        update_option('kingsland_theme_activated', 'yes');
    }

    // Flush WordPress object cache after theme activation
    if (function_exists('wp_cache_flush')) {
        wp_cache_flush();
    }

    // Regenerate theme CSS by flushing rewrite rules and cache busting
    if (function_exists('flush_rewrite_rules')) {
        flush_rewrite_rules();
    }

    // Update theme version option to force CSS reload (cache busting)
    $theme = wp_get_theme();
    update_option('kingsland_theme_version', $theme->get('Version') . '-' . time());
}
