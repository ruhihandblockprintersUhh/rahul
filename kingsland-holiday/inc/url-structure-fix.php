<?php
/**
 * URL Structure Fix for Tour Packages
 * Ensures consistent URL patterns between plugin and theme
 * 
 * This file fixes the plugin vs theme URL structure conflict
 * Plugin was using /tour-packages/ but theme expects /packages/
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Force consistent URL structure
 */
function kingsland_fix_url_structure() {
    // Ensure we flush rewrite rules if URL structure changes
    $current_structure = get_option('kingsland_url_structure_version', '');
    $expected_structure = 'packages_v1.0';
    
    if ($current_structure !== $expected_structure) {
        // Force flush rewrite rules
        add_action('init', function() {
            flush_rewrite_rules();
        }, 999);
        
        // Update the version
        update_option('kingsland_url_structure_version', $expected_structure);
        
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('🔄 Kingsland: URL structure updated to /packages/ - rewrite rules flushed');
        }
    }
}
add_action('after_switch_theme', 'kingsland_fix_url_structure');
add_action('init', 'kingsland_fix_url_structure', 5);

/**
 * Only ensure URL structure if plugin is NOT active
 * Let plugin handle URLs when it's active
 */
function kingsland_ensure_packages_url_structure($args, $post_type) {
    if ($post_type === 'tour_package') {
        // Check if plugin is active
        if (!function_exists('kingsland_register_tour_packages') && 
            !class_exists('Kingsland_Tour_Packages_Plugin')) {
            // Plugin not active, use theme URL structure
            $args['rewrite'] = array('slug' => 'packages');
        }
        // If plugin is active, don't override its URL structure
    }
    return $args;
}
add_filter('register_post_type_args', 'kingsland_ensure_packages_url_structure', 10, 2);

/**
 * Fix package permalinks in templates - preserve plugin URLs
 */
function kingsland_fix_package_permalinks($permalink, $post) {
    if ($post->post_type === 'tour_package') {
        // Only fix URLs if plugin is not active
        if (!function_exists('kingsland_register_tour_packages') && 
            !class_exists('Kingsland_Tour_Packages_Plugin')) {
            // Plugin not active, ensure theme URL structure
            $permalink = str_replace('/tour-packages/', '/packages/', $permalink);
        }
        // If plugin is active, preserve its URL structure
    }
    return $permalink;
}
add_filter('post_type_link', 'kingsland_fix_package_permalinks', 10, 2);

/**
 * Redirect old tour-packages URLs to new packages URLs
 */
function kingsland_redirect_old_package_urls() {
    if (is_404()) {
        $request_uri = $_SERVER['REQUEST_URI'];
        
        // Check if this is an old tour-packages URL
        if (strpos($request_uri, '/tour-packages/') !== false) {
            $new_url = str_replace('/tour-packages/', '/packages/', $request_uri);
            wp_redirect(home_url($new_url), 301);
            exit;
        }
    }
}
add_action('template_redirect', 'kingsland_redirect_old_package_urls');
