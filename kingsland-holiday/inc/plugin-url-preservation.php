<?php
/**
 * Plugin URL + Theme Template Integration
 * This ensures plugin URLs are preserved while theme templates are used
 * 
 * Solution: Plugin URLs (/tour-packages/) + Theme Templates
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Plugin URL Preservation Controller
 */
class Kingsland_Plugin_URL_Preservation {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // High priority hooks to preserve plugin URLs
        add_action('init', array($this, 'preserve_plugin_urls'), 1);
        add_filter('single_template', array($this, 'use_theme_template'), 99);
        add_filter('archive_template', array($this, 'use_theme_archive'), 99);
        
        error_log('🔗 KINGSLAND: Plugin URL Preservation - Plugin URLs + Theme Templates');
    }
    
    /**
     * Preserve plugin URL structure
     */
    public function preserve_plugin_urls() {
        if ($this->is_plugin_active()) {
            // Remove all theme URL modification functions
            $this->remove_theme_url_overrides();
            
            // Ensure plugin CPT registration takes priority
            add_action('init', array($this, 'ensure_plugin_cpt_priority'), 5);
            
            error_log('✅ KINGSLAND: Plugin URLs preserved - theme will use plugin URL structure');
        }
    }
    
    /**
     * Remove theme URL override functions
     */
    private function remove_theme_url_overrides() {
        // Remove URL structure fix functions
        remove_filter('register_post_type_args', 'kingsland_ensure_packages_url_structure', 10, 2);
        remove_filter('post_type_link', 'kingsland_fix_package_permalinks', 10, 2);
        remove_action('template_redirect', 'kingsland_redirect_old_package_urls');
        
        // Remove theme CPT registration (let plugin handle it)
        remove_action('init', 'kingsland_register_post_types');
        remove_action('init', 'kingsland_theme_register_tour_packages');
        
        // Remove URL structure fix loading
        $this->disable_url_structure_fix();
        
        error_log('🚫 KINGSLAND: Removed theme URL overrides - plugin URLs preserved');
    }
    
    /**
     * Disable URL structure fix functionality
     */
    private function disable_url_structure_fix() {
        // Remove the URL fix hooks
        remove_action('after_switch_theme', 'kingsland_fix_url_structure');
        remove_action('init', 'kingsland_fix_url_structure', 5);
        
        error_log('🚫 KINGSLAND: URL structure fix disabled - plugin handles URLs');
    }
    
    /**
     * Ensure plugin CPT takes priority
     */
    public function ensure_plugin_cpt_priority() {
        // Check if plugin has registered the CPT
        if (post_type_exists('tour_package')) {
            $post_type_object = get_post_type_object('tour_package');
            
            if ($post_type_object && isset($post_type_object->rewrite['slug'])) {
                $slug = $post_type_object->rewrite['slug'];
                error_log("✅ KINGSLAND: Tour package URLs using plugin structure: /$slug/");
                
                // Verify it's the plugin's structure
                if ($slug === 'tour-packages') {
                    error_log('✅ KINGSLAND: Correct plugin URL structure confirmed');
                } else {
                    error_log("⚠️ KINGSLAND: Unexpected URL structure: /$slug/ (expected /tour-packages/)");
                }
            }
        }
    }
    
    /**
     * Use theme template for single tour packages
     */
    public function use_theme_template($template) {
        global $post;
        
        if (is_single() && $post && $post->post_type === 'tour_package') {
            $theme_template = get_template_directory() . '/single-tour_package.php';
            
            if (file_exists($theme_template)) {
                // Remove plugin's template override
                remove_filter('single_template', 'kingsland_load_single_package_template');
                
                error_log('🎨 KINGSLAND: Using theme template with plugin URLs: single-tour_package.php');
                return $theme_template;
            }
        }
        
        return $template;
    }
    
    /**
     * Use theme archive template
     */
    public function use_theme_archive($template) {
        if (is_post_type_archive('tour_package')) {
            $theme_template = get_template_directory() . '/archive-tour_package.php';
            
            if (file_exists($theme_template)) {
                error_log('🎨 KINGSLAND: Using theme archive with plugin URLs: archive-tour_package.php');
                return $theme_template;
            }
        }
        
        return $template;
    }
    
    /**
     * Check if plugin is active
     */
    private function is_plugin_active() {
        // Check for plugin functions
        return function_exists('kingsland_register_tour_packages') || 
               class_exists('Kingsland_Tour_Packages_Plugin') ||
               (function_exists('is_plugin_active') && 
                is_plugin_active('kingsland-tour-packages/kingsland-tour-packages.php'));
    }
    
    /**
     * Admin notice for URL preservation
     */
    public function show_url_preservation_notice() {
        if ($this->is_plugin_active() && current_user_can('manage_options')) {
            echo '<div class="notice notice-success is-dismissible">';
            echo '<p><strong>🔗 Kingsland Integration:</strong> Plugin URLs preserved (/tour-packages/) with theme templates active.</p>';
            echo '</div>';
        }
    }
}

// Initialize if plugin is active
add_action('plugins_loaded', function() {
    if (function_exists('kingsland_register_tour_packages')) {
        Kingsland_Plugin_URL_Preservation::get_instance();
        
        // Add admin notice
        add_action('admin_notices', array(
            Kingsland_Plugin_URL_Preservation::get_instance(), 
            'show_url_preservation_notice'
        ));
    }
}, 1);
