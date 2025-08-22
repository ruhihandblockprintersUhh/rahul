<?php
/**
 * Template Priority Controller
 * Ensures theme templates are used while preserving plugin URL structure
 * 
 * Key Feature: Plugin URLs + Theme Templates
 */

if (!defined('ABSPATH')) {
    exit;
}

class Kingsland_Template_Priority_Controller {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        // High priority template override
        add_filter('single_template', array($this, 'force_theme_template'), 99);
        add_filter('archive_template', array($this, 'force_theme_archive'), 99);
        add_filter('taxonomy_template', array($this, 'force_theme_taxonomy'), 99);
        
        // Preserve plugin functionality
        add_action('init', array($this, 'preserve_plugin_features'), 1);
        
        error_log('🎨 KINGSLAND: Template Priority Controller - Theme templates with plugin URLs');
    }
    
    /**
     * Force theme template for single tour packages
     */
    public function force_theme_template($template) {
        global $post;
        
        if (is_single() && $post && $post->post_type === 'tour_package') {
            $theme_template = get_template_directory() . '/single-tour_package.php';
            
            if (file_exists($theme_template)) {
                error_log('🎨 KINGSLAND: Loading theme template: single-tour_package.php');
                return $theme_template;
            }
        }
        
        return $template;
    }
    
    /**
     * Force theme archive template
     */
    public function force_theme_archive($template) {
        if (is_post_type_archive('tour_package')) {
            $theme_template = get_template_directory() . '/archive-tour_package.php';
            
            if (file_exists($theme_template)) {
                error_log('🎨 KINGSLAND: Loading theme archive: archive-tour_package.php');
                return $theme_template;
            }
        }
        
        return $template;
    }
    
    /**
     * Force theme taxonomy template
     */
    public function force_theme_taxonomy($template) {
        if (is_tax('destination')) {
            $theme_template = get_template_directory() . '/taxonomy-destination.php';
            
            if (file_exists($theme_template)) {
                error_log('🎨 KINGSLAND: Loading theme taxonomy: taxonomy-destination.php');
                return $theme_template;
            }
        }
        
        return $template;
    }
    
    /**
     * Preserve plugin features while using theme templates
     */
    public function preserve_plugin_features() {
        // Remove plugin template overrides but keep functionality
        if (function_exists('kingsland_load_single_package_template')) {
            remove_filter('single_template', 'kingsland_load_single_package_template');
            error_log('🚫 KINGSLAND: Removed plugin template override - theme template will load');
        }
        
        // Preserve plugin meta boxes and admin features
        // (Plugin admin functionality stays intact)
    }
}

// Initialize if theme is active
if (get_option('template') === 'kingsland-holiday') {
    Kingsland_Template_Priority_Controller::get_instance();
}
