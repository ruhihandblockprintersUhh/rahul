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
        
        // Main menu
        $main_hook = add_menu_page(
            __('Kingsland Holiday', 'kingsland-holiday'),
            __('Kingsland Holiday', 'kingsland-holiday'),
            'manage_options',
            'kingsland-main',
            array($this, 'dashboard_page'),
            'dashicons-palmtree',
            25
        );
        
        error_log('🎯 Main menu registered: ' . ($main_hook ? $main_hook : 'FAILED'));
        
        // Dashboard submenu (rename first item to avoid duplication)
        add_submenu_page(
            'kingsland-main',
            __('Dashboard', 'kingsland-holiday'),
            __('Dashboard', 'kingsland-holiday'),
            'manage_options',
            'kingsland-main', // Same as parent for default page
            array($this, 'dashboard_page')
        );
        
        // Tour Management Dashboard
        add_submenu_page(
            'kingsland-main',
            __('Tour Management', 'kingsland-holiday'),
            __('Tour Management', 'kingsland-holiday'),
            'manage_options',
            'kingsland-tour-management',
            array($this, 'tour_management_page')
        );
        
        // Hero Slides Management
        add_submenu_page(
            'kingsland-main',
            __('Hero Slides', 'kingsland-holiday'),
            __('Hero Slides', 'kingsland-holiday'),
            'manage_options',
            'kingsland-hero-slides',
            array($this, 'hero_slides_page')
        );
        
        // SMTP Email Settings
        add_submenu_page(
            'kingsland-main',
            __('Email Settings', 'kingsland-holiday'),
            __('Email Settings', 'kingsland-holiday'),
            'manage_options',
            'kingsland-email-settings',
            array($this, 'email_settings_page')
        );
        
        // WhatsApp Integration
        add_submenu_page(
            'kingsland-main',
            __('WhatsApp Settings', 'kingsland-holiday'),
            __('WhatsApp Settings', 'kingsland-holiday'),
            'manage_options',
            'kingsland-whatsapp-settings',
            array($this, 'whatsapp_settings_page')
        );
        
        // Contact Information
        add_submenu_page(
            'kingsland-main',
            __('Contact Info', 'kingsland-holiday'),
            __('Contact Info', 'kingsland-holiday'),
            'manage_options',
            'kingsland-contact-info',
            array($this, 'contact_info_page')
        );
        
        // About Us Content
        add_submenu_page(
            'kingsland-main',
            __('About Us', 'kingsland-holiday'),
            __('About Us', 'kingsland-holiday'),
            'manage_options',
            'kingsland-about-content',
            array($this, 'about_content_page')
        );
        
        error_log('🎯 All submenus registered');
    }
    
    /**
     * Main dashboard page
     */
    public function dashboard_page() {
        error_log('🎯 dashboard_page called');
        ?>
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('Kingsland Holiday Dashboard', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Welcome to Kingsland Holiday', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Manage your travel website with our comprehensive admin system.', 'kingsland-holiday'); ?></p>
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
            </div>
            
            <style>
            .kingsland-admin-wrap {
                max-width: 1200px;
            }
            
            .kingsland-admin-header {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 8px;
                margin-bottom: 20px;
                border-left: 4px solid #0073aa;
            }
            
            .kingsland-admin-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 20px;
                margin-bottom: 30px;
            }
            
            .kingsland-admin-card {
                background: #fff;
                border: 1px solid #c3c4c7;
                border-radius: 8px;
                padding: 20px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            }
            
            .kingsland-admin-card h3 {
                margin-top: 0;
                color: #1d2327;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            
            .kingsland-admin-card .dashicons {
                color: #0073aa;
                font-size: 20px;
            }
            </style>
        </div>
        <?php
    }
    
    /**
     * Tour Management Dashboard Page
     */
    public function tour_management_page() {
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
            update_option('kingsland_whatsapp_enabled', isset($_POST['whatsapp_enabled']) ? 1 : 0);
            update_option('kingsland_whatsapp_number', sanitize_text_field($_POST['whatsapp_number']));
            update_option('kingsland_whatsapp_message', sanitize_textarea_field($_POST['whatsapp_message']));
            update_option('kingsland_whatsapp_button_text', sanitize_text_field($_POST['whatsapp_button_text']));
            
            echo '<div class="notice notice-success"><p>' . __('WhatsApp settings saved successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        $whatsapp_enabled = get_option('kingsland_whatsapp_enabled', 1);
        $whatsapp_number = get_option('kingsland_whatsapp_number', '');
        $whatsapp_message = get_option('kingsland_whatsapp_message', 'Hello! I am interested in your tour packages.');
        $whatsapp_button_text = get_option('kingsland_whatsapp_button_text', 'Contact on WhatsApp');
        ?>
        
        <div class="wrap">
            <h1><?php _e('WhatsApp Settings', 'kingsland-holiday'); ?></h1>
            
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
                <h2><?php _e('Preview', 'kingsland-holiday'); ?></h2>
                <p><?php _e('WhatsApp link preview:', 'kingsland-holiday'); ?></p>
                <a href="<?php echo esc_url(kingsland_get_whatsapp_url($whatsapp_message)); ?>" 
                   target="_blank" 
                   class="button button-primary" 
                   style="background: #25d366; border-color: #25d366;">
                    📱 <?php echo esc_html($whatsapp_button_text); ?>
                </a>
            <?php endif; ?>
        </div>
        <?php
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
            
            echo '<div class="notice notice-success"><p>' . __('Contact information saved successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        $contact_phone = get_option('kingsland_contact_phone', '');
        $contact_email = get_option('kingsland_contact_email', '');
        $contact_address = get_option('kingsland_contact_address', '');
        $facebook_url = get_option('kingsland_facebook_url', '');
        $instagram_url = get_option('kingsland_instagram_url', '');
        $twitter_url = get_option('kingsland_twitter_url', '');
        $linkedin_url = get_option('kingsland_linkedin_url', '');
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
