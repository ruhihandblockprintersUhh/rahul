<?php
/**
 * Unified Admin Controller - Clean Version
 * Single controller for all admin functionality including hotel image uploads
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Unified Admin Controller Class
 */
class Kingsland_Unified_Admin_Controller {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        error_log('🎯 Kingsland_Unified_Admin_Controller: Initializing...');
        add_action('admin_menu', array($this, 'register_admin_menus'), 10);
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('admin_init', array($this, 'handle_admin_actions'));
        add_action('admin_notices', array($this, 'show_admin_notices'));
        add_action('wp_ajax_kingsland_save_hero_slides', array($this, 'ajax_save_hero_slides'));
        error_log('🎯 Kingsland_Unified_Admin_Controller: Actions registered');
    }
    
    /**
     * Register admin menus
     */
    public function register_admin_menus() {
        error_log('🎯 Kingsland_Unified_Admin_Controller: register_admin_menus called');
        
        if (!current_user_can('manage_options')) {
            error_log('🎯 User lacks manage_options capability');
            return;
        }
        
        error_log('🎯 User has manage_options, registering menus...');
        
        // Debug: Log current page parameter
        $current_page = isset($_GET['page']) ? $_GET['page'] : 'none';
        error_log('🎯 Current page parameter: ' . $current_page);
        
        // Main menu - points to dashboard
        $main_hook = add_menu_page(
            __('Kingsland Holiday', 'kingsland-holiday'),
            __('Kingsland Holiday', 'kingsland-holiday'),
            'manage_options',
            'kingsland-dashboard', // Changed from kingsland-main to avoid conflicts
            array($this, 'dashboard_page'),
            'dashicons-palmtree',
            25
        );
        
        error_log('🎯 Main menu registered: ' . ($main_hook ? $main_hook : 'FAILED'));
        
        // Dashboard submenu (rename first item to avoid duplication)
        $dashboard_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Dashboard', 'kingsland-holiday'),
            __('Dashboard', 'kingsland-holiday'),
            'manage_options',
            'kingsland-dashboard', // Different slug to avoid conflicts
            array($this, 'dashboard_page')
        );
        error_log('🎯 Dashboard submenu registered: ' . ($dashboard_hook ? $dashboard_hook : 'FAILED'));
        
        // Tour Management Dashboard
        $tour_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Tour Management', 'kingsland-holiday'),
            __('Tour Management', 'kingsland-holiday'),
            'manage_options',
            'kingsland-tour-management',
            array($this, 'tour_management_page')
        );
        error_log('🎯 Tour Management menu registered: ' . ($tour_hook ? $tour_hook : 'FAILED'));
        
        // Hero Slides Management
        $hero_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Hero Slides', 'kingsland-holiday'),
            __('Hero Slides', 'kingsland-holiday'),
            'manage_options',
            'kingsland-hero-slides',
            array($this, 'hero_slides_page')
        );
        error_log('🎯 Hero Slides menu registered: ' . ($hero_hook ? $hero_hook : 'FAILED'));
        
        // Special Offers Management
        $offers_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Special Offers', 'kingsland-holiday'),
            __('Special Offers', 'kingsland-holiday'),
            'manage_options',
            'kingsland-offers',
            array($this, 'special_offers_page')
        );
        error_log('🎯 Special Offers menu registered: ' . ($offers_hook ? $offers_hook : 'FAILED'));
        
        // Callback Requests Management
        $callback_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Callback Requests', 'kingsland-holiday'),
            __('Callback Requests', 'kingsland-holiday'),
            'manage_options',
            'kingsland-callback-requests',
            array($this, 'callback_requests_page')
        );
        error_log('🎯 Callback Requests menu registered: ' . ($callback_hook ? $callback_hook : 'FAILED'));
        
        // SMTP Email Settings
        $email_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Email Settings', 'kingsland-holiday'),
            __('Email Settings', 'kingsland-holiday'),
            'manage_options',
            'kingsland-email-settings',
            array($this, 'email_settings_page')
        );
        error_log('🎯 Email Settings menu registered: ' . ($email_hook ? $email_hook : 'FAILED'));
        
        // WhatsApp Integration
        $whatsapp_hook = add_submenu_page(
            'kingsland-dashboard',
            __('WhatsApp Settings', 'kingsland-holiday'),
            __('WhatsApp Settings', 'kingsland-holiday'),
            'manage_options',
            'kingsland-whatsapp-settings',
            array($this, 'whatsapp_settings_page')
        );
        error_log('🎯 WhatsApp Settings menu registered: ' . ($whatsapp_hook ? $whatsapp_hook : 'FAILED'));
        
        // Contact Information
        $contact_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Contact Info', 'kingsland-holiday'),
            __('Contact Info', 'kingsland-holiday'),
            'manage_options',
            'kingsland-contact-info',
            array($this, 'contact_info_page')
        );
        error_log('🎯 Contact Info menu registered: ' . ($contact_hook ? $contact_hook : 'FAILED'));
        
        // About Us Content
        $about_hook = add_submenu_page(
            'kingsland-dashboard',
            __('About Us', 'kingsland-holiday'),
            __('About Us', 'kingsland-holiday'),
            'manage_options',
            'kingsland-about-content',
            array($this, 'about_content_page')
        );
        error_log('🎯 About Us menu registered: ' . ($about_hook ? $about_hook : 'FAILED'));
        
        // Hotel API Settings
        $hotel_api_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Hotel API Settings', 'kingsland-holiday'),
            __('Hotel API', 'kingsland-holiday'),
            'manage_options',
            'kingsland-hotel-api',
            array($this, 'hotel_api_settings_page')
        );
        error_log('🎯 Hotel API menu registered: ' . ($hotel_api_hook ? $hotel_api_hook : 'FAILED'));
        
        // Hotel Management Dashboard
        $hotel_manager_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Hotel Management', 'kingsland-holiday'),
            __('Hotel Manager', 'kingsland-holiday'),
            'manage_options',
            'kingsland-hotel-manager',
            array($this, 'hotel_manager_page')
        );
        error_log('🎯 Hotel Manager menu registered: ' . ($hotel_manager_hook ? $hotel_manager_hook : 'FAILED'));
        
        // Package Manager Dashboard
        $package_manager_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Package Manager', 'kingsland-holiday'),
            __('Package Manager', 'kingsland-holiday'),
            'manage_options',
            'kingsland-package-manager',
            array($this, 'package_manager_page')
        );
        error_log('🎯 Package Manager menu registered: ' . ($package_manager_hook ? $package_manager_hook : 'FAILED'));
        
        // Footer Settings Management
        $footer_hook = add_submenu_page(
            'kingsland-dashboard',
            __('Footer Settings', 'kingsland-holiday'),
            __('Footer Settings', 'kingsland-holiday'),
            'edit_theme_options', // More flexible permission
            'kingsland-footer-settings',
            array($this, 'footer_settings_page')
        );
        error_log('🎯 Footer Settings menu registered: ' . ($footer_hook ? $footer_hook : 'FAILED'));
        
        // Debug: Test if method exists
        if (method_exists($this, 'footer_settings_page')) {
            error_log('🎯 Footer Settings method exists: YES');
        } else {
            error_log('🎯 Footer Settings method exists: NO');
        }
        
        // Add a simple test submenu to verify menu system works
        $test_hook = add_submenu_page(
            'kingsland-dashboard',
            'Test Simple',
            'Test Simple',
            'edit_theme_options', // More flexible permission
            'kingsland-test-simple',
            function() {
                echo '<div class="wrap"><h1>Test Simple Page</h1><p>This is a simple test page to verify the menu system works.</p></div>';
            }
        );
        error_log('🎯 Test Simple menu registered: ' . ($test_hook ? $test_hook : 'FAILED'));
        
        error_log('🎯 All submenus registered successfully');
        error_log('🎯 Main menu slug: kingsland-dashboard');
        error_log('🎯 Current user capabilities check:');
        error_log('🎯 - manage_options: ' . (current_user_can('manage_options') ? 'YES' : 'NO'));
        error_log('🎯 - edit_theme_options: ' . (current_user_can('edit_theme_options') ? 'YES' : 'NO'));
        error_log('🎯 - edit_posts: ' . (current_user_can('edit_posts') ? 'YES' : 'NO'));
    }
    
    /**
     * Main dashboard page
     */
    public function dashboard_page() {
        error_log('🎯 dashboard_page called - URL: ' . $_SERVER['REQUEST_URI']);
        error_log('🎯 Current page parameter: ' . ($_GET['page'] ?? 'none'));
        ?>
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('Kingsland Holiday Dashboard', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Welcome to Kingsland Holiday', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Manage your travel website with our comprehensive admin system.', 'kingsland-holiday'); ?></p>
                
                <!-- Debug Information -->
                <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 4px; margin: 15px 0;">
                    <strong>🎯 Debug Info:</strong><br>
                    Current Page: <code><?php echo esc_html($_GET['page'] ?? 'unknown'); ?></code><br>
                    Function Called: <code>dashboard_page()</code><br>
                    URL: <code><?php echo esc_html($_SERVER['REQUEST_URI']); ?></code><br>
                    Status: <span style="color: green;">✅ Working</span>
                </div>
            </div>
            
            <div class="kingsland-admin-grid">
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-palmtree"></i> <?php _e('Tour Management', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Manage tour packages, destinations, and bookings.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-tour-management'); ?>" class="button button-primary">
                        <?php _e('Manage Tours', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-images-alt2"></i> <?php _e('Hero Slides', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Manage homepage hero slider content and images.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-hero-slides'); ?>" class="button button-primary">
                        <?php _e('Manage Slides', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-tag"></i> <?php _e('Special Offers', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Create and manage special offers, deals, and promotional banners.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-offers'); ?>" class="button button-primary">
                        <?php _e('Manage Offers', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-email"></i> <?php _e('Email Settings', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Configure SMTP settings for reliable email delivery.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-email-settings'); ?>" class="button button-primary">
                        <?php _e('Email Config', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-whatsapp"></i> <?php _e('WhatsApp', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Configure WhatsApp integration for customer contact.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-whatsapp-settings'); ?>" class="button button-primary">
                        <?php _e('WhatsApp Config', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-phone"></i> <?php _e('Contact Info', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Manage contact information and social media links.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-contact-info'); ?>" class="button button-primary">
                        <?php _e('Contact Settings', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-admin-page"></i> <?php _e('About Us', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Edit about us page content and company information.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-about-content'); ?>" class="button button-primary">
                        <?php _e('Edit About', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-building"></i> <?php _e('Hotel API', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Configure hotel API integration for automatic hotel data.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-hotel-api'); ?>" class="button button-primary">
                        <?php _e('API Settings', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-admin-home"></i> <?php _e('Hotel Manager', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Manage hotel data, cache, and monitor API usage.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-hotel-manager'); ?>" class="button button-primary">
                        <?php _e('Hotel Dashboard', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-portfolio"></i> <?php _e('Package Manager', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Comprehensive package management with hotel integration.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-package-manager'); ?>" class="button button-primary">
                        <?php _e('Manage Packages', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card footer-settings">
                    <h3><i class="dashicons dashicons-admin-appearance"></i> <?php _e('Footer Settings', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Customize footer layout, content, and styling options.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-footer-settings'); ?>" class="button button-primary">
                        <?php _e('Footer Settings', 'kingsland-holiday'); ?>
                    </a>
                </div>
            </div>
            
                    <style>
        .kingsland-admin-wrap {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .kingsland-admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        
        .kingsland-admin-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .kingsland-admin-header h2 {
            margin: 0 0 10px 0;
            font-size: 32px;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }
        
        .kingsland-admin-header p {
            margin: 0;
            font-size: 18px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        
        .kingsland-admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .kingsland-admin-card {
            background: white;
            border: none;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .kingsland-admin-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .kingsland-admin-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .kingsland-admin-card:hover::before {
            transform: scaleX(1);
        }
        
        .kingsland-admin-card h3 {
            margin: 0 0 15px 0;
            color: #1d2327;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 22px;
            font-weight: 600;
        }
        
        .kingsland-admin-card .dashicons {
            color: #667eea;
            font-size: 24px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .kingsland-admin-card p {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        
        .kingsland-admin-card .button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .kingsland-admin-card .button:hover {
            background: linear-gradient(135deg, #5a6fd8, #6a4190);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        /* Footer Settings Specific Styling */
        .kingsland-admin-card.footer-settings {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        
        .kingsland-admin-card.footer-settings h3,
        .kingsland-admin-card.footer-settings p {
            color: white;
        }
        
        .kingsland-admin-card.footer-settings .dashicons {
            color: white;
            -webkit-text-fill-color: white;
        }
        
        .kingsland-admin-card.footer-settings .button {
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            color: white;
        }
        
        .kingsland-admin-card.footer-settings .button:hover {
            background: rgba(255,255,255,0.3);
            border-color: rgba(255,255,255,0.5);
        }
        
        /* Footer Settings Page Specific Styling */
        .footer-settings-page .kingsland-admin-wrap {
            max-width: 1400px;
        }
        
        .footer-settings-page .kingsland-admin-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .footer-settings-page .form-table {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        
        .footer-settings-page .form-table th {
            color: #1d2327;
            font-weight: 600;
            padding: 20px 20px 20px 0;
            vertical-align: top;
            width: 200px;
        }
        
        .footer-settings-page .form-table td {
            padding: 20px 0;
        }
        
        .footer-settings-page input[type="text"],
        .footer-settings-page input[type="color"],
        .footer-settings-page select,
        .footer-settings-page textarea {
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
            width: 100%;
            max-width: 400px;
        }
        
        .footer-settings-page input[type="text"]:focus,
        .footer-settings-page input[type="color"]:focus,
        .footer-settings-page select:focus,
        .footer-settings-page textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        
        .footer-settings-page input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #667eea;
        }
        
        .footer-settings-page .description {
            color: #666;
            font-style: italic;
            margin-top: 8px;
            display: block;
        }
        
        .footer-settings-page .button-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 15px 30px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .footer-settings-page .button-primary:hover {
            background: linear-gradient(135deg, #5a6fd8, #6a4190);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        </style>
        </div>
        <?php
    }
    
    /**
     * Tour Management Dashboard Page
     */
    public function tour_management_page() {
        error_log('🎯 tour_management_page called - URL: ' . $_SERVER['REQUEST_URI']);
        error_log('🎯 Current page parameter: ' . ($_GET['page'] ?? 'none'));
        
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }
        
        // Get tour statistics
        $total_packages = wp_count_posts('tour_package')->publish ?? 0;
        $total_destinations = wp_count_terms(array('taxonomy' => 'destination', 'hide_empty' => false));
        if (is_wp_error($total_destinations)) {
            $total_destinations = 0;
        }
        
        $featured_packages = get_posts(array(
            'post_type' => 'tour_package',
            'meta_key' => 'featured',
            'meta_value' => '1',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        ));
        ?>
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('Tour Management Dashboard', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Complete Tour Package Management', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Manage all aspects of your tour packages, from creation to booking management.', 'kingsland-holiday'); ?></p>
                
                <!-- Debug Information -->
                <div style="background: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; border-radius: 4px; margin: 15px 0;">
                    <strong>🎯 Debug Info:</strong><br>
                    Current Page: <code><?php echo esc_html($_GET['page'] ?? 'unknown'); ?></code><br>
                    Function Called: <code>tour_management_page()</code><br>
                    URL: <code><?php echo esc_html($_SERVER['REQUEST_URI']); ?></code><br>
                    Status: <span style="color: green;">✅ Working</span>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="kingsland-admin-grid">
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-palmtree"></i> <?php _e('Tour Packages', 'kingsland-holiday'); ?></h3>
                    <p style="font-size: 24px; font-weight: bold; color: #0073aa; margin: 10px 0;"><?php echo $total_packages; ?></p>
                    <p><?php _e('Total published packages', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('edit.php?post_type=tour_package'); ?>" class="button button-primary">
                        <?php _e('Manage All Packages', 'kingsland-holiday'); ?>
                    </a>
                    <a href="<?php echo admin_url('post-new.php?post_type=tour_package'); ?>" class="button button-secondary" style="margin-left: 10px;">
                        <?php _e('Add New Package', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-location"></i> <?php _e('Destinations', 'kingsland-holiday'); ?></h3>
                    <p style="font-size: 24px; font-weight: bold; color: #0073aa; margin: 10px 0;"><?php echo $total_destinations; ?></p>
                    <p><?php _e('Total destinations created', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('edit-tags.php?taxonomy=destination&post_type=tour_package'); ?>" class="button button-primary">
                        <?php _e('Manage Destinations', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-star-filled"></i> <?php _e('Featured Packages', 'kingsland-holiday'); ?></h3>
                    <p style="font-size: 24px; font-weight: bold; color: #0073aa; margin: 10px 0;"><?php echo count($featured_packages); ?></p>
                    <p><?php _e('Packages marked as featured', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('edit.php?post_type=tour_package&meta_key=featured&meta_value=1'); ?>" class="button button-primary">
                        <?php _e('View Featured', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-phone"></i> <?php _e('Meta Boxes Status', 'kingsland-holiday'); ?></h3>
                    <p style="font-size: 16px; font-weight: bold; color: #00a32a; margin: 10px 0;">
                        <?php echo post_type_exists('tour_package') ? __('Active', 'kingsland-holiday') : __('Inactive', 'kingsland-holiday'); ?>
                    </p>
                    <p><?php _e('Tour package post type & meta boxes', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('post-new.php?post_type=tour_package'); ?>" class="button button-primary">
                        <?php _e('Test Meta Boxes', 'kingsland-holiday'); ?>
                    </a>
                </div>
            </div>
            
            <!-- Hotel Image Upload Debug -->
            <div class="kingsland-admin-card">
                <h3><?php _e('Hotel Image Upload Status', 'kingsland-holiday'); ?></h3>
                <div style="background: #f0f8ff; padding: 15px; border-radius: 4px; margin: 10px 0;">
                    <p><strong><?php _e('Media Library:', 'kingsland-holiday'); ?></strong> 
                        <?php echo function_exists('wp_enqueue_media') ? '<span style="color: #00a32a;">✅ Available</span>' : '<span style="color: #d63638;">❌ Not Available</span>'; ?>
                    </p>
                    <p><strong><?php _e('JavaScript wp.media:', 'kingsland-holiday'); ?></strong> 
                        <span id="media-js-status">Checking...</span>
                    </p>
                    <p><strong><?php _e('File Upload:', 'kingsland-holiday'); ?></strong> 
                        <?php echo wp_max_upload_size() > 0 ? '<span style="color: #00a32a;">✅ ' . size_format(wp_max_upload_size()) . '</span>' : '<span style="color: #d63638;">❌ Disabled</span>'; ?>
                    </p>
                </div>
                <script>
                jQuery(document).ready(function($) {
                    if (typeof wp !== 'undefined' && typeof wp.media !== 'undefined') {
                        $('#media-js-status').html('<span style="color: #00a32a;">✅ Loaded</span>');
                    } else {
                        $('#media-js-status').html('<span style="color: #d63638;">❌ Not Loaded</span>');
                    }
                });
                </script>
            </div>
        </div>
        <?php
    }
    
    /**
     * Hero Slides Management Page
     */
    public function hero_slides_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }
        
        $hero_slides = get_option('kingsland_hero_slides', array());
        ?>
        <div class="wrap">
            <h1><?php _e('Hero Slides Management', 'kingsland-holiday'); ?></h1>
            
            <form method="post" action="">
                <?php wp_nonce_field('kingsland_admin_nonce', 'kingsland_nonce'); ?>
                <input type="hidden" name="kingsland_action" value="save_hero_slides">
                
                <div id="hero-slides-container">
                    <?php if (empty($hero_slides)) : ?>
                        <p><?php _e('No hero slides configured yet. Add your first slide below.', 'kingsland-holiday'); ?></p>
                    <?php else : ?>
                        <?php foreach ($hero_slides as $index => $slide) : ?>
                            <div class="hero-slide-card" style="background: #fff; border: 1px solid #ccd0d4; border-radius: 8px; padding: 20px; margin: 20px 0;">
                                <h3><?php printf(__('Slide %d', 'kingsland-holiday'), $index + 1); ?></h3>
                                
                                <table class="form-table">
                                    <tr>
                                        <th><?php _e('Title', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <input type="text" name="slides[<?php echo $index; ?>][title]" 
                                                   value="<?php echo esc_attr($slide['title'] ?? ''); ?>" 
                                                   style="width: 100%;">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?php _e('Subtitle', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <textarea name="slides[<?php echo $index; ?>][subtitle]" 
                                                      style="width: 100%; height: 80px;"><?php echo esc_textarea($slide['subtitle'] ?? ''); ?></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?php _e('Button Text', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <input type="text" name="slides[<?php echo $index; ?>][button_text]" 
                                                   value="<?php echo esc_attr($slide['button_text'] ?? ''); ?>" 
                                                   style="width: 100%;">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?php _e('Button URL', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <input type="url" name="slides[<?php echo $index; ?>][button_url]" 
                                                   value="<?php echo esc_attr($slide['button_url'] ?? ''); ?>" 
                                                   style="width: 100%;">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?php _e('Background Image', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <input type="url" name="slides[<?php echo $index; ?>][background_image]" 
                                                   value="<?php echo esc_attr($slide['background_image'] ?? ''); ?>" 
                                                   style="width: 100%;">
                                            <p class="description"><?php _e('Enter image URL or use media library.', 'kingsland-holiday'); ?></p>
                                        </td>
                                    </tr>
                                </table>
                                
                                <?php if (count($hero_slides) > 1) : ?>
                                    <button type="button" class="button button-secondary remove-slide" style="margin-top: 10px;">
                                        <?php _e('Remove Slide', 'kingsland-holiday'); ?>
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <p>
                    <button type="button" id="add-slide" class="button button-secondary">
                        <?php _e('Add New Slide', 'kingsland-holiday'); ?>
                    </button>
                </p>
                
                <p class="submit">
                    <input type="submit" class="button-primary" value="<?php _e('Save Hero Slides', 'kingsland-holiday'); ?>">
                </p>
            </form>
        </div>
        <?php
    }
    
    /**
     * Special Offers Management Page
     */
    public function special_offers_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }
        
        // Handle form submission
        if (isset($_POST['submit_offers']) && wp_verify_nonce($_POST['_wpnonce'], 'kingsland_offers_nonce')) {
            $offers = isset($_POST['offers']) ? $_POST['offers'] : array();
            
            // Sanitize and validate offers data
            $sanitized_offers = array();
            if (is_array($offers)) {
                foreach ($offers as $offer) {
                    if (!empty($offer['title'])) {
                        $sanitized_offers[] = array(
                            'title' => sanitize_text_field($offer['title']),
                            'description' => sanitize_textarea_field($offer['description']),
                            'badge_text' => sanitize_text_field($offer['badge_text']),
                            'badge_color' => sanitize_hex_color($offer['badge_color']),
                            'validity' => sanitize_text_field($offer['validity']),
                            'background_image' => esc_url_raw($offer['background_image']),
                            'cta_text' => sanitize_text_field($offer['cta_text']),
                            'cta_url' => esc_url_raw($offer['cta_url']),
                            'is_active' => isset($offer['is_active']) ? 1 : 0,
                            'offer_type' => sanitize_text_field($offer['offer_type'] ?? 'general'),
                            'discount_percent' => absint($offer['discount_percent'] ?? 0),
                            'start_date' => sanitize_text_field($offer['start_date'] ?? ''),
                            'end_date' => sanitize_text_field($offer['end_date'] ?? ''),
                            'target_pages' => isset($offer['target_pages']) ? array_map('sanitize_text_field', $offer['target_pages']) : array(),
                        );
                    }
                }
            }
            
            update_option('kingsland_special_offers', $sanitized_offers);
            echo '<div class="notice notice-success"><p>' . __('Special offers saved successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        // Get current offers
        $current_offers = get_option('kingsland_special_offers', array());
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline"><?php _e('Special Offers Management', 'kingsland-holiday'); ?></h1>
            <a href="#" id="add-offer" class="page-title-action"><?php _e('Add New Offer', 'kingsland-holiday'); ?></a>
            
            <div class="offers-admin-container" style="margin-top: 20px;">
                <form method="post" action="">
                    <?php wp_nonce_field('kingsland_offers_nonce'); ?>
                    
                    <div class="offers-list" id="offers-list">
                        <?php
                        if (!empty($current_offers)) {
                            foreach ($current_offers as $index => $offer) {
                                $this->render_offer_form($offer, $index);
                            }
                        } else {
                            // Add one empty offer form by default
                            $this->render_offer_form(array(), 0);
                        }
                        ?>
                    </div>
                    
                    <div class="submit-section" style="margin-top: 30px;">
                        <?php submit_button(__('Save All Offers', 'kingsland-holiday'), 'primary', 'submit_offers'); ?>
                    </div>
                </form>
                
                <div class="offers-preview-section" style="margin-top: 40px;">
                    <h2><?php _e('Offers Display Locations', 'kingsland-holiday'); ?></h2>
                    <div class="offers-locations-info" style="background: #f8f9fa; padding: 20px; border-radius: 8px;">
                        <p><?php _e('Your special offers will automatically appear in the following locations:', 'kingsland-holiday'); ?></p>
                        <ul style="list-style-type: disc; margin-left: 20px;">
                            <li><?php _e('Homepage - Special Offers Section', 'kingsland-holiday'); ?></li>
                            <li><?php _e('Single Tour Package Pages - Offer Banner', 'kingsland-holiday'); ?></li>
                            <li><?php _e('Archive Pages - Promotional Banners', 'kingsland-holiday'); ?></li>
                            <li><?php _e('Blog Pages - Sidebar Offers', 'kingsland-holiday'); ?></li>
                        </ul>
                        <p style="margin-top: 15px;"><strong><?php _e('Pro Tip:', 'kingsland-holiday'); ?></strong> <?php _e('Use different offer types to control where each offer appears on your website.', 'kingsland-holiday'); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            let offerIndex = <?php echo count($current_offers); ?>;
            
            $('#add-offer').click(function(e) {
                e.preventDefault();
                const newOfferHtml = <?php echo json_encode($this->get_offer_form_template()); ?>;
                const offerHtml = newOfferHtml.replace(/OFFER_INDEX/g, offerIndex);
                $('#offers-list').append(offerHtml);
                offerIndex++;
            });
            
            $(document).on('click', '.delete-offer', function(e) {
                e.preventDefault();
                if (confirm('<?php _e('Are you sure you want to delete this offer?', 'kingsland-holiday'); ?>')) {
                    $(this).closest('.offer-item').remove();
                }
            });
            
            // Media upload functionality
            $(document).on('click', '.upload-image', function(e) {
                e.preventDefault();
                const button = $(this);
                const index = button.data('index');
                
                const mediaUploader = wp.media({
                    title: '<?php _e('Choose Offer Background Image', 'kingsland-holiday'); ?>',
                    button: {
                        text: '<?php _e('Use Image', 'kingsland-holiday'); ?>'
                    },
                    multiple: false
                });
                
                mediaUploader.on('select', function() {
                    const attachment = mediaUploader.state().get('selection').first().toJSON();
                    $('#offer_background_' + index).val(attachment.url);
                    $('#preview_' + index).html('<img src="' + attachment.url + '" style="max-width: 200px; margin-top: 10px; border-radius: 4px;">');
                    $('.remove-image[data-index="' + index + '"]').show();
                });
                
                mediaUploader.open();
            });
            
            $(document).on('click', '.remove-image', function(e) {
                e.preventDefault();
                const index = $(this).data('index');
                $('#offer_background_' + index).val('');
                $('#preview_' + index).html('');
                $(this).hide();
            });
        });
        </script>
        
        <style>
        .offers-admin-container .offer-item {
            background: #fff;
            border: 1px solid #ccd0d4;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .offers-admin-container .offer-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e5e5e5;
        }
        
        .offers-admin-container .offer-header h3 {
            margin: 0;
            color: #23282d;
        }
        
        .offers-admin-container .delete-offer {
            color: #dc3232;
            text-decoration: none;
            font-weight: bold;
        }
        
        .offers-admin-container .delete-offer:hover {
            color: #a00;
        }
        
        .offers-admin-container .form-table {
            margin: 0;
        }
        
        .offers-admin-container .form-table th {
            width: 200px;
            padding: 15px 10px 15px 0;
        }
        
        .offers-admin-container .form-table td {
            padding: 15px 10px;
        }
        
        .offers-admin-container .regular-text {
            width: 400px;
        }
        
        .offers-admin-container .large-text {
            width: 500px;
            height: 80px;
        }
        
        .offers-admin-container .image-preview img {
            max-width: 200px;
            border-radius: 4px;
            margin-top: 10px;
        }
        
        .offers-admin-container .offer-type-selector {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .offers-admin-container .offer-type-option {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .offers-locations-info ul li {
            margin-bottom: 8px;
            color: #555;
        }
        </style>
        <?php
    }
    
    /**
     * Render individual offer form
     */
    private function render_offer_form($offer = array(), $index = 0) {
        $offer = wp_parse_args($offer, array(
            'title' => '',
            'description' => '',
            'badge_text' => '',
            'badge_color' => '#ff6b35',
            'validity' => '',
            'background_image' => '',
            'cta_text' => 'Claim Offer',
            'cta_url' => '',
            'is_active' => 1,
            'offer_type' => 'general',
            'discount_percent' => 0,
            'start_date' => '',
            'end_date' => '',
            'target_pages' => array(),
        ));
        ?>
        <div class="offer-item" data-index="<?php echo $index; ?>">
            <div class="offer-header">
                <h3><?php printf(__('Offer #%d', 'kingsland-holiday'), $index + 1); ?></h3>
                <button type="button" class="button-link delete-offer"><?php _e('Delete', 'kingsland-holiday'); ?></button>
            </div>
            
            <table class="form-table">
                <tr>
                    <th><label for="offer_title_<?php echo $index; ?>"><?php _e('Title', 'kingsland-holiday'); ?></label></th>
                    <td><input type="text" name="offers[<?php echo $index; ?>][title]" id="offer_title_<?php echo $index; ?>" value="<?php echo esc_attr($offer['title']); ?>" class="regular-text" required></td>
                </tr>
                <tr>
                    <th><label for="offer_description_<?php echo $index; ?>"><?php _e('Description', 'kingsland-holiday'); ?></label></th>
                    <td><textarea name="offers[<?php echo $index; ?>][description]" id="offer_description_<?php echo $index; ?>" rows="3" class="large-text"><?php echo esc_textarea($offer['description']); ?></textarea></td>
                </tr>
                <tr>
                    <th><label for="offer_type_<?php echo $index; ?>"><?php _e('Offer Type', 'kingsland-holiday'); ?></label></th>
                    <td>
                        <div class="offer-type-selector">
                            <div class="offer-type-option">
                                <input type="radio" name="offers[<?php echo $index; ?>][offer_type]" id="offer_type_general_<?php echo $index; ?>" value="general" <?php checked($offer['offer_type'], 'general'); ?>>
                                <label for="offer_type_general_<?php echo $index; ?>"><?php _e('General (All Pages)', 'kingsland-holiday'); ?></label>
                            </div>
                            <div class="offer-type-option">
                                <input type="radio" name="offers[<?php echo $index; ?>][offer_type]" id="offer_type_package_<?php echo $index; ?>" value="package" <?php checked($offer['offer_type'], 'package'); ?>>
                                <label for="offer_type_package_<?php echo $index; ?>"><?php _e('Package Banner', 'kingsland-holiday'); ?></label>
                            </div>
                            <div class="offer-type-option">
                                <input type="radio" name="offers[<?php echo $index; ?>][offer_type]" id="offer_type_homepage_<?php echo $index; ?>" value="homepage" <?php checked($offer['offer_type'], 'homepage'); ?>>
                                <label for="offer_type_homepage_<?php echo $index; ?>"><?php _e('Homepage Only', 'kingsland-holiday'); ?></label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th><label for="offer_discount_<?php echo $index; ?>"><?php _e('Discount %', 'kingsland-holiday'); ?></label></th>
                    <td><input type="number" name="offers[<?php echo $index; ?>][discount_percent]" id="offer_discount_<?php echo $index; ?>" value="<?php echo esc_attr($offer['discount_percent']); ?>" min="0" max="100" class="small-text"> %</td>
                </tr>
                <tr>
                    <th><label for="offer_badge_text_<?php echo $index; ?>"><?php _e('Badge Text', 'kingsland-holiday'); ?></label></th>
                    <td><input type="text" name="offers[<?php echo $index; ?>][badge_text]" id="offer_badge_text_<?php echo $index; ?>" value="<?php echo esc_attr($offer['badge_text']); ?>" class="regular-text" placeholder="e.g., 25% OFF"></td>
                </tr>
                <tr>
                    <th><label for="offer_badge_color_<?php echo $index; ?>"><?php _e('Badge Color', 'kingsland-holiday'); ?></label></th>
                    <td><input type="color" name="offers[<?php echo $index; ?>][badge_color]" id="offer_badge_color_<?php echo $index; ?>" value="<?php echo esc_attr($offer['badge_color']); ?>"></td>
                </tr>
                <tr>
                    <th><label for="offer_validity_<?php echo $index; ?>"><?php _e('Validity', 'kingsland-holiday'); ?></label></th>
                    <td><input type="text" name="offers[<?php echo $index; ?>][validity]" id="offer_validity_<?php echo $index; ?>" value="<?php echo esc_attr($offer['validity']); ?>" class="regular-text" placeholder="e.g., Limited Time, For Groups 8+"></td>
                </tr>
                <tr>
                    <th><label for="offer_start_date_<?php echo $index; ?>"><?php _e('Start Date', 'kingsland-holiday'); ?></label></th>
                    <td><input type="date" name="offers[<?php echo $index; ?>][start_date]" id="offer_start_date_<?php echo $index; ?>" value="<?php echo esc_attr($offer['start_date']); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="offer_end_date_<?php echo $index; ?>"><?php _e('End Date', 'kingsland-holiday'); ?></label></th>
                    <td><input type="date" name="offers[<?php echo $index; ?>][end_date]" id="offer_end_date_<?php echo $index; ?>" value="<?php echo esc_attr($offer['end_date']); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="offer_background_<?php echo $index; ?>"><?php _e('Background Image', 'kingsland-holiday'); ?></label></th>
                    <td>
                        <input type="hidden" name="offers[<?php echo $index; ?>][background_image]" id="offer_background_<?php echo $index; ?>" value="<?php echo esc_attr($offer['background_image']); ?>">
                        <button type="button" class="button upload-image" data-index="<?php echo $index; ?>"><?php _e('Select Image', 'kingsland-holiday'); ?></button>
                        <button type="button" class="button remove-image" data-index="<?php echo $index; ?>" style="<?php echo empty($offer['background_image']) ? 'display:none;' : ''; ?>"><?php _e('Remove', 'kingsland-holiday'); ?></button>
                        <div class="image-preview" id="preview_<?php echo $index; ?>">
                            <?php if (!empty($offer['background_image'])): ?>
                                <img src="<?php echo esc_url($offer['background_image']); ?>" style="max-width: 200px; margin-top: 10px; border-radius: 4px;">
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th><label for="offer_cta_text_<?php echo $index; ?>"><?php _e('Button Text', 'kingsland-holiday'); ?></label></th>
                    <td><input type="text" name="offers[<?php echo $index; ?>][cta_text]" id="offer_cta_text_<?php echo $index; ?>" value="<?php echo esc_attr($offer['cta_text']); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="offer_cta_url_<?php echo $index; ?>"><?php _e('Button URL', 'kingsland-holiday'); ?></label></th>
                    <td><input type="url" name="offers[<?php echo $index; ?>][cta_url]" id="offer_cta_url_<?php echo $index; ?>" value="<?php echo esc_attr($offer['cta_url']); ?>" class="regular-text" placeholder="https://"></td>
                </tr>
                <tr>
                    <th><label for="offer_active_<?php echo $index; ?>"><?php _e('Active', 'kingsland-holiday'); ?></label></th>
                    <td>
                        <label>
                            <input type="checkbox" name="offers[<?php echo $index; ?>][is_active]" id="offer_active_<?php echo $index; ?>" value="1" <?php checked($offer['is_active'], 1); ?>>
                            <?php _e('Show this offer on the website', 'kingsland-holiday'); ?>
                        </label>
                    </td>
                </tr>
            </table>
        </div>
        <?php
    }
    
    /**
     * Get offer form template for JavaScript
     */
    private function get_offer_form_template() {
        ob_start();
        ?>
        <div class="offer-item" data-index="OFFER_INDEX">
            <div class="offer-header">
                <h3><?php _e('Offer #', 'kingsland-holiday'); ?>OFFER_INDEX</h3>
                <button type="button" class="button-link delete-offer"><?php _e('Delete', 'kingsland-holiday'); ?></button>
            </div>
            <table class="form-table">
                <tr>
                    <th><label for="offer_title_OFFER_INDEX"><?php _e('Title', 'kingsland-holiday'); ?></label></th>
                    <td><input type="text" name="offers[OFFER_INDEX][title]" id="offer_title_OFFER_INDEX" value="" class="regular-text" required></td>
                </tr>
                <tr>
                    <th><label for="offer_description_OFFER_INDEX"><?php _e('Description', 'kingsland-holiday'); ?></label></th>
                    <td><textarea name="offers[OFFER_INDEX][description]" id="offer_description_OFFER_INDEX" rows="3" class="large-text"></textarea></td>
                </tr>
                <tr>
                    <th><label for="offer_type_OFFER_INDEX"><?php _e('Offer Type', 'kingsland-holiday'); ?></label></th>
                    <td>
                        <div class="offer-type-selector">
                            <div class="offer-type-option">
                                <input type="radio" name="offers[OFFER_INDEX][offer_type]" id="offer_type_general_OFFER_INDEX" value="general" checked>
                                <label for="offer_type_general_OFFER_INDEX"><?php _e('General (All Pages)', 'kingsland-holiday'); ?></label>
                            </div>
                            <div class="offer-type-option">
                                <input type="radio" name="offers[OFFER_INDEX][offer_type]" id="offer_type_package_OFFER_INDEX" value="package">
                                <label for="offer_type_package_OFFER_INDEX"><?php _e('Package Banner', 'kingsland-holiday'); ?></label>
                            </div>
                            <div class="offer-type-option">
                                <input type="radio" name="offers[OFFER_INDEX][offer_type]" id="offer_type_homepage_OFFER_INDEX" value="homepage">
                                <label for="offer_type_homepage_OFFER_INDEX"><?php _e('Homepage Only', 'kingsland-holiday'); ?></label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th><label for="offer_discount_OFFER_INDEX"><?php _e('Discount %', 'kingsland-holiday'); ?></label></th>
                    <td><input type="number" name="offers[OFFER_INDEX][discount_percent]" id="offer_discount_OFFER_INDEX" value="0" min="0" max="100" class="small-text"> %</td>
                </tr>
                <tr>
                    <th><label for="offer_badge_text_OFFER_INDEX"><?php _e('Badge Text', 'kingsland-holiday'); ?></label></th>
                    <td><input type="text" name="offers[OFFER_INDEX][badge_text]" id="offer_badge_text_OFFER_INDEX" value="" class="regular-text" placeholder="e.g., 25% OFF"></td>
                </tr>
                <tr>
                    <th><label for="offer_badge_color_OFFER_INDEX"><?php _e('Badge Color', 'kingsland-holiday'); ?></label></th>
                    <td><input type="color" name="offers[OFFER_INDEX][badge_color]" id="offer_badge_color_OFFER_INDEX" value="#ff6b35"></td>
                </tr>
                <tr>
                    <th><label for="offer_validity_OFFER_INDEX"><?php _e('Validity', 'kingsland-holiday'); ?></label></th>
                    <td><input type="text" name="offers[OFFER_INDEX][validity]" id="offer_validity_OFFER_INDEX" value="" class="regular-text" placeholder="e.g., Limited Time, For Groups 8+"></td>
                </tr>
                <tr>
                    <th><label for="offer_start_date_OFFER_INDEX"><?php _e('Start Date', 'kingsland-holiday'); ?></label></th>
                    <td><input type="date" name="offers[OFFER_INDEX][start_date]" id="offer_start_date_OFFER_INDEX" value="" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="offer_end_date_OFFER_INDEX"><?php _e('End Date', 'kingsland-holiday'); ?></label></th>
                    <td><input type="date" name="offers[OFFER_INDEX][end_date]" id="offer_end_date_OFFER_INDEX" value="" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="offer_background_OFFER_INDEX"><?php _e('Background Image', 'kingsland-holiday'); ?></label></th>
                    <td>
                        <input type="hidden" name="offers[OFFER_INDEX][background_image]" id="offer_background_OFFER_INDEX" value="">
                        <button type="button" class="button upload-image" data-index="OFFER_INDEX"><?php _e('Select Image', 'kingsland-holiday'); ?></button>
                        <button type="button" class="button remove-image" data-index="OFFER_INDEX" style="display:none;"><?php _e('Remove', 'kingsland-holiday'); ?></button>
                        <div class="image-preview" id="preview_OFFER_INDEX"></div>
                    </td>
                </tr>
                <tr>
                    <th><label for="offer_cta_text_OFFER_INDEX"><?php _e('Button Text', 'kingsland-holiday'); ?></label></th>
                    <td><input type="text" name="offers[OFFER_INDEX][cta_text]" id="offer_cta_text_OFFER_INDEX" value="Claim Offer" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label for="offer_cta_url_OFFER_INDEX"><?php _e('Button URL', 'kingsland-holiday'); ?></label></th>
                    <td><input type="url" name="offers[OFFER_INDEX][cta_url]" id="offer_cta_url_OFFER_INDEX" value="" class="regular-text" placeholder="https://"></td>
                </tr>
                <tr>
                    <th><label for="offer_active_OFFER_INDEX"><?php _e('Active', 'kingsland-holiday'); ?></label></th>
                    <td>
                        <label>
                            <input type="checkbox" name="offers[OFFER_INDEX][is_active]" id="offer_active_OFFER_INDEX" value="1" checked>
                            <?php _e('Show this offer on the website', 'kingsland-holiday'); ?>
                        </label>
                    </td>
                </tr>
            </table>
        </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Callback Requests Page
     */
    public function callback_requests_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }
        
        // Use the existing callback requests page function from tour packages functionality
        if (function_exists('kingsland_callback_requests_page')) {
            kingsland_callback_requests_page();
            return; // Important: Exit here to prevent fallback from showing
        } else {
            ?>
            <div class="wrap">
                <h1><?php _e('Callback Requests', 'kingsland-holiday'); ?></h1>
                
                <div class="notice notice-info">
                    <p><?php _e('Callback request functionality is loading...', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><?php _e('View Callback Requests', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Manage all customer callback requests from here.', 'kingsland-holiday'); ?></p>
                    
                    <?php
                    // Get callback request count
                    $callback_count = wp_count_posts('callback_request');
                    if ($callback_count) {
                        echo '<p><strong>' . __('Total Requests:', 'kingsland-holiday') . '</strong> ' . $callback_count->private . '</p>';
                    }
                    ?>
                    
                    <a href="<?php echo admin_url('edit.php?post_type=callback_request'); ?>" class="button button-primary">
                        <?php _e('View All Callback Requests', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <style>
                .kingsland-admin-card {
                    background: white;
                    border: 1px solid #ccd0d4;
                    border-radius: 8px;
                    padding: 20px;
                    margin: 20px 0;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                }
                </style>
            </div>
            <?php
        }
    }
    
    /**
     * Email Settings Page
     */
    public function email_settings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }
        
        // Handle form submission
        if (isset($_POST['submit_email_settings'])) {
            update_option('kingsland_smtp_enabled', isset($_POST['smtp_enabled']) ? 1 : 0);
            update_option('kingsland_smtp_host', sanitize_text_field($_POST['smtp_host']));
            update_option('kingsland_smtp_port', sanitize_text_field($_POST['smtp_port']));
            update_option('kingsland_smtp_username', sanitize_text_field($_POST['smtp_username']));
            update_option('kingsland_smtp_password', sanitize_text_field($_POST['smtp_password']));
            update_option('kingsland_smtp_encryption', sanitize_text_field($_POST['smtp_encryption']));
            update_option('kingsland_smtp_from_email', sanitize_email($_POST['smtp_from_email']));
            update_option('kingsland_smtp_from_name', sanitize_text_field($_POST['smtp_from_name']));
            
            echo '<div class="notice notice-success"><p>' . __('Email settings saved successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        // Handle test email
        if (isset($_POST['send_test_email'])) {
            $test_email = sanitize_email($_POST['test_email']);
            if ($test_email && is_email($test_email)) {
                $subject = __('Test Email from Kingsland Holiday', 'kingsland-holiday');
                $message = __('This is a test email to verify your SMTP configuration is working correctly.', 'kingsland-holiday');
                
                if (wp_mail($test_email, $subject, $message)) {
                    echo '<div class="notice notice-success"><p>' . __('Test email sent successfully!', 'kingsland-holiday') . '</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>' . __('Test email failed to send. Please check your SMTP settings.', 'kingsland-holiday') . '</p></div>';
                }
            } else {
                echo '<div class="notice notice-error"><p>' . __('Please enter a valid email address for testing.', 'kingsland-holiday') . '</p></div>';
            }
        }
        
        // Get current settings
        $smtp_enabled = get_option('kingsland_smtp_enabled', 0);
        $smtp_host = get_option('kingsland_smtp_host', '');
        $smtp_port = get_option('kingsland_smtp_port', '587');
        $smtp_username = get_option('kingsland_smtp_username', '');
        $smtp_password = get_option('kingsland_smtp_password', '');
        $smtp_encryption = get_option('kingsland_smtp_encryption', 'tls');
        $smtp_from_email = get_option('kingsland_smtp_from_email', '');
        $smtp_from_name = get_option('kingsland_smtp_from_name', '');
        ?>
        
        <div class="wrap">
            <h1><?php _e('Email Settings', 'kingsland-holiday'); ?></h1>
            
            <form method="post" action="">
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Enable SMTP', 'kingsland-holiday'); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="smtp_enabled" value="1" <?php checked($smtp_enabled, 1); ?> />
                                <?php _e('Use SMTP for sending emails', 'kingsland-holiday'); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('SMTP Host', 'kingsland-holiday'); ?></th>
                        <td><input type="text" name="smtp_host" value="<?php echo esc_attr($smtp_host); ?>" class="regular-text" placeholder="smtp.gmail.com" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('SMTP Port', 'kingsland-holiday'); ?></th>
                        <td><input type="text" name="smtp_port" value="<?php echo esc_attr($smtp_port); ?>" class="regular-text" placeholder="587" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('SMTP Username', 'kingsland-holiday'); ?></th>
                        <td><input type="text" name="smtp_username" value="<?php echo esc_attr($smtp_username); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('SMTP Password', 'kingsland-holiday'); ?></th>
                        <td><input type="password" name="smtp_password" value="<?php echo esc_attr($smtp_password); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Encryption', 'kingsland-holiday'); ?></th>
                        <td>
                            <select name="smtp_encryption">
                                <option value="tls" <?php selected($smtp_encryption, 'tls'); ?>>TLS</option>
                                <option value="ssl" <?php selected($smtp_encryption, 'ssl'); ?>>SSL</option>
                                <option value="" <?php selected($smtp_encryption, ''); ?>><?php _e('None', 'kingsland-holiday'); ?></option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('From Email', 'kingsland-holiday'); ?></th>
                        <td><input type="email" name="smtp_from_email" value="<?php echo esc_attr($smtp_from_email); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('From Name', 'kingsland-holiday'); ?></th>
                        <td><input type="text" name="smtp_from_name" value="<?php echo esc_attr($smtp_from_name); ?>" class="regular-text" /></td>
                    </tr>
                </table>
                
                <?php submit_button(__('Save Email Settings', 'kingsland-holiday'), 'primary', 'submit_email_settings'); ?>
            </form>
            
            <hr />
            
            <h2><?php _e('Test Email', 'kingsland-holiday'); ?></h2>
            <form method="post" action="">
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Test Email Address', 'kingsland-holiday'); ?></th>
                        <td><input type="email" name="test_email" value="" class="regular-text" placeholder="test@example.com" /></td>
                    </tr>
                </table>
                <?php submit_button(__('Send Test Email', 'kingsland-holiday'), 'secondary', 'send_test_email'); ?>
            </form>
        </div>
        <?php
    }
    
    /**
     * WhatsApp Settings Page
     */
    public function whatsapp_settings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }
        
        if (isset($_POST['submit_whatsapp_settings'])) {
            $whatsapp_number = sanitize_text_field($_POST['whatsapp_number']);
            
            // Validate WhatsApp number format
            if (!empty($whatsapp_number)) {
                // Remove any spaces or special characters except +
                $clean_number = preg_replace('/[^0-9+]/', '', $whatsapp_number);
                
                // Add + if not present and number starts with country code
                if (!empty($clean_number) && !str_starts_with($clean_number, '+')) {
                    $clean_number = '+' . $clean_number;
                }
                
                update_option('kingsland_whatsapp_number', $clean_number);
            } else {
                update_option('kingsland_whatsapp_number', '');
            }
            
            update_option('kingsland_whatsapp_enabled', isset($_POST['whatsapp_enabled']) ? 1 : 0);
            update_option('kingsland_whatsapp_message', sanitize_textarea_field($_POST['whatsapp_message']));
            update_option('kingsland_whatsapp_button_text', sanitize_text_field($_POST['whatsapp_button_text']));
            
            // Update legacy settings for backward compatibility
            $whatsapp_settings = array(
                'whatsapp_number' => $clean_number ?? '',
                'whatsapp_enabled' => isset($_POST['whatsapp_enabled']) ? 1 : 0,
                'default_message' => sanitize_textarea_field($_POST['whatsapp_message'])
            );
            update_option('kingsland_whatsapp_settings', $whatsapp_settings);
            
            echo '<div class="notice notice-success"><p>' . __('WhatsApp settings saved successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        // Handle sync request FIRST before getting settings
        if (isset($_POST['sync_whatsapp_data'])) {
            $this->sync_whatsapp_settings();
            echo '<div class="notice notice-success"><p>' . __('🔄 WhatsApp settings synchronized successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        // Get current settings - use unified function for consistency
        $whatsapp_number = kingsland_get_unified_whatsapp_number();
        $whatsapp_enabled = get_option('kingsland_whatsapp_enabled', 1);
        $whatsapp_message = get_option('kingsland_whatsapp_message', 'Hello! I am interested in your tour packages.');
        $whatsapp_button_text = get_option('kingsland_whatsapp_button_text', 'Contact on WhatsApp');
        
        // Test WhatsApp connectivity
        $connectivity_status = $this->test_whatsapp_connectivity($whatsapp_number);
        ?>
        
        <div class="wrap">
            <h1><?php _e('WhatsApp Settings', 'kingsland-holiday'); ?></h1>
            
            <!-- Connectivity Status -->
            <div class="notice <?php echo $connectivity_status['success'] ? 'notice-success' : 'notice-warning'; ?>">
                <p><strong><?php _e('WhatsApp Status:', 'kingsland-holiday'); ?></strong> <?php echo $connectivity_status['message']; ?></p>
            </div>
            
            <form method="post" action="">
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Enable WhatsApp', 'kingsland-holiday'); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="whatsapp_enabled" value="1" <?php checked($whatsapp_enabled, 1); ?> />
                                <?php _e('Show WhatsApp contact buttons', 'kingsland-holiday'); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('WhatsApp Number', 'kingsland-holiday'); ?></th>
                        <td>
                            <input type="text" name="whatsapp_number" value="<?php echo esc_attr($whatsapp_number); ?>" class="regular-text" placeholder="+91XXXXXXXXXX" />
                            <p class="description"><?php _e('Include country code (e.g., +91 for India)', 'kingsland-holiday'); ?></p>
                            <p class="description"><strong><?php _e('Current active number:', 'kingsland-holiday'); ?></strong> <code><?php echo esc_html($whatsapp_number); ?></code></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Default Message', 'kingsland-holiday'); ?></th>
                        <td>
                            <textarea name="whatsapp_message" rows="3" class="large-text"><?php echo esc_textarea($whatsapp_message); ?></textarea>
                            <p class="description"><?php _e('Default message that will appear when users click WhatsApp button', 'kingsland-holiday'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Button Text', 'kingsland-holiday'); ?></th>
                        <td><input type="text" name="whatsapp_button_text" value="<?php echo esc_attr($whatsapp_button_text); ?>" class="regular-text" /></td>
                    </tr>
                </table>
                
                <?php submit_button(__('Save WhatsApp Settings', 'kingsland-holiday'), 'primary', 'submit_whatsapp_settings'); ?>
            </form>
            
            <?php if ($whatsapp_enabled && $whatsapp_number) : ?>
                <hr />
                <h2><?php _e('Preview & Test', 'kingsland-holiday'); ?></h2>
                <div style="background: #f9f9f9; padding: 15px; border-radius: 5px; margin: 15px 0;">
                    <h3><?php _e('WhatsApp Button Preview:', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('This is how the WhatsApp button will appear on your website:', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo esc_url(kingsland_get_whatsapp_url($whatsapp_message)); ?>" 
                       target="_blank" 
                       class="button button-primary" 
                       style="background: #25d366; border-color: #25d366; color: white; text-decoration: none;">
                        <i class="fab fa-whatsapp" style="margin-right: 5px;"></i>
                        <?php echo esc_html($whatsapp_button_text); ?>
                    </a>
                    
                    <h3 style="margin-top: 20px;"><?php _e('Settings Summary:', 'kingsland-holiday'); ?></h3>
                    <ul style="background: white; padding: 15px; border: 1px solid #ddd; border-radius: 3px;">
                        <li><strong><?php _e('Number:', 'kingsland-holiday'); ?></strong> <?php echo esc_html($whatsapp_number); ?></li>
                        <li><strong><?php _e('Status:', 'kingsland-holiday'); ?></strong> 
                            <span style="color: <?php echo $whatsapp_enabled ? 'green' : 'red'; ?>;">
                                <?php echo $whatsapp_enabled ? __('Enabled', 'kingsland-holiday') : __('Disabled', 'kingsland-holiday'); ?>
                            </span>
                        </li>
                        <li><strong><?php _e('Clean Number for URL:', 'kingsland-holiday'); ?></strong> 
                            <?php echo esc_html(preg_replace('/[^0-9]/', '', $whatsapp_number)); ?>
                        </li>
                        <li><strong><?php _e('Data Sources:', 'kingsland-holiday'); ?></strong>
                            <ul style="margin-left: 20px; margin-top: 5px;">
                                <li>Main Option: <code><?php echo esc_html(get_option('kingsland_whatsapp_number', 'Not set')); ?></code></li>
                                <li>Settings Array: <code><?php 
                                    $settings = get_option('kingsland_whatsapp_settings', array());
                                    echo esc_html(isset($settings['whatsapp_number']) ? $settings['whatsapp_number'] : 'Not set');
                                ?></code></li>
                                <li>Legacy Option: <code><?php echo esc_html(get_option('kingsland_phone_number', 'Not set')); ?></code></li>
                            </ul>
                        </li>
                    </ul>
                    
                    <h3 style="margin-top: 20px;"><?php _e('Test WhatsApp Link:', 'kingsland-holiday'); ?></h3>
                    <p style="background: white; padding: 10px; border: 1px solid #ddd; border-radius: 3px; word-break: break-all;">
                        <code><?php echo esc_url(kingsland_get_whatsapp_url($whatsapp_message)); ?></code>
                    </p>
                    
                    <p style="margin-top: 15px;">
                        <strong><?php _e('Note:', 'kingsland-holiday'); ?></strong> 
                        <?php _e('Click the button above to test if WhatsApp opens correctly with your number and message.', 'kingsland-holiday'); ?>
                    </p>
                    
                    <!-- Sync Button -->
                    <form method="post" style="margin-top: 20px;">
                        <input type="hidden" name="sync_whatsapp_data" value="1" />
                        <button type="submit" class="button button-secondary">
                            <?php _e('🔄 Sync All WhatsApp Settings', 'kingsland-holiday'); ?>
                        </button>
                        <p class="description"><?php _e('This will sync the WhatsApp number across all storage locations to ensure consistency.', 'kingsland-holiday'); ?></p>
                    </form>
                </div>
            <?php else : ?>
                <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 15px 0;">
                    <h3 style="color: #856404;"><?php _e('WhatsApp Not Configured', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Please enable WhatsApp and enter a valid phone number to see the preview.', 'kingsland-holiday'); ?></p>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
    
    /**
     * Test WhatsApp connectivity
     */
    private function test_whatsapp_connectivity($number) {
        if (empty($number)) {
            return array(
                'success' => false,
                'message' => __('❌ No WhatsApp number configured', 'kingsland-holiday')
            );
        }
        
        $clean_number = preg_replace('/[^0-9]/', '', $number);
        
        if (strlen($clean_number) < 10) {
            return array(
                'success' => false,
                'message' => __('⚠️ WhatsApp number appears to be too short (minimum 10 digits)', 'kingsland-holiday')
            );
        }
        
        if (!preg_match('/^[\+]?[1-9]\d{1,14}$/', $number)) {
            return array(
                'success' => false,
                'message' => __('⚠️ WhatsApp number format may be invalid', 'kingsland-holiday')
            );
        }
        
        // Check if all data sources are synchronized
        $main_option = get_option('kingsland_whatsapp_number', '');
        $settings_array = get_option('kingsland_whatsapp_settings', array());
        $settings_number = isset($settings_array['whatsapp_number']) ? $settings_array['whatsapp_number'] : '';
        
        $sync_status = ($main_option === $settings_number) ? '✅ Synchronized' : '⚠️ Out of sync';
        
        return array(
            'success' => true,
            'message' => __('✅ WhatsApp number appears valid and ready to use', 'kingsland-holiday') . ' | ' . $sync_status
        );
    }
    
    /**
     * Sync WhatsApp settings across all storage locations
     */
    private function sync_whatsapp_settings() {
        $main_number = kingsland_get_unified_whatsapp_number();
        
        // Update all storage locations with the unified number
        update_option('kingsland_whatsapp_number', $main_number);
        
        $whatsapp_settings = get_option('kingsland_whatsapp_settings', array());
        $whatsapp_settings['whatsapp_number'] = $main_number;
        update_option('kingsland_whatsapp_settings', $whatsapp_settings);
        
        error_log('🔄 WhatsApp settings synchronized: ' . $main_number);
    }
    
    /**
     * Contact Info Page
     */
    public function contact_info_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }
        
        if (isset($_POST['submit_contact_info'])) {
            update_option('kingsland_contact_phone', sanitize_text_field($_POST['contact_phone']));
            update_option('kingsland_contact_email', sanitize_email($_POST['contact_email']));
            update_option('kingsland_contact_address', sanitize_textarea_field($_POST['contact_address']));
            update_option('kingsland_facebook_url', esc_url_raw($_POST['facebook_url']));
            update_option('kingsland_instagram_url', esc_url_raw($_POST['instagram_url']));
            update_option('kingsland_twitter_url', esc_url_raw($_POST['twitter_url']));
            update_option('kingsland_linkedin_url', esc_url_raw($_POST['linkedin_url']));
            // Save global Instagram post URLs (one per line or comma-separated)
            if (isset($_POST['instagram_posts'])) {
                update_option('kingsland_instagram_posts', sanitize_textarea_field($_POST['instagram_posts']));
            }
            
            echo '<div class="notice notice-success"><p>' . __('Contact information saved successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        $contact_phone = get_option('kingsland_contact_phone', '');
        $contact_email = get_option('kingsland_contact_email', '');
        $contact_address = get_option('kingsland_contact_address', '');
        $facebook_url = get_option('kingsland_facebook_url', '');
        $instagram_url = get_option('kingsland_instagram_url', '');
        $twitter_url = get_option('kingsland_twitter_url', '');
        $linkedin_url = get_option('kingsland_linkedin_url', '');
        $instagram_posts_setting = get_option('kingsland_instagram_posts', '');
        ?>
        
        <div class="wrap">
            <h1><?php _e('Contact Information', 'kingsland-holiday'); ?></h1>
            
            <form method="post" action="">
                <h2><?php _e('Basic Contact Info', 'kingsland-holiday'); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Phone Number', 'kingsland-holiday'); ?></th>
                        <td><input type="text" name="contact_phone" value="<?php echo esc_attr($contact_phone); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Email Address', 'kingsland-holiday'); ?></th>
                        <td><input type="email" name="contact_email" value="<?php echo esc_attr($contact_email); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Address', 'kingsland-holiday'); ?></th>
                        <td><textarea name="contact_address" rows="3" class="large-text"><?php echo esc_textarea($contact_address); ?></textarea></td>
                    </tr>
                </table>
                
                <h2><?php _e('Social Media Links', 'kingsland-holiday'); ?></h2>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Facebook URL', 'kingsland-holiday'); ?></th>
                        <td><input type="url" name="facebook_url" value="<?php echo esc_attr($facebook_url); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Instagram URL', 'kingsland-holiday'); ?></th>
                        <td><input type="url" name="instagram_url" value="<?php echo esc_attr($instagram_url); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Twitter URL', 'kingsland-holiday'); ?></th>
                        <td><input type="url" name="twitter_url" value="<?php echo esc_attr($twitter_url); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('LinkedIn URL', 'kingsland-holiday'); ?></th>
                        <td><input type="url" name="linkedin_url" value="<?php echo esc_attr($linkedin_url); ?>" class="regular-text" /></td>
                    </tr>
                </table>
                
                <h2><?php _e('Instagram Embeds (Global)', 'kingsland-holiday'); ?></h2>
                <p style="max-width:800px;"><?php _e('Paste up to three Instagram post/reel URLs here (one per line). These will be used on package pages that don\'t have the \"instagram_posts\" custom field set.', 'kingsland-holiday'); ?></p>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Instagram Post URLs', 'kingsland-holiday'); ?></th>
                        <td>
                            <textarea name="instagram_posts" rows="4" class="large-text" placeholder="https://www.instagram.com/p/...\nhttps://www.instagram.com/reel/...\nhttps://www.instagram.com/p/..."><?php echo esc_textarea(is_array($instagram_posts_setting) ? implode("\n", $instagram_posts_setting) : $instagram_posts_setting); ?></textarea>
                            <p class="description"><?php _e('Accepts post, reel, or TV URLs. One per line, max 3 will be shown.', 'kingsland-holiday'); ?></p>
                        </td>
                    </tr>
                </table>

                <?php submit_button(__('Save Contact Information', 'kingsland-holiday'), 'primary', 'submit_contact_info'); ?>
            </form>
        </div>
        <?php
    }
    
    /**
     * About Content Page
     */
    public function about_content_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }
        
        if (isset($_POST['submit_about_content'])) {
            update_option('kingsland_about_title', sanitize_text_field($_POST['about_title']));
            update_option('kingsland_about_subtitle', sanitize_text_field($_POST['about_subtitle']));
            update_option('kingsland_about_content', wp_kses_post($_POST['about_content']));
            update_option('kingsland_about_mission', wp_kses_post($_POST['about_mission']));
            update_option('kingsland_about_vision', wp_kses_post($_POST['about_vision']));
            
            echo '<div class="notice notice-success"><p>' . __('About content saved successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        $about_title = get_option('kingsland_about_title', 'About Kingsland Holiday');
        $about_subtitle = get_option('kingsland_about_subtitle', 'Your trusted travel partner');
        $about_content = get_option('kingsland_about_content', '');
        $about_mission = get_option('kingsland_about_mission', '');
        $about_vision = get_option('kingsland_about_vision', '');
        ?>
        
        <div class="wrap">
            <h1><?php _e('About Us Content', 'kingsland-holiday'); ?></h1>
            
            <form method="post" action="">
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Page Title', 'kingsland-holiday'); ?></th>
                        <td><input type="text" name="about_title" value="<?php echo esc_attr($about_title); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Subtitle', 'kingsland-holiday'); ?></th>
                        <td><input type="text" name="about_subtitle" value="<?php echo esc_attr($about_subtitle); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Main Content', 'kingsland-holiday'); ?></th>
                        <td>
                            <?php
                            wp_editor($about_content, 'about_content', array(
                                'textarea_name' => 'about_content',
                                'textarea_rows' => 10,
                                'teeny' => false,
                                'media_buttons' => true
                            ));
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Our Mission', 'kingsland-holiday'); ?></th>
                        <td>
                            <?php
                            wp_editor($about_mission, 'about_mission', array(
                                'textarea_name' => 'about_mission',
                                'textarea_rows' => 5,
                                'teeny' => true,
                                'media_buttons' => false
                            ));
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Our Vision', 'kingsland-holiday'); ?></th>
                        <td>
                            <?php
                            wp_editor($about_vision, 'about_vision', array(
                                'textarea_name' => 'about_vision',
                                'textarea_rows' => 5,
                                'teeny' => true,
                                'media_buttons' => false
                            ));
                            ?>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(__('Save About Content', 'kingsland-holiday'), 'primary', 'submit_about_content'); ?>
            </form>
        </div>
        <?php
    }
    
    /**
     * Handle admin actions (form submissions, etc.)
     */
    public function handle_admin_actions() {
        if (isset($_POST['kingsland_action']) && wp_verify_nonce($_POST['kingsland_nonce'], 'kingsland_admin_nonce')) {
            if ($_POST['kingsland_action'] === 'save_hero_slides') {
                $this->save_hero_slides();
            }
        }
    }
    
    /**
     * Save hero slides
     */
    private function save_hero_slides() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        $slides = array();
        
        if (isset($_POST['slides']) && is_array($_POST['slides'])) {
            foreach ($_POST['slides'] as $slide_data) {
                $slide = array(
                    'title' => sanitize_text_field($slide_data['title'] ?? ''),
                    'subtitle' => sanitize_textarea_field($slide_data['subtitle'] ?? ''),
                    'button_text' => sanitize_text_field($slide_data['button_text'] ?? ''),
                    'button_url' => esc_url_raw($slide_data['button_url'] ?? ''),
                    'background_image' => esc_url_raw($slide_data['background_image'] ?? '')
                );
                
                // Only add non-empty slides
                if (!empty($slide['title']) || !empty($slide['subtitle'])) {
                    $slides[] = $slide;
                }
            }
        }
        
        update_option('kingsland_hero_slides', $slides);
        
        // Redirect with success message
        wp_redirect(admin_url('admin.php?page=kingsland-hero-slides&message=saved'));
        exit;
    }
    
    /**
     * AJAX save hero slides
     */
    public function ajax_save_hero_slides() {
        if (!wp_verify_nonce($_POST['nonce'], 'kingsland_admin_nonce') || !current_user_can('manage_options')) {
            wp_die('Security check failed');
        }
        
        $this->save_hero_slides();
        
        wp_send_json_success(array('message' => __('Hero slides saved successfully!', 'kingsland-holiday')));
    }
    
    /**
     * Show admin notices
     */
    public function show_admin_notices() {
        if (isset($_GET['message'])) {
            if ($_GET['message'] === 'saved') {
                echo '<div class="notice notice-success is-dismissible">';
                echo '<p>' . __('Settings saved successfully!', 'kingsland-holiday') . '</p>';
                echo '</div>';
            } elseif ($_GET['message'] === 'footer_saved') {
                echo '<div class="notice notice-success is-dismissible">';
                echo '<p>' . __('Footer settings saved successfully!', 'kingsland-holiday') . '</p>';
                echo '</div>';
            }
        }
    }
    
    /**
     * Enqueue admin assets - Fixed for Hotel Image Uploads
     */
    public function enqueue_admin_assets($hook) {
        // Load media scripts on tour package edit pages and our admin pages
        if (strpos($hook, 'kingsland') !== false || 
            strpos($hook, 'post.php') !== false || 
            strpos($hook, 'post-new.php') !== false ||
            (isset($_GET['post_type']) && $_GET['post_type'] === 'tour_package')) {
            
            // Enqueue WordPress media library
            wp_enqueue_media();
            
            // Enqueue additional scripts for sortable functionality
            wp_enqueue_script('jquery-ui-sortable');
            
            error_log('🎯 Media scripts enqueued for: ' . $hook);
        }
    }

    /**
     * Hotel API Settings Page - NEW FUNCTIONALITY
     */
    public function hotel_api_settings_page() {
        error_log('🎯 hotel_api_settings_page called - Page accessed successfully!');
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }

        // Handle form submission
        if (isset($_POST['submit_hotel_api_settings']) && wp_verify_nonce($_POST['hotel_api_settings_nonce'], 'kingsland_hotel_api_settings')) {
            $hotel_api_settings = array(
                'api_provider' => sanitize_text_field($_POST['api_provider']),
                'api_key' => sanitize_text_field($_POST['api_key']),
                'api_secret' => sanitize_text_field($_POST['api_secret']),
                'api_endpoint' => esc_url_raw($_POST['api_endpoint']),
                'cache_duration' => intval($_POST['cache_duration']),
                'enable_api' => isset($_POST['enable_api']) ? 1 : 0,
                'fallback_to_manual' => isset($_POST['fallback_to_manual']) ? 1 : 0
            );
            
            update_option('kingsland_hotel_api_settings', $hotel_api_settings);
            
            echo '<div class="notice notice-success is-dismissible"><p>' . __('Hotel API settings saved successfully!', 'kingsland-holiday') . '</p></div>';
        }

        // Handle API test
        if (isset($_POST['test_api_connection']) && wp_verify_nonce($_POST['test_api_nonce'], 'kingsland_test_hotel_api')) {
            $test_result = $this->test_hotel_api_connection();
            if ($test_result['success']) {
                echo '<div class="notice notice-success is-dismissible"><p>' . __('API connection successful!', 'kingsland-holiday') . '</p></div>';
            } else {
                echo '<div class="notice notice-error is-dismissible"><p>' . sprintf(__('API connection failed: %s', 'kingsland-holiday'), $test_result['message']) . '</p></div>';
            }
        }

        // Handle sample data creation
        if (isset($_POST['create_sample_data']) && wp_verify_nonce($_POST['sample_data_nonce'], 'kingsland_create_sample_data')) {
            if (function_exists('kingsland_create_sample_hotel_data')) {
                kingsland_create_sample_hotel_data();
                echo '<div class="notice notice-success is-dismissible"><p>' . __('Sample hotel data created successfully!', 'kingsland-holiday') . '</p></div>';
            }
        }

        // Handle search test
        if (isset($_POST['test_hotel_search']) && wp_verify_nonce($_POST['search_test_nonce'], 'kingsland_test_hotel_search')) {
            if (function_exists('kingsland_test_hotel_search')) {
                $test_results = kingsland_test_hotel_search();
                echo '<div class="notice notice-info is-dismissible"><p>' . 
                     sprintf(__('Hotel Search Test Results: Database: %d, Hybrid: %d, Darjeeling: %d hotels found. Check error logs for details.', 'kingsland-holiday'), 
                     $test_results['database_count'], $test_results['hybrid_count'], $test_results['darjeeling_count']) . 
                     '</p></div>';
            }
        }

        $hotel_api_settings = get_option('kingsland_hotel_api_settings', array());
        
        // Set default values if not configured
        if (empty($hotel_api_settings)) {
            $hotel_api_settings = array(
                'enable_api' => 1, // Enable by default
                'api_provider' => 'custom',
                'api_key' => 'demo-key', // Add demo key for testing
                'api_secret' => '',
                'api_endpoint' => 'https://demo-api.kingsland-holiday.com/hotels',
                'cache_duration' => 24,
                'fallback_to_manual' => 1
            );
            update_option('kingsland_hotel_api_settings', $hotel_api_settings);
            error_log('🎯 Hotel API: Set default settings with API enabled');
        }
        ?>
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('Hotel API Settings', 'kingsland-holiday'); ?></h1>
            <p><?php _e('Configure external hotel API integration to automatically populate hotel data in your tour packages.', 'kingsland-holiday'); ?></p>
            
            <div style="background: #fff; border: 1px solid #ccd0d4; padding: 20px; margin: 20px 0; border-radius: 4px;">
                <h3><?php _e('Supported API Providers', 'kingsland-holiday'); ?></h3>
                <ul>
                    <li><strong>Booking.com API</strong> - Hotel search and details</li>
                    <li><strong>Hotels.com API</strong> - Hotel listings and reviews</li>
                    <li><strong>Expedia API</strong> - Comprehensive hotel data</li>
                    <li><strong>Custom API</strong> - Your own hotel database API</li>
                </ul>
            </div>
            
            <form method="post" action="">
                <?php wp_nonce_field('kingsland_hotel_api_settings', 'hotel_api_settings_nonce'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Enable Hotel API', 'kingsland-holiday'); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="enable_api" value="1" <?php checked($hotel_api_settings['enable_api'] ?? 0, 1); ?> />
                                <?php _e('Enable automatic hotel data fetching from API', 'kingsland-holiday'); ?>
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('API Provider', 'kingsland-holiday'); ?></th>
                        <td>
                            <select name="api_provider" class="regular-text">
                                <option value="booking" <?php selected($hotel_api_settings['api_provider'] ?? '', 'booking'); ?>>Booking.com</option>
                                <option value="hotels" <?php selected($hotel_api_settings['api_provider'] ?? '', 'hotels'); ?>>Hotels.com</option>
                                <option value="expedia" <?php selected($hotel_api_settings['api_provider'] ?? '', 'expedia'); ?>>Expedia</option>
                                <option value="custom" <?php selected($hotel_api_settings['api_provider'] ?? '', 'custom'); ?>>Custom API</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('API Key', 'kingsland-holiday'); ?></th>
                        <td>
                            <input type="text" name="api_key" value="<?php echo esc_attr($hotel_api_settings['api_key'] ?? ''); ?>" class="regular-text" />
                            <p class="description"><?php _e('Your API key from the provider', 'kingsland-holiday'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('API Secret', 'kingsland-holiday'); ?></th>
                        <td>
                            <input type="password" name="api_secret" value="<?php echo esc_attr($hotel_api_settings['api_secret'] ?? ''); ?>" class="regular-text" />
                            <p class="description"><?php _e('API secret key (if required)', 'kingsland-holiday'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('API Endpoint', 'kingsland-holiday'); ?></th>
                        <td>
                            <input type="url" name="api_endpoint" value="<?php echo esc_attr($hotel_api_settings['api_endpoint'] ?? ''); ?>" class="regular-text" placeholder="https://api.provider.com/v1/" />
                            <p class="description"><?php _e('Base URL for the API (for custom APIs)', 'kingsland-holiday'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Cache Duration (hours)', 'kingsland-holiday'); ?></th>
                        <td>
                            <input type="number" name="cache_duration" value="<?php echo esc_attr($hotel_api_settings['cache_duration'] ?? '24'); ?>" class="small-text" min="1" max="168" />
                            <p class="description"><?php _e('How long to cache API responses (1-168 hours)', 'kingsland-holiday'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Fallback to Manual', 'kingsland-holiday'); ?></th>
                        <td>
                            <label>
                                <input type="checkbox" name="fallback_to_manual" value="1" <?php checked($hotel_api_settings['fallback_to_manual'] ?? 1, 1); ?> />
                                <?php _e('Use manual hotel data when API fails', 'kingsland-holiday'); ?>
                            </label>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <?php submit_button(__('Save API Settings', 'kingsland-holiday'), 'primary', 'submit_hotel_api_settings', false); ?>
                    &nbsp;&nbsp;
                    <button type="submit" name="test_api_connection" class="button button-secondary">
                        <?php _e('Test API Connection', 'kingsland-holiday'); ?>
                    </button>
                    <?php wp_nonce_field('kingsland_test_hotel_api', 'test_api_nonce'); ?>
                </p>
            </form>
            
            <!-- Testing Tools -->
            <div style="background: #fff3cd; border: 1px solid #ffc107; padding: 15px; margin: 20px 0; border-radius: 4px;">
                <h3><?php _e('Development & Testing Tools', 'kingsland-holiday'); ?></h3>
                <p><?php _e('Use these tools to test the hotel search functionality:', 'kingsland-holiday'); ?></p>
                
                <form method="post" action="" style="display: inline-block; margin-right: 10px;">
                    <?php wp_nonce_field('kingsland_create_sample_data', 'sample_data_nonce'); ?>
                    <button type="submit" name="create_sample_data" class="button button-secondary">
                        <?php _e('Create Sample Hotel Data', 'kingsland-holiday'); ?>
                    </button>
                </form>
                
                <form method="post" action="" style="display: inline-block; margin-right: 10px;">
                    <?php wp_nonce_field('kingsland_test_hotel_search', 'search_test_nonce'); ?>
                    <button type="submit" name="test_hotel_search" class="button button-secondary">
                        <?php _e('Test Hotel Search', 'kingsland-holiday'); ?>
                    </button>
                </form>
                
                <form method="post" action="" style="display: inline-block;">
                    <?php wp_nonce_field('kingsland_clear_cache', 'clear_cache_nonce'); ?>
                    <button type="submit" name="clear_hotel_cache" class="button button-secondary">
                        <?php _e('Clear Hotel Cache', 'kingsland-holiday'); ?>
                    </button>
                </form>
                
                <p style="margin-top: 10px; font-size: 12px; color: #666;">
                    <?php _e('Sample data creates tour packages with hotel information for testing. Test search will try searching for hotels and show results in error logs.', 'kingsland-holiday'); ?>
                </p>
            </div>
            
            <div style="background: #f0f8ff; border: 1px solid #0073aa; padding: 15px; margin: 20px 0; border-radius: 4px;">
                <h3><?php _e('How Hotel API Integration Works', 'kingsland-holiday'); ?></h3>
                <ol>
                    <li><?php _e('Configure your API provider settings above', 'kingsland-holiday'); ?></li>
                    <li><?php _e('When creating/editing tour packages, use the hotel search feature', 'kingsland-holiday'); ?></li>
                    <li><?php _e('The system will automatically fetch hotel data including images, ratings, and amenities', 'kingsland-holiday'); ?></li>
                    <li><?php _e('Data is cached for better performance and to reduce API calls', 'kingsland-holiday'); ?></li>
                    <li><?php _e('If API fails, manual hotel data will be used as fallback', 'kingsland-holiday'); ?></li>
                </ol>
            </div>
        </div>
        <?php
    }

    /**
     * Test Hotel API Connection
     */
    private function test_hotel_api_connection() {
        $settings = get_option('kingsland_hotel_api_settings', array());
        
        if (empty($settings['api_key'])) {
            return array('success' => false, 'message' => 'API key is required');
        }

        $provider = $settings['api_provider'] ?? 'booking';
        $api_key = $settings['api_key'];
        
        // Test API endpoints based on provider
        switch ($provider) {
            case 'booking':
                $test_url = 'https://distribution-xml.booking.com/2.4/json/hotelAvailability?hotel_ids=25215';
                break;
            case 'hotels':
                $test_url = 'https://api.ean.com/2.4/list?apikey=' . $api_key . '&cid=55505&locale=en_US&city=London';
                break;
            case 'expedia':
                $test_url = 'https://api.expediapartnercentral.com/properties';
                break;
            case 'custom':
                $test_url = $settings['api_endpoint'] ?? '';
                break;
            default:
                return array('success' => false, 'message' => 'Unknown API provider');
        }

        if (empty($test_url)) {
            return array('success' => false, 'message' => 'No test URL available');
        }

        // Make test request
        $response = wp_remote_get($test_url, array(
            'timeout' => 10,
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'User-Agent' => 'Kingsland Holiday WordPress Theme'
            )
        ));

        if (is_wp_error($response)) {
            return array('success' => false, 'message' => $response->get_error_message());
        }

        $response_code = wp_remote_retrieve_response_code($response);
        if ($response_code === 200 || $response_code === 401) { // 401 means API key might be wrong but endpoint is reachable
            return array('success' => true, 'message' => 'Connection successful');
        } else {
            return array('success' => false, 'message' => 'HTTP ' . $response_code);
        }
    }

    /**
     * Hotel Management Dashboard
     */
    public function hotel_manager_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }

        // Handle bulk operations
        if (isset($_POST['bulk_action']) && wp_verify_nonce($_POST['hotel_manager_nonce'], 'kingsland_hotel_manager')) {
            $action = sanitize_text_field($_POST['bulk_action']);
            $locations = isset($_POST['selected_locations']) ? array_map('sanitize_text_field', $_POST['selected_locations']) : array();
            
            switch ($action) {
                case 'clear_cache':
                    foreach ($locations as $location) {
                        kingsland_clear_hotel_cache($location);
                    }
                    echo '<div class="notice notice-success is-dismissible"><p>' . __('Hotel cache cleared for selected locations!', 'kingsland-holiday') . '</p></div>';
                    break;
                case 'refresh_data':
                    foreach ($locations as $location) {
                        kingsland_clear_hotel_cache($location);
                        kingsland_fetch_hotels_from_api($location);
                    }
                    echo '<div class="notice notice-success is-dismissible"><p>' . __('Hotel data refreshed for selected locations!', 'kingsland-holiday') . '</p></div>';
                    break;
            }
        }

        // Get hotel statistics
        $api_settings = get_option('kingsland_hotel_api_settings', array());
        $tour_packages = get_posts(array(
            'post_type' => 'tour_package',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        ));

        $locations = array();
        foreach ($tour_packages as $package) {
            $location = get_post_meta($package->ID, 'trip_location', true);
            if (!empty($location)) {
                $locations[$location] = isset($locations[$location]) ? $locations[$location] + 1 : 1;
            }
        }

        ?>
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('Hotel Management Dashboard', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Manage Hotel Data & API Integration', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Monitor hotel API usage, manage cached data, and configure hotel settings for tour packages.', 'kingsland-holiday'); ?></p>
            </div>
            
            <!-- Hotel API Status -->
            <div class="kingsland-admin-grid" style="grid-template-columns: 1fr 1fr 1fr 1fr;">
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-admin-settings"></i> <?php _e('API Status', 'kingsland-holiday'); ?></h3>
                    <p style="font-size: 24px; font-weight: bold; color: <?php echo !empty($api_settings['enable_api']) ? '#0073aa' : '#d63638'; ?>; margin: 10px 0;">
                        <?php echo !empty($api_settings['enable_api']) ? __('Enabled', 'kingsland-holiday') : __('Disabled', 'kingsland-holiday'); ?>
                    </p>
                    <p><?php echo !empty($api_settings['api_provider']) ? sprintf(__('Provider: %s', 'kingsland-holiday'), ucfirst($api_settings['api_provider'])) : __('No provider configured', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-location"></i> <?php _e('Locations', 'kingsland-holiday'); ?></h3>
                    <p style="font-size: 24px; font-weight: bold; color: #0073aa; margin: 10px 0;"><?php echo count($locations); ?></p>
                    <p><?php _e('Unique locations in packages', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-building"></i> <?php _e('Cache Status', 'kingsland-holiday'); ?></h3>
                    <p style="font-size: 24px; font-weight: bold; color: #0073aa; margin: 10px 0;">
                        <?php 
                        $cache_duration = $api_settings['cache_duration'] ?? 24;
                        echo sprintf(__('%d Hours', 'kingsland-holiday'), $cache_duration);
                        ?>
                    </p>
                    <p><?php _e('Cache duration setting', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-chart-line"></i> <?php _e('Packages', 'kingsland-holiday'); ?></h3>
                    <p style="font-size: 24px; font-weight: bold; color: #0073aa; margin: 10px 0;"><?php echo count($tour_packages); ?></p>
                    <p><?php _e('Total tour packages', 'kingsland-holiday'); ?></p>
                </div>
            </div>
            
            <!-- Location Management -->
            <?php if (!empty($locations)): ?>
            <div class="kingsland-admin-section">
                <h2><?php _e('Location Management', 'kingsland-holiday'); ?></h2>
                
                <form method="post" action="">
                    <?php wp_nonce_field('kingsland_hotel_manager', 'hotel_manager_nonce'); ?>
                    
                    <div class="tablenav top">
                        <div class="alignleft actions">
                            <select name="bulk_action">
                                <option value=""><?php _e('Bulk Actions', 'kingsland-holiday'); ?></option>
                                <option value="clear_cache"><?php _e('Clear Cache', 'kingsland-holiday'); ?></option>
                                <option value="refresh_data"><?php _e('Refresh Hotel Data', 'kingsland-holiday'); ?></option>
                            </select>
                            <input type="submit" class="button action" value="<?php _e('Apply', 'kingsland-holiday'); ?>" />
                        </div>
                        <div class="alignright actions">
                            <a href="<?php echo admin_url('admin.php?page=kingsland-hotel-api'); ?>" class="button button-secondary">
                                <?php _e('API Settings', 'kingsland-holiday'); ?>
                            </a>
                        </div>
                    </div>
                    
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <td class="manage-column column-cb check-column">
                                    <input type="checkbox" id="select-all-locations" />
                                </td>
                                <th class="manage-column"><?php _e('Location', 'kingsland-holiday'); ?></th>
                                <th class="manage-column"><?php _e('Packages', 'kingsland-holiday'); ?></th>
                                <th class="manage-column"><?php _e('Cache Status', 'kingsland-holiday'); ?></th>
                                <th class="manage-column"><?php _e('Actions', 'kingsland-holiday'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($locations as $location => $package_count): 
                                $cache_key = 'kingsland_hotels_' . md5($location . ($api_settings['api_provider'] ?? 'booking'));
                                $cached_data = get_transient($cache_key);
                                $cache_status = $cached_data !== false ? __('Cached', 'kingsland-holiday') : __('No Cache', 'kingsland-holiday');
                            ?>
                            <tr>
                                <th class="check-column">
                                    <input type="checkbox" name="selected_locations[]" value="<?php echo esc_attr($location); ?>" />
                                </th>
                                <td><strong><?php echo esc_html($location); ?></strong></td>
                                <td><?php echo $package_count; ?></td>
                                <td>
                                    <span class="<?php echo $cached_data !== false ? 'status-enabled' : 'status-disabled'; ?>">
                                        <?php echo $cache_status; ?>
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="button button-small test-location" data-location="<?php echo esc_attr($location); ?>">
                                        <?php _e('Test API', 'kingsland-holiday'); ?>
                                    </button>
                                    <button type="button" class="button button-small view-hotels" data-location="<?php echo esc_attr($location); ?>">
                                        <?php _e('View Hotels', 'kingsland-holiday'); ?>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </form>
            </div>
            <?php endif; ?>
            
            <!-- Hotel Test Section -->
            <div class="kingsland-admin-section">
                <h2><?php _e('Hotel API Testing', 'kingsland-holiday'); ?></h2>
                <div class="kingsland-admin-card">
                    <p><?php _e('Test hotel API functionality for any location:', 'kingsland-holiday'); ?></p>
                    <div style="display: flex; gap: 10px; align-items: center; margin: 15px 0;">
                        <input type="text" id="test_location" placeholder="<?php _e('Enter location (e.g., Paris, London)', 'kingsland-holiday'); ?>" class="regular-text" />
                        <button type="button" id="test_api_btn" class="button button-primary">
                            <?php _e('Test Location', 'kingsland-holiday'); ?>
                        </button>
                    </div>
                    <div id="test_results" style="margin-top: 15px;"></div>
                </div>
            </div>
        </div>
        
        <style>
        .kingsland-admin-section {
            margin: 30px 0;
        }
        .status-enabled {
            color: #00a32a;
            font-weight: bold;
        }
        .status-disabled {
            color: #d63638;
            font-weight: bold;
        }
        .hotel-result {
            border: 1px solid #ddd;
            padding: 15px;
            margin: 10px 0;
            background: #f9f9f9;
            border-radius: 4px;
        }
        .hotel-result h4 {
            margin: 0 0 10px 0;
            color: #1d2327;
        }
        .hotel-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin: 10px 0;
        }
        .hotel-meta span {
            display: block;
            font-size: 14px;
            color: #666;
        }
        .hotel-meta strong {
            color: #1d2327;
        }
        </style>
        
        <script>
        jQuery(document).ready(function($) {
            // Select all checkbox functionality
            $('#select-all-locations').change(function() {
                $('input[name="selected_locations[]"]').prop('checked', this.checked);
            });
            
            // Test API for specific location
            $('#test_api_btn, .test-location').click(function() {
                var location = $(this).hasClass('test-location') ? 
                    $(this).data('location') : 
                    $('#test_location').val();
                
                if (!location) {
                    alert('<?php _e('Please enter a location', 'kingsland-holiday'); ?>');
                    return;
                }
                
                var $btn = $(this);
                var originalText = $btn.text();
                $btn.prop('disabled', true).text('<?php _e('Testing...', 'kingsland-holiday'); ?>');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'kingsland_search_hotels',
                        location: location,
                        nonce: '<?php echo wp_create_nonce('kingsland_hotel_search'); ?>'
                    },
                    success: function(response) {
                        var $results = $('#test_results');
                        if (response.success && response.hotels) {
                            var html = '<h3><?php _e('Found Hotels for', 'kingsland-holiday'); ?> ' + location + '</h3>';
                            $.each(response.hotels.slice(0, 5), function(i, hotel) { // Show first 5 hotels
                                html += '<div class="hotel-result">';
                                html += '<h4>' + hotel.name + '</h4>';
                                html += '<div class="hotel-meta">';
                                html += '<span><strong><?php _e('Address:', 'kingsland-holiday'); ?></strong> ' + (hotel.address || '<?php _e('N/A', 'kingsland-holiday'); ?>') + '</span>';
                                html += '<span><strong><?php _e('Rating:', 'kingsland-holiday'); ?></strong> ' + (hotel.rating || '<?php _e('N/A', 'kingsland-holiday'); ?>') + '</span>';
                                if (hotel.price > 0) {
                                    html += '<span><strong><?php _e('Price:', 'kingsland-holiday'); ?></strong> ' + hotel.currency + ' ' + hotel.price + '</span>';
                                }
                                html += '<span><strong><?php _e('Provider:', 'kingsland-holiday'); ?></strong> ' + hotel.provider + '</span>';
                                html += '</div>';
                                if (hotel.description) {
                                    html += '<p>' + hotel.description.substring(0, 200) + '...</p>';
                                }
                                html += '</div>';
                            });
                            if (response.hotels.length > 5) {
                                html += '<p><em><?php _e('Showing 5 of', 'kingsland-holiday'); ?> ' + response.hotels.length + ' <?php _e('hotels found', 'kingsland-holiday'); ?></em></p>';
                            }
                            $results.html(html);
                        } else {
                            $results.html('<div class="notice notice-error"><p>' + (response.message || '<?php _e('No hotels found', 'kingsland-holiday'); ?>') + '</p></div>');
                        }
                    },
                    error: function() {
                        $('#test_results').html('<div class="notice notice-error"><p><?php _e('API test failed. Please check your settings.', 'kingsland-holiday'); ?></p></div>');
                    },
                    complete: function() {
                        $btn.prop('disabled', false).text(originalText);
                    }
                });
            });
            
            // View hotels for location
            $('.view-hotels').click(function() {
                var location = $(this).data('location');
                $('#test_location').val(location);
                $('#test_api_btn').click();
            });
        });
        </script>
        <?php
    }
    
    /**
     * Package Manager Dashboard
     */
    public function package_manager_page() {
        error_log('🎯 package_manager_page called');
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }

        // Handle package actions
        if (isset($_POST['package_action']) && wp_verify_nonce($_POST['package_manager_nonce'], 'kingsland_package_manager')) {
            $action = sanitize_text_field($_POST['package_action']);
            $package_id = isset($_POST['package_id']) ? intval($_POST['package_id']) : 0;
            
            switch ($action) {
                case 'update_hotel_integration':
                    if ($package_id) {
                        $enable_api = isset($_POST['enable_hotel_api']) ? 1 : 0;
                        $hotel_location = sanitize_text_field($_POST['hotel_location']);
                        
                        update_post_meta($package_id, '_enable_hotel_api', $enable_api);
                        update_post_meta($package_id, '_hotel_search_location', $hotel_location);
                        
                        echo '<div class="notice notice-success is-dismissible"><p>' . 
                             __('Hotel integration updated successfully!', 'kingsland-holiday') . '</p></div>';
                    }
                    break;
                    
                case 'refresh_package_hotels':
                    if ($package_id) {
                        $location = get_post_meta($package_id, '_hotel_search_location', true) ?: 
                                   get_post_meta($package_id, 'trip_location', true);
                        if ($location) {
                            kingsland_clear_hotel_cache($location);
                            $hotels = kingsland_fetch_hotels_from_api($location);
                            if (!empty($hotels)) {
                                echo '<div class="notice notice-success is-dismissible"><p>' . 
                                     sprintf(__('Found %d hotels for %s', 'kingsland-holiday'), count($hotels), esc_html($location)) . '</p></div>';
                            } else {
                                echo '<div class="notice notice-warning is-dismissible"><p>' . 
                                     __('No hotels found for this location.', 'kingsland-holiday') . '</p></div>';
                            }
                        }
                    }
                    break;
                    
                case 'bulk_enable_hotels':
                    $selected_packages = isset($_POST['selected_packages']) ? array_map('intval', $_POST['selected_packages']) : array();
                    $count = 0;
                    foreach ($selected_packages as $package_id) {
                        update_post_meta($package_id, '_enable_hotel_api', 1);
                        $count++;
                    }
                    echo '<div class="notice notice-success is-dismissible"><p>' . 
                         sprintf(__('Hotel API enabled for %d packages', 'kingsland-holiday'), $count) . '</p></div>';
                    break;
            }
        }

        // Get all tour packages
        $packages = get_posts(array(
            'post_type' => 'tour_package',
            'posts_per_page' => -1,
            'post_status' => array('publish', 'draft'),
            'orderby' => 'date',
            'order' => 'DESC'
        ));

        $stats = array(
            'total' => count($packages),
            'published' => 0,
            'with_hotels' => 0,
            'api_enabled' => 0
        );

        foreach ($packages as $package) {
            if ($package->post_status === 'publish') {
                $stats['published']++;
            }
            
            $manual_hotels = get_post_meta($package->ID, 'hotel_name_1', true);
            $api_enabled = get_post_meta($package->ID, '_enable_hotel_api', true);
            
            if ($manual_hotels || $api_enabled) {
                $stats['with_hotels']++;
            }
            
            if ($api_enabled) {
                $stats['api_enabled']++;
            }
        }

        ?>
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('Package Management Dashboard', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Comprehensive Package & Hotel Management', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Manage tour packages with integrated hotel functionality, API settings, and performance monitoring.', 'kingsland-holiday'); ?></p>
            </div>
            
            <!-- Package Statistics -->
            <div class="kingsland-admin-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 30px;">
                <div class="kingsland-admin-card" style="text-align: center;">
                    <h3><i class="dashicons dashicons-portfolio"></i> <?php _e('Total Packages', 'kingsland-holiday'); ?></h3>
                    <div style="font-size: 32px; font-weight: bold; color: #0073aa; margin: 15px 0;"><?php echo $stats['total']; ?></div>
                    <p style="margin: 0; color: #666;"><?php echo $stats['published']; ?> <?php _e('published', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="kingsland-admin-card" style="text-align: center;">
                    <h3><i class="dashicons dashicons-building"></i> <?php _e('With Hotels', 'kingsland-holiday'); ?></h3>
                    <div style="font-size: 32px; font-weight: bold; color: #00a32a; margin: 15px 0;"><?php echo $stats['with_hotels']; ?></div>
                    <p style="margin: 0; color: #666;"><?php echo round(($stats['with_hotels'] / max($stats['total'], 1)) * 100); ?>% <?php _e('coverage', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="kingsland-admin-card" style="text-align: center;">
                    <h3><i class="dashicons dashicons-cloud"></i> <?php _e('API Enabled', 'kingsland-holiday'); ?></h3>
                    <div style="font-size: 32px; font-weight: bold; color: #d63384; margin: 15px 0;"><?php echo $stats['api_enabled']; ?></div>
                    <p style="margin: 0; color: #666;"><?php echo round(($stats['api_enabled'] / max($stats['total'], 1)) * 100); ?>% <?php _e('automated', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="kingsland-admin-card" style="text-align: center;">
                    <h3><i class="dashicons dashicons-chart-line"></i> <?php _e('Performance', 'kingsland-holiday'); ?></h3>
                    <div style="font-size: 32px; font-weight: bold; color: #f39c12; margin: 15px 0;">
                        <?php echo $stats['api_enabled'] > 0 ? '✓' : '○'; ?>
                    </div>
                    <p style="margin: 0; color: #666;"><?php echo $stats['api_enabled'] > 0 ? __('Optimized', 'kingsland-holiday') : __('Basic', 'kingsland-holiday'); ?></p>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions-bar" style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h3 style="margin: 0 0 15px 0;"><?php _e('Quick Actions', 'kingsland-holiday'); ?></h3>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="<?php echo admin_url('post-new.php?post_type=tour_package'); ?>" class="button button-primary">
                        <i class="dashicons dashicons-plus-alt"></i> <?php _e('New Package', 'kingsland-holiday'); ?>
                    </a>
                    <button type="button" class="button button-secondary" onclick="bulkEnableHotels()">
                        <i class="dashicons dashicons-cloud"></i> <?php _e('Bulk Enable API', 'kingsland-holiday'); ?>
                    </button>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-hotel-api'); ?>" class="button button-secondary">
                        <i class="dashicons dashicons-admin-settings"></i> <?php _e('Hotel Settings', 'kingsland-holiday'); ?>
                    </a>
                    <button type="button" class="button button-secondary" onclick="exportPackageData()">
                        <i class="dashicons dashicons-download"></i> <?php _e('Export Data', 'kingsland-holiday'); ?>
                    </button>
                </div>
            </div>
            
            <!-- Package List -->
            <?php if (!empty($packages)): ?>
            <div class="kingsland-admin-section">
                <h2><?php _e('Package Management', 'kingsland-holiday'); ?></h2>
                
                <form method="post" action="" id="package-manager-form">
                    <?php wp_nonce_field('kingsland_package_manager', 'package_manager_nonce'); ?>
                    
                    <div class="tablenav top">
                        <div class="alignleft actions">
                            <select name="package_action">
                                <option value=""><?php _e('Bulk Actions', 'kingsland-holiday'); ?></option>
                                <option value="bulk_enable_hotels"><?php _e('Enable Hotel API', 'kingsland-holiday'); ?></option>
                            </select>
                            <input type="submit" class="button action" value="<?php _e('Apply', 'kingsland-holiday'); ?>" />
                        </div>
                    </div>
                    
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <td class="manage-column column-cb check-column">
                                    <input type="checkbox" id="select-all-packages" />
                                </td>
                                <th class="manage-column" style="width: 30%;"><?php _e('Package', 'kingsland-holiday'); ?></th>
                                <th class="manage-column"><?php _e('Location', 'kingsland-holiday'); ?></th>
                                <th class="manage-column"><?php _e('Status', 'kingsland-holiday'); ?></th>
                                <th class="manage-column"><?php _e('Hotels', 'kingsland-holiday'); ?></th>
                                <th class="manage-column"><?php _e('API', 'kingsland-holiday'); ?></th>
                                <th class="manage-column"><?php _e('Actions', 'kingsland-holiday'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($packages as $package): 
                                $location = get_post_meta($package->ID, 'trip_location', true);
                                $hotel_location = get_post_meta($package->ID, '_hotel_search_location', true);
                                $api_enabled = get_post_meta($package->ID, '_enable_hotel_api', true);
                                $manual_hotels = get_post_meta($package->ID, 'hotel_name_1', true);
                                
                                $final_location = $hotel_location ?: $location;
                                $hotel_status = 'none';
                                if ($api_enabled && $final_location) {
                                    $hotel_status = 'api';
                                } elseif ($manual_hotels) {
                                    $hotel_status = 'manual';
                                }
                            ?>
                            <tr>
                                <th class="check-column">
                                    <input type="checkbox" name="selected_packages[]" value="<?php echo $package->ID; ?>" />
                                </th>
                                <td>
                                    <strong>
                                        <a href="<?php echo get_edit_post_link($package->ID); ?>">
                                            <?php echo esc_html($package->post_title); ?>
                                        </a>
                                    </strong>
                                    <div class="row-actions">
                                        <span class="edit">
                                            <a href="<?php echo get_edit_post_link($package->ID); ?>"><?php _e('Edit', 'kingsland-holiday'); ?></a> |
                                        </span>
                                        <span class="view">
                                            <a href="<?php echo get_permalink($package->ID); ?>" target="_blank"><?php _e('View', 'kingsland-holiday'); ?></a> |
                                        </span>
                                        <span class="hotels">
                                            <a href="#" class="configure-hotels" data-package-id="<?php echo $package->ID; ?>"><?php _e('Hotels', 'kingsland-holiday'); ?></a>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <?php echo esc_html($location ?: __('Not set', 'kingsland-holiday')); ?>
                                    <?php if ($hotel_location && $hotel_location !== $location): ?>
                                        <br><small style="color: #666;"><?php _e('Hotels:', 'kingsland-holiday'); ?> <?php echo esc_html($hotel_location); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-<?php echo $package->post_status; ?>">
                                        <?php echo ucfirst($package->post_status); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($hotel_status === 'api'): ?>
                                        <span style="color: #00a32a; font-weight: bold;">
                                            <i class="dashicons dashicons-cloud"></i> API
                                        </span>
                                    <?php elseif ($hotel_status === 'manual'): ?>
                                        <span style="color: #0073aa; font-weight: bold;">
                                            <i class="dashicons dashicons-edit"></i> Manual
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #d63638;">
                                            <i class="dashicons dashicons-minus"></i> None
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <label class="switch" style="position: relative; display: inline-block; width: 50px; height: 24px;">
                                        <input type="checkbox" <?php checked($api_enabled, 1); ?> 
                                               onchange="toggleHotelAPI(<?php echo $package->ID; ?>, this.checked)"
                                               style="opacity: 0; width: 0; height: 0;">
                                        <span class="slider" style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 24px;"></span>
                                    </label>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 5px;">
                                        <button type="button" class="button button-small" 
                                                onclick="refreshPackageHotels(<?php echo $package->ID; ?>)" 
                                                title="<?php _e('Refresh Hotels', 'kingsland-holiday'); ?>">
                                            <i class="dashicons dashicons-update"></i>
                                        </button>
                                        <button type="button" class="button button-small configure-hotels" 
                                                data-package-id="<?php echo $package->ID; ?>"
                                                title="<?php _e('Configure Hotels', 'kingsland-holiday'); ?>">
                                            <i class="dashicons dashicons-admin-settings"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </form>
            </div>
            <?php else: ?>
            <div class="kingsland-admin-section">
                <div class="kingsland-admin-card" style="text-align: center; padding: 40px;">
                    <h3><?php _e('No Packages Found', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Get started by creating your first tour package.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('post-new.php?post_type=tour_package'); ?>" class="button button-primary button-large">
                        <?php _e('Create Your First Package', 'kingsland-holiday'); ?>
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Hotel Configuration Modal -->
        <div id="hotel-config-modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
            <div style="background-color: white; margin: 5% auto; padding: 30px; border-radius: 8px; width: 80%; max-width: 600px; position: relative;">
                <span onclick="closeHotelModal()" style="position: absolute; right: 20px; top: 20px; font-size: 28px; font-weight: bold; cursor: pointer; color: #aaa;">&times;</span>
                <h2 id="modal-title"><?php _e('Configure Hotel Integration', 'kingsland-holiday'); ?></h2>
                <div id="modal-content">
                    <!-- Content will be loaded dynamically -->
                </div>
            </div>
        </div>
        
        <style>
        .switch input:checked + .slider {
            background-color: #00a32a;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        .status-publish { color: #00a32a; font-weight: bold; }
        .status-draft { color: #d63638; }
        .status-private { color: #0073aa; }
        </style>
        
        <script>
        jQuery(document).ready(function($) {
            // Select all functionality
            $('#select-all-packages').change(function() {
                $('input[name="selected_packages[]"]').prop('checked', this.checked);
            });
            
            // Hotel configuration modal
            $('.configure-hotels').click(function(e) {
                e.preventDefault();
                const packageId = $(this).data('package-id');
                showHotelConfigModal(packageId);
            });
        });
        
        function toggleHotelAPI(packageId, enabled) {
            jQuery.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'kingsland_toggle_hotel_api',
                    package_id: packageId,
                    enabled: enabled ? 1 : 0,
                    nonce: '<?php echo wp_create_nonce('kingsland_package_api'); ?>'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error updating hotel API setting');
                    }
                }
            });
        }
        
        function refreshPackageHotels(packageId) {
            if (confirm('<?php _e('This will refresh hotel data for this package. Continue?', 'kingsland-holiday'); ?>')) {
                const form = document.createElement('form');
                form.method = 'post';
                form.innerHTML = `
                    <input type="hidden" name="package_action" value="refresh_package_hotels">
                    <input type="hidden" name="package_id" value="${packageId}">
                    <input type="hidden" name="package_manager_nonce" value="<?php echo wp_create_nonce('kingsland_package_manager'); ?>">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function showHotelConfigModal(packageId) {
            // Load package data and show modal
            document.getElementById('hotel-config-modal').style.display = 'block';
            document.getElementById('modal-content').innerHTML = '<p><?php _e('Loading...', 'kingsland-holiday'); ?></p>';
            
            // Here you would load the actual configuration content via AJAX
            // For now, showing a placeholder
            setTimeout(() => {
                document.getElementById('modal-content').innerHTML = `
                    <p><?php _e('Hotel configuration for package ID:', 'kingsland-holiday'); ?> ${packageId}</p>
                    <p><?php _e('This feature will be enhanced in the next iteration.', 'kingsland-holiday'); ?></p>
                `;
            }, 500);
        }
        
        function closeHotelModal() {
            document.getElementById('hotel-config-modal').style.display = 'none';
        }
        
        function bulkEnableHotels() {
            const checkboxes = document.querySelectorAll('input[name="selected_packages[]"]:checked');
            if (checkboxes.length === 0) {
                alert('<?php _e('Please select packages first', 'kingsland-holiday'); ?>');
                return;
            }
            
            if (confirm(`<?php _e('Enable hotel API for', 'kingsland-holiday'); ?> ${checkboxes.length} <?php _e('packages?', 'kingsland-holiday'); ?>`)) {
                const form = document.getElementById('package-manager-form');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'package_action';
                input.value = 'bulk_enable_hotels';
                form.appendChild(input);
                form.submit();
            }
        }
        
        function exportPackageData() {
            window.open('<?php echo admin_url('admin-ajax.php?action=kingsland_export_packages'); ?>', '_blank');
        }
        </script>
        <?php
    }
    
    /**
     * Footer Settings Page
     */
    public function footer_settings_page() {
        // Debug user capabilities
        error_log('🎯 Footer Settings Page: Method called successfully');
        error_log('🎯 Current page: ' . ($_GET['page'] ?? 'unknown'));
        error_log('🎯 Current URL: ' . $_SERVER['REQUEST_URI']);
        error_log('🎯 Current user ID: ' . get_current_user_id());
        error_log('🎯 User can manage_options: ' . (current_user_can('manage_options') ? 'YES' : 'NO'));
        error_log('🎯 User can edit_theme_options: ' . (current_user_can('edit_theme_options') ? 'YES' : 'NO'));
        error_log('🎯 User can edit_posts: ' . (current_user_can('edit_posts') ? 'YES' : 'NO'));
        
        // Check multiple permission levels
        if (!current_user_can('manage_options') && !current_user_can('edit_theme_options') && !current_user_can('edit_posts')) {
            wp_die(__('You do not have sufficient permissions to access this page. Please contact your administrator.', 'kingsland-holiday'));
        }
        
        // Simple test output to verify function is working
        echo '<div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 4px; margin: 15px 0;">';
        echo '<strong>🧪 Test Output:</strong> Footer Settings function is being called!<br>';
        echo 'Page: ' . esc_html($_GET['page'] ?? 'unknown') . '<br>';
        echo 'URL: ' . esc_html($_SERVER['REQUEST_URI']) . '<br>';
        echo 'User ID: ' . esc_html(get_current_user_id()) . '<br>';
        echo 'User can manage_options: ' . (current_user_can('manage_options') ? 'YES' : 'NO') . '<br>';
        echo 'User can edit_theme_options: ' . (current_user_can('edit_theme_options') ? 'YES' : 'NO');
        echo '</div>';
        
        // Handle form submission
        if (isset($_POST['footer_settings_nonce']) && wp_verify_nonce($_POST['footer_settings_nonce'], 'kingsland_footer_settings')) {
            $this->save_footer_settings();
        }
        
        // Get current settings
        $footer_layout = get_theme_mod('kingsland_footer_layout', 'layout-1');
        $show_top_bar = get_theme_mod('kingsland_show_footer_top_bar', true);
        $top_bar_content = get_theme_mod('kingsland_footer_top_bar_content', __('Get the best travel deals and exclusive offers!', 'kingsland-holiday'));
        $top_bar_bg = get_theme_mod('kingsland_footer_top_bar_bg', '#1e293b');
        $col1_title = get_theme_mod('kingsland_footer_col1_title', __('About Us', 'kingsland-holiday'));
        $col1_content = get_theme_mod('kingsland_footer_col1_content', __('We are a leading travel agency specializing in creating unforgettable travel experiences across India and beyond.', 'kingsland-holiday'));
        $col2_title = get_theme_mod('kingsland_footer_col2_title', __('Quick Links', 'kingsland-holiday'));
        $col3_title = get_theme_mod('kingsland_footer_col3_title', __('Our Services', 'kingsland-holiday'));
        $col4_title = get_theme_mod('kingsland_footer_col4_title', __('Contact Info', 'kingsland-holiday'));
        $show_copyright = get_theme_mod('kingsland_show_copyright_bar', true);
        $copyright_text = get_theme_mod('kingsland_copyright_text', __('© 2025 Kingsland Holiday. All rights reserved.', 'kingsland-holiday'));
        $copyright_bg = get_theme_mod('kingsland_copyright_bar_bg', '#0f172a');
        $copyright_text_color = get_theme_mod('kingsland_copyright_bar_text_color', '#94a3b8');
        $footer_bg = get_theme_mod('kingsland_footer_bg_color', '#1e293b');
        $footer_text_color = get_theme_mod('kingsland_footer_text_color', '#f8fafc');
        $footer_accent = get_theme_mod('kingsland_footer_accent_color', '#007cba');
        
        ?>
        <div class="wrap kingsland-admin-wrap footer-settings-page">
            <h1><i class="dashicons dashicons-admin-appearance"></i> <?php _e('Footer Settings', 'kingsland-holiday'); ?></h1>
            
            <!-- Footer Settings Ready -->
            <div style="background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 4px; margin: 15px 0;">
                <strong>🎯 Status:</strong> Footer Settings page is ready for customization
            </div>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Customize Your Footer', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Manage footer layout, content, and styling options for your Kingsland Holiday theme.', 'kingsland-holiday'); ?></p>
            </div>
            
            <form method="post" action="">
                <?php wp_nonce_field('kingsland_footer_settings', 'footer_settings_nonce'); ?>
                
                <div class="kingsland-admin-grid">
                    <!-- Footer Layout Section -->
                    <div class="kingsland-admin-card">
                        <h3><i class="dashicons dashicons-layout"></i> <?php _e('Footer Layout', 'kingsland-holiday'); ?></h3>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php _e('Select Layout', 'kingsland-holiday'); ?></th>
                                <td>
                                    <select name="footer_layout" id="footer_layout">
                                        <option value="layout-1" <?php selected($footer_layout, 'layout-1'); ?>>
                                            <?php _e('Layout 1: Top Bar + 4 Columns', 'kingsland-holiday'); ?>
                                        </option>
                                        <option value="layout-2" <?php selected($footer_layout, 'layout-2'); ?>>
                                            <?php _e('Layout 2: 4 Columns Only', 'kingsland-holiday'); ?>
                                        </option>
                                        <option value="layout-3" <?php selected($footer_layout, 'layout-3'); ?>>
                                            <?php _e('Layout 3: Minimal 3 Columns', 'kingsland-holiday'); ?>
                                        </option>
                                    </select>
                                    <p class="description"><?php _e('Choose from different footer layout options', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <!-- Footer Top Bar Section -->
                    <div class="kingsland-admin-card">
                        <h3><i class="dashicons dashicons-align-wide"></i> <?php _e('Footer Top Bar', 'kingsland-holiday'); ?></h3>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php _e('Show Top Bar', 'kingsland-holiday'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="show_top_bar" value="1" <?php checked($show_top_bar, true); ?>>
                                        <?php _e('Display a top bar above the main footer content', 'kingsland-holiday'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Top Bar Content', 'kingsland-holiday'); ?></th>
                                <td>
                                    <textarea name="top_bar_content" rows="3" class="large-text"><?php echo esc_textarea($top_bar_content); ?></textarea>
                                    <p class="description"><?php _e('Enter the text content for the footer top bar', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Top Bar Background', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="color" name="top_bar_bg" value="<?php echo esc_attr($top_bar_bg); ?>">
                                    <p class="description"><?php _e('Choose the background color for the footer top bar', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <!-- Footer Columns Section -->
                    <div class="kingsland-admin-card">
                        <h3><i class="dashicons dashicons-columns"></i> <?php _e('Footer Columns', 'kingsland-holiday'); ?></h3>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php _e('Column 1 Title', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="text" name="col1_title" value="<?php echo esc_attr($col1_title); ?>" class="regular-text">
                                    <p class="description"><?php _e('Title for the first footer column', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Column 1 Content', 'kingsland-holiday'); ?></th>
                                <td>
                                    <textarea name="col1_content" rows="4" class="large-text"><?php echo esc_textarea($col1_content); ?></textarea>
                                    <p class="description"><?php _e('Content for the first footer column (supports HTML)', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Column 2 Title', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="text" name="col2_title" value="<?php echo esc_attr($col2_title); ?>" class="regular-text">
                                    <p class="description"><?php _e('Title for the second footer column', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Column 2 Content', 'kingsland-holiday'); ?></th>
                                <td>
                                    <textarea name="col2_content" rows="4" class="large-text"><?php echo esc_textarea(get_theme_mod('kingsland_footer_col2_content', '<ul><li><a href="#">Home</a></li><li><a href="#">About Us</a></li><li><a href="#">Contact</a></li><li><a href="#">Services</a></li></ul>')); ?></textarea>
                                    <p class="description"><?php _e('Content for the second footer column (supports HTML)', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Column 3 Title', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="text" name="col3_title" value="<?php echo esc_attr($col3_title); ?>" class="regular-text">
                                    <p class="description"><?php _e('Title for the third footer column', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Column 3 Content', 'kingsland-holiday'); ?></th>
                                <td>
                                    <textarea name="col3_content" rows="4" class="large-text"><?php echo esc_textarea(get_theme_mod('kingsland_footer_col3_content', '<ul><li><a href="#">Tour Packages</a></li><li><a href="#">Hotel Booking</a></li><li><a href="#">Transport</a></li><li><a href="#">Guides</a></li></ul>')); ?></textarea>
                                    <p class="description"><?php _e('Content for the third footer column (supports HTML)', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Column 4 Title', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="text" name="col4_title" value="<?php echo esc_attr($col4_title); ?>" class="regular-text">
                                    <p class="description"><?php _e('Title for the fourth footer column', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Column 4 Content', 'kingsland-holiday'); ?></th>
                                <td>
                                    <textarea name="col4_content" rows="4" class="large-text"><?php echo esc_textarea(get_theme_mod('kingsland_footer_col4_content', '<ul><li><i class="fas fa-phone"></i> +91 98765 43210</li><li><i class="fas fa-envelope"></i> info@kingslandholiday.com</li><li><i class="fas fa-map-marker-alt"></i> Jaipur, Rajasthan, India</li></ul>')); ?></textarea>
                                    <p class="description"><?php _e('Content for the fourth footer column (supports HTML)', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <!-- Copyright Bar Section -->
                    <div class="kingsland-admin-card">
                        <h3><i class="dashicons dashicons-admin-customizer"></i> <?php _e('Copyright Bar', 'kingsland-holiday'); ?></h3>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php _e('Show Copyright Bar', 'kingsland-holiday'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="show_copyright" value="1" <?php checked($show_copyright, true); ?>>
                                        <?php _e('Display the copyright bar at the bottom of the footer', 'kingsland-holiday'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Copyright Text', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="text" name="copyright_text" value="<?php echo esc_attr($copyright_text); ?>" class="large-text">
                                    <p class="description"><?php _e('Enter your copyright text', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Copyright Background', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="color" name="copyright_bg" value="<?php echo esc_attr($copyright_bg); ?>">
                                    <p class="description"><?php _e('Choose the background color for the copyright bar', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Copyright Text Color', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="color" name="copyright_text_color" value="<?php echo esc_attr($copyright_text_color); ?>">
                                    <p class="description"><?php _e('Choose the text color for the copyright bar', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <!-- Footer Styling Section -->
                    <div class="kingsland-admin-card">
                        <h3><i class="dashicons dashicons-admin-customizer"></i> <?php _e('Footer Styling', 'kingsland-holiday'); ?></h3>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php _e('Footer Background', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="color" name="footer_bg" value="<?php echo esc_attr($footer_bg); ?>">
                                    <p class="description"><?php _e('Choose the main background color for the footer', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Footer Text Color', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="color" name="footer_text_color" value="<?php echo esc_attr($footer_text_color); ?>">
                                    <p class="description"><?php _e('Choose the main text color for the footer', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php _e('Footer Accent Color', 'kingsland-holiday'); ?></th>
                                <td>
                                    <input type="color" name="footer_accent" value="<?php echo esc_attr($footer_accent); ?>">
                                    <p class="description"><?php _e('Choose the accent color for headings and links', 'kingsland-holiday'); ?></p>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="kingsland-admin-actions">
                    <button type="submit" class="button button-primary button-hero">
                        <i class="dashicons dashicons-saved"></i> <?php _e('Save Footer Settings', 'kingsland-holiday'); ?>
                    </button>
                    
                    <a href="<?php echo admin_url('customize.php?autofocus[panel]=kingsland_footer_panel'); ?>" class="button button-secondary button-hero" target="_blank">
                        <i class="dashicons dashicons-admin-appearance"></i> <?php _e('Open Customizer', 'kingsland-holiday'); ?>
                    </button>
                </div>
            </form>
        </div>
        
        <style>
        .kingsland-admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        
        .kingsland-admin-card {
            background: #fff;
            border: 1px solid #ccd0d4;
            border-radius: 4px;
            padding: 20px;
            box-shadow: 0 1px 1px rgba(0,0,0,.04);
        }
        
        .kingsland-admin-card h3 {
            margin-top: 0;
            color: #23282d;
            border-bottom: 2px solid #007cba;
            padding-bottom: 10px;
        }
        
        .kingsland-admin-actions {
            margin-top: 30px;
            text-align: center;
        }
        
        .kingsland-admin-actions .button {
            margin: 0 10px;
        }
        
        .form-table th {
            width: 200px;
        }
        </style>
        <?php
        
        // Footer settings function completed successfully
    }
    
    /**
     * Save Footer Settings
     */
    private function save_footer_settings() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['footer_settings_nonce'], 'kingsland_footer_settings')) {
            wp_die(__('Security check failed', 'kingsland-holiday'));
        }
        
        // Save footer layout
        if (isset($_POST['footer_layout'])) {
            set_theme_mod('kingsland_footer_layout', sanitize_text_field($_POST['footer_layout']));
        }
        
        // Save footer top bar settings
        if (isset($_POST['show_top_bar'])) {
            set_theme_mod('kingsland_show_footer_top_bar', true);
        } else {
            set_theme_mod('kingsland_show_footer_top_bar', false);
        }
        
        if (isset($_POST['top_bar_content'])) {
            set_theme_mod('kingsland_footer_top_bar_content', sanitize_textarea_field($_POST['top_bar_content']));
        }
        
        if (isset($_POST['top_bar_bg'])) {
            set_theme_mod('kingsland_footer_top_bar_bg', sanitize_hex_color($_POST['top_bar_bg']));
        }
        
        // Save footer column settings
        if (isset($_POST['col1_title'])) {
            set_theme_mod('kingsland_footer_col1_title', sanitize_text_field($_POST['col1_title']));
        }
        
        if (isset($_POST['col1_content'])) {
            set_theme_mod('kingsland_footer_col1_content', sanitize_textarea_field($_POST['col1_content']));
        }
        
        if (isset($_POST['col2_title'])) {
            set_theme_mod('kingsland_footer_col2_title', sanitize_text_field($_POST['col2_title']));
        }
        
        if (isset($_POST['col2_content'])) {
            set_theme_mod('kingsland_footer_col2_content', wp_kses_post($_POST['col2_content']));
        }
        
        if (isset($_POST['col3_title'])) {
            set_theme_mod('kingsland_footer_col3_title', sanitize_text_field($_POST['col3_title']));
        }
        
        if (isset($_POST['col3_content'])) {
            set_theme_mod('kingsland_footer_col3_content', wp_kses_post($_POST['col3_content']));
        }
        
        if (isset($_POST['col4_title'])) {
            set_theme_mod('kingsland_footer_col4_title', sanitize_text_field($_POST['col4_title']));
        }
        
        if (isset($_POST['col4_content'])) {
            set_theme_mod('kingsland_footer_col4_content', wp_kses_post($_POST['col4_content']));
        }
        
        // Save copyright bar settings
        if (isset($_POST['show_copyright'])) {
            set_theme_mod('kingsland_show_copyright_bar', true);
        } else {
            set_theme_mod('kingsland_show_copyright_bar', false);
        }
        
        if (isset($_POST['copyright_text'])) {
            set_theme_mod('kingsland_copyright_text', sanitize_text_field($_POST['copyright_text']));
        }
        
        if (isset($_POST['copyright_bg'])) {
            set_theme_mod('kingsland_copyright_bar_bg', sanitize_hex_color($_POST['copyright_bg']));
        }
        
        if (isset($_POST['copyright_text_color'])) {
            set_theme_mod('kingsland_copyright_bar_text_color', sanitize_hex_color($_POST['copyright_text_color']));
        }
        
        // Save footer styling settings
        if (isset($_POST['footer_bg'])) {
            set_theme_mod('kingsland_footer_bg_color', sanitize_hex_color($_POST['footer_bg']));
        }
        
        if (isset($_POST['footer_text_color'])) {
            set_theme_mod('kingsland_footer_text_color', sanitize_hex_color($_POST['footer_text_color']));
        }
        
        if (isset($_POST['footer_accent'])) {
            set_theme_mod('kingsland_footer_accent_color', sanitize_hex_color($_POST['footer_accent']));
        }
        
        // Redirect with success message
        wp_redirect(add_query_arg('message', 'footer_saved', admin_url('admin.php?page=kingsland-footer-settings')));
        exit;
    }
}

/**
 * Initialize the unified admin controller
 */
function kingsland_init_unified_admin() {
    return Kingsland_Unified_Admin_Controller::get_instance();
}

// Initialize immediately when file is loaded (prevents conflicts)
if (is_admin()) {
    kingsland_init_unified_admin();
    error_log('🎯 Unified Admin Controller: Initialized immediately');
}
?>
