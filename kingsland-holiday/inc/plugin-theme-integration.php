<?php
/**
 * Plugin-Theme Integration Controller
 * Ensures theme templates and styles take priority over plugin
 * while maintaining compatibility with plugin features
 */

if (!defined('ABSPATH')) {
    exit;
}

class Kingsland_Plugin_Theme_Integration {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // Early init to override plugin behavior
        add_action('init', array($this, 'init_integration'), 1);
        add_action('wp_enqueue_scripts', array($this, 'manage_assets'), 15);
        add_filter('single_template', array($this, 'force_theme_template'), 20);
        
        // IMPORTANT: Preserve plugin URL structure
        add_action('init', array($this, 'preserve_plugin_urls'), 5);
        
        error_log('🔗 KINGSLAND: Plugin-Theme integration loaded - URLs preserved, templates themed');
    }
    
    /**
     * Preserve plugin URL structure while using theme templates
     */
    public function preserve_plugin_urls() {
        if ($this->is_plugin_active()) {
            // Remove theme's URL structure override
            remove_filter('register_post_type_args', 'kingsland_ensure_packages_url_structure', 10, 2);
            remove_filter('post_type_link', 'kingsland_fix_package_permalinks', 10, 2);
            
            // Preserve plugin's rewrite structure
            add_action('init', array($this, 'ensure_plugin_url_structure'), 99);
            
            error_log('🔗 KINGSLAND: Plugin URLs preserved - theme will not override URL structure');
        }
    }
    
    /**
     * Ensure plugin URL structure is maintained
     */
    public function ensure_plugin_url_structure() {
        // Get the registered post type
        $post_type_object = get_post_type_object('tour_package');
        
        if ($post_type_object && isset($post_type_object->rewrite['slug'])) {
            $current_slug = $post_type_object->rewrite['slug'];
            
            // If theme changed it, restore plugin's structure
            if ($current_slug === 'packages') {
                // Re-register with plugin's URL structure
                global $wp_post_types;
                if (isset($wp_post_types['tour_package'])) {
                    $wp_post_types['tour_package']->rewrite = array('slug' => 'tour-packages');
                    error_log('🔗 KINGSLAND: Restored plugin URL structure: /tour-packages/');
                }
            }
        }
    }
    
    /**
     * Initialize integration
     */
    public function init_integration() {
        if ($this->is_plugin_active()) {
            error_log('🔗 KINGSLAND: Plugin detected, applying theme-priority integration');
            
            // Remove plugin's template override
            $this->disable_plugin_template_override();
            
            // Ensure theme CPT is registered if needed
            $this->ensure_theme_cpt_registration();
            
            // Set theme priority for assets
            add_action('wp_enqueue_scripts', array($this, 'prioritize_theme_assets'), 20);
        }
    }
    
    /**
     * Check if Kingsland plugin is active
     */
    private function is_plugin_active() {
        if (!function_exists('is_plugin_active')) {
            include_once(ABSPATH . 'wp-admin/includes/plugin.php');
        }
        
        $plugin_file = 'kingsland-tour-packages/kingsland-tour-packages.php';
        return function_exists('is_plugin_active') && is_plugin_active($plugin_file);
    }
    
    /**
     * Disable plugin's template override to allow theme template to load
     */
    private function disable_plugin_template_override() {
        // Remove plugin's single_template filter
        if (function_exists('kingsland_load_single_package_template')) {
            remove_filter('single_template', 'kingsland_load_single_package_template');
            error_log('🚫 KINGSLAND: Removed plugin template override - theme template will load');
        }
        
        // Remove plugin's meta box hooks
        if (function_exists('kingsland_add_tour_package_meta_boxes')) {
            remove_action('add_meta_boxes', 'kingsland_add_tour_package_meta_boxes');
            error_log('🚫 KINGSLAND: Removed plugin meta boxes - theme admin takes priority');
        }
        
        // Disable plugin's template redirect if it exists
        remove_action('template_redirect', 'kingsland_template_redirect');
        remove_filter('template_include', 'kingsland_template_include');
        
        // Ensure the theme template loads
        add_filter('single_template', array($this, 'ensure_theme_template'), 25);
        
        // Force theme admin to take priority
        add_action('admin_init', array($this, 'force_theme_admin_priority'), 1);
    }
    
    /**
     * Force theme template to load for tour_package posts
     */
    public function force_theme_template($template) {
        global $post;
        
        if (is_single() && $post && $post->post_type === 'tour_package') {
            $theme_template = get_template_directory() . '/single-tour_package.php';
            
            if (file_exists($theme_template)) {
                error_log('✅ KINGSLAND: Loading theme template: ' . $theme_template);
                return $theme_template;
            }
        }
        
        return $template;
    }
    
    /**
     * Ensure theme template loads
     */
    public function ensure_theme_template($template) {
        return $this->force_theme_template($template);
    }
    
    /**
     * Ensure theme CPT is registered if plugin doesn't register it properly
     */
    private function ensure_theme_cpt_registration() {
        // Check if tour_package post type exists
        if (!post_type_exists('tour_package')) {
            error_log('🔧 KINGSLAND: tour_package CPT not found, registering via theme');
            
            // Register the CPT using theme's method
            if (function_exists('kingsland_register_tour_packages_cpt')) {
                kingsland_register_tour_packages_cpt();
            }
        }
    }
    
    /**
     * Force theme admin interface to take priority
     */
    public function force_theme_admin_priority() {
        // Remove plugin admin hooks
        remove_action('add_meta_boxes', 'kingsland_add_tour_package_meta_boxes');
        remove_action('save_post', 'kingsland_save_tour_package_meta');
        
        // Ensure theme admin hooks are active
        if (class_exists('Kingsland_Theme_Package_Admin')) {
            error_log('✅ KINGSLAND: Theme admin interface active - plugin admin disabled');
        }
    }
    
    /**
     * Manage CSS/JS assets priority
     */
    public function manage_assets() {
        if (is_single() && get_post_type() === 'tour_package') {
            // Dequeue plugin styles that might conflict
            wp_dequeue_style('kingsland-admin-styles');
            wp_dequeue_style('kingsland-widget-style');
            
            // Load theme priority CSS with highest priority
            wp_enqueue_style(
                'kingsland-theme-priority',
                get_template_directory_uri() . '/assets/css/theme-priority.css',
                array(),
                filemtime(get_template_directory() . '/assets/css/theme-priority.css'),
                'all'
            );
            
            // Ensure theme styles load
            wp_enqueue_style(
                'kingsland-theme-package-style',
                get_template_directory_uri() . '/assets/css/package-card.css',
                array('kingsland-theme-priority'),
                filemtime(get_template_directory() . '/assets/css/package-card.css')
            );
            
            wp_enqueue_style(
                'kingsland-theme-holiday-style',
                get_template_directory_uri() . '/assets/css/holiday.css',
                array('kingsland-theme-priority'),
                filemtime(get_template_directory() . '/assets/css/holiday.css')
            );
            
            // Add inline CSS to ensure absolute priority
            wp_add_inline_style('kingsland-theme-priority', '
                /* ABSOLUTE THEME PRIORITY - CANNOT BE OVERRIDDEN */
                body.single-tour_package { font-family: inherit !important; }
                .single-tour_package * { box-sizing: border-box !important; }
            ');
            
            error_log('✅ KINGSLAND: Theme assets prioritized for tour_package page');
        }
    }
    
    /**
     * Prioritize theme assets over plugin assets
     */
    public function prioritize_theme_assets() {
        if (is_single() && get_post_type() === 'tour_package') {
            // Remove plugin styles that might override theme
            wp_deregister_style('kingsland-admin-styles');
            wp_deregister_style('kingsland-widget-style');
            
            // Ensure theme JavaScript loads
            wp_enqueue_script(
                'kingsland-theme-package-js',
                get_template_directory_uri() . '/assets/js/package-page.js',
                array('jquery'),
                filemtime(get_template_directory() . '/assets/js/package-page.js'),
                true
            );
            
            error_log('🎨 KINGSLAND: Theme assets prioritized, plugin assets deregistered');
        }
    }
    
    /**
     * Get plugin status for admin interface
     */
    public function get_plugin_status() {
        return array(
            'is_active' => $this->is_plugin_active(),
            'template_override_disabled' => !has_filter('single_template', 'kingsland_load_single_package_template'),
            'theme_template_forced' => has_filter('single_template', array($this, 'force_theme_template')),
            'integration_active' => true
        );
    }
    
    /**
     * Admin notice about integration
     */
    public function show_integration_notice() {
        if ($this->is_plugin_active() && current_user_can('manage_options')) {
            ?>
            <div class="notice notice-info">
                <p>
                    <strong>🔗 Kingsland Integration Active:</strong> 
                    The theme templates and styles are taking priority over the plugin. 
                    Package data is shared between both systems.
                </p>
            </div>
            <?php
        }
    }
}

// Initialize the integration
Kingsland_Plugin_Theme_Integration::get_instance();

// Add admin notice
add_action('admin_notices', array(Kingsland_Plugin_Theme_Integration::get_instance(), 'show_integration_notice'));
