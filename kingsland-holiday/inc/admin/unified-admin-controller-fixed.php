<?php
/**
 * Unified Admin Controller - Fixed Version
 * Single controller for all admin functionality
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
        
        // Callback Requests Management
        add_submenu_page(
            'kingsland-main',
            __('Callback Requests', 'kingsland-holiday'),
            __('Callback Requests', 'kingsland-holiday'),
            'manage_options',
            'kingsland-callback-requests',
            array($this, 'callback_requests_page')
        );
        
        // SMTP & Email Settings
        add_submenu_page(
            'kingsland-main',
            __('SMTP & Email', 'kingsland-holiday'),
            __('SMTP & Email', 'kingsland-holiday'),
            'manage_options',
            'kingsland-smtp-email',
            array($this, 'smtp_email_page')
        );
        
        // WhatsApp Settings
        add_submenu_page(
            'kingsland-main',
            __('WhatsApp Settings', 'kingsland-holiday'),
            __('WhatsApp Settings', 'kingsland-holiday'),
            'manage_options',
            'kingsland-whatsapp',
            array($this, 'whatsapp_page')
        );
        
        // Contact Settings
        add_submenu_page(
            'kingsland-main',
            __('Contact Settings', 'kingsland-holiday'),
            __('Contact Settings', 'kingsland-holiday'),
            'manage_options',
            'kingsland-contact',
            array($this, 'contact_page')
        );
        
        // About Page Content
        add_submenu_page(
            'kingsland-main',
            __('About Page Content', 'kingsland-holiday'),
            __('About Page Content', 'kingsland-holiday'),
            'manage_options',
            'kingsland-about',
            array($this, 'about_page')
        );
        
        // System Status
        add_submenu_page(
            'kingsland-main',
            __('System Status', 'kingsland-holiday'),
            __('System Status', 'kingsland-holiday'),
            'manage_options',
            'kingsland-system-status',
            array($this, 'system_status_page')
        );
    }
    
    /**
     * Main dashboard page
     */
    public function dashboard_page() {
        ?>
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('Kingsland Holiday Dashboard', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Welcome to Your Travel Business Admin', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Manage all aspects of your travel business from this central dashboard.', 'kingsland-holiday'); ?></p>
            </div>
            
            <div class="kingsland-admin-grid">
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-palmtree"></i> <?php _e('Tour Packages', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Create and manage your tour packages with comprehensive details.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('edit.php?post_type=tour_package'); ?>" class="button button-primary">
                        <?php _e('Manage Packages', 'kingsland-holiday'); ?>
                    </a>
                    <a href="<?php echo admin_url('post-new.php?post_type=tour_package'); ?>" class="button button-secondary" style="margin-left: 10px;">
                        <?php _e('Add New Package', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-location"></i> <?php _e('Destinations', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Manage travel destinations and organize your packages.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('edit-tags.php?taxonomy=destination&post_type=tour_package'); ?>" class="button button-primary">
                        <?php _e('Manage Destinations', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-images-alt2"></i> <?php _e('Hero Slides', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Customize your homepage hero slider with compelling images.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-hero-slides'); ?>" class="button button-primary">
                        <?php _e('Manage Slides', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-phone"></i> <?php _e('Callback Requests', 'kingsland-holiday'); ?></h3>
                    <?php
                    $callback_count = wp_count_posts('callback_request');
                    $pending_count = $callback_count->private ?? 0;
                    ?>
                    <p><?php printf(__('You have %d pending callback requests to review.', 'kingsland-holiday'), $pending_count); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-callback-requests'); ?>" class="button button-primary">
                        <?php _e('View Requests', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-email"></i> <?php _e('SMTP & Email', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Configure email settings and test your SMTP connection.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-smtp-email'); ?>" class="button button-primary">
                        <?php _e('Email Settings', 'kingsland-holiday'); ?>
                    </a>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><i class="dashicons dashicons-whatsapp"></i> <?php _e('WhatsApp', 'kingsland-holiday'); ?></h3>
                    <p><?php _e('Setup WhatsApp integration for customer inquiries.', 'kingsland-holiday'); ?></p>
                    <a href="<?php echo admin_url('admin.php?page=kingsland-whatsapp'); ?>" class="button button-primary">
                        <?php _e('WhatsApp Settings', 'kingsland-holiday'); ?>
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
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
     * Hero Slides Management Page
     */
    public function hero_slides_page() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'kingsland-holiday'));
        }
        
        $hero_slides = get_option('kingsland_hero_slides', array());
        ?>
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('Hero Slides Management', 'kingsland-holiday'); ?></h1>
            
            <form method="post" action="">
                <?php wp_nonce_field('kingsland_admin_nonce', 'kingsland_nonce'); ?>
                <input type="hidden" name="kingsland_action" value="save_hero_slides">
                
                <div id="hero-slides-container">
                    <?php if (empty($hero_slides)) : ?>
                        <p><?php _e('No hero slides configured yet. Add your first slide below.', 'kingsland-holiday'); ?></p>
                    <?php else : ?>
                        <?php foreach ($hero_slides as $index => $slide) : ?>
                            <div class="hero-slide-card">
                                <h3><?php printf(__('Slide %d', 'kingsland-holiday'), $index + 1); ?></h3>
                                
                                <table class="form-table">
                                    <tr>
                                        <th><?php _e('Title', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <input type="text" name="slides[<?php echo $index; ?>][title]" 
                                                   value="<?php echo esc_attr($slide['title'] ?? ''); ?>" 
                                                   class="widefat">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?php _e('Subtitle', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <textarea name="slides[<?php echo $index; ?>][subtitle]" 
                                                      class="widefat" rows="3"><?php echo esc_textarea($slide['subtitle'] ?? ''); ?></textarea>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?php _e('Button Text', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <input type="text" name="slides[<?php echo $index; ?>][button_text]" 
                                                   value="<?php echo esc_attr($slide['button_text'] ?? ''); ?>" 
                                                   class="widefat">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?php _e('Button URL', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <input type="url" name="slides[<?php echo $index; ?>][button_url]" 
                                                   value="<?php echo esc_attr($slide['button_url'] ?? ''); ?>" 
                                                   class="widefat">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th><?php _e('Background Image', 'kingsland-holiday'); ?></th>
                                        <td>
                                            <input type="url" name="slides[<?php echo $index; ?>][background_image]" 
                                                   value="<?php echo esc_attr($slide['background_image'] ?? ''); ?>" 
                                                   class="widefat">
                                            <p class="description"><?php _e('Enter image URL or use media library.', 'kingsland-holiday'); ?></p>
                                        </td>
                                    </tr>
                                </table>
                                
                                <?php if (count($hero_slides) > 1) : ?>
                                    <button type="button" class="button button-secondary remove-slide">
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
            
            <style>
            .hero-slide-card {
                background: #fff;
                border: 1px solid #ccd0d4;
                border-radius: 8px;
                padding: 20px;
                margin: 20px 0;
            }
            </style>
            
            <script>
            jQuery(document).ready(function($) {
                // Add new slide
                $('#add-slide').click(function() {
                    var slideCount = $('.hero-slide-card').length;
                    var newSlide = '<div class="hero-slide-card"><h3><?php _e('New Slide', 'kingsland-holiday'); ?></h3>...</div>';
                    $('#hero-slides-container').append(newSlide);
                });
                
                // Remove slide
                $(document).on('click', '.remove-slide', function() {
                    $(this).closest('.hero-slide-card').remove();
                });
            });
            </script>
        </div>
        <?php
    }
    
    /**
     * Callback Requests Page
     */
    public function callback_requests_page() {
        // Use the existing callback requests page function
        if (function_exists('kingsland_callback_requests_page')) {
            kingsland_callback_requests_page();
        } else {
            ?>
            <div class="wrap">
                <h1><?php _e('Callback Requests', 'kingsland-holiday'); ?></h1>
                <p><?php _e('Callback requests functionality will be loaded from tour-packages-functionality.php', 'kingsland-holiday'); ?></p>
                <p><a href="<?php echo admin_url('edit.php?post_type=callback_request'); ?>" class="button button-primary"><?php _e('View All Requests', 'kingsland-holiday'); ?></a></p>
            </div>
            <?php
        }
    }
    
    /**
     * SMTP & Email Settings Page
     */
    public function smtp_email_page() {
        if (isset($_POST['submit'])) {
            update_option('kingsland_smtp_host', sanitize_text_field($_POST['smtp_host']));
            update_option('kingsland_smtp_port', sanitize_text_field($_POST['smtp_port']));
            update_option('kingsland_smtp_username', sanitize_text_field($_POST['smtp_username']));
            update_option('kingsland_smtp_password', sanitize_text_field($_POST['smtp_password']));
            update_option('kingsland_smtp_encryption', sanitize_text_field($_POST['smtp_encryption']));
            update_option('kingsland_from_email', sanitize_email($_POST['from_email']));
            update_option('kingsland_from_name', sanitize_text_field($_POST['from_name']));
            
            echo '<div class="notice notice-success"><p>' . __('SMTP settings saved successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        // Handle test email
        if (isset($_POST['test_email'])) {
            $test_email = sanitize_email($_POST['test_email_address']);
            if (!empty($test_email)) {
                $subject = __('Test Email from Kingsland Holiday', 'kingsland-holiday');
                $message = __('This is a test email to verify your SMTP configuration is working correctly.', 'kingsland-holiday');
                
                $sent = wp_mail($test_email, $subject, $message);
                
                if ($sent) {
                    echo '<div class="notice notice-success"><p>' . __('Test email sent successfully!', 'kingsland-holiday') . '</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>' . __('Test email failed to send. Please check your SMTP settings.', 'kingsland-holiday') . '</p></div>';
                }
            }
        }
        
        $smtp_host = get_option('kingsland_smtp_host', '');
        $smtp_port = get_option('kingsland_smtp_port', '587');
        $smtp_username = get_option('kingsland_smtp_username', '');
        $smtp_password = get_option('kingsland_smtp_password', '');
        $smtp_encryption = get_option('kingsland_smtp_encryption', 'tls');
        $from_email = get_option('kingsland_from_email', '');
        $from_name = get_option('kingsland_from_name', '');
        ?>
        
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('SMTP & Email Settings', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Configure Email Delivery', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Setup SMTP for reliable email delivery from your website.', 'kingsland-holiday'); ?></p>
            </div>
            
            <form method="post" action="">
                <div class="kingsland-admin-card">
                    <h3><?php _e('SMTP Configuration', 'kingsland-holiday'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php _e('SMTP Host', 'kingsland-holiday'); ?></th>
                            <td><input type="text" name="smtp_host" value="<?php echo esc_attr($smtp_host); ?>" class="regular-text" placeholder="smtp.gmail.com" /></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('SMTP Port', 'kingsland-holiday'); ?></th>
                            <td><input type="number" name="smtp_port" value="<?php echo esc_attr($smtp_port); ?>" class="small-text" /></td>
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
                                    <option value="none" <?php selected($smtp_encryption, 'none'); ?>>None</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('From Email', 'kingsland-holiday'); ?></th>
                            <td><input type="email" name="from_email" value="<?php echo esc_attr($from_email); ?>" class="regular-text" /></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('From Name', 'kingsland-holiday'); ?></th>
                            <td><input type="text" name="from_name" value="<?php echo esc_attr($from_name); ?>" class="regular-text" /></td>
                        </tr>
                    </table>
                    
                    <?php submit_button(__('Save SMTP Settings', 'kingsland-holiday')); ?>
                </div>
            </form>
            
            <div class="kingsland-admin-card">
                <h3><?php _e('Test Email', 'kingsland-holiday'); ?></h3>
                <form method="post" action="">
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php _e('Test Email Address', 'kingsland-holiday'); ?></th>
                            <td><input type="email" name="test_email_address" class="regular-text" placeholder="test@example.com" required /></td>
                        </tr>
                    </table>
                    <input type="hidden" name="test_email" value="1">
                    <?php submit_button(__('Send Test Email', 'kingsland-holiday'), 'secondary'); ?>
                </form>
            </div>
        </div>
        <?php
    }
    
    /**
     * WhatsApp Settings Page
     */
    public function whatsapp_page() {
        if (isset($_POST['submit'])) {
            update_option('kingsland_whatsapp_number', sanitize_text_field($_POST['whatsapp_number']));
            update_option('kingsland_whatsapp_message', sanitize_textarea_field($_POST['whatsapp_message']));
            update_option('kingsland_whatsapp_enabled', isset($_POST['whatsapp_enabled']) ? '1' : '0');
            
            echo '<div class="notice notice-success"><p>' . __('WhatsApp settings saved successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        $whatsapp_number = get_option('kingsland_whatsapp_number', '');
        $whatsapp_message = get_option('kingsland_whatsapp_message', __('Hi, I am interested in your tour packages. Please provide more information.', 'kingsland-holiday'));
        $whatsapp_enabled = get_option('kingsland_whatsapp_enabled', '1');
        ?>
        
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('WhatsApp Settings', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('WhatsApp Integration', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Configure WhatsApp for customer inquiries and support.', 'kingsland-holiday'); ?></p>
            </div>
            
            <form method="post" action="">
                <div class="kingsland-admin-card">
                    <h3><?php _e('WhatsApp Configuration', 'kingsland-holiday'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php _e('Enable WhatsApp', 'kingsland-holiday'); ?></th>
                            <td>
                                <label>
                                    <input type="checkbox" name="whatsapp_enabled" value="1" <?php checked($whatsapp_enabled, '1'); ?> />
                                    <?php _e('Enable WhatsApp integration', 'kingsland-holiday'); ?>
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('WhatsApp Number', 'kingsland-holiday'); ?></th>
                            <td>
                                <input type="text" name="whatsapp_number" value="<?php echo esc_attr($whatsapp_number); ?>" class="regular-text" placeholder="+1234567890" />
                                <p class="description"><?php _e('Include country code (e.g., +1234567890)', 'kingsland-holiday'); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Default Message', 'kingsland-holiday'); ?></th>
                            <td>
                                <textarea name="whatsapp_message" rows="4" class="large-text"><?php echo esc_textarea($whatsapp_message); ?></textarea>
                                <p class="description"><?php _e('Default message that will be pre-filled when customers click WhatsApp button.', 'kingsland-holiday'); ?></p>
                            </td>
                        </tr>
                    </table>
                    
                    <?php submit_button(__('Save WhatsApp Settings', 'kingsland-holiday')); ?>
                </div>
            </form>
            
            <?php if (!empty($whatsapp_number) && $whatsapp_enabled === '1'): ?>
            <div class="kingsland-admin-card">
                <h3><?php _e('WhatsApp Link Preview', 'kingsland-holiday'); ?></h3>
                <p><?php _e('This is how your WhatsApp link will appear:', 'kingsland-holiday'); ?></p>
                <?php
                $whatsapp_url = 'https://wa.me/' . str_replace(['+', '-', ' '], '', $whatsapp_number) . '?text=' . urlencode($whatsapp_message);
                ?>
                <a href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" class="button button-primary" style="background: #25D366; border-color: #25D366;">
                    <?php _e('💬 Contact us on WhatsApp', 'kingsland-holiday'); ?>
                </a>
                <p><code><?php echo esc_url($whatsapp_url); ?></code></p>
            </div>
            <?php endif; ?>
        </div>
        <?php
    }
    
    /**
     * Contact Settings Page
     */
    public function contact_page() {
        if (isset($_POST['submit'])) {
            update_option('kingsland_contact_phone', sanitize_text_field($_POST['contact_phone']));
            update_option('kingsland_contact_email', sanitize_email($_POST['contact_email']));
            update_option('kingsland_contact_address', sanitize_textarea_field($_POST['contact_address']));
            update_option('kingsland_office_hours', sanitize_text_field($_POST['office_hours']));
            update_option('kingsland_facebook_url', esc_url_raw($_POST['facebook_url']));
            update_option('kingsland_instagram_url', esc_url_raw($_POST['instagram_url']));
            update_option('kingsland_twitter_url', esc_url_raw($_POST['twitter_url']));
            update_option('kingsland_linkedin_url', esc_url_raw($_POST['linkedin_url']));
            
            echo '<div class="notice notice-success"><p>' . __('Contact information updated successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        $contact_phone = get_option('kingsland_contact_phone', '');
        $contact_email = get_option('kingsland_contact_email', '');
        $contact_address = get_option('kingsland_contact_address', '');
        $office_hours = get_option('kingsland_office_hours', '');
        $facebook_url = get_option('kingsland_facebook_url', '');
        $instagram_url = get_option('kingsland_instagram_url', '');
        $twitter_url = get_option('kingsland_twitter_url', '');
        $linkedin_url = get_option('kingsland_linkedin_url', '');
        ?>
        
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('Contact Information', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Business Contact Details', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Update your business contact information and social media links.', 'kingsland-holiday'); ?></p>
            </div>
            
            <form method="post" action="">
                <div class="kingsland-admin-card">
                    <h3><?php _e('Contact Information', 'kingsland-holiday'); ?></h3>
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
                        <tr>
                            <th scope="row"><?php _e('Office Hours', 'kingsland-holiday'); ?></th>
                            <td><input type="text" name="office_hours" value="<?php echo esc_attr($office_hours); ?>" class="regular-text" placeholder="Mon-Fri 9AM-6PM" /></td>
                        </tr>
                    </table>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><?php _e('Social Media Links', 'kingsland-holiday'); ?></h3>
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
                </div>
                
                <?php submit_button(__('Save Contact Information', 'kingsland-holiday')); ?>
            </form>
        </div>
        <?php
    }
    
    /**
     * About Page Content
     */
    public function about_page() {
        if (isset($_POST['submit'])) {
            update_option('kingsland_about_title', sanitize_text_field($_POST['about_title']));
            update_option('kingsland_about_content', wp_kses_post($_POST['about_content']));
            update_option('kingsland_about_mission', wp_kses_post($_POST['about_mission']));
            update_option('kingsland_about_vision', wp_kses_post($_POST['about_vision']));
            
            echo '<div class="notice notice-success"><p>' . __('About page content updated successfully!', 'kingsland-holiday') . '</p></div>';
        }
        
        $about_title = get_option('kingsland_about_title', __('About Kingsland Holiday', 'kingsland-holiday'));
        $about_content = get_option('kingsland_about_content', '');
        $about_mission = get_option('kingsland_about_mission', '');
        $about_vision = get_option('kingsland_about_vision', '');
        ?>
        
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('About Page Content', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('Manage About Page Content', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Create compelling content for your about page to build trust with customers.', 'kingsland-holiday'); ?></p>
            </div>
            
            <form method="post" action="">
                <div class="kingsland-admin-card">
                    <h3><?php _e('About Page Content', 'kingsland-holiday'); ?></h3>
                    <table class="form-table">
                        <tr>
                            <th scope="row"><?php _e('About Title', 'kingsland-holiday'); ?></th>
                            <td><input type="text" name="about_title" value="<?php echo esc_attr($about_title); ?>" class="large-text" /></td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('About Content', 'kingsland-holiday'); ?></th>
                            <td>
                                <?php 
                                wp_editor($about_content, 'about_content', array(
                                    'textarea_rows' => 10,
                                    'media_buttons' => true
                                )); 
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Mission Statement', 'kingsland-holiday'); ?></th>
                            <td>
                                <?php 
                                wp_editor($about_mission, 'about_mission', array(
                                    'textarea_rows' => 5,
                                    'media_buttons' => false
                                )); 
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><?php _e('Vision Statement', 'kingsland-holiday'); ?></th>
                            <td>
                                <?php 
                                wp_editor($about_vision, 'about_vision', array(
                                    'textarea_rows' => 5,
                                    'media_buttons' => false
                                )); 
                                ?>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <?php submit_button(__('Save About Content', 'kingsland-holiday')); ?>
            </form>
        </div>
        <?php
    }
    
    /**
     * System Status Page
     */
    public function system_status_page() {
        ?>
        <div class="wrap kingsland-admin-wrap">
            <h1><?php _e('System Status', 'kingsland-holiday'); ?></h1>
            
            <div class="kingsland-admin-header">
                <h2><?php _e('System Health Check', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Monitor your website health and performance.', 'kingsland-holiday'); ?></p>
            </div>
            
            <div class="kingsland-admin-grid">
                <div class="kingsland-admin-card">
                    <h3><?php _e('Theme Status', 'kingsland-holiday'); ?></h3>
                    <p><strong><?php _e('Active Theme:', 'kingsland-holiday'); ?></strong> <?php echo wp_get_theme()->get('Name'); ?></p>
                    <p><strong><?php _e('Version:', 'kingsland-holiday'); ?></strong> <?php echo wp_get_theme()->get('Version'); ?></p>
                    <p><strong><?php _e('Tour Packages:', 'kingsland-holiday'); ?></strong> 
                        <?php echo post_type_exists('tour_package') ? __('✅ Active', 'kingsland-holiday') : __('❌ Inactive', 'kingsland-holiday'); ?>
                    </p>
                    <p><strong><?php _e('Destinations:', 'kingsland-holiday'); ?></strong> 
                        <?php echo taxonomy_exists('destination') ? __('✅ Active', 'kingsland-holiday') : __('❌ Inactive', 'kingsland-holiday'); ?>
                    </p>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><?php _e('Email Configuration', 'kingsland-holiday'); ?></h3>
                    <?php
                    $smtp_host = get_option('kingsland_smtp_host', '');
                    $from_email = get_option('kingsland_from_email', '');
                    ?>
                    <p><strong><?php _e('SMTP Host:', 'kingsland-holiday'); ?></strong> 
                        <?php echo !empty($smtp_host) ? __('✅ Configured', 'kingsland-holiday') : __('❌ Not configured', 'kingsland-holiday'); ?>
                    </p>
                    <p><strong><?php _e('From Email:', 'kingsland-holiday'); ?></strong> 
                        <?php echo !empty($from_email) ? __('✅ Set', 'kingsland-holiday') : __('❌ Not set', 'kingsland-holiday'); ?>
                    </p>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><?php _e('WhatsApp Configuration', 'kingsland-holiday'); ?></h3>
                    <?php
                    $whatsapp_number = get_option('kingsland_whatsapp_number', '');
                    $whatsapp_enabled = get_option('kingsland_whatsapp_enabled', '0');
                    ?>
                    <p><strong><?php _e('WhatsApp Number:', 'kingsland-holiday'); ?></strong> 
                        <?php echo !empty($whatsapp_number) ? __('✅ Set', 'kingsland-holiday') : __('❌ Not set', 'kingsland-holiday'); ?>
                    </p>
                    <p><strong><?php _e('WhatsApp Enabled:', 'kingsland-holiday'); ?></strong> 
                        <?php echo $whatsapp_enabled === '1' ? __('✅ Enabled', 'kingsland-holiday') : __('❌ Disabled', 'kingsland-holiday'); ?>
                    </p>
                </div>
                
                <div class="kingsland-admin-card">
                    <h3><?php _e('Content Statistics', 'kingsland-holiday'); ?></h3>
                    <?php
                    $tour_count = wp_count_posts('tour_package');
                    $callback_count = wp_count_posts('callback_request');
                    $destination_count = wp_count_terms(array('taxonomy' => 'destination', 'hide_empty' => false));
                    if (is_wp_error($destination_count)) $destination_count = 0;
                    ?>
                    <p><strong><?php _e('Tour Packages:', 'kingsland-holiday'); ?></strong> <?php echo $tour_count->publish ?? 0; ?></p>
                    <p><strong><?php _e('Destinations:', 'kingsland-holiday'); ?></strong> <?php echo $destination_count; ?></p>
                    <p><strong><?php _e('Callback Requests:', 'kingsland-holiday'); ?></strong> <?php echo $callback_count->private ?? 0; ?></p>
                </div>
            </div>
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
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        // Only load on our admin pages
        if (strpos($hook, 'kingsland') === false) {
            return;
        }
        
        wp_enqueue_media();
        wp_enqueue_script('jquery-ui-sortable');
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');
    }
}

// Initialize the unified admin controller immediately 
function kingsland_init_unified_admin() {
    return Kingsland_Unified_Admin_Controller::get_instance();
}

// Initialize immediately when file is loaded (prevents conflicts)
if (is_admin()) {
    kingsland_init_unified_admin();
    error_log('🎯 Unified Admin Controller: Initialized immediately');
}
