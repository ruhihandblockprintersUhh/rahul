<?php
/**
 * Smart URL Controller for Tour Packages
 * 
 * INTELLIGENT URL HANDLING:
 * - Existing packages (created via plugin) → Plugin URLs (/tour-packages/)
 * - New packages (created via theme) → Theme URLs (/packages/)
 * - Maintains data compatibility between plugin and theme
 * 
 * @package Kingsland_Holiday
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class Kingsland_Smart_URL_Controller {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Initialize URL handling
        add_action('init', array($this, 'init_smart_url_handling'), 1);
        add_filter('post_type_link', array($this, 'smart_package_permalink'), 10, 2);
        add_action('template_redirect', array($this, 'handle_url_redirects'));
        
        // Admin notice for URL status
        add_action('admin_notices', array($this, 'show_url_status_notice'));
        
        error_log('🧠 KINGSLAND: Smart URL Controller initialized');
    }
    
    /**
     * Initialize smart URL handling system
     */
    public function init_smart_url_handling() {
        if ($this->is_plugin_active()) {
            // Plugin is active - handle hybrid URLs
            $this->setup_hybrid_url_system();
        } else {
            // Plugin not active - use theme URLs only
            $this->setup_theme_url_system();
        }
    }
    
    /**
     * Setup hybrid URL system (plugin + theme URLs)
     */
    private function setup_hybrid_url_system() {
        // Enable dual URL support
        add_rewrite_rule(
            '^tour-packages/([^/]+)/?$',
            'index.php?tour_package=$matches[1]',
            'top'
        );
        
        add_rewrite_rule(
            '^packages/([^/]+)/?$',
            'index.php?tour_package=$matches[1]',
            'top'
        );
        
        add_rewrite_rule(
            '^tour-packages/?$',
            'index.php?post_type=tour_package',
            'top'
        );
        
        add_rewrite_rule(
            '^packages/?$',
            'index.php?post_type=tour_package',
            'top'
        );
        
        error_log('✅ KINGSLAND: Hybrid URL system enabled - both /tour-packages/ and /packages/ work');
    }
    
    /**
     * Setup theme-only URL system
     */
    private function setup_theme_url_system() {
        // Only theme URLs when plugin is not active
        add_rewrite_rule(
            '^packages/([^/]+)/?$',
            'index.php?tour_package=$matches[1]',
            'top'
        );
        
        add_rewrite_rule(
            '^packages/?$',
            'index.php?post_type=tour_package',
            'top'
        );
        
        error_log('✅ KINGSLAND: Theme URL system enabled - /packages/ only');
    }
    
    /**
     * Smart permalink generation based on package source
     */
    public function smart_package_permalink($permalink, $post) {
        if ($post->post_type !== 'tour_package') {
            return $permalink;
        }
        
        // Determine package source
        $package_source = $this->get_package_source($post->ID);
        
        if ($package_source === 'plugin') {
            // Plugin-created package → Plugin URL
            $permalink = home_url('/tour-packages/' . $post->post_name . '/');
        } else {
            // Theme-created package → Theme URL
            $permalink = home_url('/packages/' . $post->post_name . '/');
        }
        
        return $permalink;
    }
    
    /**
     * Determine if package was created via plugin or theme
     */
    public function get_package_source($post_id) {
        // Check for plugin-specific meta keys
        $plugin_meta_keys = array(
            '_kingsland_plugin_created',
            'kingsland_plugin_version',
            'plugin_gallery_ids',
            'plugin_pricing_data'
        );
        
        foreach ($plugin_meta_keys as $meta_key) {
            if (get_post_meta($post_id, $meta_key, true)) {
                return 'plugin';
            }
        }
        
        // Check post creation date vs plugin installation
        $plugin_install_date = get_option('kingsland_plugin_install_date', '');
        if ($plugin_install_date) {
            $post_date = get_post_field('post_date', $post_id);
            if (strtotime($post_date) < strtotime($plugin_install_date)) {
                return 'theme';
            }
        }
        
        // Check for theme-specific meta patterns
        $theme_meta_keys = array(
            'theme_created',
            'package_offers',
            'offer_banner_img'
        );
        
        foreach ($theme_meta_keys as $meta_key) {
            if (get_post_meta($post_id, $meta_key, true)) {
                return 'theme';
            }
        }
        
        // Default determination based on current context
        if ($this->is_plugin_active()) {
            // If plugin is active, assume new packages are plugin-created
            return 'plugin';
        } else {
            // If plugin is not active, assume theme-created
            return 'theme';
        }
    }
    
    /**
     * Handle URL redirects for compatibility
     */
    public function handle_url_redirects() {
        $request = $_SERVER['REQUEST_URI'];
        
        // Handle old URL patterns
        if (strpos($request, '/tour-packages/') !== false && !$this->is_plugin_active()) {
            // Redirect old plugin URLs to theme URLs when plugin is not active
            $new_url = str_replace('/tour-packages/', '/packages/', $request);
            wp_redirect(home_url($new_url), 301);
            exit;
        }
    }
    
    /**
     * Mark packages as plugin-created when created via plugin
     */
    public function mark_plugin_package($post_id) {
        if ($this->is_plugin_active()) {
            update_post_meta($post_id, '_kingsland_plugin_created', '1');
            update_post_meta($post_id, 'kingsland_plugin_version', '1.0.1');
            error_log("✅ KINGSLAND: Package {$post_id} marked as plugin-created");
        }
    }
    
    /**
     * Mark packages as theme-created when created via theme
     */
    public function mark_theme_package($post_id) {
        if (!$this->is_plugin_active()) {
            update_post_meta($post_id, '_kingsland_theme_created', '1');
            update_post_meta($post_id, 'theme_created', current_time('mysql'));
            error_log("✅ KINGSLAND: Package {$post_id} marked as theme-created");
        }
    }
    
    /**
     * Check if plugin is active
     */
    private function is_plugin_active() {
        if (!function_exists('is_plugin_active')) {
            include_once(ABSPATH . 'wp-admin/includes/plugin.php');
        }
        
        return function_exists('is_plugin_active') && 
               is_plugin_active('kingsland-tour-packages/kingsland-tour-packages.php');
    }
    
    /**
     * Show URL status notice in admin
     */
    public function show_url_status_notice() {
        $screen = get_current_screen();
        
        if ($screen && ($screen->post_type === 'tour_package' || $screen->id === 'dashboard')) {
            $plugin_active = $this->is_plugin_active();
            
            echo '<div class="notice notice-info is-dismissible">';
            echo '<p><strong>🔗 Kingsland URL System:</strong> ';
            
            if ($plugin_active) {
                echo 'Hybrid Mode - Plugin packages use <code>/tour-packages/</code>, Theme packages use <code>/packages/</code>';
            } else {
                echo 'Theme Mode - All packages use <code>/packages/</code>';
            }
            
            echo '</p></div>';
        }
    }
    
    /**
     * Get package statistics
     */
    public function get_package_stats() {
        $all_packages = get_posts(array(
            'post_type' => 'tour_package',
            'posts_per_page' => -1,
            'post_status' => 'any'
        ));
        
        $plugin_count = 0;
        $theme_count = 0;
        
        foreach ($all_packages as $package) {
            if ($this->get_package_source($package->ID) === 'plugin') {
                $plugin_count++;
            } else {
                $theme_count++;
            }
        }
        
        return array(
            'total' => count($all_packages),
            'plugin_created' => $plugin_count,
            'theme_created' => $theme_count
        );
    }
    
    /**
     * Flush rewrite rules for URL changes
     */
    public function flush_rewrite_rules() {
        flush_rewrite_rules();
        error_log('🔄 KINGSLAND: Rewrite rules flushed for smart URL system');
    }
}

// Initialize the smart URL controller
add_action('plugins_loaded', function() {
    Kingsland_Smart_URL_Controller::get_instance();
}, 1);

// Hook into package creation to mark source
add_action('save_post_tour_package', function($post_id) {
    if (wp_is_post_revision($post_id)) {
        return;
    }
    
    $controller = Kingsland_Smart_URL_Controller::get_instance();
    
    // Check if this is a new post
    if (get_post_status($post_id) === 'auto-draft') {
        return;
    }
    
    // Mark based on current context
    if (is_admin() && isset($_POST['action']) && $_POST['action'] === 'editpost') {
        if (function_exists('is_plugin_active') && 
            is_plugin_active('kingsland-tour-packages/kingsland-tour-packages.php')) {
            $controller->mark_plugin_package($post_id);
        } else {
            $controller->mark_theme_package($post_id);
        }
    }
});
