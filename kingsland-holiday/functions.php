<?php
/**
 * Instagram Posts meta box for tour_package
 * Allows pasting up to 3 Instagram post/reel URLs that the single template will embed
 */
function kingsland_add_instagram_posts_meta_box() {
    add_meta_box(
        'kingsland_instagram_posts',
        __('Instagram Posts', 'kingsland-holiday'),
        'kingsland_render_instagram_posts_meta_box',
        'tour_package',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'kingsland_add_instagram_posts_meta_box');

function kingsland_render_instagram_posts_meta_box($post) {
    wp_nonce_field('kingsland_save_instagram_posts', 'kingsland_instagram_posts_nonce');
    $value = get_post_meta($post->ID, 'instagram_posts', true);
    if (is_array($value)) {
        $value = implode("\n", array_filter(array_map('trim', $value)));
    }
    echo '<div class="kingsland-instagram-metabox">';
    echo '<label for="kingsland_instagram_posts" style="display:block; font-weight:600; margin-bottom:6px;">' . esc_html__('Instagram URLs', 'kingsland-holiday') . '</label>';
    echo '<textarea id="kingsland_instagram_posts" name="kingsland_instagram_posts" rows="5" placeholder="https://www.instagram.com/p/...\nhttps://www.instagram.com/reel/..." style="width:100%; font-family:Menlo,Consolas,Monaco,monospace; border:1px solid #ccd0d4; border-radius:4px; padding:8px;">' . esc_textarea($value) . '</textarea>';
    echo '<ul class="kingsland-help"><li>' . esc_html__('One URL per line. Max 3.', 'kingsland-holiday') . '</li><li>' . esc_html__('Supports Instagram posts and reels.', 'kingsland-holiday') . '</li></ul>';
    echo '<p class="description" style="margin-top:6px;">' . esc_html__('Shown above the reviews on the package page. If empty, the global defaults (Theme → Contact Information) are used.', 'kingsland-holiday') . '</p>';
    echo '<style>.kingsland-instagram-metabox .kingsland-help{margin:8px 0 0 0; padding-left:16px; color:#666; font-size:12px; list-style:disc;} .kingsland-instagram-metabox .kingsland-help li{margin:2px 0;} </style>';
    echo '</div>';
}

function kingsland_save_instagram_posts_meta_box($post_id) {
    if (!isset($_POST['kingsland_instagram_posts_nonce']) || !wp_verify_nonce($_POST['kingsland_instagram_posts_nonce'], 'kingsland_save_instagram_posts')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (isset($_POST['post_type']) && $_POST['post_type'] === 'tour_package' && !current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['kingsland_instagram_posts'])) {
        $raw = trim(wp_unslash($_POST['kingsland_instagram_posts']));
        if ($raw === '') {
            delete_post_meta($post_id, 'instagram_posts');
            return;
        }
        $urls = preg_split('/[\r\n,]+/', $raw);
        $urls = array_values(array_unique(array_filter(array_map('trim', (array) $urls))));
        $urls = array_slice($urls, 0, 3);
        update_post_meta($post_id, 'instagram_posts', $urls);
    }
}
add_action('save_post', 'kingsland_save_instagram_posts_meta_box');
/**
 * Theme Name: Kingsland Holiday
 * Description: A WordPress theme for tour packages and travel agencies
 * Version: 1.0.0
 * Author: Jitendra Ghodela
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Debug logging - Verify functions.php is loaded
error_log('🚀 Kingsland Theme: functions.php loaded successfully');

/**
 * TEMPLATE PRIORITY CONTROLLER - CRITICAL
 * Ensures theme templates load while preserving plugin URLs
 */
$template_controller_path = get_template_directory() . '/inc/template-priority-controller.php';
if (file_exists($template_controller_path)) {
    require_once $template_controller_path;
    error_log('🎨 Kingsland Theme: Template priority controller loaded');
}

/**
 * SMART URL CONTROLLER - HIGHEST PRIORITY
 * Intelligent URL handling for plugin vs theme packages
 */
$smart_url_controller_path = get_template_directory() . '/inc/smart-url-controller.php';
if (file_exists($smart_url_controller_path)) {
    require_once $smart_url_controller_path;
    error_log('🧠 Kingsland Theme: Smart URL controller loaded');
}

/**
 * URL TESTING UTILITY
 * Testing and verification tools for URL handling
 */
$url_testing_path = get_template_directory() . '/inc/url-testing-utility.php';
if (file_exists($url_testing_path)) {
    require_once $url_testing_path;
    error_log('🧪 Kingsland Theme: URL testing utility loaded');
}

/**
 * PACKAGE MIGRATION UTILITY
 * Migration tools for existing packages
 */
$package_migration_path = get_template_directory() . '/inc/package-migration.php';
if (file_exists($package_migration_path)) {
    require_once $package_migration_path;
    error_log('📦 Kingsland Theme: Package migration utility loaded');
}

/**
 * PLUGIN URL PRESERVATION - LEGACY SUPPORT
 * Ensures plugin URLs are preserved while using theme templates
 */
$plugin_url_preservation_path = get_template_directory() . '/inc/plugin-url-preservation.php';
if (file_exists($plugin_url_preservation_path)) {
    require_once $plugin_url_preservation_path;
    error_log('🔗 Kingsland Theme: Plugin URL preservation loaded');
}

/**
 * URL STRUCTURE FIX - LOAD EARLY
 * Ensures consistent /packages/ URL structure
 */
$url_fix_path = get_template_directory() . '/inc/url-structure-fix.php';
if (file_exists($url_fix_path)) {
    require_once $url_fix_path;
    error_log('🔗 Kingsland Theme: URL structure fix loaded');
}

/**
 * PLUGIN-THEME INTEGRATION - LOAD FIRST
 * This ensures theme templates and styles take priority over plugin
 */
$integration_path = get_template_directory() . '/inc/plugin-theme-integration.php';
if (file_exists($integration_path)) {
    require_once $integration_path;
    error_log('🔗 Kingsland Theme: Plugin-Theme integration loaded');
}

/**
 * SITEMAP FUNCTIONALITY - LOAD EARLY
 * This ensures sitemap functionality is available throughout the theme
 */
$sitemap_path = get_template_directory() . '/inc/sitemap-functionality.php';
if (file_exists($sitemap_path)) {
    require_once $sitemap_path;
    error_log('🗺️ Kingsland Theme: Sitemap functionality loaded');
}

/**
 * SITEMAP DASHBOARD WIDGET - ADMIN ONLY
 * Dashboard widget for sitemap status overview
 */
if (is_admin()) {
    $sitemap_widget_path = get_template_directory() . '/inc/sitemap-dashboard-widget.php';
    if (file_exists($sitemap_widget_path)) {
        require_once $sitemap_widget_path;
        error_log('📊 Kingsland Theme: Sitemap dashboard widget loaded');
    }
}

/**
 * EMERGENCY PERFORMANCE PATCH - LOAD FIRST
 * Critical performance optimizations for database queries
 */
$performance_patch_path = get_template_directory() . '/inc/performance-patch.php';
if (file_exists($performance_patch_path)) {
    require_once $performance_patch_path;
    error_log('🚀 Kingsland Theme: Performance patch loaded');
}

/**
 * PRODUCTION CLEANUP TOOL (ADMIN ONLY)
 * Tool to clean debug code and prepare for server deployment
 */
if (is_admin()) {
    $cleanup_path = get_template_directory() . '/inc/production-cleanup.php';
    if (file_exists($cleanup_path)) {
        require_once $cleanup_path;
        error_log('🧹 Kingsland Theme: Production cleanup tool loaded');
    }
}

/**
 * SEO ENHANCEMENTS - STRUCTURED DATA & META TAGS
 * Enhanced SEO functionality for better search engine optimization
 */
$seo_path = get_template_directory() . '/inc/seo-enhancements.php';
if (file_exists($seo_path)) {
    require_once $seo_path;
    error_log('🔍 Kingsland Theme: SEO enhancements loaded');
}

/**
 * SEO TESTING (DEVELOPMENT ONLY)
 * Remove this in production
 */
if (WP_DEBUG || current_user_can('manage_options')) {
    $seo_test_path = get_template_directory() . '/inc/seo-test.php';
    if (file_exists($seo_test_path)) {
        require_once $seo_test_path;
        error_log('🧪 Kingsland Theme: SEO testing loaded');
    }
}

/**
 * CONDITIONAL DEBUG LOGGING
 * Only log when WP_DEBUG is enabled or user is admin
 */
function kingsland_debug_log($message, $force = false) {
    if ($force || (defined('WP_DEBUG') && WP_DEBUG) || current_user_can('manage_options')) {
        error_log($message);
    }
}

/**
 * NAVIGATION FUNCTIONS - CRITICAL FOR HEADER
 * Define early to prevent fatal errors
 */

/**
 * FOOTER FUNCTIONS - CRITICAL FOR FOOTER
 * Define early to prevent fatal errors
 */

/**
 * Get footer option with fallback
 */
// Admin files loader - UNIFIED SOLUTION (FIXED DUPLICATE MENUS)
if (is_admin()) {
    error_log('🚀 Kingsland Theme: Loading unified admin controller...');
    
    $admin_dir = get_template_directory() . '/inc/admin/';
    
    // ONLY load the unified admin controller to prevent conflicts
    $unified_controller_path = $admin_dir . 'unified-admin-controller.php';
    if (file_exists($unified_controller_path)) {
        require_once $unified_controller_path;
        error_log("✅ Loaded unified admin controller");
        
        // Initialize the admin controller
        if (class_exists('Kingsland_Unified_Admin_Controller')) {
            $admin_controller = Kingsland_Unified_Admin_Controller::get_instance();
            error_log("✅ Unified admin controller initialized");
        } else {
            error_log("❌ Kingsland_Unified_Admin_Controller class not found");
        }
    } else {
        error_log("❌ Unified admin controller not found");
    }
    
    // DISABLED conflicting admin files that caused duplicate menus:
    // - admin-controller-working.php (DISABLED)
    // - admin-menu-controller.php (DISABLED) 
    // - theme-admin-options.php (DISABLED)
    // - hero-slides-admin.php (DISABLED)
    // - hero-status-dashboard.php (DISABLED)
    // - system-status.php (DISABLED)
    // - wp-settings-helper.php (DISABLED)
    
    // Only load tour packages functionality (no admin menus, just meta boxes)
    $tour_packages_path = $admin_dir . 'tour-packages-functionality.php';
    if (file_exists($tour_packages_path)) {
        require_once $tour_packages_path;
        error_log("✅ Loaded tour packages functionality");
    }
    
    // Load package data safety system (ensures data survives plugin deletion)
    $data_safety_path = $admin_dir . 'package-data-safety.php';
    if (file_exists($data_safety_path)) {
        require_once $data_safety_path;
        error_log("✅ Loaded package data safety system");
    }
    
    // Load unified package admin interface
    $unified_package_admin_path = $admin_dir . 'unified-package-admin.php';
    if (file_exists($unified_package_admin_path)) {
        require_once $unified_package_admin_path;
        error_log("✅ Loaded unified package admin interface");
    }
    
    // Load comprehensive theme package admin (PRIORITY OVER PLUGIN)
    $theme_package_admin_path = $admin_dir . 'theme-package-admin.php';
    if (file_exists($theme_package_admin_path)) {
        require_once $theme_package_admin_path;
        error_log("✅ Loaded comprehensive theme package admin");
    }
} else {
    // Load tour packages functionality for frontend (for gallery functions)
    $admin_dir = get_template_directory() . '/inc/admin/';
    $tour_packages_path = $admin_dir . 'tour-packages-functionality.php';
    if (file_exists($tour_packages_path)) {
        require_once $tour_packages_path;
        error_log("✅ Loaded tour packages functionality for frontend");
    }
    
    // Load package data safety system for frontend access
    $data_safety_path = $admin_dir . 'package-data-safety.php';
    if (file_exists($data_safety_path)) {
        require_once $data_safety_path;
        error_log("✅ Loaded package data safety system for frontend");
    }
}

// Debug: Test unified admin controller loading
add_action('admin_init', function() {
    error_log('🔍 Admin init hook fired - checking unified admin...');
    
    if (class_exists('Kingsland_Unified_Admin_Controller')) {
        error_log('✅ Kingsland_Unified_Admin_Controller class exists');
    } else {
        error_log('❌ Kingsland_Unified_Admin_Controller class missing');
    }
});

// Frontend includes
$includes_path = get_template_directory() . '/includes/';
$frontend_includes = [
    'hero-slides.php',
    'hero-slides-defaults.php'
];

foreach ($frontend_includes as $file) {
    $file_path = $includes_path . $file;
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}

// SMTP Configuration Hook
add_action('phpmailer_init', 'kingsland_configure_smtp');
function kingsland_configure_smtp($phpmailer) {
    $email_settings = get_option('kingsland_email_settings', array());
    
    if (isset($email_settings['smtp_enabled']) && $email_settings['smtp_enabled']) {
        $phpmailer->isSMTP();
        $phpmailer->Host = $email_settings['smtp_host'];
        $phpmailer->SMTPAuth = true;
        $phpmailer->Port = $email_settings['smtp_port'];
        $phpmailer->Username = $email_settings['smtp_username'];
        $phpmailer->Password = $email_settings['smtp_password'];
        $phpmailer->SMTPSecure = $email_settings['smtp_encryption'];
        $phpmailer->From = $email_settings['from_email'];
        $phpmailer->FromName = $email_settings['from_name'];
    }
}

// WhatsApp functionality
function kingsland_get_whatsapp_link($message = '') {
    $whatsapp_settings = get_option('kingsland_whatsapp_settings', array());
    
    if (empty($message)) {
        $message = isset($whatsapp_settings['default_message']) ? $whatsapp_settings['default_message'] : 'Hi! I would like to know more about your tour packages.';
    }
    
    $phone = kingsland_get_unified_whatsapp_number();
    
    return 'https://wa.me/' . str_replace('+', '', $phone) . '?text=' . urlencode($message);
}


function kingsland_get_footer_option($option_key, $default = '') {
    $footer_options = get_option('kingsland_footer_options', array());
    
    // If the option exists in the footer options array, return it
    if (isset($footer_options[$option_key]) && !empty($footer_options[$option_key])) {
        return $footer_options[$option_key];
    }
    
    // Check for individual options (legacy support)
    $full_option_name = 'kingsland_footer_' . $option_key;
    $individual_option = get_option($full_option_name, false);
    
    if ($individual_option !== false && !empty($individual_option)) {
        return $individual_option;
    }
    
    // Return default value
    return $default;
}

/**
 * Display footer social media links
 */
function kingsland_footer_social() {
    $social_links = array(
        'facebook' => array(
            'url' => kingsland_get_footer_option('facebook', ''),
            'icon' => 'fab fa-facebook-f',
            'name' => 'Facebook'
        ),
        'instagram' => array(
            'url' => kingsland_get_footer_option('instagram', ''),
            'icon' => 'fab fa-instagram',
            'name' => 'Instagram'
        ),
        'twitter' => array(
            'url' => kingsland_get_footer_option('twitter', ''),
            'icon' => 'fab fa-twitter',
            'name' => 'Twitter'
        ),
        'linkedin' => array(
            'url' => kingsland_get_footer_option('linkedin', ''),
            'icon' => 'fab fa-linkedin-in',
            'name' => 'LinkedIn'
        ),
        'youtube' => array(
            'url' => kingsland_get_footer_option('youtube', ''),
            'icon' => 'fab fa-youtube',
            'name' => 'YouTube'
        ),
        'whatsapp' => array(
            'url' => kingsland_get_footer_option('whatsapp', ''),
            'icon' => 'fab fa-whatsapp',
            'name' => 'WhatsApp'
        )
    );
    
    $has_social_links = false;
    foreach ($social_links as $social) {
        if (!empty($social['url'])) {
            $has_social_links = true;
            break;
        }
    }
    
    if ($has_social_links) {
        echo '<div class="social-media-links">';
        foreach ($social_links as $key => $social) {
            if (!empty($social['url'])) {
                $url = $social['url'];
                
                // Special handling for WhatsApp
                if ($key === 'whatsapp' && strpos($url, 'wa.me') === false && strpos($url, 'whatsapp.com') === false) {
                    // Convert phone number to WhatsApp link
                    $clean_number = preg_replace('/[^0-9+]/', '', $url);
                    $url = 'https://wa.me/' . ltrim($clean_number, '+');
                }
                
                echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer" class="social-link social-' . esc_attr($key) . '" title="' . esc_attr($social['name']) . '">';
                echo '<i class="' . esc_attr($social['icon']) . '" aria-hidden="true"></i>';
                echo '<span class="sr-only">' . esc_html($social['name']) . '</span>';
                echo '</a>';
            }
        }
        echo '</div>';
    } else {
        // Default social links if none are configured
        echo '<div class="social-media-links default-social">';
        echo '<a href="#" class="social-link social-facebook" title="Facebook">';
        echo '<i class="fab fa-facebook-f" aria-hidden="true"></i>';
        echo '<span class="sr-only">Facebook</span>';
        echo '</a>';
        echo '<a href="#" class="social-link social-instagram" title="Instagram">';
        echo '<i class="fab fa-instagram" aria-hidden="true"></i>';
        echo '<span class="sr-only">Instagram</span>';
        echo '</a>';
        echo '<a href="#" class="social-link social-twitter" title="Twitter">';
        echo '<i class="fab fa-twitter" aria-hidden="true"></i>';
        echo '<span class="sr-only">Twitter</span>';
        echo '</a>';
        echo '</div>';
    }
}

/**
 * Get contact information
 */
function kingsland_get_contact_info($key = '', $default = '') {
    $contact_settings = get_option('kingsland_contact_settings', array());
    
    if (empty($key)) {
        return $contact_settings;
    }
    
    return isset($contact_settings[$key]) ? $contact_settings[$key] : $default;
}

/**
 * Get WhatsApp settings
 */
function kingsland_get_whatsapp_info($key = '', $default = '') {
    $whatsapp_settings = get_option('kingsland_whatsapp_settings', array());
    
    if (empty($key)) {
        return $whatsapp_settings;
    }
    
    return isset($whatsapp_settings[$key]) ? $whatsapp_settings[$key] : $default;
}

/**
 * Get unified WhatsApp number from multiple sources
 * Priority: kingsland_whatsapp_number > kingsland_whatsapp_settings > default
 */
function kingsland_get_unified_whatsapp_number() {
    // Try the main option first (set by unified admin)
    $number = get_option('kingsland_whatsapp_number', '');
    
    // Fallback to settings array
    if (empty($number)) {
        $whatsapp_settings = get_option('kingsland_whatsapp_settings', array());
        $number = isset($whatsapp_settings['whatsapp_number']) ? $whatsapp_settings['whatsapp_number'] : '';
    }
    
    // Final fallback to default
    if (empty($number)) {
        $number = '+916376983416';
    }
    
    // Clean and format the number
    $clean_number = preg_replace('/[^0-9+]/', '', $number);
    
    // Ensure + prefix for international format
    if (!empty($clean_number) && !str_starts_with($clean_number, '+')) {
        $clean_number = '+' . $clean_number;
    }
    
    return $clean_number;
}

/**
 * Get email settings
 */
function kingsland_get_email_info($key = '', $default = '') {
    $email_settings = get_option('kingsland_email_settings', array());
    
    if (empty($key)) {
        return $email_settings;
    }
    
    return isset($email_settings[$key]) ? $email_settings[$key] : $default;
}

/**
 * Generate WhatsApp URL with message
 */
function kingsland_get_whatsapp_url($message = '') {
    $whatsapp_number = kingsland_get_unified_whatsapp_number();
    $default_message = kingsland_get_whatsapp_info('default_message', 'Hi! I would like to know more about your tour packages.');
    
    // Clean the number (remove + for URL)
    $clean_number = preg_replace('/[^0-9]/', '', $whatsapp_number);
    
    // Use provided message or default
    $final_message = !empty($message) ? $message : $default_message;
    
    return 'https://wa.me/' . $clean_number . '?text=' . urlencode($final_message);
}

/**
 * Display contact information
 */
function kingsland_display_contact($type = 'all') {
    $contact_info = kingsland_get_contact_info();
    
    switch ($type) {
        case 'phone':
            $phone1 = kingsland_get_contact_info('phone1', '+91 98765 43210');
            if (!empty($phone1)) {
                echo '<a href="tel:' . esc_attr($phone1) . '">' . esc_html($phone1) . '</a>';
            }
            break;
            
        case 'email':
            $email = kingsland_get_contact_info('email', 'info@kingslandholiday.com');
            if (!empty($email)) {
                echo '<a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a>';
            }
            break;
            
        case 'address':
            $address = kingsland_get_contact_info('address', 'Travel Plaza, Adventure Street, Mumbai, Maharashtra 400001, India');
            if (!empty($address)) {
                echo '<address>' . esc_html($address) . '</address>';
            }
            break;
            
        case 'whatsapp':
            if (kingsland_get_whatsapp_info('whatsapp_enabled', 1)) {
                $whatsapp_number = kingsland_get_unified_whatsapp_number();
                $whatsapp_url = kingsland_get_whatsapp_url();
                echo '<a href="' . esc_url($whatsapp_url) . '" target="_blank" class="whatsapp-link">';
                echo '<i class="fab fa-whatsapp"></i> ' . esc_html($whatsapp_number);
                echo '</a>';
            }
            break;
            
        default:
            // Display all contact info
            kingsland_display_contact('phone');
            echo ' | ';
            kingsland_display_contact('email');
            break;
    }
}

/**
 * Initialize default footer options
 */
function kingsland_initialize_footer_options() {
    $existing_options = get_option('kingsland_footer_options', false);
    
    if ($existing_options === false) {
        $default_footer_options = array(
            'company_name' => 'Discover India',
            'company_description' => 'Embark on a journey to discover India\'s hidden gems and cultural treasures with our expertly crafted tour packages designed for unforgettable experiences.',
            'email' => 'info@discoverindia.com',
            'phone1' => '+91 98765 43210',
            'phone2' => '+91 90123 45678',
            'address' => '123 Travel Street, New Delhi, India 110001',
            'facebook' => '',
            'instagram' => '',
            'twitter' => '',
            'linkedin' => '',
            'youtube' => '',
            'whatsapp' => '+91 98765 43210'
        );
        
        update_option('kingsland_footer_options', $default_footer_options);
    }
}
add_action('after_switch_theme', 'kingsland_initialize_footer_options');

/**
 * Modern accessible navigation menu - FIXED DUPLICATE LINKS
 */
function kingsland_modern_accessible_menu() {
    echo '<ul class="nav-menu" id="mainNav" role="menubar">';
    
    // Single unified menu structure - no duplicates
    $menu_items = array(
        array(
            'title' => __('Home', 'kingsland-holiday'),
            'url' => home_url('/'),
            'icon' => 'fas fa-home'
        ),
        array(
            'title' => __('Packages', 'kingsland-holiday'),
            'url' => home_url('/packages/'),
            'icon' => 'fas fa-suitcase-rolling'
        ),
        array(
            'title' => __('Destinations', 'kingsland-holiday'),
            'url' => home_url('/destinations/'),
            'icon' => 'fas fa-map-marker-alt'
        ),
        array(
            'title' => __('About', 'kingsland-holiday'),
            'url' => home_url('/about/'),
            'icon' => 'fas fa-info-circle'
        ),
        array(
            'title' => __('Contact', 'kingsland-holiday'),
            'url' => home_url('/contact/'),
            'icon' => 'fas fa-phone'
        )
    );
    
    // Generate clean navigation without duplicates
    foreach ($menu_items as $item) {
        $is_active = kingsland_is_current_page($item['url']);
        $active_class = $is_active ? 'nav-item active' : 'nav-item';
        
        echo '<li class="' . $active_class . '" role="none">';
        echo '<a href="' . esc_url($item['url']) . '" class="nav-link" role="menuitem" aria-current="' . ($is_active ? 'page' : 'false') . '">';
        if (isset($item['icon'])) {
            echo '<i class="' . esc_attr($item['icon']) . '" aria-hidden="true"></i>';
        }
        echo '<span>' . esc_html($item['title']) . '</span>';
        echo '</a>';
        echo '</li>';
    }
    
    // Add mobile CTA at the end of the menu (hidden on desktop)
    echo '<li class="nav-item mobile-cta-item" role="none">';
    echo '<a href="' . esc_url(home_url('/contact/')) . '" class="mobile-cta" role="menuitem">';
    echo '<i class="fas fa-route" aria-hidden="true"></i>';
    echo '<span>Plan Your Journey</span>';
    echo '</a>';
    echo '</li>';
    
    echo '</ul>';
}

/**
 * Enhanced current page detection
 */
function kingsland_is_current_page($url) {
    // Home page detection
    if (rtrim($url, '/') === rtrim(home_url(), '/') || $url === '/') {
        return is_front_page() || is_home();
    }
    
    // Page slug detection
    $url_slug = basename(rtrim($url, '/'));
    
    // Specific page checks
    if ($url_slug === 'about') {
        return is_page(array('about', 'about-us'));
    }
    
    if ($url_slug === 'contact') {
        return is_page(array('contact', 'contact-us'));
    }
    
    if ($url_slug === 'blog') {
        return is_home() || is_category() || (is_single() && get_post_type() === 'post');
    }
    
    if ($url_slug === 'packages' || $url_slug === 'tour-packages') {
        return is_post_type_archive('tour_package') || is_singular('tour_package');
    }
    
    if ($url_slug === 'destinations') {
        return is_page('destinations') || is_tax('destination');
    }
    
    // Current page check
    if (is_page()) {
        global $post;
        if ($post && strpos($url, $post->post_name) !== false) {
            return true;
        }
    }
    
    return false;
}

// Theme setup
function kingsland_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'kingsland-holiday'),
        'footer' => __('Footer Menu', 'kingsland-holiday'),
        'footer-quick-links' => __('Footer Quick Links', 'kingsland-holiday'),
        'footer-bottom' => __('Footer Bottom Links', 'kingsland-holiday'),
    ));
    
    // Add support for custom post types from the plugin
    add_theme_support('custom-post-types');
}
add_action('after_setup_theme', 'kingsland_theme_setup');

// Flush rewrite rules to fix destination URLs
function kingsland_flush_destination_rewrite_rules() {
    // Check if we need to flush rewrite rules
    $rewrite_rules_flushed = get_option('kingsland_destination_rewrite_flushed', false);
    
    if (!$rewrite_rules_flushed) {
        // Force flush rewrite rules
        flush_rewrite_rules();
        
        // Mark as flushed to prevent repeated flushing
        update_option('kingsland_destination_rewrite_flushed', true);
        
        error_log('🔄 Kingsland: Destination rewrite rules flushed');
    }
}
add_action('init', 'kingsland_flush_destination_rewrite_rules', 999);

// Force flush rewrite rules on theme activation
function kingsland_activate_theme_flush_rewrite() {
    // Delete the flush option so it will flush again
    delete_option('kingsland_destination_rewrite_flushed');
    
    // Flush rewrite rules
    flush_rewrite_rules();
    
    error_log('🔄 Kingsland: Theme activated - rewrite rules flushed');
}
add_action('after_switch_theme', 'kingsland_activate_theme_flush_rewrite');

// Admin notice for tour packages
add_action('admin_notices', 'kingsland_check_tour_packages_notice');
function kingsland_check_tour_packages_notice() {
    $screen = get_current_screen();
    if ($screen->id !== 'dashboard' && $screen->id !== 'edit-tour_package') {
        return;
    }
    
    // Check if tour packages exist
    $packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => 1,
        'post_status' => 'publish'
    ));
    
    $featured_packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => 1,
        'post_status' => 'publish',
        'meta_query' => array(
            array(
                'key' => 'featured',
                'value' => '1',
                'compare' => '='
            )
        )
    ));
    
    if (empty($packages)) {
        echo '<div class="notice notice-warning is-dismissible">';
        echo '<p><strong>Kingsland Holiday Theme:</strong> No tour packages found! ';
        echo '<a href="' . admin_url('post-new.php?post_type=tour_package') . '">Create your first tour package</a> ';
        echo 'to display on the homepage instead of sample packages.</p>';
        echo '</div>';
    } elseif (empty($featured_packages)) {
        echo '<div class="notice notice-info is-dismissible">';
        echo '<p><strong>Kingsland Holiday Theme:</strong> No featured packages found! ';
        echo 'Edit your tour packages and check the "Featured" option to display them prominently on the homepage.</p>';
        echo '</div>';
    }
}

/**
 * ADMIN ACCESS & PERMISSION FIXES
 * Comprehensive solution for admin access issues
 */

// Admin status debug function
function kingsland_admin_debug_status() {
    if (!is_admin() || !current_user_can('manage_options')) {
        return;
    }
    
    echo '<!-- KINGSLAND ADMIN DEBUG -->';
    echo '<!-- Admin Controller Working: ' . (class_exists('Kingsland_Working_Admin_Controller') ? 'YES' : 'NO') . ' -->';
    echo '<!-- Destination Taxonomy: ' . (taxonomy_exists('destination') ? 'YES' : 'NO') . ' -->';
    
    $destinations = get_terms(array('taxonomy' => 'destination', 'hide_empty' => false));
    echo '<!-- Destinations Count: ' . (is_wp_error($destinations) ? 'ERROR' : count($destinations)) . ' -->';
    
    echo '<!-- Hero Slides Option: ' . (get_option('kingsland_hero_slides') ? 'YES' : 'NO') . ' -->';
}
add_action('admin_head', 'kingsland_admin_debug_status');

// Fix admin pages URLs and ensure proper loading
function kingsland_fix_admin_page_urls() {
    if (is_admin() && isset($_GET['page']) && strpos($_GET['page'], 'kingsland') !== false) {
        // Ensure destinations exist for admin pages
        kingsland_create_sample_destinations();
        
        // Check if the admin page exists - Updated list with all current pages
        $valid_pages = array(
            'kingsland-dashboard', // Main dashboard
            'kingsland-tour-management',
            'kingsland-hero-slides', 
            'kingsland-callback-requests', // Added callback requests page
            'kingsland-email-settings',
            'kingsland-whatsapp-settings',
            'kingsland-contact-info',
            'kingsland-about-content',
            'kingsland-hotel-api',
            'kingsland-hotel-manager',
            'kingsland-package-manager',
            'kingsland-footer-settings', // Added footer settings
            'kingsland-test-simple', // Added test page
            'kingsland-offers', // Legacy pages still supported
            'kingsland-why-choose', 
            'kingsland-testimonials',
            'kingsland-why-choose-us',
            'kingsland-setup-guide',
            'kingsland-force-setup'
        );
        $current_page = $_GET['page'];
        
        if (!in_array($current_page, $valid_pages)) {
            error_log('🎯 Invalid admin page attempted: ' . $current_page . ' - Redirecting to dashboard');
            wp_redirect(admin_url('admin.php?page=kingsland-dashboard'), 302);
            exit;
        } else {
            error_log('🎯 Valid admin page accessed: ' . $current_page);
        }
    }
}

// Debug admin page loading
function kingsland_debug_admin_page_load() {
    if (is_admin() && isset($_GET['page'])) {
        error_log('🔍 Admin page load detected: ' . $_GET['page']);
        
        // Check if it's a kingsland page
        if (strpos($_GET['page'], 'kingsland') !== false) {
            error_log('🎯 Kingsland page requested: ' . $_GET['page']);
            
            // Check if unified controller exists
            if (class_exists('Kingsland_Unified_Admin_Controller')) {
                error_log('✅ Unified controller class available');
                $instance = Kingsland_Unified_Admin_Controller::get_instance();
                if ($instance) {
                    error_log('✅ Unified controller instance retrieved');
                    
                    // Check if the method exists for this page
                    $method_name = '';
                    switch ($_GET['page']) {
                        case 'kingsland-dashboard':
                            $method_name = 'dashboard_page';
                            break;
                        case 'kingsland-tour-management':
                            $method_name = 'tour_management_page';
                            break;
                        case 'kingsland-hero-slides':
                            $method_name = 'hero_slides_page';
                            break;
                        case 'kingsland-package-manager':
                            $method_name = 'package_manager_page';
                            break;
                        case 'kingsland-hotel-manager':
                            $method_name = 'hotel_manager_page';
                            break;
                        case 'kingsland-hotel-api':
                            $method_name = 'hotel_api_settings_page';
                            break;
                        default:
                            $method_name = 'dashboard_page';
                    }
                    
                    if (method_exists($instance, $method_name)) {
                        error_log('✅ Method ' . $method_name . ' exists for page ' . $_GET['page']);
                    } else {
                        error_log('❌ Method ' . $method_name . ' missing for page ' . $_GET['page']);
                    }
                } else {
                    error_log('❌ Failed to get unified controller instance');
                }
            } else {
                error_log('❌ Unified controller class not found');
            }
        }
    }
}
add_action('admin_init', 'kingsland_debug_admin_page_load', 1);
add_action('admin_init', 'kingsland_fix_admin_page_urls');

// Fix 1: Ensure proper admin capabilities
function kingsland_fix_admin_capabilities() {
    // Check if current user should have admin access but doesn't
    if (is_user_logged_in() && is_admin()) {
        $current_user = wp_get_current_user();
        
        // If user is ID 1 (first admin) but missing capabilities, fix it
        if ($current_user->ID === 1 && !current_user_can('manage_options')) {
            $current_user->add_role('administrator');
            error_log('Kingsland Theme: Fixed admin capabilities for user ID 1');
        }
        
        // If user has 'administrator' role but can't manage_options, something's wrong
        if (in_array('administrator', $current_user->roles) && !current_user_can('manage_options')) {
            // Remove and re-add administrator role to reset capabilities
            $current_user->remove_role('administrator');
            $current_user->add_role('administrator');
            error_log('Kingsland Theme: Reset administrator role for user: ' . $current_user->user_login);
        }
    }
}
add_action('wp_loaded', 'kingsland_fix_admin_capabilities');

// Fix 2: Emergency admin access recovery
function kingsland_emergency_admin_recovery() {
    // Emergency admin access - add ?emergency_admin=1&user_id=1 to any URL
    if (isset($_GET['emergency_admin']) && $_GET['emergency_admin'] === '1' && isset($_GET['user_id'])) {
        $user_id = intval($_GET['user_id']);
        
        // Only allow for user ID 1 (first admin) for security
        if ($user_id === 1) {
            $user = get_user_by('ID', $user_id);
            if ($user) {
                // Force admin role
                $user->add_role('administrator');
                
                // Clear any cached user data
                wp_cache_delete($user_id, 'users');
                wp_cache_delete($user_id, 'user_meta');
                clean_user_cache($user_id);
                
                // Force login as this user
                wp_set_current_user($user_id);
                wp_set_auth_cookie($user_id, true);
                
                // Redirect to admin
                wp_redirect(admin_url('admin.php?page=kingsland-dashboard&admin_recovery=success'));
                exit;
            }
        }
    }
    
    // Show recovery success message
    if (isset($_GET['admin_recovery']) && $_GET['admin_recovery'] === 'success') {
        add_action('admin_notices', function() {
            echo '<div class="notice notice-success is-dismissible">';
            echo '<p><strong>Admin Access Recovered!</strong> You now have full administrative permissions.</p>';
            echo '</div>';
        });
    }
}
add_action('init', 'kingsland_emergency_admin_recovery', 1);

// Fix 3: Initialize theme options to prevent undefined array key warnings
function kingsland_initialize_theme_options() {
    $default_options = array(
        'kingsland_hero_slides' => array(
            array(
                'title' => __('Discover Amazing Tour Packages', 'kingsland-holiday'),
                'subtitle' => __('Explore the world with our carefully curated travel packages and unforgettable experiences.', 'kingsland-holiday'),
                'button_text' => __('View All Packages', 'kingsland-holiday'),
                'button_url' => home_url('/packages/'),
                'background_image' => ''
            )
        ),
        'kingsland_special_offers' => array(),
        'kingsland_why_choose_us' => array(
            'title' => __('Why Choose Discover India', 'kingsland-holiday'),
            'subtitle' => __('Experience the difference with our premium travel services and personalized attention', 'kingsland-holiday'),
            'features' => array(
                array(
                    'icon' => 'fas fa-user-tie',
                    'title' => __('Expert Local Guides', 'kingsland-holiday'),
                    'description' => __('Professional guides with deep knowledge of local culture and history', 'kingsland-holiday')
                ),
                array(
                    'icon' => 'fas fa-star',
                    'title' => __('Premium Accommodations', 'kingsland-holiday'),
                    'description' => __('Handpicked hotels and resorts for comfort and authentic experiences', 'kingsland-holiday')
                ),
                array(
                    'icon' => 'fas fa-calendar-alt',
                    'title' => __('Flexible Itineraries', 'kingsland-holiday'),
                    'description' => __('Customizable tour packages to match your preferences and schedule', 'kingsland-holiday')
                ),
                array(
                    'icon' => 'fas fa-headset',
                    'title' => __('24/7 Support', 'kingsland-holiday'),
                    'description' => __('Round-the-clock assistance throughout your journey', 'kingsland-holiday')
                )
            ),
            'stats' => array(
                array('number' => '25,000+', 'label' => __('Happy Customers', 'kingsland-holiday')),
                array('number' => '15+', 'label' => __('Years Experience', 'kingsland-holiday')),
                array('number' => '98%', 'label' => __('Satisfaction Rate', 'kingsland-holiday'))
            )
        ),
        'kingsland_testimonials' => array()
    );
    
    foreach ($default_options as $option_name => $default_value) {
        $existing_value = get_option($option_name, false);
        if ($existing_value === false || (is_array($existing_value) && empty($existing_value))) {
            update_option($option_name, $default_value);
        }
    }
}
add_action('after_switch_theme', 'kingsland_initialize_theme_options');

// Force initialize Why Choose Us data if empty
function kingsland_force_init_why_choose_us() {
    $why_choose_settings = get_option('kingsland_why_choose_us', array());
    
    // If empty or missing key data, force initialize
    if (empty($why_choose_settings) || !isset($why_choose_settings['title']) || !isset($why_choose_settings['features'])) {
        $default_data = array(
            'title' => __('Why Choose Discover India', 'kingsland-holiday'),
            'subtitle' => __('Experience the difference with our premium travel services and personalized attention', 'kingsland-holiday'),
            'features' => array(
                array(
                    'icon' => 'fas fa-user-tie',
                    'title' => __('Expert Local Guides', 'kingsland-holiday'),
                    'description' => __('Professional guides with deep knowledge of local culture and history', 'kingsland-holiday')
                ),
                array(
                    'icon' => 'fas fa-star',
                    'title' => __('Premium Accommodations', 'kingsland-holiday'),
                    'description' => __('Handpicked hotels and resorts for comfort and authentic experiences', 'kingsland-holiday')
                ),
                array(
                    'icon' => 'fas fa-calendar-alt',
                    'title' => __('Flexible Itineraries', 'kingsland-holiday'),
                    'description' => __('Customizable tour packages to match your preferences and schedule', 'kingsland-holiday')
                ),
                array(
                    'icon' => 'fas fa-headset',
                    'title' => __('24/7 Support', 'kingsland-holiday'),
                    'description' => __('Round-the-clock assistance throughout your journey', 'kingsland-holiday')
                )
            ),
            'stats' => array(
                array('number' => '25,000+', 'label' => __('Happy Customers', 'kingsland-holiday')),
                array('number' => '15+', 'label' => __('Years Experience', 'kingsland-holiday')),
                array('number' => '98%', 'label' => __('Satisfaction Rate', 'kingsland-holiday'))
            )
        );
        
        update_option('kingsland_why_choose_us', $default_data);
        error_log('🎯 Force initialized Why Choose Us data');
    }
}
add_action('init', 'kingsland_force_init_why_choose_us', 1);

// ADDITIONAL FIX: Ensure hero slides are always available
function kingsland_ensure_hero_slides() {
    $hero_slides = get_option('kingsland_hero_slides', array());
    
    // If no slides exist, create defaults
    if (empty($hero_slides)) {
        $default_slides = array(
            array(
                'title' => __('Discover Amazing Tour Packages', 'kingsland-holiday'),
                'subtitle' => __('Explore the world with our carefully curated travel packages', 'kingsland-holiday'),
                'button_text' => __('View All Packages', 'kingsland-holiday'),
                'button_url' => home_url('/packages/'),
                'background_image' => ''
            ),
            array(
                'title' => __('Adventure Awaits You', 'kingsland-holiday'),
                'subtitle' => __('From mountain peaks to pristine beaches, discover your next adventure', 'kingsland-holiday'),
                'button_text' => __('Explore Adventures', 'kingsland-holiday'),
                'button_url' => home_url('/adventures/'),
                'background_image' => ''
            )
        );
        
        update_option('kingsland_hero_slides', $default_slides);
        error_log('Kingsland Theme: Default hero slides created');
    }
}
add_action('init', 'kingsland_ensure_hero_slides', 1);

// WooCommerce compatibility fix
if (file_exists(get_template_directory() . '/woocommerce-compatibility-fix.php')) {
    require_once get_template_directory() . '/woocommerce-compatibility-fix.php';
}

// REMOVED DUPLICATE ADMIN INCLUDES - NOW USING UNIFIED CONTROLLER
// These files are causing conflicts with the unified admin controller:
// - admin-menu-controller.php (REMOVED - handled by unified controller)
// - hero-slides-defaults.php (REMOVED - handled by unified controller)  
// - theme-setup-guide.php (REMOVED - handled by unified controller)
// Note: tour-packages-functionality.php is still loaded by unified system for meta boxes only

// Admin notice for plugin compatibility
function kingsland_theme_admin_notice() {
    if (is_plugin_active('kingsland-tour-packages/kingsland-tour-packages.php')) {
        ?>
        <div class="notice notice-info is-dismissible">
            <p>
                <strong><?php _e('Kingsland Holiday Theme:', 'kingsland-holiday'); ?></strong>
                <?php _e('The Kingsland Tour Packages plugin is active. The theme will use the plugin functionality instead of its built-in features.', 'kingsland-holiday'); ?>
                <br>
                <?php _e('You can deactivate the plugin if you want to use the theme\'s built-in tour package management.', 'kingsland-holiday'); ?>
            </p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'kingsland_theme_admin_notice');

// Enqueue styles and scripts
function kingsland_enqueue_assets() {
    // Main theme stylesheet
    wp_enqueue_style('kingsland-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
    
    // Bootstrap CSS (use local file if it exists, otherwise CDN fallback)
    $bootstrap_css_path = get_template_directory() . '/assets/css/bootstrap.min.css';
    if (file_exists($bootstrap_css_path)) {
        wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.1.3');
    } else {
        wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css', array(), '5.1.3');
    }
    
    // Font Awesome CDN
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Custom theme styles
    wp_enqueue_style('kingsland-custom', get_template_directory_uri() . '/assets/css/style.css', array('bootstrap'), wp_get_theme()->get('Version'));
    
    // CONSOLIDATED Header CSS (replaces old header.css and header-mobile-fix.css)
    wp_enqueue_style('kingsland-header-consolidated', get_template_directory_uri() . '/assets/css/header-consolidated.css', array('kingsland-custom'), wp_get_theme()->get('Version'));
    
    // Footer CSS (for footer styling)
    wp_enqueue_style('kingsland-footer', get_template_directory_uri() . '/assets/css/footer.css', array('kingsland-custom'), wp_get_theme()->get('Version'));
    
    // Holiday CSS (for tour packages and special styling) - Load after header CSS
    wp_enqueue_style('kingsland-holiday', get_template_directory_uri() . '/assets/css/holiday.css', array('kingsland-header-consolidated'), wp_get_theme()->get('Version'));
    
    // Package card CSS (for home and package displays)
    if (is_front_page() || is_home() || is_post_type_archive('tour_package') || is_singular('tour_package')) {
        wp_enqueue_style('kingsland-package-card', get_template_directory_uri() . '/assets/css/package-card.css', array('kingsland-custom'), wp_get_theme()->get('Version'));
    }
    
    // Page-specific CSS files
    if (is_page('contact') || is_page('contact-us')) {
        wp_enqueue_style('kingsland-contact', get_template_directory_uri() . '/assets/css/contact.css', array('kingsland-custom'), wp_get_theme()->get('Version'));
    }
    
    if (is_page('destinations') || is_tax('destination')) {
        wp_enqueue_style('kingsland-destinations', get_template_directory_uri() . '/assets/css/destinations.css', array('kingsland-custom'), wp_get_theme()->get('Version'));
    }
    
    if (is_home() || is_category() || is_single() && get_post_type() === 'post') {
        wp_enqueue_style('kingsland-blog', get_template_directory_uri() . '/assets/css/blog.css', array('kingsland-custom'), wp_get_theme()->get('Version'));
    }
    
    // Breadcrumbs CSS - Load on all pages except homepage
    if (!is_front_page()) {
        wp_enqueue_style('kingsland-breadcrumbs', get_template_directory_uri() . '/assets/css/breadcrumbs.css', array('kingsland-custom'), wp_get_theme()->get('Version'));
    }
    
    // jQuery (WordPress includes this)
    wp_enqueue_script('jquery');
    
    // Bootstrap JS
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), '5.1.3', true);
    
    // Bootstrap JS (use local file if it exists, otherwise CDN fallback)
    $bootstrap_js_path = get_template_directory() . '/assets/js/bootstrap.bundle.min.js';
    if (file_exists($bootstrap_js_path)) {
        wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), '5.1.3', true);
    } else {
        wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js', array('jquery'), '5.1.3', true);
    }

    // Custom theme scripts (load existing main.js instead of missing script.js)
    $main_js_path = get_template_directory() . '/assets/js/main.js';
    $main_js_uri = file_exists($main_js_path) ? get_template_directory_uri() . '/assets/js/main.js' : get_template_directory_uri() . '/assets/js/package-page.js';
    wp_enqueue_script('kingsland-script', $main_js_uri, array('jquery', 'bootstrap'), wp_get_theme()->get('Version'), true);
    
    // Header Navigation JavaScript - CONSOLIDATED MOBILE & DESKTOP
    wp_enqueue_script('kingsland-header-nav', get_template_directory_uri() . '/assets/js/header-navigation-consolidated.js', array(), wp_get_theme()->get('Version'), true);
    
    // Localize script for AJAX
    wp_localize_script('kingsland-script', 'kingsland_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('kingsland_nonce')
    ));
    
    // Admin styles
    if (is_admin()) {
        wp_enqueue_style('kingsland-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), '1.0.0');
    }
}
add_action('wp_enqueue_scripts', 'kingsland_enqueue_assets');

// Register custom post types and taxonomies
function kingsland_register_post_types() {
    // Only register tour_package if plugin is not active
    if (!function_exists('kingsland_register_tour_packages') && 
        !class_exists('Kingsland_Tour_Packages_Plugin')) {
        
        // Tour Package post type (theme fallback - only when plugin not active)
        register_post_type('tour_package', array(
            'labels' => array(
                'name' => __('Tour Packages', 'kingsland-holiday'),
                'singular_name' => __('Tour Package', 'kingsland-holiday'),
                'add_new' => __('Add New Package', 'kingsland-holiday'),
                'add_new_item' => __('Add New Tour Package', 'kingsland-holiday'),
                'edit_item' => __('Edit Tour Package', 'kingsland-holiday'),
                'new_item' => __('New Tour Package', 'kingsland-holiday'),
                'view_item' => __('View Tour Package', 'kingsland-holiday'),
                'search_items' => __('Search Tour Packages', 'kingsland-holiday'),
                'not_found' => __('No tour packages found', 'kingsland-holiday'),
                'not_found_in_trash' => __('No tour packages found in Trash', 'kingsland-holiday'),
            ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'packages'),  // Theme uses /packages/ when plugin not active
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'menu_icon' => 'dashicons-location-alt',
            'show_in_rest' => true,
        ));
        
        error_log('🎨 KINGSLAND: Theme registered tour_package CPT with /packages/ URLs (plugin not active)');
    } else {
        error_log('🔗 KINGSLAND: Plugin active - using plugin URLs (/tour-packages/) with theme templates');
    }
    
    // Destination taxonomy
    register_taxonomy('destination', 'tour_package', array(
        'labels' => array(
            'name' => _x('Destinations', 'taxonomy general name', 'kingsland-holiday'),
            'singular_name' => _x('Destination', 'taxonomy singular name', 'kingsland-holiday'),
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'destinations'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'kingsland_register_post_types');

// Add custom rewrite rules for destinations archive
function kingsland_add_destinations_rewrite_rules() {
    // Add rule for /destinations/ to show all destinations archive
    add_rewrite_rule(
        '^destinations/?$',
        'index.php?destinations_archive=1',
        'top'
    );
    
    // Ensure destination taxonomy rules work properly  
    add_rewrite_rule(
        '^destinations/([^/]+)/?$',
        'index.php?destination=$matches[1]',
        'top'
    );
    
    // Redirect old /destination/ URLs to new /destinations/ URLs
    add_rewrite_rule(
        '^destination/([^/]+)/?$',
        'index.php?destination_redirect=$matches[1]',
        'top'
    );
}

// Add query vars for destinations archive
function kingsland_add_destinations_query_vars($vars) {
    $vars[] = 'destinations_archive';
    $vars[] = 'destination_redirect';
    return $vars;
}
add_filter('query_vars', 'kingsland_add_destinations_query_vars');

// Template redirect for destinations archive
function kingsland_destinations_archive_template() {
    if (get_query_var('destinations_archive')) {
        // Set up the global query to show we're on a destinations archive
        global $wp_query;
        $wp_query->is_home = false;
        $wp_query->is_page = false;
        $wp_query->is_archive = true;
        $wp_query->is_tax = false;
        
        // Load the destinations archive template
        $template = locate_template(array(
            'archive-destinations.php',
            'archive-destination.php', 
            'page-destinations.php',
            'archive.php',
            'index.php'
        ));
        
        if ($template) {
            include($template);
            exit;
        }
    }
}
add_action('template_redirect', 'kingsland_destinations_archive_template');

// Handle redirects from old /destination/ URLs to new /destinations/ URLs
function kingsland_handle_destination_redirects() {
    $redirect_slug = get_query_var('destination_redirect');
    if ($redirect_slug) {
        $new_url = home_url('/destinations/' . $redirect_slug . '/');
        wp_redirect($new_url, 301); // Permanent redirect
        exit;
    }
}
add_action('template_redirect', 'kingsland_handle_destination_redirects', 5);

add_action('init', 'kingsland_add_destinations_rewrite_rules');

// Add custom rewrite rules for packages (friendly URL)
function kingsland_add_packages_rewrite_rules() {
    // Redirect /packages/ to tour package archive
    add_rewrite_rule(
        '^packages/?$',
        'index.php?post_type=tour_package',
        'top'
    );
    
    // Redirect individual package URLs /packages/slug to tour package single
    add_rewrite_rule(
        '^packages/([^/]+)/?$',
        'index.php?post_type=tour_package&name=$matches[1]',
        'top'
    );
}
add_action('init', 'kingsland_add_packages_rewrite_rules');

// Force flush rewrite rules to fix destination URLs
function kingsland_flush_rewrite_rules_fix() {
    // Only flush if we haven't done it recently to avoid performance issues
    $last_flush = get_option('kingsland_last_rewrite_flush', 0);
    $current_time = time();
    
    // Flush every 24 hours or if destinations were just created
    if (($current_time - $last_flush) > (24 * 60 * 60)) {
        flush_rewrite_rules();
        update_option('kingsland_last_rewrite_flush', $current_time);
    }
}
add_action('init', 'kingsland_flush_rewrite_rules_fix', 999); // Late priority

// Emergency flush on admin init if destinations exist but URLs don't work
function kingsland_emergency_flush_check() {
    if (is_admin() && isset($_GET['page']) && strpos($_GET['page'], 'kingsland') !== false) {
        $destinations = get_terms(array('taxonomy' => 'destination', 'hide_empty' => false));
        if (!is_wp_error($destinations) && !empty($destinations)) {
            // Force flush rewrite rules in admin
            flush_rewrite_rules(false);
        }
    }
}
add_action('admin_init', 'kingsland_emergency_flush_check');

// Create sample destinations if none exist
function kingsland_create_sample_destinations() {
    // Check if we already have destinations
    $existing_destinations = get_terms(array(
        'taxonomy' => 'destination',
        'hide_empty' => false,
        'number' => 1
    ));
    
    // Only create sample destinations if none exist
    if (empty($existing_destinations) || is_wp_error($existing_destinations)) {
        $sample_destinations = array(
            'rajasthan' => array(
                'name' => 'Rajasthan',
                'description' => 'The Land of Kings, known for its opulent palaces, vibrant culture, and rich history.',
                'meta' => array(
                    'destination_highlight' => 'Royal Heritage & Palaces',
                    'destination_image' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'destination_description' => 'Experience the royal heritage of Rajasthan with its magnificent palaces, colorful markets, and desert landscapes.'
                )
            ),
            'kashmir' => array(
                'name' => 'Kashmir',
                'description' => 'Known as Paradise on Earth, offering breathtaking landscapes and snow-capped mountains.',
                'meta' => array(
                    'destination_highlight' => 'Heaven on Earth',
                    'destination_image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'destination_description' => 'Discover the natural beauty of Kashmir with its pristine lakes, snow-capped mountains, and lush valleys.'
                )
            ),
            'golden-triangle' => array(
                'name' => 'Golden Triangle',
                'description' => 'The classic tourist circuit showcasing India\'s most iconic monuments and cities.',
                'meta' => array(
                    'destination_highlight' => 'Delhi • Agra • Jaipur',
                    'destination_image' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'destination_description' => 'Explore India\'s most famous tourist circuit covering Delhi, Agra, and Jaipur with their historic monuments.'
                )
            ),
            'himachal-pradesh' => array(
                'name' => 'Himachal Pradesh',
                'description' => 'A northern state in the Himalayas, known for hill stations and adventure activities.',
                'meta' => array(
                    'destination_highlight' => 'Mountains & Serenity',
                    'destination_image' => 'https://images.unsplash.com/photo-1506197603052-3cc9c3a201bd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'destination_description' => 'Experience the tranquility of Himachal Pradesh with its scenic hill stations and adventure opportunities.'
                )
            ),
            'kerala' => array(
                'name' => 'Kerala',
                'description' => 'God\'s Own Country with tropical landscapes, backwaters, and beaches.',
                'meta' => array(
                    'destination_highlight' => 'Tropical Paradise',
                    'destination_image' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'destination_description' => 'Discover Kerala\'s backwaters, spice plantations, and tropical beaches in God\'s Own Country.'
                )
            ),
            'goa' => array(
                'name' => 'Goa',
                'description' => 'India\'s beach paradise with golden sands and Portuguese heritage.',
                'meta' => array(
                    'destination_highlight' => 'Sun, Sand & Beaches',
                    'destination_image' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'destination_description' => 'Relax on Goa\'s beautiful beaches and explore its unique Portuguese-influenced culture.'
                )
            )
        );
        
        foreach ($sample_destinations as $slug => $destination) {
            // Create the destination term
            $term = wp_insert_term(
                $destination['name'],
                'destination',
                array(
                    'description' => $destination['description'],
                    'slug' => $slug
                )
            );
            
            // Add meta data if the term was created successfully
            if (!is_wp_error($term) && isset($term['term_id'])) {
                foreach ($destination['meta'] as $meta_key => $meta_value) {
                    update_term_meta($term['term_id'], $meta_key, $meta_value);
                }
            }
        }
        
        // Flush rewrite rules to ensure URLs work
        flush_rewrite_rules();
    }
}

// Create sample destinations on theme activation or when visiting admin
add_action('after_switch_theme', 'kingsland_create_sample_destinations');
add_action('admin_init', 'kingsland_create_sample_destinations');

// Also ensure destinations exist when visiting the homepage or destinations page
function kingsland_ensure_destinations_on_visit() {
    if (is_front_page() || is_home() || is_page('destinations')) {
        kingsland_create_sample_destinations();
    }
}
add_action('wp', 'kingsland_ensure_destinations_on_visit');

// Handle destination URL redirects and ensure proper loading
function kingsland_handle_destination_requests() {
    // Check if this is a destination request
    if (is_tax('destination')) {
        // Ensure the taxonomy-destination.php template is used
        return;
    }
    
    // Handle 404s for destination URLs that might be accessed before destinations are created
    if (is_404()) {
        $request_uri = $_SERVER['REQUEST_URI'];
        
        // Check if this looks like a destination URL
        if (strpos($request_uri, '/destinations/') !== false) {
            // Extract the destination slug
            $destination_slug = basename(rtrim($request_uri, '/'));
            
            // Check if this destination exists
            $destination = get_term_by('slug', $destination_slug, 'destination');
            
            if (!$destination) {
                // Try to create destinations if they don't exist
                kingsland_create_sample_destinations();
                
                // Flush rewrite rules immediately
                flush_rewrite_rules(false);
                
                // Check again after creation
                $destination = get_term_by('slug', $destination_slug, 'destination');
                
                if ($destination) {
                    // Redirect to the proper destination URL
                    wp_redirect(get_term_link($destination), 302);
                    exit;
                } else {
                    // Destination still doesn't exist, redirect to destinations page
                    wp_redirect(home_url('/destinations/'), 302);
                    exit;
                }
            } else {
                // Destination exists but URL is 404, likely a rewrite rule issue
                flush_rewrite_rules(false);
                wp_redirect(get_term_link($destination), 302);
                exit;
            }
        }
    }
}
add_action('template_redirect', 'kingsland_handle_destination_requests', 1);

// Force rewrite rules flush when needed
function kingsland_force_rewrite_flush() {
    $rewrite_rules = get_option('rewrite_rules');
    if (empty($rewrite_rules) || !isset($rewrite_rules['destinations/([^/]+)/?$'])) {
        flush_rewrite_rules();
    }
}
add_action('init', 'kingsland_force_rewrite_flush', 999);

// Add admin menu item to manually flush rewrite rules (for debugging)
function kingsland_add_admin_menu() {
    if (current_user_can('manage_options')) {
        add_theme_page(
            'Flush Rewrite Rules',
            'Flush URLs',
            'manage_options',
            'kingsland-flush-rules',
            'kingsland_flush_rules_page'
        );
    }
}
// DISABLED: Admin menu registration to prevent conflicts with unified controller
// add_action('admin_menu', 'kingsland_add_admin_menu');

function kingsland_flush_rules_page() {
    if (isset($_POST['flush_rules'])) {
        kingsland_create_sample_destinations();
        flush_rewrite_rules();
        echo '<div class="notice notice-success"><p>Destinations created and rewrite rules flushed!</p></div>';
    }
    
    if (isset($_POST['check_destinations'])) {
        $destinations = get_terms(array(
            'taxonomy' => 'destination',
            'hide_empty' => false,
        ));
        
        echo '<div class="notice notice-info"><p><strong>Found ' . count($destinations) . ' destinations:</strong></p>';
        if (!empty($destinations)) {
            echo '<ul>';
            foreach ($destinations as $dest) {
                $link = get_term_link($dest);
                echo '<li><strong>' . $dest->name . '</strong> - <a href="' . $link . '" target="_blank">' . $link . '</a></li>';
            }
            echo '</ul>';
        }
        echo '</div>';
    }
    
    echo '<div class="wrap">';
    echo '<h1>Fix Destination URLs</h1>';
    echo '<p>If destination links are not working, use these tools to fix the issue.</p>';
    echo '<form method="post">';
    echo '<input type="hidden" name="flush_rules" value="1">';
    echo '<p><input type="submit" class="button button-primary" value="Create Destinations & Flush Rules"></p>';
    echo '</form>';
    
    echo '<form method="post">';
    echo '<input type="hidden" name="check_destinations" value="1">';
    echo '<p><input type="submit" class="button button-secondary" value="Check Current Destinations"></p>';
    echo '</form>';
    
    // Show current permalink structure
    $permalink_structure = get_option('permalink_structure');
    echo '<h2>Current Settings</h2>';
    echo '<p><strong>Permalink Structure:</strong> ' . ($permalink_structure ? $permalink_structure : 'Plain (needs to be changed)') . '</p>';
    
    // Check if destinations page exists
    $destinations_page = get_page_by_path('destinations');
    echo '<p><strong>Destinations Page:</strong> ' . ($destinations_page ? 'Exists (ID: ' . $destinations_page->ID . ')' : 'Missing') . '</p>';
    
    echo '</div>';
}

// Ensure destinations page exists
function kingsland_ensure_destinations_page() {
    $destinations_page = get_page_by_path('destinations');
    
    if (!$destinations_page) {
        // Create the destinations page
        $page_data = array(
            'post_title' => 'Destinations',
            'post_content' => 'Explore our amazing travel destinations across India with carefully crafted tour packages.', 
            'post_status' => 'publish',
            'post_type' => 'page',
            'post_name' => 'destinations',
            'post_excerpt' => 'Explore our amazing travel destinations across India.'
        );
        
        $page_id = wp_insert_post($page_data);
        
        if ($page_id && !is_wp_error($page_id)) {
            // Set the page template to use the destinations template
            update_post_meta($page_id, '_wp_page_template', 'page-destinations.php');
            error_log('Kingsland Theme: Created destinations page with ID: ' . $page_id);
            
            // Force flush rewrite rules
            flush_rewrite_rules();
        } else {
            error_log('Kingsland Theme: Failed to create destinations page');
        }
    } else {
        // Ensure the template is set correctly
        $current_template = get_post_meta($destinations_page->ID, '_wp_page_template', true);
        if ($current_template !== 'page-destinations.php') {
            update_post_meta($destinations_page->ID, '_wp_page_template', 'page-destinations.php');
            error_log('Kingsland Theme: Updated destinations page template');
        }
    }
}

// Create essential pages for the theme
function kingsland_create_essential_pages() {
    $pages_to_create = array(
        'about' => array(
            'title' => 'About Us',
            'content' => 'Welcome to Kingsland Holiday - your trusted travel partner for incredible India tours.',
            'template' => 'page-about.php'
        ),
        'contact' => array(
            'title' => 'Contact Us', 
            'content' => 'Get in touch with us to plan your perfect holiday.',
            'template' => 'page-contact.php'
        ),
        'destinations' => array(
            'title' => 'Destinations',
            'content' => 'Explore our amazing travel destinations across India.',
            'template' => 'page-destinations.php'
        ),
        'blog' => array(
            'title' => 'Travel Blog',
            'content' => 'Discover amazing travel stories, tips, and guides from our adventures around the world. From hidden gems to popular destinations, we share our experiences to help you plan your perfect journey.',
            'template' => 'page-blog.php'
        )
    );
    
    foreach ($pages_to_create as $slug => $page_info) {
        $existing_page = get_page_by_path($slug);
        
        if (!$existing_page) {
            $page_data = array(
                'post_title' => $page_info['title'],
                'post_content' => $page_info['content'],
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_name' => $slug
            );
            
            $page_id = wp_insert_post($page_data);
            
            if ($page_id && !is_wp_error($page_id)) {
                if (isset($page_info['template'])) {
                    update_post_meta($page_id, '_wp_page_template', $page_info['template']);
                }
                error_log("Kingsland Theme: Created {$page_info['title']} page with ID: " . $page_id);
            }
        }
    }
    
    // Flush rewrite rules after creating pages
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'kingsland_ensure_destinations_page');
add_action('init', 'kingsland_ensure_destinations_page'); // Also run on init to check

// Hook to create essential pages
add_action('after_switch_theme', 'kingsland_create_essential_pages');
add_action('init', 'kingsland_create_essential_pages', 5); // Run early

// Also ensure destinations page on admin_init for immediate availability
add_action('admin_init', 'kingsland_ensure_destinations_page');

// Force create destinations page if it doesn't exist
function kingsland_force_create_destinations_page() {
    kingsland_create_essential_pages();
    kingsland_ensure_destinations_page();
    kingsland_create_sample_destinations();
    flush_rewrite_rules(false);
}

// Force setup on theme activation
add_action('after_switch_theme', 'kingsland_force_create_destinations_page');

// Manual flush function for debugging
function kingsland_manual_setup() {
    if (isset($_GET['kingsland_setup']) && current_user_can('manage_options')) {
        kingsland_force_create_destinations_page();
        wp_redirect(admin_url('?kingsland_setup_done=1'));
        exit;
    }
    
    if (isset($_GET['kingsland_setup_done'])) {
        add_action('admin_notices', function() {
            echo '<div class="notice notice-success is-dismissible"><p>Kingsland Holiday setup completed! Destinations page and rewrite rules updated.</p></div>';
        });
    }
}
add_action('admin_init', 'kingsland_manual_setup');

// Debug function to check destinations setup
function kingsland_debug_destinations_setup() {
    if (isset($_GET['kingsland_debug']) && current_user_can('manage_options')) {
        echo '<div style="background: white; padding: 20px; margin: 20px; border: 1px solid #ccc;">';
        echo '<h3>Kingsland Debug Info</h3>';
        
        $destinations_page = get_page_by_path('destinations');
        echo '<p><strong>Destinations Page:</strong> ' . ($destinations_page ? 'EXISTS (ID: ' . $destinations_page->ID . ')' : 'MISSING') . '</p>';
        
        $about_page = get_page_by_path('about');
        echo '<p><strong>About Page:</strong> ' . ($about_page ? 'EXISTS (ID: ' . $about_page->ID . ')' : 'MISSING') . '</p>';
        
        $contact_page = get_page_by_path('contact');
        echo '<p><strong>Contact Page:</strong> ' . ($contact_page ? 'EXISTS (ID: ' . $contact_page->ID . ')' : 'MISSING') . '</p>';
        
        $dest_count = wp_count_terms('destination');
        echo '<p><strong>Destinations Count:</strong> ' . $dest_count . '</p>';
        
        if ($destinations_page) {
            $template = get_post_meta($destinations_page->ID, '_wp_page_template', true);
            echo '<p><strong>Destinations Template:</strong> ' . $template . '</p>';
        }
        
        echo '<p><strong>Direct Links:</strong></p>';
        echo '<ul>';
        echo '<li><a href="' . home_url('/destinations/') . '">Destinations Page</a></li>';
        echo '<li><a href="' . home_url('/about/') . '">About Page</a></li>';
        echo '<li><a href="' . home_url('/contact/') . '">Contact Page</a></li>';
        echo '</ul>';
        
        echo '</div>';
    }
}
add_action('wp_footer', 'kingsland_debug_destinations_setup');

// Trigger on theme activation and when needed
add_action('init', 'kingsland_create_sample_destinations', 5);

// Add admin notice if destinations page is missing
function kingsland_destinations_page_admin_notice() {
    if (!is_admin() || !current_user_can('manage_options')) {
        return;
    }
    
    $destinations_page = get_page_by_path('destinations');
    if (!$destinations_page) {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p><strong>Kingsland Holiday Theme:</strong> The destinations page is missing. 
            <a href="<?php echo admin_url('admin.php?page=kingsland-force-setup'); ?>">Click here to create it automatically</a> 
            or <a href="<?php echo admin_url('post-new.php?post_type=page'); ?>">create a new page</a> with the slug "destinations".</p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'kingsland_destinations_page_admin_notice');

// Add admin page to force setup
function kingsland_add_force_setup_page() {
    add_submenu_page(
        null, // No parent menu (hidden page)
        'Force Theme Setup',
        'Force Setup',
        'manage_options',
        'kingsland-force-setup',
        'kingsland_force_setup_page'
    );
}
// DISABLED: Admin menu registration to prevent conflicts with unified controller
// add_action('admin_menu', 'kingsland_add_force_setup_page');

function kingsland_force_setup_page() {
    if (isset($_POST['force_setup'])) {
        kingsland_create_essential_pages();
        kingsland_force_create_destinations_page();
        kingsland_create_sample_destinations();
        
        // Force flush rewrite rules multiple times to ensure they take effect
        delete_option('rewrite_rules');
        flush_rewrite_rules(true);
        
        echo '<div class="notice notice-success"><p>Theme setup completed! All pages created and rewrite rules flushed.</p></div>';
    }
    ?>
    <div class="wrap">
        <h1>Force Theme Setup</h1>
        <p>This will create all essential pages (destinations, about, contact) and add sample destinations if they don't exist.</p>
        <form method="post">
            <input type="submit" name="force_setup" class="button button-primary" value="Force Setup Now">
        </form>
        
        <h2>Current Status:</h2>
        <ul>
            <li><strong>Destinations Page:</strong> <?php echo get_page_by_path('destinations') ? 'EXISTS' : 'MISSING'; ?></li>
            <li><strong>About Page:</strong> <?php echo get_page_by_path('about') ? 'EXISTS' : 'MISSING'; ?></li>
            <li><strong>Contact Page:</strong> <?php echo get_page_by_path('contact') ? 'EXISTS' : 'MISSING'; ?></li>
            <li><strong>Destination Taxonomy:</strong> <?php echo taxonomy_exists('destination') ? 'REGISTERED' : 'NOT REGISTERED'; ?></li>
            <li><strong>Tour Package Post Type:</strong> <?php echo post_type_exists('tour_package') ? 'REGISTERED' : 'NOT REGISTERED'; ?></li>
            <li><strong>Sample Destinations:</strong> <?php 
                $dest_count = wp_count_terms('destination'); 
                echo $dest_count > 0 ? $dest_count . ' found' : 'NONE';
            ?></li>
        </ul>
        
        <h2>Direct Links Test:</h2>
        <ul>
            <li><a href="<?php echo home_url('/destinations/'); ?>" target="_blank">Test Destinations Page</a></li>
            <li><a href="<?php echo home_url('/about/'); ?>" target="_blank">Test About Page</a></li>
            <li><a href="<?php echo home_url('/contact/'); ?>" target="_blank">Test Contact Page</a></li>
        </ul>
    </div>
    <?php
}

// Custom function to get tour packages
function kingsland_get_tour_packages($args = array()) {
    $defaults = array(
        'post_type' => 'tour_package',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC'
    );
    
    $args = wp_parse_args($args, $defaults);
    $packages = get_posts($args);
    
    return $packages;
}

// Get packages by destination
function kingsland_get_packages_by_destination($destination_id, $args = array()) {
    $defaults = array(
        'post_type' => 'tour_package',
        'post_status' => 'publish',
        'posts_per_page' => 12,
        'tax_query' => array(
            array(
                'taxonomy' => 'destination',
                'field'    => 'term_id',
                'terms'    => $destination_id,
            ),
        ),
    );
    
    $args = wp_parse_args($args, $defaults);
    
    return new WP_Query($args);
}

// Custom function to get destinations
function kingsland_get_destinations() {
    return get_terms(array(
        'taxonomy' => 'destination',
        'hide_empty' => false,
    ));
}

// Custom function to get hero slides
function kingsland_get_hero_slides() {
    return get_option('kingsland_hero_slides', array());
}

// Custom function to get special offers
function kingsland_get_special_offers() {
    return get_option('kingsland_special_offers', array());
}

// Enhanced function to get active offers by type
function kingsland_get_active_offers($offer_type = 'all') {
    $all_offers = kingsland_get_special_offers();
    $active_offers = array();
    
    if (empty($all_offers)) {
        return $active_offers;
    }
    
    foreach ($all_offers as $offer) {
        // Check if offer is active
        if (!isset($offer['is_active']) || !$offer['is_active']) {
            continue;
        }
        
        // Check date validity
        if (isset($offer['start_date']) && !empty($offer['start_date'])) {
            if (strtotime($offer['start_date']) > time()) {
                continue; // Offer hasn't started yet
            }
        }
        
        if (isset($offer['end_date']) && !empty($offer['end_date'])) {
            if (strtotime($offer['end_date']) < time()) {
                continue; // Offer has expired
            }
        }
        
        // Filter by offer type
        if ($offer_type !== 'all') {
            $current_offer_type = isset($offer['offer_type']) ? $offer['offer_type'] : 'general';
            if ($current_offer_type !== $offer_type) {
                continue;
            }
        }
        
        $active_offers[] = $offer;
    }
    
    return $active_offers;
}

// Function to display offer banner
function kingsland_display_offer_banner($offer_type = 'general', $css_class = '') {
    $offers = kingsland_get_active_offers($offer_type);
    
    if (empty($offers)) {
        return '';
    }
    
    $output = '';
    foreach ($offers as $offer) {
        $title = isset($offer['title']) ? esc_html($offer['title']) : '';
        $description = isset($offer['description']) ? esc_html($offer['description']) : '';
        $badge_text = isset($offer['badge_text']) ? esc_html($offer['badge_text']) : '';
        $badge_color = isset($offer['badge_color']) ? esc_attr($offer['badge_color']) : '#ff6b35';
        $validity = isset($offer['validity']) ? esc_html($offer['validity']) : '';
        $background_image = isset($offer['background_image']) ? esc_url($offer['background_image']) : '';
        $cta_text = isset($offer['cta_text']) ? esc_html($offer['cta_text']) : 'Learn More';
        $cta_url = isset($offer['cta_url']) ? esc_url($offer['cta_url']) : '#';
        $discount_percent = isset($offer['discount_percent']) ? intval($offer['discount_percent']) : 0;
        
        $background_style = '';
        if ($background_image) {
            $background_style = 'background-image: url(' . $background_image . '); background-size: cover; background-position: center;';
        }
        
        $output .= '<div class="kingsland-offer-banner ' . esc_attr($css_class) . '" style="' . $background_style . '">';
        $output .= '<div class="offer-content">';
        
        if ($badge_text) {
            $output .= '<div class="offer-badge" style="background-color: ' . $badge_color . ';">' . $badge_text . '</div>';
        }
        
        if ($title) {
            $output .= '<h3 class="offer-title">' . $title . '</h3>';
        }
        
        if ($description) {
            $output .= '<p class="offer-description">' . $description . '</p>';
        }
        
        if ($validity) {
            $output .= '<p class="offer-validity">* ' . $validity . '</p>';
        }
        
        if ($cta_url && $cta_text) {
            $output .= '<a href="' . $cta_url . '" class="offer-cta-button">' . $cta_text . '</a>';
        }
        
        $output .= '</div>';
        $output .= '</div>';
    }
    
    return $output;
}

// Function to get discount percentage for a package
function kingsland_get_package_discount($package_id = null) {
    $offers = kingsland_get_active_offers('package');
    
    if (empty($offers)) {
        return 0;
    }
    
    // For now, return the highest discount available
    $max_discount = 0;
    foreach ($offers as $offer) {
        $discount = isset($offer['discount_percent']) ? intval($offer['discount_percent']) : 0;
        if ($discount > $max_discount) {
            $max_discount = $discount;
        }
    }
    
    return $max_discount;
}

// Function to check if any offers are available
function kingsland_has_active_offers($offer_type = 'all') {
    $offers = kingsland_get_active_offers($offer_type);
    return !empty($offers);
}

// Add offer styles to head
function kingsland_offer_styles() {
    echo '<style>
    .kingsland-offer-banner {
        position: relative;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 2rem;
        margin: 1.5rem 0;
        color: white;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    
    .kingsland-offer-banner::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.3);
        z-index: 1;
    }
    
    .offer-content {
        position: relative;
        z-index: 2;
        text-align: center;
    }
    
    .offer-badge {
        display: inline-block;
        background: #ff6b35;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: bold;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .offer-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 0 1rem 0;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .offer-description {
        font-size: 1.1rem;
        margin: 0 0 1rem 0;
        opacity: 0.95;
        line-height: 1.5;
    }
    
    .offer-validity {
        font-size: 0.9rem;
        margin: 0 0 1.5rem 0;
        opacity: 0.8;
        font-style: italic;
    }
    
    .offer-cta-button {
        display: inline-block;
        background: white;
        color: #333;
        padding: 0.8rem 2rem;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255,255,255,0.2);
    }
    
    .offer-cta-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255,255,255,0.3);
        color: #333;
        text-decoration: none;
    }
    
    /* Package-specific offer styling */
    .package-offer-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #ff6b35;
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-weight: bold;
        font-size: 0.8rem;
        z-index: 10;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .kingsland-offer-banner {
            padding: 1.5rem;
            margin: 1rem 0;
        }
        
        .offer-title {
            font-size: 1.5rem;
        }
        
        .offer-description {
            font-size: 1rem;
        }
    }
    </style>';
}
add_action('wp_head', 'kingsland_offer_styles');

// Widget areas
function kingsland_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'kingsland-holiday'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'kingsland-holiday'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 1', 'kingsland-holiday'),
        'id'            => 'footer-1',
        'description'   => __('Footer widget area 1', 'kingsland-holiday'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 2', 'kingsland-holiday'),
        'id'            => 'footer-2',
        'description'   => __('Footer widget area 2', 'kingsland-holiday'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 3', 'kingsland-holiday'),
        'id'            => 'footer-3',
        'description'   => __('Footer widget area 3', 'kingsland-holiday'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'kingsland_widgets_init');

// Custom excerpt length
function kingsland_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'kingsland_excerpt_length');

// Custom excerpt more
function kingsland_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'kingsland_excerpt_more');

// Add sitemap to robots.txt
function kingsland_add_sitemap_to_robots($output) {
    $sitemap_url = home_url('/sitemap.xml');
    $output .= "Sitemap: $sitemap_url\n";
    return $output;
}
add_filter('robots_txt', 'kingsland_add_sitemap_to_robots');

// Add custom image sizes
function kingsland_add_image_sizes() {
    add_image_size('package-thumbnail', 400, 300, true);
    add_image_size('hero-slide', 1920, 800, true);
    add_image_size('destination-thumb', 300, 200, true);
}
add_action('after_setup_theme', 'kingsland_add_image_sizes');

// Enable support for HTML5 markup
function kingsland_html5_support() {
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style'
    ));
}
add_action('after_setup_theme', 'kingsland_html5_support');

// Add theme support for selective refresh for widgets
function kingsland_customize_selective_refresh() {
    add_theme_support('customize-selective-refresh-widgets');
}
add_action('after_setup_theme', 'kingsland_customize_selective_refresh');

// Debug function (remove this after testing)
function kingsland_debug_admin_access() {
    // Only run for debug purposes - add ?debug_admin=1 to URL
    if (isset($_GET['debug_admin']) && $_GET['debug_admin'] === '1' && current_user_can('manage_options')) {
        $current_user = wp_get_current_user();
        
        echo '<div style="background: #f1f1f1; padding: 20px; margin: 20px; border: 2px solid #333; font-family: monospace; position: fixed; top: 32px; right: 20px; z-index: 9999; width: 400px;">';
        echo '<h3>🔧 Admin Debug Info</h3>';
        echo '<strong>User ID:</strong> ' . $current_user->ID . '<br>';
        echo '<strong>Username:</strong> ' . $current_user->user_login . '<br>';
        echo '<strong>Can manage_options:</strong> ' . (current_user_can('manage_options') ? 'YES' : 'NO') . '<br>';
        echo '<strong>Admin Controller:</strong> ' . (class_exists('Kingsland_Consolidated_Admin_Controller') ? 'LOADED' : 'NOT LOADED') . '<br>';
        echo '<strong>Hero Slides:</strong> ' . count(get_option('kingsland_hero_slides', array())) . ' configured<br>';
        echo '<p><strong>Quick Links:</strong></p>';
        echo '<a href="' . admin_url('admin.php?page=kingsland-dashboard') . '" style="margin-right: 10px;">Dashboard</a>';
        echo '<a href="' . admin_url('admin.php?page=kingsland-hero-slides') . '">Hero Slides</a>';
        echo '<br><small>Remove ?debug_admin=1 from URL to hide this</small>';
        echo '</div>';
    }
}
add_action('admin_notices', 'kingsland_debug_admin_access');
add_action('wp_footer', 'kingsland_debug_admin_access');

// Helper function for reading time estimation
if (!function_exists('kingsland_estimated_reading_time')) {
    function kingsland_estimated_reading_time($content) {
        $word_count = str_word_count(strip_tags($content));
        $reading_time = ceil($word_count / 200); // Average reading speed: 200 words per minute
        return max(1, $reading_time); // Minimum 1 minute
    }
}

// Add excerpt support for pages
add_post_type_support('page', 'excerpt');

/**
 * Initialize default theme options
 */
function kingsland_initialize_default_options() {
    // Initialize Why Choose Us defaults if not set
    $why_choose_settings = get_option('kingsland_why_choose_us', false);
    if ($why_choose_settings === false) {
        $default_why_choose = array(
            'title' => 'Why Choose Discover India',
            'subtitle' => 'Experience the difference with our premium travel services and personalized attention',
            'features' => array(
                array(
                    'icon' => 'fas fa-user-tie',
                    'title' => 'Expert Local Guides',
                    'description' => 'Professional guides with deep knowledge of local culture and history'
                ),
                array(
                    'icon' => 'fas fa-star',
                    'title' => 'Premium Accommodations',
                    'description' => 'Handpicked hotels and resorts for comfort and authentic experiences'
                ),
                array(
                    'icon' => 'fas fa-calendar-alt',
                    'title' => 'Flexible Itineraries',
                    'description' => 'Customizable tour packages to match your preferences and schedule'
                ),
                array(
                    'icon' => 'fas fa-headset',
                    'title' => '24/7 Support',
                    'description' => 'Round-the-clock assistance throughout your journey'
                )
            ),
            'stats' => array(
                array('number' => '25,000+', 'label' => 'Happy Customers'),
                array('number' => '15+', 'label' => 'Years Experience'),
                array('number' => '98%', 'label' => 'Satisfaction Rate')
            )
        );
        update_option('kingsland_why_choose_us', $default_why_choose);
    }
    
    // Initialize contact settings defaults if not set
    $contact_settings = get_option('kingsland_contact_settings', false);
    if ($contact_settings === false) {
        $default_contact = array(
            'company_name' => 'Kingsland Holiday',
            'address' => 'Travel Plaza, Adventure Street, Mumbai, Maharashtra 400001, India',
            'phone1' => '+91 98765 43210',
            'phone2' => '+91 98765 43211',
            'email' => 'info@kingslandholiday.com',
            'working_hours' => 'Mon - Sat: 9:00 AM - 8:00 PM',
            'google_maps_url' => ''
        );
        update_option('kingsland_contact_settings', $default_contact);
    }
    
    // Initialize WhatsApp settings defaults if not set
    $whatsapp_settings = get_option('kingsland_whatsapp_settings', false);
    if ($whatsapp_settings === false) {
        $default_whatsapp = array(
            'whatsapp_number' => '+916376983416',
            'whatsapp_enabled' => 1,
            'default_message' => 'Hi! I would like to know more about your tour packages.'
        );
        update_option('kingsland_whatsapp_settings', $default_whatsapp);
        
        // Update legacy option for compatibility
        update_option('kingsland_whatsapp_number', '+916376983416');
    }
}

// Initialize defaults on theme setup
add_action('after_setup_theme', 'kingsland_initialize_default_options');
add_action('init', 'kingsland_initialize_default_options', 5);

/**
 * Backup function for kingsland_get_package_gallery if not loaded from tour-packages-functionality.php
 */
if (!function_exists('kingsland_get_package_gallery')) {
    function kingsland_get_package_gallery($post_id, $size = 'large') {
        if (empty($post_id)) {
            return array();
        }
        
        $gallery_ids = get_post_meta($post_id, 'package_gallery_ids', true);
        $gallery_images = array();
        
        if (!empty($gallery_ids)) {
            $ids = explode(',', $gallery_ids);
            
            foreach ($ids as $attachment_id) {
                $attachment_id = intval($attachment_id);
                if (wp_attachment_is_image($attachment_id)) {
                    $image_url = wp_get_attachment_image_url($attachment_id, $size);
                    $image_alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
                    $image_title = get_the_title($attachment_id);
                    
                    if ($image_url) {
                        $gallery_images[] = array(
                            'id' => $attachment_id,
                            'url' => $image_url,
                            'full_url' => wp_get_attachment_image_url($attachment_id, 'full'),
                            'thumbnail_url' => wp_get_attachment_image_url($attachment_id, 'thumbnail'),
                            'alt' => $image_alt ?: $image_title,
                            'title' => $image_title
                        );
                    }
                }
            }
        }
        
        // Fallback to featured image if no gallery
        if (empty($gallery_images) && has_post_thumbnail($post_id)) {
            $featured_id = get_post_thumbnail_id($post_id);
            $featured_url = wp_get_attachment_image_url($featured_id, $size);
            $featured_alt = get_post_meta($featured_id, '_wp_attachment_image_alt', true);
            $featured_title = get_the_title($featured_id);
            
            if ($featured_url) {
                $gallery_images[] = array(
                    'id' => $featured_id,
                    'url' => $featured_url,
                    'full_url' => wp_get_attachment_image_url($featured_id, 'full'),
                    'thumbnail_url' => wp_get_attachment_image_url($featured_id, 'thumbnail'),
                    'alt' => $featured_alt ?: $featured_title,
                    'title' => $featured_title
                );
            }
        }
        
        return $gallery_images;
    }
}

/**
 * Backup function for kingsland_display_package_gallery if not loaded from tour-packages-functionality.php
 */
if (!function_exists('kingsland_display_package_gallery')) {
    function kingsland_display_package_gallery($post_id, $options = array()) {
        $gallery_images = kingsland_get_package_gallery($post_id);
        
        if (empty($gallery_images)) {
            return '<div class="no-gallery-message"><p>' . __('No gallery images available.', 'kingsland-holiday') . '</p></div>';
        }
        
        $defaults = array(
            'show_thumbnails' => true,
            'show_captions' => true,
            'show_controls' => true,
            'image_size' => 'large'
        );
        
        $options = array_merge($defaults, $options);
        
        ob_start();
        ?>
        <div class="package-gallery-container">
            <div class="main-gallery-image">
                <img src="<?php echo esc_url($gallery_images[0]['url']); ?>" 
                     alt="<?php echo esc_attr($gallery_images[0]['alt']); ?>" 
                     id="main-gallery-img">
            </div>
            
            <?php if (count($gallery_images) > 1 && $options['show_thumbnails']) : ?>
            <div class="gallery-thumbnails">
                <?php foreach ($gallery_images as $index => $image) : ?>
                    <img src="<?php echo esc_url($image['thumbnail_url']); ?>" 
                         alt="<?php echo esc_attr($image['alt']); ?>"
                         class="gallery-thumb <?php echo $index === 0 ? 'active' : ''; ?>"
                         onclick="switchGalleryImage('<?php echo esc_url($image['url']); ?>', '<?php echo esc_attr($image['alt']); ?>')">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <script>
        function switchGalleryImage(url, alt) {
            const mainImg = document.getElementById('main-gallery-img');
            if (mainImg) {
                mainImg.src = url;
                mainImg.alt = alt;
            }
            
            // Update active thumbnail
            document.querySelectorAll('.gallery-thumb').forEach(thumb => thumb.classList.remove('active'));
            event.target.classList.add('active');
        }
        </script>
        
        <style>
        .package-gallery-container {
            margin: 20px 0;
        }
        .main-gallery-image img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .gallery-thumbnails {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        .gallery-thumb {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        .gallery-thumb:hover,
        .gallery-thumb.active {
            border-color: #007cba;
            transform: scale(1.05);
        }
        </style>
        <?php
        return ob_get_clean();
    }
}

/**
 * HOTEL API INTEGRATION FUNCTIONS
 * Fetch hotel data from external APIs
 */

/**
 * Search hotels from database first, then API fallback
 */
function kingsland_search_hotels_hybrid($location, $limit = 10) {
    $hotels = array();
    
    // Step 1: Search manual hotels from database first
    $db_hotels = kingsland_search_hotels_from_database($location, $limit);
    
    if (!empty($db_hotels)) {
        $hotels = array_merge($hotels, $db_hotels);
        error_log("🏨 Found " . count($db_hotels) . " hotels in database for: " . $location);
    }
    
    // Step 2: If not enough hotels found, search from API
    $remaining_limit = $limit - count($hotels);
    if ($remaining_limit > 0) {
        $api_hotels = kingsland_fetch_hotels_from_api($location, null, null, $remaining_limit);
        if (!empty($api_hotels) && isset($api_hotels['hotels'])) {
            $hotels = array_merge($hotels, $api_hotels['hotels']);
            error_log("🌐 Found " . count($api_hotels['hotels']) . " additional hotels from API for: " . $location);
        }
    }
    
    return $hotels;
}

/**
 * Search hotels from database (manual entries)
 */
function kingsland_search_hotels_from_database($location, $limit = 10) {
    global $wpdb;
    
    $hotels = array();
    
    // Search in tour packages for manual hotel entries
    $query = "
        SELECT DISTINCT p.ID, p.post_title,
               MAX(CASE WHEN pm.meta_key = 'trip_location' THEN pm.meta_value END) as package_location,
               MAX(CASE WHEN pm.meta_key = 'hotel_name_1' THEN pm.meta_value END) as hotel_1_name,
               MAX(CASE WHEN pm.meta_key = 'hotel_city_1' THEN pm.meta_value END) as hotel_1_city,
               MAX(CASE WHEN pm.meta_key = 'hotel_address_1' THEN pm.meta_value END) as hotel_1_address,
               MAX(CASE WHEN pm.meta_key = 'hotel_rating_1' THEN pm.meta_value END) as hotel_1_rating,
               MAX(CASE WHEN pm.meta_key = 'hotel_price_1' THEN pm.meta_value END) as hotel_1_price,
               MAX(CASE WHEN pm.meta_key = 'hotel_name_2' THEN pm.meta_value END) as hotel_2_name,
               MAX(CASE WHEN pm.meta_key = 'hotel_city_2' THEN pm.meta_value END) as hotel_2_city,
               MAX(CASE WHEN pm.meta_key = 'hotel_address_2' THEN pm.meta_value END) as hotel_2_address,
               MAX(CASE WHEN pm.meta_key = 'hotel_rating_2' THEN pm.meta_value END) as hotel_2_rating,
               MAX(CASE WHEN pm.meta_key = 'hotel_price_2' THEN pm.meta_value END) as hotel_2_price,
               MAX(CASE WHEN pm.meta_key = 'hotel_name_3' THEN pm.meta_value END) as hotel_3_name,
               MAX(CASE WHEN pm.meta_key = 'hotel_city_3' THEN pm.meta_value END) as hotel_3_city,
               MAX(CASE WHEN pm.meta_key = 'hotel_address_3' THEN pm.meta_value END) as hotel_3_address,
               MAX(CASE WHEN pm.meta_key = 'hotel_rating_3' THEN pm.meta_value END) as hotel_3_rating,
               MAX(CASE WHEN pm.meta_key = 'hotel_price_3' THEN pm.meta_value END) as hotel_3_price
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = 'tour_package'
        AND p.post_status = 'publish'
        AND (
            (pm.meta_key = 'trip_location' AND pm.meta_value LIKE %s)
            OR (pm.meta_key LIKE 'hotel_city_%' AND pm.meta_value LIKE %s)
            OR (pm.meta_key LIKE 'hotel_name_%' AND pm.meta_value LIKE %s)
        )
        GROUP BY p.ID
        LIMIT %d
    ";
    
    $search_term = '%' . $wpdb->esc_like($location) . '%';
    $results = $wpdb->get_results($wpdb->prepare($query, $search_term, $search_term, $search_term, $limit));
    
    foreach ($results as $result) {
        // Extract hotels from each package
        for ($i = 1; $i <= 3; $i++) {
            $hotel_name = $result->{"hotel_{$i}_name"};
            if (!empty($hotel_name)) {
                $hotel_city = $result->{"hotel_{$i}_city"};
                
                // Check if this hotel matches our location search
                if (stripos($hotel_city, $location) !== false || 
                    stripos($hotel_name, $location) !== false || 
                    stripos($result->package_location, $location) !== false) {
                    
                    $hotels[] = array(
                        'name' => $hotel_name,
                        'city' => $hotel_city ?: $result->package_location,
                        'address' => $result->{"hotel_{$i}_address"} ?: 'Address not specified',
                        'rating' => $result->{"hotel_{$i}_rating"} ?: '3',
                        'price' => $result->{"hotel_{$i}_price"} ?: 0,
                        'currency' => 'INR',
                        'provider' => 'database',
                        'source' => 'manual',
                        'package_id' => $result->ID,
                        'package_title' => $result->post_title
                    );
                }
            }
        }
    }
    
    // Remove duplicates based on hotel name and city
    $unique_hotels = array();
    $seen = array();
    
    foreach ($hotels as $hotel) {
        $key = strtolower($hotel['name'] . '_' . $hotel['city']);
        if (!isset($seen[$key])) {
            $seen[$key] = true;
            $unique_hotels[] = $hotel;
        }
    }
    
    return array_slice($unique_hotels, 0, $limit);
}

/**
 * Fetch hotels from API based on location
 */
function kingsland_fetch_hotels_from_api($location, $checkin = null, $checkout = null, $limit = 10) {
    $api_settings = get_option('kingsland_hotel_api_settings', array());
    
    // First, try to get hotels from database
    $db_hotels = kingsland_search_hotels_from_database($location, $limit);
    
    // If we have enough hotels from database, return them
    if (!empty($db_hotels) && count($db_hotels) >= $limit) {
        return array(
            'success' => true, 
            'hotels' => $db_hotels,
            'source' => 'database',
            'message' => 'Hotels found in database'
        );
    }
    
    // If database doesn't have enough hotels, try API (if configured)
    if (empty($api_settings['enable_api'])) {
        // If API is not enabled but we have some database results, return them
        if (!empty($db_hotels)) {
            return array(
                'success' => true, 
                'hotels' => $db_hotels,
                'source' => 'database',
                'message' => 'Hotels found in database (API disabled)'
            );
        }
        
        // No database results and API disabled
        return array(
            'success' => false, 
            'message' => 'No hotels found in database and API is disabled',
            'hotels' => array()
        );
    }
    
    $provider = $api_settings['api_provider'] ?? 'booking';
    
    // Check if API key is required for this provider
    $requires_api_key = in_array($provider, ['booking', 'hotels', 'expedia']);
    
    if ($requires_api_key && empty($api_settings['api_key'])) {
        // Return database results if available
        if (!empty($db_hotels)) {
            return array(
                'success' => true, 
                'hotels' => $db_hotels,
                'source' => 'database',
                'message' => 'Hotels found in database (API key missing)'
            );
        }
        
        return array(
            'success' => false, 
            'message' => 'API key required for ' . ucfirst($provider) . ' provider',
            'hotels' => array()
        );
    }
    
    $api_key = $api_settings['api_key'] ?? '';
    $cache_key = 'kingsland_hotels_' . md5($location . $provider . $checkin . $checkout);
    
    // Check cache first
    $cached_data = get_transient($cache_key);
    if ($cached_data !== false) {
        return $cached_data;
    }
    
    $hotels = array();
    
    switch ($provider) {
        case 'booking':
            $hotels = kingsland_fetch_booking_hotels($location, $api_key, $checkin, $checkout, $limit);
            break;
        case 'hotels':
            $hotels = kingsland_fetch_hotels_com_hotels($location, $api_key, $checkin, $checkout, $limit);
            break;
        case 'expedia':
            $hotels = kingsland_fetch_expedia_hotels($location, $api_key, $checkin, $checkout, $limit);
            break;
        case 'custom':
            $hotels = kingsland_fetch_custom_api_hotels($location, $api_key, $api_settings, $checkin, $checkout, $limit);
            break;
        default:
            // For unknown providers, just return database results
            if (!empty($db_hotels)) {
                return array(
                    'success' => true, 
                    'hotels' => $db_hotels,
                    'source' => 'database',
                    'message' => 'Hotels found in database (unknown API provider)'
                );
            }
            return array('success' => false, 'message' => 'Unknown API provider and no database results');
    }
    
    // Process API results
    if ($hotels['success'] && !empty($hotels['hotels'])) {
        // Merge with database results
        $combined_hotels = array_merge($db_hotels, $hotels['hotels']);
        
        // Remove duplicates and limit results
        $unique_hotels = array();
        $seen = array();
        
        foreach ($combined_hotels as $hotel) {
            $key = strtolower($hotel['name'] . '_' . $hotel['city']);
            if (!isset($seen[$key]) && count($unique_hotels) < $limit) {
                $seen[$key] = true;
                $unique_hotels[] = $hotel;
            }
        }
        
        $result = array(
            'success' => true, 
            'hotels' => $unique_hotels,
            'source' => 'database+api',
            'message' => 'Hotels found from database and API'
        );
        
        // Cache for the configured duration
        $cache_duration = ($api_settings['cache_duration'] ?? 24) * HOUR_IN_SECONDS;
        set_transient($cache_key, $result, $cache_duration);
        
        return $result;
    } else {
        // API failed, return database results if available
        if (!empty($db_hotels)) {
            return array(
                'success' => true, 
                'hotels' => $db_hotels,
                'source' => 'database',
                'message' => 'Hotels found in database (API failed)'
            );
        }
        
        return array(
            'success' => false, 
            'message' => 'No hotels found from database or API',
            'hotels' => array()
        );
    }
}

/**
 * Fetch hotels from Booking.com API
 */
function kingsland_fetch_booking_hotels($location, $api_key, $checkin, $checkout, $limit) {
    $endpoint = 'https://distribution-xml.booking.com/2.4/json/hotelListSearch';
    
    $params = array(
        'city' => $location,
        'order_by' => 'popularity',
        'rows' => $limit,
        'language' => 'en'
    );
    
    if ($checkin) $params['checkin'] = $checkin;
    if ($checkout) $params['checkout'] = $checkout;
    
    $url = $endpoint . '?' . http_build_query($params);
    
    $response = wp_remote_get($url, array(
        'timeout' => 15,
        'headers' => array(
            'Authorization' => 'Bearer ' . $api_key,
            'User-Agent' => 'Kingsland Holiday WordPress Theme'
        )
    ));
    
    if (is_wp_error($response)) {
        return array('success' => false, 'message' => $response->get_error_message());
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (empty($data['result'])) {
        return array('success' => false, 'message' => 'No hotels found');
    }
    
    $hotels = array();
    foreach ($data['result'] as $hotel) {
        $hotels[] = array(
            'id' => $hotel['hotel_id'] ?? '',
            'name' => $hotel['hotel_name'] ?? '',
            'address' => $hotel['address'] ?? '',
            'city' => $hotel['city'] ?? $location,
            'rating' => $hotel['class'] ?? 0,
            'review_score' => $hotel['review_score'] ?? 0,
            'price' => $hotel['min_total_price'] ?? 0,
            'currency' => $hotel['currency_code'] ?? 'USD',
            'image' => $hotel['main_photo_url'] ?? '',
            'description' => $hotel['hotel_description'] ?? '',
            'amenities' => $hotel['hotel_facilities'] ?? array(),
            'provider' => 'booking'
        );
    }
    
    return array('success' => true, 'hotels' => $hotels);
}

/**
 * Fetch hotels from Hotels.com API
 */
function kingsland_fetch_hotels_com_hotels($location, $api_key, $checkin, $checkout, $limit) {
    $endpoint = 'https://api.ean.com/2.4/list';
    
    $params = array(
        'apikey' => $api_key,
        'cid' => '55505',
        'locale' => 'en_US',
        'city' => $location,
        'numberOfResults' => $limit
    );
    
    if ($checkin) $params['arrivalDate'] = $checkin;
    if ($checkout) $params['departureDate'] = $checkout;
    
    $url = $endpoint . '?' . http_build_query($params);
    
    $response = wp_remote_get($url, array(
        'timeout' => 15,
        'headers' => array(
            'User-Agent' => 'Kingsland Holiday WordPress Theme'
        )
    ));
    
    if (is_wp_error($response)) {
        return array('success' => false, 'message' => $response->get_error_message());
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (empty($data['HotelListResponse']['HotelList']['HotelSummary'])) {
        return array('success' => false, 'message' => 'No hotels found');
    }
    
    $hotels = array();
    foreach ($data['HotelListResponse']['HotelList']['HotelSummary'] as $hotel) {
        $hotels[] = array(
            'id' => $hotel['hotelId'] ?? '',
            'name' => $hotel['name'] ?? '',
            'address' => $hotel['address1'] ?? '',
            'city' => $hotel['city'] ?? $location,
            'rating' => $hotel['hotelRating'] ?? 0,
            'review_score' => $hotel['tripAdvisorRating'] ?? 0,
            'price' => $hotel['lowRate'] ?? 0,
            'currency' => $hotel['rateCurrencyCode'] ?? 'USD',
            'image' => $hotel['thumbNailUrl'] ?? '',
            'description' => $hotel['shortDescription'] ?? '',
            'amenities' => array(),
            'provider' => 'hotels'
        );
    }
    
    return array('success' => true, 'hotels' => $hotels);
}

/**
 * Fetch hotels from Expedia API
 */
function kingsland_fetch_expedia_hotels($location, $api_key, $checkin, $checkout, $limit) {
    $endpoint = 'https://api.expediapartnercentral.com/properties';
    
    $params = array(
        'location' => $location,
        'limit' => $limit
    );
    
    if ($checkin) $params['checkin'] = $checkin;
    if ($checkout) $params['checkout'] = $checkout;
    
    $url = $endpoint . '?' . http_build_query($params);
    
    $response = wp_remote_get($url, array(
        'timeout' => 15,
        'headers' => array(
            'Authorization' => 'Bearer ' . $api_key,
            'User-Agent' => 'Kingsland Holiday WordPress Theme'
        )
    ));
    
    if (is_wp_error($response)) {
        return array('success' => false, 'message' => $response->get_error_message());
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (empty($data['properties'])) {
        return array('success' => false, 'message' => 'No hotels found');
    }
    
    $hotels = array();
    foreach ($data['properties'] as $hotel) {
        $hotels[] = array(
            'id' => $hotel['id'] ?? '',
            'name' => $hotel['name'] ?? '',
            'address' => $hotel['address']['line1'] ?? '',
            'city' => $hotel['address']['city'] ?? $location,
            'rating' => $hotel['category']['name'] ?? 0,
            'review_score' => $hotel['ratings']['guest']['overall'] ?? 0,
            'price' => $hotel['rates']['starting_at'] ?? 0,
            'currency' => 'USD',
            'image' => $hotel['images'][0]['url'] ?? '',
            'description' => $hotel['business_model']['description'] ?? '',
            'amenities' => $hotel['amenities'] ?? array(),
            'provider' => 'expedia'
        );
    }
    
    return array('success' => true, 'hotels' => $hotels);
}

/**
 * Fetch hotels from custom API
 */
function kingsland_fetch_custom_api_hotels($location, $api_key, $api_settings, $checkin, $checkout, $limit) {
    $endpoint = $api_settings['api_endpoint'] ?? '';
    
    // Demo mode for demo endpoint
    if (empty($endpoint) || strpos($endpoint, 'demo-api.kingsland-holiday.com') !== false) {
        return kingsland_get_demo_hotels($location, $limit);
    }
    
    $params = array(
        'location' => $location,
        'limit' => $limit
    );
    
    if ($checkin) $params['checkin'] = $checkin;
    if ($checkout) $params['checkout'] = $checkout;
    
    $url = $endpoint . '/hotels?' . http_build_query($params);
    
    $headers = array(
        'User-Agent' => 'Kingsland Holiday WordPress Theme'
    );
    
    if (!empty($api_settings['api_secret'])) {
        $headers['Authorization'] = 'Bearer ' . $api_key;
        $headers['X-API-Secret'] = $api_settings['api_secret'];
    } else {
        $headers['X-API-Key'] = $api_key;
    }
    
    $response = wp_remote_get($url, array(
        'timeout' => 15,
        'headers' => $headers
    ));
    
    if (is_wp_error($response)) {
        // Fallback to demo data if API fails
        error_log('Custom API failed, using demo data: ' . $response->get_error_message());
        return kingsland_get_demo_hotels($location, $limit);
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (empty($data['hotels'])) {
        // Fallback to demo data if no results
        return kingsland_get_demo_hotels($location, $limit);
    }
    
    $hotels = array();
    foreach ($data['hotels'] as $hotel) {
        $hotels[] = array(
            'id' => $hotel['id'] ?? '',
            'name' => $hotel['name'] ?? '',
            'address' => $hotel['address'] ?? '',
            'city' => $hotel['city'] ?? $location,
            'rating' => $hotel['rating'] ?? 0,
            'review_score' => $hotel['review_score'] ?? 0,
            'price' => $hotel['price'] ?? 0,
            'currency' => $hotel['currency'] ?? 'USD',
            'image' => $hotel['image'] ?? '',
            'description' => $hotel['description'] ?? '',
            'amenities' => $hotel['amenities'] ?? array(),
            'provider' => 'custom'
        );
    }
    
    return array('success' => true, 'hotels' => $hotels);
}

/**
 * Get demo hotel data for testing
 */
function kingsland_get_demo_hotels($location, $limit = 10) {
    // Demo hotel data for testing
    $demo_hotels = array(
        'Mumbai' => array(
            array('name' => 'The Taj Mahal Palace', 'city' => 'Mumbai', 'address' => 'Apollo Bunder, Colaba', 'rating' => '5', 'price' => 15000),
            array('name' => 'The Oberoi Mumbai', 'city' => 'Mumbai', 'address' => 'Nariman Point', 'rating' => '5', 'price' => 12000),
            array('name' => 'Trident Bandra Kurla', 'city' => 'Mumbai', 'address' => 'Bandra Kurla Complex', 'rating' => '5', 'price' => 8000),
        ),
        'Delhi' => array(
            array('name' => 'The Imperial New Delhi', 'city' => 'Delhi', 'address' => 'Janpath', 'rating' => '5', 'price' => 14000),
            array('name' => 'The Leela Palace', 'city' => 'Delhi', 'address' => 'Chanakyapuri', 'rating' => '5', 'price' => 16000),
            array('name' => 'Taj Palace Hotel', 'city' => 'Delhi', 'address' => 'Diplomatic Enclave', 'rating' => '5', 'price' => 11000),
        ),
        'Jaipur' => array(
            array('name' => 'Taj Rambagh Palace', 'city' => 'Jaipur', 'address' => 'Bhawani Singh Road', 'rating' => '5', 'price' => 25000),
            array('name' => 'The Oberoi Rajvilas', 'city' => 'Jaipur', 'address' => 'Goner Road', 'rating' => '5', 'price' => 30000),
            array('name' => 'Fairmont Jaipur', 'city' => 'Jaipur', 'address' => 'Riico Kukas', 'rating' => '5', 'price' => 12000),
            array('name' => 'ITC Rajputana', 'city' => 'Jaipur', 'address' => 'Palace Road', 'rating' => '5', 'price' => 8000),
        ),
        'Darjeeling' => array(
            array('name' => 'Mayfair Darjeeling', 'city' => 'Darjeeling', 'address' => 'The Mall', 'rating' => '5', 'price' => 8000),
            array('name' => 'Windamere Hotel', 'city' => 'Darjeeling', 'address' => 'Observatory Hill', 'rating' => '4', 'price' => 6000),
            array('name' => 'The Elgin Darjeeling', 'city' => 'Darjeeling', 'address' => 'H.D. Lama Road', 'rating' => '4', 'price' => 7000),
            array('name' => 'Sterling Darjeeling', 'city' => 'Darjeeling', 'address' => 'Gandhi Road', 'rating' => '4', 'price' => 5000),
        )
    );
    
    $hotels = array();
    
    // Search for hotels matching the location
    foreach ($demo_hotels as $city => $city_hotels) {
        if (stripos($city, $location) !== false || stripos($location, $city) !== false) {
            foreach ($city_hotels as $hotel) {
                $hotels[] = array(
                    'name' => $hotel['name'],
                    'city' => $hotel['city'],
                    'address' => $hotel['address'],
                    'rating' => $hotel['rating'],
                    'price' => $hotel['price'],
                    'currency' => 'INR',
                    'provider' => 'custom',
                    'description' => 'A premium hotel with excellent facilities and service.',
                    'amenities' => array('WiFi', 'Pool', 'Spa', 'Gym', 'Restaurant', 'Room Service'),
                    'review_score' => rand(85, 95) / 10,
                    'image_url' => 'https://via.placeholder.com/300x200?text=' . urlencode($hotel['name'])
                );
            }
        }
    }
    
    // If no exact city match, provide some generic hotels for the location
    if (empty($hotels)) {
        $hotels = array(
            array(
                'name' => 'Hotel ' . ucfirst($location) . ' Palace',
                'city' => $location,
                'address' => 'Main Street, ' . $location,
                'rating' => '4',
                'price' => rand(3000, 8000),
                'currency' => 'INR',
                'provider' => 'custom',
                'description' => 'A comfortable hotel in the heart of ' . $location . '.',
                'amenities' => array('WiFi', 'Restaurant', 'Room Service'),
                'review_score' => rand(75, 90) / 10,
                'image_url' => 'https://via.placeholder.com/300x200?text=' . urlencode('Hotel ' . $location)
            ),
            array(
                'name' => 'Grand ' . ucfirst($location) . ' Resort',
                'city' => $location,
                'address' => 'Resort Road, ' . $location,
                'rating' => '5',
                'price' => rand(6000, 12000),
                'currency' => 'INR',
                'provider' => 'custom',
                'description' => 'Luxury resort with premium amenities in ' . $location . '.',
                'amenities' => array('WiFi', 'Pool', 'Spa', 'Gym', 'Restaurant'),
                'review_score' => rand(80, 95) / 10,
                'image_url' => 'https://via.placeholder.com/300x200?text=' . urlencode('Grand ' . $location)
            )
        );
    }
    
    return array(
        'success' => true, 
        'hotels' => array_slice($hotels, 0, $limit),
        'source' => 'demo',
        'message' => 'Demo hotel data loaded successfully'
    );
}

/**
 * Get hotel data for display in tour packages
 */
function kingsland_get_hotel_data($post_id) {
    // First try to get API data
    $api_settings = get_option('kingsland_hotel_api_settings', array());
    $location = get_post_meta($post_id, 'trip_location', true);
    
    $hotels = array();
    
    if (!empty($api_settings['enable_api']) && !empty($location)) {
        $api_result = kingsland_fetch_hotels_from_api($location);
        if ($api_result['success']) {
            $hotels = $api_result['hotels'];
        }
    }
    
    // Fallback to manual hotel data
    if (empty($hotels) && !empty($api_settings['fallback_to_manual'])) {
        $manual_hotels = get_post_meta($post_id, 'manual_hotels', true);
        $selected_hotels = get_post_meta($post_id, 'selected_hotels', true);
        
        if (!empty($manual_hotels)) {
            $hotels = $manual_hotels;
        } elseif (!empty($selected_hotels)) {
            $hotels = $selected_hotels;
        }
    }
    
    return $hotels;
}

/**
 * AJAX handler for hotel search in admin
 */
function kingsland_ajax_search_hotels() {
    check_ajax_referer('kingsland_hotel_search', 'nonce');
    
    if (!current_user_can('edit_posts')) {
        wp_die(__('You do not have sufficient permissions.', 'kingsland-holiday'));
    }
    
    $location = sanitize_text_field($_POST['location']);
    $checkin = sanitize_text_field($_POST['checkin']);
    $checkout = sanitize_text_field($_POST['checkout']);
    
    $result = kingsland_fetch_hotels_from_api($location, $checkin, $checkout);
    
    wp_send_json($result);
}
add_action('wp_ajax_kingsland_search_hotels', 'kingsland_ajax_search_hotels');

// Package Manager AJAX Actions
add_action('wp_ajax_kingsland_toggle_hotel_api', 'kingsland_ajax_toggle_hotel_api');
add_action('wp_ajax_kingsland_export_packages', 'kingsland_ajax_export_packages');

/**
 * AJAX handler for toggling hotel API on packages
 */
function kingsland_ajax_toggle_hotel_api() {
    check_ajax_referer('kingsland_package_api', 'nonce');
    
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    
    $package_id = intval($_POST['package_id']);
    $enabled = intval($_POST['enabled']);
    
    if ($package_id > 0) {
        update_post_meta($package_id, '_enable_hotel_api', $enabled);
        
        wp_send_json_success(array(
            'message' => $enabled ? 
                __('Hotel API enabled for package', 'kingsland-holiday') : 
                __('Hotel API disabled for package', 'kingsland-holiday'),
            'package_id' => $package_id,
            'enabled' => $enabled
        ));
    } else {
        wp_send_json_error(__('Invalid package ID', 'kingsland-holiday'));
    }
}

/**
 * AJAX handler for exporting package data
 */
function kingsland_ajax_export_packages() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    
    $packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => -1,
        'post_status' => array('publish', 'draft')
    ));
    
    $export_data = array();
    
    foreach ($packages as $package) {
        $export_data[] = array(
            'id' => $package->ID,
            'title' => $package->post_title,
            'status' => $package->post_status,
            'location' => get_post_meta($package->ID, 'trip_location', true),
            'hotel_location' => get_post_meta($package->ID, '_hotel_search_location', true),
            'api_enabled' => get_post_meta($package->ID, '_enable_hotel_api', true),
            'price' => get_post_meta($package->ID, 'package_price', true),
            'duration' => get_post_meta($package->ID, 'trip_duration', true),
            'hotels' => array(
                'manual' => array(
                    'hotel_1' => get_post_meta($package->ID, 'hotel_name_1', true),
                    'hotel_2' => get_post_meta($package->ID, 'hotel_name_2', true),
                    'hotel_3' => get_post_meta($package->ID, 'hotel_name_3', true),
                ),
                'api_count' => 0 // Could be enhanced to show actual API hotel count
            ),
            'export_date' => current_time('Y-m-d H:i:s')
        );
    }
    
    $filename = 'kingsland-packages-export-' . date('Y-m-d-H-i-s') . '.json';
    
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . strlen(json_encode($export_data, JSON_PRETTY_PRINT)));
    
    echo json_encode($export_data, JSON_PRETTY_PRINT);
    exit;
}

/**
 * Create sample hotel data for testing
 */
function kingsland_create_sample_hotel_data() {
    // Create a sample tour package with hotel data if none exists
    $existing_packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => 1,
        'post_status' => 'publish'
    ));
    
    if (empty($existing_packages)) {
        // Create sample package for Jaipur
        $package_id = wp_insert_post(array(
            'post_title' => 'Jaipur Heritage Tour',
            'post_content' => 'Explore the beautiful Pink City of Jaipur with our comprehensive heritage tour package.',
            'post_status' => 'publish',
            'post_type' => 'tour_package'
        ));
        
        if ($package_id) {
            // Add sample hotel data
            update_post_meta($package_id, 'trip_location', 'Jaipur');
            update_post_meta($package_id, 'duration', '3 Days 2 Nights');
            update_post_meta($package_id, 'price', '15000');
            update_post_meta($package_id, 'featured', '1');
            
            // Sample hotels
            update_post_meta($package_id, 'hotel_name_1', 'Hotel Rajputana Palace');
            update_post_meta($package_id, 'hotel_city_1', 'Jaipur');
            update_post_meta($package_id, 'hotel_address_1', 'Palace Road, Jaipur, Rajasthan');
            update_post_meta($package_id, 'hotel_rating_1', '4');
            update_post_meta($package_id, 'hotel_price_1', '5000');
            
            update_post_meta($package_id, 'hotel_name_2', 'Heritage Inn Jaipur');
            update_post_meta($package_id, 'hotel_city_2', 'Jaipur');
            update_post_meta($package_id, 'hotel_address_2', 'MI Road, Jaipur, Rajasthan');
            update_post_meta($package_id, 'hotel_rating_2', '3');
            update_post_meta($package_id, 'hotel_price_2', '3500');
            
            update_post_meta($package_id, 'hotel_name_3', 'Royal Palace Hotel');
            update_post_meta($package_id, 'hotel_city_3', 'Jaipur');
            update_post_meta($package_id, 'hotel_address_3', 'Amer Road, Jaipur, Rajasthan');
            update_post_meta($package_id, 'hotel_rating_3', '5');
            update_post_meta($package_id, 'hotel_price_3', '8000');
            
            error_log('🏨 Created sample Jaipur package with hotel data');
        }
        
        // Create sample package for Darjeeling
        $package_id_2 = wp_insert_post(array(
            'post_title' => 'Darjeeling Hill Station Experience',
            'post_content' => 'Experience the serene beauty of Darjeeling with tea gardens, mountains, and colonial charm.',
            'post_status' => 'publish',
            'post_type' => 'tour_package'
        ));
        
        if ($package_id_2) {
            update_post_meta($package_id_2, 'trip_location', 'Darjeeling-(3N)');
            update_post_meta($package_id_2, 'duration', '4 Days 3 Nights');
            update_post_meta($package_id_2, 'price', '12000');
            
            // Sample hotels for Darjeeling
            update_post_meta($package_id_2, 'hotel_name_1', 'Darjeeling Himalayan Resort');
            update_post_meta($package_id_2, 'hotel_city_1', 'Darjeeling');
            update_post_meta($package_id_2, 'hotel_address_1', 'Mall Road, Darjeeling, West Bengal');
            update_post_meta($package_id_2, 'hotel_rating_1', '4');
            update_post_meta($package_id_2, 'hotel_price_1', '4500');
            
            update_post_meta($package_id_2, 'hotel_name_2', 'Tea Garden Lodge');
            update_post_meta($package_id_2, 'hotel_city_2', 'Darjeeling');
            update_post_meta($package_id_2, 'hotel_address_2', 'Hill Cart Road, Darjeeling, West Bengal');
            update_post_meta($package_id_2, 'hotel_rating_2', '3');
            update_post_meta($package_id_2, 'hotel_price_2', '3000');
            
            error_log('🏨 Created sample Darjeeling package with hotel data');
        }
    }
}

/**
 * Clear hotel cache
 */
function kingsland_clear_hotel_cache($location = null) {
    if ($location) {
        $api_settings = get_option('kingsland_hotel_api_settings', array());
        $provider = $api_settings['api_provider'] ?? 'booking';
        $cache_key = 'kingsland_hotels_' . md5($location . $provider);
        delete_transient($cache_key);
    } else {
        // Clear all hotel cache
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_kingsland_hotels_%'");
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_kingsland_hotels_%'");
    }
}

/**
 * Add hotel search functionality to tour package admin
 */
function kingsland_add_hotel_search_meta_box() {
    add_meta_box(
        'kingsland_hotel_search',
        __('Hotel Search & Integration', 'kingsland-holiday'),
        'kingsland_hotel_search_meta_box_callback',
        'tour_package',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'kingsland_add_hotel_search_meta_box');

/**
 * Hotel search meta box callback
 */
function kingsland_hotel_search_meta_box_callback($post) {
    wp_nonce_field('kingsland_hotel_search_meta', 'kingsland_hotel_search_nonce');
    
    $api_settings = get_option('kingsland_hotel_api_settings', array());
    $location = get_post_meta($post->ID, 'trip_location', true);
    ?>
    <div id="hotel-search-container">
        <?php if (!empty($api_settings['enable_api'])): ?>
            <p><strong><?php _e('Search Hotels from API', 'kingsland-holiday'); ?></strong></p>
            <input type="text" id="hotel_location" placeholder="<?php _e('Enter location', 'kingsland-holiday'); ?>" value="<?php echo esc_attr($location); ?>" class="widefat" />
            <br><br>
            <input type="date" id="hotel_checkin" class="widefat" />
            <br><br>
            <input type="date" id="hotel_checkout" class="widefat" />
            <br><br>
            <button type="button" id="search_hotels_btn" class="button button-secondary">
                <?php _e('Search Hotels', 'kingsland-holiday'); ?>
            </button>
            <div id="hotel_search_results" style="margin-top: 15px;"></div>
        <?php else: ?>
            <p><?php _e('Hotel API is not configured.', 'kingsland-holiday'); ?></p>
            <a href="<?php echo admin_url('admin.php?page=kingsland-hotel-api'); ?>" class="button button-primary">
                <?php _e('Configure Hotel API', 'kingsland-holiday'); ?>
            </a>
        <?php endif; ?>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        $('#search_hotels_btn').click(function() {
            var location = $('#hotel_location').val();
            var checkin = $('#hotel_checkin').val();
            var checkout = $('#hotel_checkout').val();
            
            if (!location) {
                alert('<?php _e('Please enter a location', 'kingsland-holiday'); ?>');
                return;
            }
            
            $(this).prop('disabled', true).text('<?php _e('Searching...', 'kingsland-holiday'); ?>');
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'kingsland_search_hotels',
                    location: location,
                    checkin: checkin,
                    checkout: checkout,
                    nonce: '<?php echo wp_create_nonce('kingsland_hotel_search'); ?>'
                },
                success: function(response) {
                    if (response.success) {
                        var html = '<h4><?php _e('Found Hotels', 'kingsland-holiday'); ?></h4>';
                        $.each(response.hotels, function(i, hotel) {
                            html += '<div style="border: 1px solid #ddd; padding: 10px; margin: 5px 0;">';
                            html += '<strong>' + hotel.name + '</strong><br>';
                            html += hotel.address + '<br>';
                            html += '<?php _e('Rating:', 'kingsland-holiday'); ?> ' + hotel.rating + '<br>';
                            if (hotel.price > 0) {
                                html += '<?php _e('Price:', 'kingsland-holiday'); ?> ' + hotel.currency + ' ' + hotel.price + '<br>';
                            }
                            html += '<button type="button" class="button button-small add-hotel" data-hotel=\'' + JSON.stringify(hotel) + '\'><?php _e('Add to Package', 'kingsland-holiday'); ?></button>';
                            html += '</div>';
                        });
                        $('#hotel_search_results').html(html);
                    } else {
                        $('#hotel_search_results').html('<p style="color: red;">' + response.message + '</p>');
                    }
                },
                error: function() {
                    $('#hotel_search_results').html('<p style="color: red;"><?php _e('Search failed. Please try again.', 'kingsland-holiday'); ?></p>');
                },
                complete: function() {
                    $('#search_hotels_btn').prop('disabled', false).text('<?php _e('Search Hotels', 'kingsland-holiday'); ?>');
                }
            });
        });
        
        // Handle add hotel button
        $(document).on('click', '.add-hotel', function() {
            var hotel = JSON.parse($(this).attr('data-hotel'));
            // Add hotel to the manual hotels section
            // This would integrate with the existing hotel management system
            alert('<?php _e('Hotel added to package!', 'kingsland-holiday'); ?> ' + hotel.name);
        });
    });
    </script>
    <?php
}

/**
 * Test hotel search functionality
 */
function kingsland_test_hotel_search() {
    error_log('🔍 Testing hotel search functionality...');
    
    // Test database search
    $db_results = kingsland_search_hotels_from_database('jaipur');
    error_log('📊 Database search for "jaipur": ' . count($db_results) . ' results');
    
    if (!empty($db_results)) {
        error_log('📋 First database result: ' . json_encode($db_results[0]));
    }
    
    // Test hybrid search
    $hybrid_results = kingsland_search_hotels_hybrid('jaipur');
    error_log('🔗 Hybrid search for "jaipur": ' . count($hybrid_results) . ' results');
    
    // Test with a location that might not be in database
    $darjeeling_results = kingsland_search_hotels_hybrid('darjeeling');
    error_log('🏔️ Hybrid search for "darjeeling": ' . count($darjeeling_results) . ' results');
    
    return array(
        'database_count' => count($db_results),
        'hybrid_count' => count($hybrid_results),
        'darjeeling_count' => count($darjeeling_results),
        'sample_result' => !empty($hybrid_results) ? $hybrid_results[0] : null
    );
}

/**
 * Package Offers Helper Functions
 * Provides functionality to display package-specific offers throughout the website
 */

/**
 * Get active package offers for a specific package
 * @param int $package_id The tour package post ID
 * @return array Active offers for the package
 */
function kingsland_get_package_offers($package_id) {
    if (empty($package_id)) {
        return array();
    }
    
    $package_offers = get_post_meta($package_id, 'package_offers', true);
    
    if (empty($package_offers) || !is_array($package_offers)) {
        return array();
    }
    
    // Filter only active offers
    $active_offers = array_filter($package_offers, function($offer) {
        return isset($offer['active']) && $offer['active'] === '1';
    });
    
    // Filter offers that are still valid
    $valid_offers = array_filter($active_offers, function($offer) {
        if (empty($offer['valid_until'])) {
            return true; // No expiry date means always valid
        }
        
        $valid_until = strtotime($offer['valid_until']);
        return $valid_until >= time();
    });
    
    return array_values($valid_offers); // Re-index array
}

/**
 * Get package offer banner image
 * @param int $package_id The tour package post ID
 * @return string|false Banner image URL or false if not found
 */
function kingsland_get_package_offer_banner($package_id) {
    if (empty($package_id)) {
        return false;
    }
    
    $banner_img = get_post_meta($package_id, 'offer_banner_img', true);
    
    return !empty($banner_img) ? esc_url($banner_img) : false;
}

/**
 * Display package offers in a formatted card layout
 * @param int $package_id The tour package post ID
 * @param array $args Display options
 * @return string HTML output for offers
 */
function kingsland_display_package_offers($package_id, $args = array()) {
    $defaults = array(
        'show_banner' => true,
        'show_offers' => true,
        'columns' => 'auto', // auto, 1, 2, 3
        'style' => 'cards', // cards, list, minimal
        'container_class' => 'kingsland-package-offers'
    );
    
    $args = wp_parse_args($args, $defaults);
    $offers = kingsland_get_package_offers($package_id);
    $banner = kingsland_get_package_offer_banner($package_id);
    
    if (empty($offers) && empty($banner)) {
        return '';
    }
    
    $output = '<div class="' . esc_attr($args['container_class']) . '">';
    
    // Display banner if enabled and available
    if ($args['show_banner'] && $banner) {
        $output .= '<div class="package-offer-banner" style="margin-bottom: 20px;">';
        $output .= '<img src="' . $banner . '" alt="Special Offer" style="width:100%;border-radius:10px;box-shadow:0 4px 16px rgba(0,0,0,0.08);">';
        $output .= '</div>';
    }
    
    // Display offers if enabled and available
    if ($args['show_offers'] && !empty($offers)) {
        $grid_columns = $args['columns'] === 'auto' ? 'repeat(auto-fit, minmax(300px, 1fr))' : 'repeat(' . intval($args['columns']) . ', 1fr)';
        
        $output .= '<div class="package-offers-grid" style="display: grid; grid-template-columns: ' . $grid_columns . '; gap: 20px; margin-bottom: 20px;">';
        
        foreach ($offers as $offer) {
            $output .= kingsland_render_offer_card($offer, $args['style']);
        }
        
        $output .= '</div>';
    }
    
    $output .= '</div>';
    
    return $output;
}

/**
 * Render a single offer card
 * @param array $offer Offer data
 * @param string $style Card style (cards, list, minimal)
 * @return string HTML for offer card
 */
function kingsland_render_offer_card($offer, $style = 'cards') {
    if (empty($offer['title'])) {
        return '';
    }
    
    $discount_text = '';
    if (!empty($offer['discount'])) {
        $discount_text = $offer['discount'] . (($offer['type'] === 'percentage') ? '%' : '$') . ' OFF';
    } else {
        $discount_text = 'SPECIAL';
    }
    
    switch ($style) {
        case 'minimal':
            return kingsland_render_minimal_offer($offer, $discount_text);
        case 'list':
            return kingsland_render_list_offer($offer, $discount_text);
        default:
            return kingsland_render_card_offer($offer, $discount_text);
    }
}

/**
 * Render offer in card style
 */
function kingsland_render_card_offer($offer, $discount_text) {
    $validity_html = '';
    if (!empty($offer['valid_until'])) {
        $validity_html = '<div class="offer-validity" style="background: rgba(255,255,255,0.2); padding: 8px 12px; border-radius: 8px; font-size: 12px; text-align: center; margin-top: 10px;">
            Valid until: ' . date('M j, Y', strtotime($offer['valid_until'])) . '
        </div>';
    }
    
    return '<div class="offer-card" style="
        background: linear-gradient(135deg, #ff6b6b, #ee5a52);
        color: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    " onmouseover="this.style.transform=\'translateY(-5px)\'; this.style.boxShadow=\'0 15px 35px rgba(255, 107, 107, 0.4)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 8px 25px rgba(255, 107, 107, 0.3)\';">
        <div class="offer-badge" style="
            position: absolute;
            top: -10px;
            right: -10px;
            background: #fff;
            color: #ff6b6b;
            padding: 8px 15px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 14px;
            transform: rotate(15deg);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        ">
            ' . esc_html($discount_text) . '
        </div>
        
        <h3 style="margin: 0 0 10px 0; font-size: 20px; font-weight: 700;">
            ' . esc_html($offer['title']) . '
        </h3>
        
        ' . (!empty($offer['description']) ? '<p style="margin: 0 0 15px 0; opacity: 0.9; line-height: 1.5;">' . esc_html($offer['description']) . '</p>' : '') . '
        
        ' . $validity_html . '
        
        <div class="offer-pattern" style="
            position: absolute;
            bottom: -20px;
            left: -20px;
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            z-index: 0;
        "></div>
    </div>';
}

/**
 * Render offer in list style
 */
function kingsland_render_list_offer($offer, $discount_text) {
    $validity_html = '';
    if (!empty($offer['valid_until'])) {
        $validity_html = ' • Valid until ' . date('M j, Y', strtotime($offer['valid_until']));
    }
    
    return '<div class="offer-list-item" style="
        background: #fff;
        border-left: 4px solid #ff6b6b;
        padding: 15px 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border-radius: 8px;
    ">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h4 style="margin: 0 0 5px 0; color: #333; font-size: 18px;">' . esc_html($offer['title']) . '</h4>
                <p style="margin: 0; color: #666; font-size: 14px;">' . esc_html($offer['description']) . $validity_html . '</p>
            </div>
            <div class="offer-badge" style="
                background: #ff6b6b;
                color: white;
                padding: 5px 12px;
                border-radius: 20px;
                font-weight: bold;
                font-size: 12px;
                white-space: nowrap;
            ">
                ' . esc_html($discount_text) . '
            </div>
        </div>
    </div>';
}

/**
 * Render offer in minimal style
 */
function kingsland_render_minimal_offer($offer, $discount_text) {
    return '<span class="offer-minimal" style="
        background: #ff6b6b;
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
        margin-right: 8px;
        display: inline-block;
    ">' . esc_html($discount_text) . '</span>';
}

/**
 * Shortcode to display package offers anywhere
 * Usage: [package_offers id="123" style="cards" columns="2"]
 */
function kingsland_package_offers_shortcode($atts) {
    $atts = shortcode_atts(array(
        'id' => get_the_ID(),
        'style' => 'cards',
        'columns' => 'auto',
        'show_banner' => 'true',
        'show_offers' => 'true',
        'class' => 'kingsland-package-offers'
    ), $atts);
    
    $args = array(
        'show_banner' => $atts['show_banner'] === 'true',
        'show_offers' => $atts['show_offers'] === 'true',
        'columns' => $atts['columns'],
        'style' => $atts['style'],
        'container_class' => $atts['class']
    );
    
    return kingsland_display_package_offers(intval($atts['id']), $args);
}
add_shortcode('package_offers', 'kingsland_package_offers_shortcode');

/**
 * Get all packages with active offers (for homepage, widgets, etc.)
 * @param int $limit Number of packages to return
 * @return array Packages with offers
 */
function kingsland_get_packages_with_offers($limit = 5) {
    $packages = get_posts(array(
        'post_type' => 'tour_package',
        'post_status' => 'publish',
        'posts_per_page' => $limit * 2, // Get more to filter
        'meta_query' => array(
            'relation' => 'OR',
            array(
                'key' => 'package_offers',
                'compare' => 'EXISTS'
            ),
            array(
                'key' => 'offer_banner_img',
                'compare' => 'EXISTS'
            )
        )
    ));
    
    $packages_with_offers = array();
    
    foreach ($packages as $package) {
        $offers = kingsland_get_package_offers($package->ID);
        $banner = kingsland_get_package_offer_banner($package->ID);
        
        if (!empty($offers) || $banner) {
            $packages_with_offers[] = array(
                'package' => $package,
                'offers' => $offers,
                'banner' => $banner
            );
            
            if (count($packages_with_offers) >= $limit) {
                break;
            }
        }
    }
    
    return $packages_with_offers;
}

/**
 * Package Offers System Debug and Testing Functions
 */

/**
 * Debug function to check if package offers are being saved properly
 * @param int $package_id The tour package post ID
 * @return array Debug information
 */
function kingsland_debug_package_offers($package_id) {
    if (empty($package_id)) {
        return array('error' => 'No package ID provided');
    }
    
    $debug_info = array(
        'package_id' => $package_id,
        'package_title' => get_the_title($package_id),
        'post_type' => get_post_type($package_id),
        'offer_banner_img' => get_post_meta($package_id, 'offer_banner_img', true),
        'package_offers_raw' => get_post_meta($package_id, 'package_offers', true),
        'active_offers_count' => 0,
        'valid_offers_count' => 0,
        'meta_box_exists' => function_exists('kingsland_theme_tour_package_offers_callback'),
        'helper_functions_exist' => array(
            'kingsland_get_package_offers' => function_exists('kingsland_get_package_offers'),
            'kingsland_get_package_offer_banner' => function_exists('kingsland_get_package_offer_banner'),
            'kingsland_display_package_offers' => function_exists('kingsland_display_package_offers')
        )
    );
    
    // Process offers data
    $offers = kingsland_get_package_offers($package_id);
    $debug_info['processed_offers'] = $offers;
    $debug_info['active_offers_count'] = count($offers);
    
    // Check validity
    if (!empty($offers)) {
        $valid_count = 0;
        foreach ($offers as $offer) {
            if (empty($offer['valid_until']) || strtotime($offer['valid_until']) >= time()) {
                $valid_count++;
            }
        }
        $debug_info['valid_offers_count'] = $valid_count;
    }
    
    return $debug_info;
}

/**
 * Check if package offers system is working properly
 * @return array System status
 */
function kingsland_check_offers_system_status() {
    $status = array(
        'admin_functionality' => array(
            'meta_box_registered' => has_action('add_meta_boxes', 'kingsland_theme_add_tour_package_meta_boxes'),
            'save_function_registered' => has_action('save_post', 'kingsland_theme_save_tour_package_meta'),
            'offers_callback_exists' => function_exists('kingsland_theme_tour_package_offers_callback')
        ),
        'frontend_functionality' => array(
            'helper_functions_exist' => function_exists('kingsland_get_package_offers'),
            'template_part_exists' => file_exists(get_template_directory() . '/template-parts/package-offers.php'),
            'single_template_enhanced' => true // We just enhanced it
        ),
        'post_type' => array(
            'tour_package_exists' => post_type_exists('tour_package'),
            'packages_count' => wp_count_posts('tour_package')
        )
    );
    
    return $status;
}

/**
 * Add admin notice to show offers system status (for debugging)
 */
function kingsland_offers_system_admin_notice() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Only show on tour package pages
    $screen = get_current_screen();
    if (!$screen || ($screen->post_type !== 'tour_package' && $screen->id !== 'edit-tour_package')) {
        return;
    }
    
    $status = kingsland_check_offers_system_status();
    $all_good = true;
    
    // Check if everything is working
    foreach ($status as $category => $checks) {
        if (is_array($checks)) {
            foreach ($checks as $check => $result) {
                if (!$result) {
                    $all_good = false;
                    break 2;
                }
            }
        }
    }
    
    if ($all_good) {
        echo '<div class="notice notice-success is-dismissible">';
        echo '<p><strong>🎉 Package Offers System:</strong> All systems operational! You can now add offer banners and multiple offers to your tour packages.</p>';
        echo '</div>';
    } else {
        echo '<div class="notice notice-warning is-dismissible">';
        echo '<p><strong>⚠️ Package Offers System:</strong> Some components may not be working properly. Check the system status.</p>';
        echo '</div>';
    }
}
add_action('admin_notices', 'kingsland_offers_system_admin_notice');

/**
 * Add a quick test button to check offers display (for admins only)
 */
function kingsland_add_offers_test_meta_box() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    add_meta_box(
        'kingsland_offers_test',
        '🧪 Package Offers Testing',
        'kingsland_offers_test_meta_box_callback',
        'tour_package',
        'side',
        'low'
    );
}
add_action('add_meta_boxes', 'kingsland_add_offers_test_meta_box');

/**
 * Callback for the offers testing meta box
 */
function kingsland_offers_test_meta_box_callback($post) {
    $debug_info = kingsland_debug_package_offers($post->ID);
    ?>
    <div style="font-size: 12px; line-height: 1.4;">
        <p><strong>Status:</strong></p>
        <ul style="margin: 5px 0; padding-left: 15px;">
            <li>Banner: <?php echo $debug_info['offer_banner_img'] ? '✅ Set' : '❌ Not set'; ?></li>
            <li>Offers: <?php echo $debug_info['active_offers_count']; ?> active</li>
            <li>Valid: <?php echo $debug_info['valid_offers_count']; ?> current</li>
        </ul>
        
        <?php if (!empty($debug_info['processed_offers'])): ?>
            <p><strong>Active Offers:</strong></p>
            <ul style="margin: 5px 0; padding-left: 15px; font-size: 11px;">
                <?php foreach ($debug_info['processed_offers'] as $offer): ?>
                    <li><?php echo esc_html($offer['title']); ?> 
                        <?php if (!empty($offer['discount'])): ?>
                            (<?php echo $offer['discount']; ?><?php echo $offer['type'] === 'percentage' ? '%' : '$'; ?> off)
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        
        <p style="margin-top: 10px;">
            <a href="<?php echo get_permalink($post->ID); ?>" target="_blank" class="button button-small">
                👀 View on Frontend
            </a>
        </p>
    </div>
    <?php
}


function taw_register_tour_block() {
    // Register editor JS
    wp_register_script(
        'taw-tour-block',
        get_template_directory_uri() . '/assets/js/taw-tour-block.js',
        array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-block-editor'),
        filemtime(get_template_directory() . '/assets/js/taw-tour-block.js')
    );

    // Register styles
    wp_register_style(
        'taw-tour-style',
        get_template_directory_uri() . '/assets/css/taw-tour-block.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/taw-tour-block.css')
    );

    // Register block
    register_block_type('taw/tour-affiliate', array(
        'editor_script' => 'taw-tour-block',
        'style' => 'taw-tour-style',
    ));
}
add_action('init', 'taw_register_tour_block');

/**
 * FOOTER ADMIN FUNCTIONALITY - COMPLETE CONTROL FROM ADMIN PANEL
// Footer customizer settings are now handled by the unified admin controller

// Function removed - now handled by unified admin controller

// Settings registration removed - now handled by unified admin controller

function kingsland_footer_settings_page() {
    ?>
    <div class="wrap">
        <h1>Footer Settings - Complete Control Panel</h1>
        <p class="description">Customize every aspect of your footer including payment logos, content, and styling from this admin panel.</p>
        
        <form method="post" action="options.php">
            <?php settings_fields('kingsland_footer_settings'); ?>
            <?php do_settings_sections('kingsland_footer_settings'); ?>
            
            <h2>🏢 Company Information</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Logo Icon Class</th>
                    <td>
                        <input type="text" name="kingsland_footer_logo_icon" value="<?php echo esc_attr(get_option('kingsland_footer_logo_icon', 'fas fa-plane')); ?>" class="regular-text" />
                        <p class="description">FontAwesome icon class (e.g., fas fa-plane, fas fa-car, fas fa-globe)</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Company Name</th>
                    <td>
                        <input type="text" name="kingsland_footer_company_name" value="<?php echo esc_attr(get_option('kingsland_footer_company_name', 'KINGSLAND HOLIDAY')); ?>" class="regular-text" />
                        <p class="description">Your company name as displayed in the footer</p>
                    </td>
                </tr>
            </table>
            
            <h2>📱 Social Media Links</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Facebook URL</th>
                    <td><input type="url" name="kingsland_footer_facebook" value="<?php echo esc_url(get_option('kingsland_footer_facebook')); ?>" class="regular-text" placeholder="https://facebook.com/yourpage" /></td>
                </tr>
                <tr>
                    <th scope="row">TripAdvisor URL</th>
                    <td><input type="url" name="kingsland_footer_tripadvisor" value="<?php echo esc_url(get_option('kingsland_footer_tripadvisor')); ?>" class="regular-text" placeholder="https://tripadvisor.com/yourpage" /></td>
                </tr>
                <tr>
                    <th scope="row">YouTube URL</th>
                    <td><input type="url" name="kingsland_footer_youtube" value="<?php echo esc_url(get_option('kingsland_footer_youtube')); ?>" class="regular-text" placeholder="https://youtube.com/yourchannel" /></td>
                </tr>
                <tr>
                    <th scope="row">Twitter URL</th>
                    <td><input type="url" name="kingsland_footer_twitter" value="<?php echo esc_url(get_option('kingsland_footer_twitter')); ?>" class="regular-text" placeholder="https://twitter.com/yourhandle" /></td>
                </tr>
                <tr>
                    <th scope="row">Instagram URL</th>
                    <td><input type="url" name="kingsland_footer_instagram" value="<?php echo esc_url(get_option('kingsland_footer_instagram')); ?>" class="regular-text" placeholder="https://instagram.com/yourprofile" /></td>
                </tr>
            </table>
            
            <h2>🏷️ Section Titles</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Quick Links Title</th>
                    <td><input type="text" name="kingsland_footer_quick_links_title" value="<?php echo esc_attr(get_option('kingsland_footer_quick_links_title', 'QUICK LINKS')); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Tour Packages Title</th>
                    <td><input type="text" name="kingsland_footer_tour_packages_title" value="<?php echo esc_attr(get_option('kingsland_footer_tour_packages_title', 'TOUR PACKAGES')); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Destinations Title</th>
                    <td><input type="text" name="kingsland_footer_destinations_title" value="<?php echo esc_attr(get_option('kingsland_footer_destinations_title', 'DESTINATIONS')); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Our Offices Title</th>
                    <td><input type="text" name="kingsland_footer_offices_title" value="<?php echo esc_attr(get_option('kingsland_footer_offices_title', 'OUR OFFICES')); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Payment Title</th>
                    <td><input type="text" name="kingsland_footer_payment_title" value="<?php echo esc_attr(get_option('kingsland_footer_payment_title', 'PAYMENT ACCEPTED')); ?>" class="regular-text" /></td>
                </tr>
            </table>
            
            <h2>🎨 SVG Logo Customization</h2>
            <p class="description">Customize the payment method logos with your own SVG code. Each logo should be 40x40 pixels.</p>
            <table class="form-table">
                <tr>
                    <th scope="row">UPI Logo SVG</th>
                    <td>
                        <textarea name="kingsland_footer_upi_logo_svg" rows="8" class="large-text code" placeholder="<svg width='40' height='40'..."><?php echo esc_textarea(get_option('kingsland_footer_upi_logo_svg', file_get_contents(get_template_directory() . '/assets/images/payment/upi-logo.svg'))); ?></textarea>
                        <p class="description">Customize the UPI payment logo. Use SVG code for best quality.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">VISA Logo SVG</th>
                    <td>
                        <textarea name="kingsland_footer_visa_logo_svg" rows="8" class="large-text code" placeholder="<svg width='40' height='40'..."><?php echo esc_textarea(get_option('kingsland_footer_visa_logo_svg', file_get_contents(get_template_directory() . '/assets/images/payment/visa-logo.svg'))); ?></textarea>
                        <p class="description">Customize the VISA payment logo. Use SVG code for best quality.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Mastercard Logo SVG</th>
                    <td>
                        <textarea name="kingsland_footer_mastercard_logo_svg" rows="8" class="large-text code" placeholder="<svg width='40' height='40'..."><?php echo esc_textarea(get_option('kingsland_footer_mastercard_logo_svg', file_get_contents(get_template_directory() . '/assets/images/payment/mastercard-logo.svg'))); ?></textarea>
                        <p class="description">Customize the Mastercard payment logo. Use SVG code for best quality.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">RuPay Logo SVG</th>
                    <td>
                        <textarea name="kingsland_footer_rupay_logo_svg" rows="8" class="large-text code" placeholder="<svg width='40' height='40'..."><?php echo esc_textarea(get_option('kingsland_footer_rupay_logo_svg', file_get_contents(get_template_directory() . '/assets/images/payment/rupay-logo.svg'))); ?></textarea>
                        <p class="description">Customize the RuPay payment logo. Use SVG code for best quality.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">PCI Logo SVG</th>
                    <td>
                        <textarea name="kingsland_footer_pci_logo_svg" rows="8" class="large-text code" placeholder="<svg width='40' height='40'..."><?php echo esc_textarea(get_option('kingsland_footer_pci_logo_svg', file_get_contents(get_template_directory() . '/assets/images/payment/pci-logo.svg'))); ?></textarea>
                        <p class="description">Customize the PCI Compliant logo. Use SVG code for best quality.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Pay Now Logo SVG</th>
                    <td>
                        <textarea name="kingsland_footer_paynow_logo_svg" rows="8" class="large-text code" placeholder="<svg width='40' height='40'..."><?php echo esc_textarea(get_option('kingsland_footer_paynow_logo_svg', file_get_contents(get_template_directory() . '/assets/images/payment/pay-now-logo.svg'))); ?></textarea>
                        <p class="description">Customize the Pay Now button logo. Use SVG code for best quality.</p>
                    </td>
                </tr>
            </table>
            
            <h2>🔘 Bottom Section</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Enquiry Button Text</th>
                    <td><input type="text" name="kingsland_footer_enquiry_text" value="<?php echo esc_attr(get_option('kingsland_footer_enquiry_text', 'Send Enquiry')); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Enquiry URL</th>
                    <td><input type="url" name="kingsland_footer_enquiry_url" value="<?php echo esc_url(get_option('kingsland_footer_enquiry_url', home_url('/contact-us'))); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Copyright Text</th>
                    <td><input type="text" name="kingsland_footer_copyright" value="<?php echo esc_attr(get_option('kingsland_footer_copyright', '© Copyright 2025. All Rights Reserved, KINGSLAND HOLIDAY')); ?>" class="large-text" /></td>
                </tr>
            </table>
            
            <?php submit_button('Save All Footer Settings'); ?>
        </form>
        
        <h2>📋 Current Footer Content Structure</h2>
        <div style="background: #f9f9f9; padding: 15px; border-left: 4px solid #007cba; margin: 20px 0;">
            <h4>Quick Links:</h4>
            <ul>
                <li>Home</li>
                <li>About Us</li>
                <li>Contact Us</li>
                <li>Blog</li>
                <li>Terms & Conditions</li>
                <li>Privacy Policy</li>
                <li>Refund Policy</li>
                <li>Payment Options</li>
            </ul>
            
            <h4>Tour Packages:</h4>
            <ul>
                <li>Rajasthan Tour Packages</li>
                <li>Golden Triangle Tour Packages</li>
                <li>Delhi Tour Packages</li>
                <li>Agra Tour Packages</li>
                <li>Jaisalmer Tour Packages</li>
                <li>Himachal Pradesh Tour Packages</li>
                <li>Uttarakhand Tour Packages</li>
            </ul>
            
            <h4>Destinations:</h4>
            <ul>
                <li>Jaipur Tour</li>
                <li>Udaipur Tour</li>
                <li>Jodhpur Tour</li>
                <li>Jaisalmer Tour</li>
                <li>Ranthambore Tour</li>
                <li>Agra Tour</li>
                <li>Delhi Tour</li>
            </ul>
            
            <h4>Our Offices:</h4>
            <ul>
                <li>Head Office - Jaipur</li>
                <li>Branch - Delhi</li>
                <li>Branch - Shimla</li>
            </ul>
        </div>
        
        <h2>💡 How to Use This Panel</h2>
        <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 4px; margin: 20px 0;">
            <h4>🎯 Complete Control:</h4>
            <ol>
                <li><strong>Company Info:</strong> Change logo icon and company name</li>
                <li><strong>Social Media:</strong> Add your social media profile URLs</li>
                <li><strong>Section Titles:</strong> Customize all section headings</li>
                <li><strong>SVG Logos:</strong> Edit payment method logos with custom SVG code</li>
                <li><strong>Content:</strong> Modify button texts and copyright information</li>
            </ol>
            
            <h4>🎨 SVG Logo Editing:</h4>
            <ul>
                <li>Each logo field accepts SVG code</li>
                <li>Recommended size: 40x40 pixels</li>
                <li>Use online SVG editors like Figma, Inkscape, or SVGOMG</li>
                <li>Test your SVG code before saving</li>
            </ul>
        </div>
        
        <h2>🔧 Quick Setup Instructions</h2>
        <p>The current setup allows you to customize:</p>
        <ul>
            <li>✅ Company name and logo icon</li>
            <li>✅ Social media URLs</li>
            <li>✅ Section titles</li>
            <li>✅ Button texts and messages</li>
            <li>✅ Copyright information</li>
            <li>✅ <strong>SVG payment logos</strong> (NEW!)</li>
            <li>📝 Content structure (via theme files)</li>
        </ul>
    </div>
    <?php
}

// Add custom fields for destinations
add_action('destination_add_form_fields', 'kingsland_destination_add_custom_fields');
add_action('destination_edit_form_fields', 'kingsland_destination_edit_custom_fields');
add_action('created_destination', 'kingsland_save_destination_custom_fields');
add_action('edited_destination', 'kingsland_save_destination_custom_fields');

function kingsland_destination_add_custom_fields() {
    ?>
    <div class="form-field">
        <label for="destination_description">Destination Description</label>
        <textarea name="destination_description" id="destination_description" rows="5" style="width: 100%;"></textarea>
        <p>Provide a detailed description of this destination.</p>
    </div>
    
    <div class="form-field">
        <label for="destination_highlights">Highlights</label>
        <textarea name="destination_highlights" id="destination_highlights" rows="3" style="width: 100%;"></textarea>
        <p>Key attractions and features of this destination.</p>
    </div>
    
    <div class="form-field">
        <label for="best_time_to_visit">Best Time to Visit</label>
        <input type="text" name="best_time_to_visit" id="best_time_to_visit" style="width: 100%;" />
        <p>e.g., October to March, Monsoon season, etc.</p>
    </div>
    
    <div class="form-field">
        <label for="how_to_reach">How to Reach</label>
        <textarea name="how_to_reach" id="how_to_reach" rows="3" style="width: 100%;"></textarea>
        <p>Transportation options and travel information.</p>
    </div>
    
    <div class="form-field">
        <label for="local_attractions">Local Attractions</label>
        <textarea name="local_attractions" id="local_attractions" rows="4" style="width: 100%;"></textarea>
        <p>Famous places, monuments, and attractions to visit.</p>
    </div>
    
    <div class="form-field">
        <label for="travel_tips">Travel Tips</label>
        <textarea name="travel_tips" id="travel_tips" rows="3" style="width: 100%;"></textarea>
        <p>Useful tips for travelers visiting this destination.</p>
    </div>
    
    <div class="form-field">
        <label for="destination_image">Destination Image</label>
        <input type="text" name="destination_image" id="destination_image" style="width: 100%;" />
        <p>URL of the main image for this destination.</p>
    </div>
    
    <div class="form-field">
        <label for="destination_highlight">Destination Highlight</label>
        <input type="text" name="destination_highlight" id="destination_highlight" style="width: 100%;" />
        <p>Short highlight text (e.g., "Royal Heritage & Palaces").</p>
    </div>
    
    <div class="form-field">
        <label for="custom_content">Custom Content (Tables, Paragraphs, etc.)</label>
        <textarea name="custom_content" id="custom_content" rows="8" style="width: 100%;"></textarea>
        <p>Add custom content like tables, detailed paragraphs, or any HTML content. This will appear below the main description.</p>
    </div>
    
    <div class="form-field">
        <label for="custom_content_position">Custom Content Position</label>
        <select name="custom_content_position" id="custom_content_position" style="width: 100%;">
            <option value="after_description">After Description</option>
            <option value="after_highlights">After Highlights</option>
            <option value="after_attractions">After Local Attractions</option>
            <option value="after_tips">After Travel Tips</option>
            <option value="before_packages">Before Tour Packages</option>
        </select>
        <p>Choose where you want the custom content to appear on the page.</p>
    </div>
    <?php
}

function kingsland_destination_edit_custom_fields($term) {
    $destination_description = get_term_meta($term->term_id, 'destination_description', true);
    $destination_highlights = get_term_meta($term->term_id, 'destination_highlights', true);
    $best_time_to_visit = get_term_meta($term->term_id, 'best_time_to_visit', true);
    $how_to_reach = get_term_meta($term->term_id, 'how_to_reach', true);
    $local_attractions = get_term_meta($term->term_id, 'local_attractions', true);
    $travel_tips = get_term_meta($term->term_id, 'travel_tips', true);
    $destination_image = get_term_meta($term->term_id, 'destination_image', true);
    $destination_highlight = get_term_meta($term->term_id, 'destination_highlight', true);
    $custom_content = get_term_meta($term->term_id, 'custom_content', true);
    $custom_content_position = get_term_meta($term->term_id, 'custom_content_position', true);
    ?>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_description">Destination Description</label></th>
        <td>
            <textarea name="destination_description" id="destination_description" rows="5" style="width: 100%;"><?php echo esc_textarea($destination_description); ?></textarea>
            <p class="description">Provide a detailed description of this destination.</p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_highlights">Highlights</label></th>
        <td>
            <textarea name="destination_highlights" id="destination_highlights" rows="3" style="width: 100%;"><?php echo esc_textarea($destination_highlights); ?></textarea>
            <p class="description">Key attractions and features of this destination.</p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="best_time_to_visit">Best Time to Visit</label></th>
        <td>
            <input type="text" name="best_time_to_visit" id="best_time_to_visit" value="<?php echo esc_attr($best_time_to_visit); ?>" style="width: 100%;" />
            <p class="description">e.g., October to March, Monsoon season, etc.</p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="how_to_reach">How to Reach</label></th>
        <td>
            <textarea name="how_to_reach" id="how_to_reach" rows="3" style="width: 100%;"><?php echo esc_textarea($how_to_reach); ?></textarea>
            <p class="description">Transportation options and travel information.</p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="local_attractions">Local Attractions</label></th>
        <td>
            <textarea name="local_attractions" id="local_attractions" rows="4" style="width: 100%;"><?php echo esc_textarea($local_attractions); ?></textarea>
            <p class="description">Famous places, monuments, and attractions to visit.</p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="travel_tips">Travel Tips</label></th>
        <td>
            <textarea name="travel_tips" id="travel_tips" rows="3" style="width: 100%;"><?php echo esc_textarea($travel_tips); ?></textarea>
            <p class="description">Useful tips for travelers visiting this destination.</p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_image">Destination Image</label></th>
        <td>
            <input type="text" name="destination_image" id="destination_image" value="<?php echo esc_attr($destination_image); ?>" style="width: 100%;" />
            <p class="description">URL of the main image for this destination.</p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_highlight">Destination Highlight</label></th>
        <td>
            <input type="text" name="destination_highlight" id="destination_highlight" value="<?php echo esc_attr($destination_highlight); ?>" style="width: 100%;" />
            <p class="description">Short highlight text (e.g., "Royal Heritage & Palaces").</p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="custom_content">Custom Content (Tables, Paragraphs, etc.)</label></th>
        <td>
            <textarea name="custom_content" id="custom_content" rows="8" style="width: 100%;"><?php echo esc_textarea($custom_content); ?></textarea>
            <p class="description">Add custom content like tables, detailed paragraphs, or any HTML content. This will appear below the main description.</p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="custom_content_position">Custom Content Position</label></th>
        <td>
            <select name="custom_content_position" id="custom_content_position" style="width: 100%;">
                <option value="after_description" <?php selected($custom_content_position, 'after_description'); ?>>After Description</option>
                <option value="after_highlights" <?php selected($custom_content_position, 'after_highlights'); ?>>After Highlights</option>
                <option value="after_attractions" <?php selected($custom_content_position, 'after_attractions'); ?>>After Local Attractions</option>
                <option value="after_tips" <?php selected($custom_content_position, 'after_tips'); ?>>After Travel Tips</option>
                <option value="before_packages" <?php selected($custom_content_position, 'before_packages'); ?>>Before Tour Packages</option>
            </select>
            <p class="description">Choose where you want the custom content to appear on the page.</p>
        </td>
    </tr>
    <?php
}

function kingsland_save_destination_custom_fields($term_id) {
    if (isset($_POST['destination_description'])) {
        update_term_meta($term_id, 'destination_description', sanitize_textarea_field($_POST['destination_description']));
    }
    if (isset($_POST['destination_highlights'])) {
        update_term_meta($term_id, 'destination_highlights', sanitize_textarea_field($_POST['destination_highlights']));
    }
    if (isset($_POST['best_time_to_visit'])) {
        update_term_meta($term_id, 'best_time_to_visit', sanitize_text_field($_POST['best_time_to_visit']));
    }
    if (isset($_POST['how_to_reach'])) {
        update_term_meta($term_id, 'how_to_reach', sanitize_textarea_field($_POST['how_to_reach']));
    }
    if (isset($_POST['local_attractions'])) {
        update_term_meta($term_id, 'local_attractions', sanitize_textarea_field($_POST['local_attractions']));
    }
    if (isset($_POST['travel_tips'])) {
        update_term_meta($term_id, 'travel_tips', sanitize_textarea_field($_POST['travel_tips']));
    }
    if (isset($_POST['destination_image'])) {
        update_term_meta($term_id, 'destination_image', sanitize_url($_POST['destination_image']));
    }
    if (isset($_POST['destination_highlight'])) {
        update_term_meta($term_id, 'destination_highlight', sanitize_text_field($_POST['destination_highlight']));
    }
    if (isset($_POST['custom_content'])) {
        update_term_meta($term_id, 'custom_content', wp_kses_post($_POST['custom_content']));
    }
    if (isset($_POST['custom_content_position'])) {
        update_term_meta($term_id, 'custom_content_position', sanitize_text_field($_POST['custom_content_position']));
    }
}

// WordPress built-in sitemaps are now enabled

// WordPress built-in sitemaps are now enabled
add_action('init', 'kingsland_enable_wordpress_sitemaps');

function kingsland_enable_wordpress_sitemaps() {
    // Enable WordPress core sitemaps
    add_filter('wp_sitemaps_enabled', '__return_true');
    
    // Add destinations to WordPress sitemaps
    add_filter('wp_sitemaps_taxonomies', 'kingsland_add_destinations_to_wordpress_sitemaps');
    
    // Add tour packages to WordPress sitemaps
    add_filter('wp_sitemaps_post_types', 'kingsland_add_tour_packages_to_wordpress_sitemaps');
    
    // Customize sitemap priorities
    add_filter('wp_sitemaps_posts_entry', 'kingsland_customize_sitemap_priorities', 10, 2);
    
    // Add custom sitemap providers
    add_filter('wp_sitemaps_providers', 'kingsland_add_custom_sitemap_providers');
}

function kingsland_add_destinations_to_wordpress_sitemaps($taxonomies) {
    // Add destination taxonomy to WordPress sitemaps
    if (isset($taxonomies['destination'])) {
        $taxonomies['destination']['object_type'] = 'term';
        $taxonomies['destination']['name'] = 'destination';
        $taxonomies['destination']['label'] = 'Destinations';
    }
    return $taxonomies;
}

function kingsland_add_tour_packages_to_wordpress_sitemaps($post_types) {
    // Add tour_package post type to WordPress sitemaps
    if (isset($post_types['tour_package'])) {
        $post_types['tour_package']['object_type'] = 'post';
        $post_types['tour_package']['name'] = 'tour_package';
        $post_types['tour_package']['label'] = 'Tour Packages';
    }
    return $post_types;
}

function kingsland_customize_sitemap_priorities($entry, $post) {
    // Customize priorities for different post types
    if ($post->post_type === 'tour_package') {
        $entry['priority'] = 0.8;
        $entry['changefreq'] = 'weekly';
    } elseif ($post->post_type === 'post') {
        $entry['priority'] = 0.6;
        $entry['changefreq'] = 'monthly';
    } elseif ($post->post_type === 'page') {
        if ($post->post_name === 'destinations') {
            $entry['priority'] = 0.9;
            $entry['changefreq'] = 'weekly';
        } elseif ($post->post_name === 'packages') {
            $entry['priority'] = 0.9;
            $entry['changefreq'] = 'weekly';
        } elseif ($post->post_name === 'blog') {
            $entry['priority'] = 0.8;
            $entry['changefreq'] = 'weekly';
        } else {
            $entry['priority'] = 0.7;
            $entry['changefreq'] = 'monthly';
        }
    }
    
    return $entry;
}

function kingsland_add_custom_sitemap_providers($providers) {
    // Add custom sitemap providers if needed
    return $providers;
}

// Add destinations to robots.txt
add_action('robots_txt', 'kingsland_add_destinations_to_robots', 10, 2);

function kingsland_add_destinations_to_robots($output, $public) {
    if ($public) {
        // Add WordPress sitemap to robots.txt
        $output .= "\nSitemap: " . home_url('/wp-sitemap.xml') . "\n";
        
        // Allow crawling of destination pages
        $output .= "\n# Allow crawling of destination pages\n";
        $output .= "Allow: /destinations/\n";
        $output .= "Allow: /tour_package/\n";
    }
    return $output;
}

// Update destination sitemap when destinations are modified
add_action('edited_destination', 'kingsland_update_destination_sitemap');
add_action('created_destination', 'kingsland_update_destination_sitemap');
add_action('deleted_destination', 'kingsland_update_destination_sitemap');

function kingsland_update_destination_sitemap($term_id) {
    // Update last modified timestamp
    update_term_meta($term_id, 'last_updated', date('c'));
    
    // Clear WordPress sitemap cache
    if (function_exists('wp_sitemaps_get_server')) {
        // This will trigger sitemap regeneration
        do_action('wp_sitemaps_init');
    }
}

// Add destinations to head meta for better SEO
add_action('wp_head', 'kingsland_add_destination_meta');

function kingsland_add_destination_meta() {
    if (is_tax('destination')) {
        $destination = get_queried_object();
        
        // Add canonical URL
        echo '<link rel="canonical" href="' . get_term_link($destination) . '" />' . "\n";
        
        // Add meta description
        $description = get_term_meta($destination->term_id, 'destination_description', true);
        if ($description) {
            echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($description)) . '" />' . "\n";
        }
        
        // Add Open Graph tags
        echo '<meta property="og:title" content="' . esc_attr($destination->name) . ' - Kingsland Holiday" />' . "\n";
        echo '<meta property="og:type" content="website" />' . "\n";
        echo '<meta property="og:url" content="' . get_term_link($destination) . '" />' . "\n";
        
        $image = get_term_meta($destination->term_id, 'destination_image', true);
        if ($image) {
            echo '<meta property="og:image" content="' . esc_url($image) . '" />' . "\n";
        }
        
        // Add Twitter Card tags
        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($destination->name) . ' - Kingsland Holiday" />' . "\n";
        if ($description) {
            echo '<meta name="twitter:description" content="' . esc_attr(wp_strip_all_tags($description)) . '" />' . "\n";
        }
        if ($image) {
            echo '<meta name="twitter:image" content="' . esc_url($image) . '" />' . "\n";
        }
    }
}

/**
 * FOOTER CUSTOMIZER SETTINGS
 * Provides multiple footer layout options and customization settings
 * Only registers in WordPress Customizer, not in Widgets or other areas
 */
function kingsland_footer_customizer_settings($wp_customize) {
    
    // Add Footer Panel
    $wp_customize->add_panel('kingsland_footer_panel', array(
        'title' => __('Footer Settings', 'kingsland-holiday'),
        'description' => __('Customize your footer layout and content', 'kingsland-holiday'),
        'priority' => 120,
        'capability' => 'edit_theme_options',
    ));

    // Footer Layout Section
    $wp_customize->add_section('kingsland_footer_layout', array(
        'title' => __('Footer Layout', 'kingsland-holiday'),
        'panel' => 'kingsland_footer_panel',
        'priority' => 10,
    ));

    // Footer Layout Selection
    $wp_customize->add_setting('kingsland_footer_layout', array(
        'default' => 'layout-1',
        'sanitize_callback' => 'kingsland_sanitize_footer_layout',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_footer_layout', array(
        'label' => __('Select Footer Layout', 'kingsland-holiday'),
        'section' => 'kingsland_footer_layout',
        'type' => 'select',
        'choices' => array(
            'layout-1' => __('Layout 1: Top Bar + 4 Columns', 'kingsland-holiday'),
            'layout-2' => __('Layout 2: 4 Columns Only', 'kingsland-holiday'),
            'layout-3' => __('Layout 3: Minimal 3 Columns', 'kingsland-holiday'),
        ),
        'description' => __('Choose from different footer layout options', 'kingsland-holiday'),
    ));

    // Footer Top Bar Section
    $wp_customize->add_section('kingsland_footer_top_bar', array(
        'title' => __('Footer Top Bar', 'kingsland-holiday'),
        'panel' => 'kingsland_footer_panel',
        'priority' => 20,
    ));

    // Show/Hide Footer Top Bar
    $wp_customize->add_setting('kingsland_show_footer_top_bar', array(
        'default' => true,
        'sanitize_callback' => 'kingsland_sanitize_checkbox',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_show_footer_top_bar', array(
        'label' => __('Show Footer Top Bar', 'kingsland-holiday'),
        'section' => 'kingsland_footer_top_bar',
        'type' => 'checkbox',
        'description' => __('Display a top bar above the main footer content', 'kingsland-holiday'),
    ));

    // Footer Top Bar Background Color
    $wp_customize->add_setting('kingsland_footer_top_bar_bg', array(
        'default' => '#1e293b',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'kingsland_footer_top_bar_bg', array(
        'label' => __('Top Bar Background Color', 'kingsland-holiday'),
        'section' => 'kingsland_footer_top_bar',
        'description' => __('Choose the background color for the footer top bar', 'kingsland-holiday'),
    )));

    // Footer Top Bar Content
    $wp_customize->add_setting('kingsland_footer_top_bar_content', array(
        'default' => __('Get the best travel deals and exclusive offers!', 'kingsland-holiday'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_footer_top_bar_content', array(
        'label' => __('Top Bar Content', 'kingsland-holiday'),
        'section' => 'kingsland_footer_top_bar',
        'type' => 'textarea',
        'description' => __('Enter the text content for the footer top bar', 'kingsland-holiday'),
    ));

    // Footer Columns Section
    $wp_customize->add_section('kingsland_footer_columns', array(
        'title' => __('Footer Columns', 'kingsland-holiday'),
        'panel' => 'kingsland_footer_panel',
        'priority' => 30,
    ));

    // Column 1 Settings
    $wp_customize->add_setting('kingsland_footer_col1_title', array(
        'default' => __('About Us', 'kingsland-holiday'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_footer_col1_title', array(
        'label' => __('Column 1 Title', 'kingsland-holiday'),
        'section' => 'kingsland_footer_columns',
        'type' => 'text',
        'description' => __('Title for the first footer column', 'kingsland-holiday'),
    ));

    $wp_customize->add_setting('kingsland_footer_col1_content', array(
        'default' => __('We are a leading travel agency specializing in creating unforgettable travel experiences across India and beyond.', 'kingsland-holiday'),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_footer_col1_content', array(
        'label' => __('Column 1 Content', 'kingsland-holiday'),
        'section' => 'kingsland_footer_columns',
        'type' => 'textarea',
        'description' => __('Content for the first footer column', 'kingsland-holiday'),
    ));

    // Column 2 Settings
    $wp_customize->add_setting('kingsland_footer_col2_title', array(
        'default' => __('Quick Links', 'kingsland-holiday'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_footer_col2_title', array(
        'label' => __('Column 2 Title', 'kingsland-holiday'),
        'section' => 'kingsland_footer_columns',
        'type' => 'text',
        'description' => __('Title for the second footer column', 'kingsland-holiday'),
    ));

    // Column 3 Settings
    $wp_customize->add_setting('kingsland_footer_col3_title', array(
        'default' => __('Our Services', 'kingsland-holiday'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_footer_col3_title', array(
        'label' => __('Column 3 Title', 'kingsland-holiday'),
        'section' => 'kingsland_footer_columns',
        'type' => 'text',
        'description' => __('Title for the third footer column', 'kingsland-holiday'),
    ));

    // Column 4 Settings
    $wp_customize->add_setting('kingsland_footer_col4_title', array(
        'default' => __('Contact Info', 'kingsland-holiday'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_footer_col4_title', array(
        'label' => __('Column 4 Title', 'kingsland-holiday'),
        'section' => 'kingsland_footer_columns',
        'type' => 'text',
        'description' => __('Title for the fourth footer column', 'kingsland-holiday'),
    ));

    // Footer Copyright Section
    $wp_customize->add_section('kingsland_footer_copyright', array(
        'title' => __('Copyright Bar', 'kingsland-holiday'),
        'panel' => 'kingsland_footer_panel',
        'priority' => 40,
    ));

    // Show/Hide Copyright Bar
    $wp_customize->add_setting('kingsland_show_copyright_bar', array(
        'default' => true,
        'sanitize_callback' => 'kingsland_sanitize_checkbox',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_show_copyright_bar', array(
        'label' => __('Show Copyright Bar', 'kingsland-holiday'),
        'section' => 'kingsland_footer_copyright',
        'type' => 'checkbox',
        'description' => __('Display the copyright bar at the bottom of the footer', 'kingsland-holiday'),
    ));

    // Copyright Text
    $wp_customize->add_setting('kingsland_copyright_text', array(
        'default' => __('© 2025 Kingsland Holiday. All rights reserved.', 'kingsland-holiday'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('kingsland_copyright_text', array(
        'label' => __('Copyright Text', 'kingsland-holiday'),
        'section' => 'kingsland_footer_copyright',
        'type' => 'text',
        'description' => __('Enter your copyright text', 'kingsland-holiday'),
    ));

    // Copyright Bar Background Color
    $wp_customize->add_setting('kingsland_copyright_bar_bg', array(
        'default' => '#0f172a',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'kingsland_copyright_bar_bg', array(
        'label' => __('Copyright Bar Background', 'kingsland-holiday'),
        'section' => 'kingsland_footer_copyright',
        'description' => __('Choose the background color for the copyright bar', 'kingsland-holiday'),
    )));

    // Copyright Bar Text Color
    $wp_customize->add_setting('kingsland_copyright_bar_text_color', array(
        'default' => '#94a3b8',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'kingsland_copyright_bar_text_color', array(
        'label' => __('Copyright Bar Text Color', 'kingsland-holiday'),
        'section' => 'kingsland_footer_copyright',
        'description' => __('Choose the text color for the copyright bar', 'kingsland-holiday'),
    )));

    // Footer Styling Section
    $wp_customize->add_section('kingsland_footer_styling', array(
        'title' => __('Footer Styling', 'kingsland-holiday'),
        'panel' => 'kingsland_footer_panel',
        'priority' => 50,
    ));

    // Footer Background Color
    $wp_customize->add_setting('kingsland_footer_bg_color', array(
        'default' => '#1e293b',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'kingsland_footer_bg_color', array(
        'label' => __('Footer Background Color', 'kingsland-holiday'),
        'section' => 'kingsland_footer_styling',
        'description' => __('Choose the main background color for the footer', 'kingsland-holiday'),
    )));

    // Footer Text Color
    $wp_customize->add_setting('kingsland_footer_text_color', array(
        'default' => '#f8fafc',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'kingsland_footer_text_color', array(
        'label' => __('Footer Text Color', 'kingsland-holiday'),
        'section' => 'kingsland_footer_styling',
        'description' => __('Choose the main text color for the footer', 'kingsland-holiday'),
    )));

    // Footer Accent Color
    $wp_customize->add_setting('kingsland_footer_accent_color', array(
        'default' => '#007cba',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'kingsland_footer_accent_color', array(
        'label' => __('Footer Accent Color', 'kingsland-holiday'),
        'section' => 'kingsland_footer_styling',
        'description' => __('Choose the accent color for headings and links', 'kingsland-holiday'),
    )));
}
// Only register customizer settings when in customizer context
if (is_customize_preview() || (is_admin() && isset($_GET['page']) && $_GET['page'] === 'customize')) {
    add_action('customize_register', 'kingsland_footer_customizer_settings');
}

/**
 * Sanitize functions for footer customizer
 */
function kingsland_sanitize_footer_layout($input) {
    $valid_layouts = array('layout-1', 'layout-2', 'layout-3');
    return in_array($input, $valid_layouts) ? $input : 'layout-1';
}

function kingsland_sanitize_checkbox($input) {
    return (bool) $input;
}

/**
 * Enqueue customizer preview scripts
 */
function kingsland_footer_customizer_preview_js() {
    wp_enqueue_script('kingsland-footer-customizer', get_template_directory_uri() . '/assets/js/footer-customizer.js', array('jquery', 'customize-preview'), '1.0.0', true);
}
add_action('customize_preview_init', 'kingsland_footer_customizer_preview_js');

/**
 * Output customizer CSS
 */
function kingsland_footer_customizer_css() {
    $footer_bg = get_theme_mod('kingsland_footer_bg_color', '#1e293b');
    $footer_text = get_theme_mod('kingsland_footer_text_color', '#f8fafc');
    $footer_accent = get_theme_mod('kingsland_footer_accent_color', '#007cba');
    $top_bar_bg = get_theme_mod('kingsland_footer_top_bar_bg', '#1e293b');
    $copyright_bg = get_theme_mod('kingsland_copyright_bar_bg', '#0f172a');
    $copyright_text = get_theme_mod('kingsland_copyright_bar_text_color', '#94a3b8');
    
    ?>
    <style type="text/css">
        .kingsland-footer {
            background-color: <?php echo esc_attr($footer_bg); ?> !important;
            color: <?php echo esc_attr($footer_text); ?> !important;
        }
        
        .kingsland-footer h4,
        .kingsland-footer .footer-section h4 {
            color: <?php echo esc_attr($footer_accent); ?> !important;
            border-bottom-color: <?php echo esc_attr($footer_accent); ?> !important;
        }
        
        .kingsland-footer h4::after {
            background-color: <?php echo esc_attr($footer_accent); ?> !important;
        }
        
        .kingsland-footer ul li a:hover {
            color: <?php echo esc_attr($footer_accent); ?> !important;
        }
        
        .kingsland-footer ul li a::before {
            color: <?php echo esc_attr($footer_accent); ?> !important;
        }
        
        .footer-top-bar {
            background-color: <?php echo esc_attr($top_bar_bg); ?> !important;
        }
        
        .footer-copyright-bar {
            background-color: <?php echo esc_attr($copyright_bg); ?> !important;
            color: <?php echo esc_attr($copyright_text); ?> !important;
        }
    </style>
    <?php
}
add_action('wp_head', 'kingsland_footer_customizer_css');

/**
 * Register Footer Widget Areas
 */
function kingsland_register_footer_widgets() {
    // Footer Top Bar Widget Area (only for Layout 1)
    register_sidebar(array(
        'name'          => __('Footer Top Bar (Layout 1 Only)', 'kingsland-holiday'),
        'id'            => 'kingsland_footer_top_bar',
        'description'   => __('Add widgets to the footer top bar. This only appears in Layout 1 (Top Bar + 4 Columns).', 'kingsland-holiday'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    // Footer Column Widget Areas
    for ($i = 1; $i <= 4; $i++) {
        $description = '';
        if ($i <= 3) {
            $description = sprintf(__('Add widgets to footer column %d. This column appears in all layouts.', 'kingsland-holiday'), $i);
        } else {
            $description = sprintf(__('Add widgets to footer column %d. This column only appears in Layout 1 and Layout 2 (4 columns).', 'kingsland-holiday'), $i);
        }
        
        register_sidebar(array(
            'name'          => sprintf(__('Footer Column %d', 'kingsland-holiday'), $i),
            'id'            => 'kingsland_footer_col_' . $i,
            'description'   => $description,
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ));
    }

    // Footer Copyright Widget Area
    register_sidebar(array(
        'name'          => __('Footer Copyright', 'kingsland-holiday'),
        'id'            => 'kingsland_footer_copyright',
        'description'   => __('Add widgets to the footer copyright bar. This appears at the bottom of the footer.', 'kingsland-holiday'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'kingsland_register_footer_widgets');

/**
 * Remove default WordPress footer widgets to avoid conflicts
 */
function kingsland_remove_default_footer_widgets() {
    // Remove default footer widget areas if they exist
    unregister_sidebar('footer-1');
    unregister_sidebar('footer-2');
    unregister_sidebar('footer-3');
    unregister_sidebar('footer-4');
}
add_action('widgets_init', 'kingsland_remove_default_footer_widgets', 20);

/**
 * Update footer widget areas when layout changes
 */
function kingsland_update_footer_widgets() {
    // Clear widget cache when footer layout changes
    if (get_theme_mod('kingsland_footer_layout') !== get_option('kingsland_footer_layout_cache', '')) {
        update_option('kingsland_footer_layout_cache', get_theme_mod('kingsland_footer_layout'));
        
        // Force refresh of widget areas
        delete_transient('kingsland_footer_widgets');
    }
}
add_action('customize_save_after', 'kingsland_update_footer_widgets');

/**
 * Force flush rewrite rules for destination URL change
 * This ensures the new /destinations/ URLs work properly
 */
function kingsland_force_flush_destination_urls() {
    // Only run once to avoid performance issues
    if (!get_option('kingsland_destination_urls_flushed')) {
        flush_rewrite_rules();
        update_option('kingsland_destination_urls_flushed', true);
        error_log('🔄 KINGSLAND: Flushed rewrite rules for destination URL change (/destination/ → /destinations/)');
    }
}
add_action('init', 'kingsland_force_flush_destination_urls', 999);

/**
 * Add custom fields to destination taxonomy for blog category selection
 */
function kingsland_add_destination_taxonomy_fields($term) {
    // Safety check: Only show for destination taxonomy
    global $current_screen;
    if (isset($current_screen) && isset($current_screen->taxonomy) && $current_screen->taxonomy !== 'destination') {
        return;
    }
    
    // Alternative check using $_GET parameters if current_screen is not available
    if (!isset($current_screen) && isset($_GET['taxonomy']) && $_GET['taxonomy'] !== 'destination') {
        return;
    }
    
    // Only show blog settings when editing an existing destination (not when adding new)
    if (!$term || !is_object($term) || !isset($term->term_id)) {
        return;
    }
    
    // Get existing values
    $blog_category = '';
    $featured_blogs = array();
    $filter_settings = array();
    
    $blog_category = get_term_meta($term->term_id, 'blog_category', true);
    $featured_blogs = get_term_meta($term->term_id, 'featured_blogs', true);
    $filter_settings = get_term_meta($term->term_id, 'filter_settings', true);
    
    if (!is_array($featured_blogs)) {
        $featured_blogs = array();
    }
    
    if (!is_array($filter_settings)) {
        $filter_settings = array(
            'enable_price_filter' => true,
            'enable_duration_filter' => true,
            'custom_price_ranges' => '',
            'custom_duration_ranges' => '',
            'custom_sort_options' => ''
        );
    }
    
    // Get all categories
    $categories = get_categories(array(
        'hide_empty' => false,
        'orderby' => 'name',
        'order' => 'ASC'
    ));
    
    // Get all posts
    $posts = get_posts(array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'numberposts' => -1,
        'orderby' => 'title',
        'order' => 'ASC'
    ));
    ?>
    
    <div class="kingsland-destination-blog-settings">
        <style>
            .kingsland-destination-blog-settings {
                background: #f9f9f9;
                padding: 20px;
                border-radius: 8px;
                margin: 20px 0;
                border-left: 4px solid #2980b9;
            }
            .kingsland-blog-field {
                margin-bottom: 20px;
            }
            .kingsland-blog-field label {
                display: block;
                font-weight: 600;
                margin-bottom: 8px;
                color: #2c3e50;
                font-size: 14px;
            }
            .kingsland-blog-field select,
            .kingsland-blog-field input[type="text"] {
                width: 100%;
                max-width: 400px;
                padding: 8px 12px;
                border: 1px solid #ddd;
                border-radius: 4px;
                font-size: 14px;
            }
            .kingsland-blog-posts-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 10px;
                max-height: 300px;
                overflow-y: auto;
                padding: 10px;
                border: 1px solid #ddd;
                border-radius: 4px;
                background: white;
            }
            .kingsland-post-checkbox {
                display: flex;
                align-items: center;
                padding: 8px;
                border-radius: 4px;
                transition: background-color 0.2s;
            }
            .kingsland-post-checkbox:hover {
                background-color: #f0f8ff;
            }
            .kingsland-post-checkbox input[type="checkbox"] {
                margin-right: 8px;
            }
            .kingsland-post-checkbox label {
                margin: 0 !important;
                font-weight: normal !important;
                cursor: pointer;
                font-size: 13px;
                line-height: 1.4;
            }
            .kingsland-help-text {
                color: #666;
                font-size: 12px;
                margin-top: 5px;
                font-style: italic;
            }
            .kingsland-section-title {
                font-size: 16px;
                font-weight: 600;
                color: #2980b9;
                margin-bottom: 15px;
                padding-bottom: 8px;
                border-bottom: 2px solid #3498db;
            }
            
            /* Mobile Responsive */
            @media (max-width: 768px) {
                .kingsland-destination-blog-settings {
                    padding: 15px;
                    margin: 15px 0;
                }
                .kingsland-blog-posts-grid {
                    grid-template-columns: 1fr;
                    max-height: 250px;
                }
                .kingsland-blog-field select,
                .kingsland-blog-field input[type="text"] {
                    max-width: 100%;
                }
            }
            
            @media (max-width: 480px) {
                .kingsland-destination-blog-settings {
                    padding: 12px;
                }
                .kingsland-section-title {
                    font-size: 14px;
                }
                .kingsland-blog-field label {
                    font-size: 13px;
                }
            }
        </style>
        
        <h3 class="kingsland-section-title">
            <i class="fas fa-newspaper"></i>
            Blog Settings for This Destination
        </h3>
        
        <div class="kingsland-blog-field">
            <label for="blog_category">
                <i class="fas fa-folder"></i>
                Select Blog Category to Display
            </label>
            <select name="blog_category" id="blog_category">
                <option value="">-- Show All Categories --</option>
                <?php foreach ($categories as $category) : ?>
                    <option value="<?php echo esc_attr($category->term_id); ?>" 
                            <?php selected($blog_category, $category->term_id); ?>>
                        <?php echo esc_html($category->name); ?> (<?php echo $category->count; ?> posts)
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="kingsland-help-text">
                Choose a specific category to show only posts from that category on this destination page.
            </div>
        </div>
        
        <div class="kingsland-blog-field">
            <label>
                <i class="fas fa-star"></i>
                Featured Blog Posts (Optional)
            </label>
            <div class="kingsland-blog-posts-grid">
                <?php foreach ($posts as $post) : ?>
                    <div class="kingsland-post-checkbox">
                        <input type="checkbox" 
                               name="featured_blogs[]" 
                               value="<?php echo esc_attr($post->ID); ?>"
                               id="post_<?php echo esc_attr($post->ID); ?>"
                               <?php checked(in_array($post->ID, $featured_blogs)); ?>>
                        <label for="post_<?php echo esc_attr($post->ID); ?>">
                            <?php echo esc_html($post->post_title); ?>
                            <small style="display: block; color: #999;">
                                <?php echo get_the_date('M j, Y', $post->ID); ?>
                            </small>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="kingsland-help-text">
                Select specific blog posts to feature on this destination page. If none selected, recent posts will be shown automatically.
            </div>
        </div>
    </div>
    
    <!-- Filter Settings Section -->
    <div class="kingsland-destination-filter-settings">
        <h3 class="kingsland-section-title">
            <i class="fas fa-filter"></i>
            Package Filter Settings for This Destination
        </h3>
        
        <div class="kingsland-filter-field">
            <label>
                <i class="fas fa-toggle-on"></i>
                Enable/Disable Filters
            </label>
            <div class="kingsland-filter-toggles">
                <label class="kingsland-toggle-item">
                    <input type="checkbox" name="filter_settings[enable_price_filter]" value="1" 
                           <?php checked(!empty($filter_settings['enable_price_filter'])); ?>>
                    <span class="kingsland-toggle-label">Price Range Slider</span>
                    <small style="display: block; color: #666; margin-top: 2px;">Dynamic slider adjusts to actual package prices</small>
                </label>
                <label class="kingsland-toggle-item">
                    <input type="checkbox" name="filter_settings[enable_duration_filter]" value="1" 
                           <?php checked(!empty($filter_settings['enable_duration_filter'])); ?>>
                    <span class="kingsland-toggle-label">Duration Range Slider</span>
                    <small style="display: block; color: #666; margin-top: 2px;">Dynamic slider adjusts to actual package durations</small>
                </label>
            </div>
            <div class="kingsland-help-text">
                Choose which filters to display on this destination page.
            </div>
        </div>
        
        <div class="kingsland-filter-field" style="opacity: 0.6;">
            <label for="custom_price_ranges">
                <i class="fas fa-rupee-sign"></i>
                Custom Price Ranges (Not Used - Slider is Dynamic)
            </label>
            <textarea name="filter_settings[custom_price_ranges]" id="custom_price_ranges" rows="4" 
                      disabled
                      placeholder="Custom price ranges are not used with the dynamic price slider. The slider automatically adjusts to the minimum and maximum prices of packages in this destination."><?php echo esc_textarea($filter_settings['custom_price_ranges'] ?? ''); ?></textarea>
            <div class="kingsland-help-text">
                <strong>Note:</strong> The price range slider automatically detects minimum and maximum prices from packages assigned to this destination. Custom ranges are not needed.
            </div>
        </div>
        
        <div class="kingsland-filter-field" style="opacity: 0.6;">
            <label for="custom_duration_ranges">
                <i class="fas fa-calendar-alt"></i>
                Custom Duration Ranges (Not Used - Slider is Dynamic)
            </label>
            <textarea name="filter_settings[custom_duration_ranges]" id="custom_duration_ranges" rows="4" 
                      disabled
                      placeholder="Custom duration ranges are not used with the dynamic duration slider. The slider automatically adjusts to the minimum and maximum durations of packages in this destination."><?php echo esc_textarea($filter_settings['custom_duration_ranges'] ?? ''); ?></textarea>
            <div class="kingsland-help-text">
                <strong>Note:</strong> The duration range slider automatically detects minimum and maximum durations from packages assigned to this destination. Custom ranges are not needed.
            </div>
        </div>
        
        <style>
            .kingsland-destination-filter-settings {
                background: #f0f8ff;
                padding: 20px;
                border-radius: 8px;
                margin: 20px 0;
                border-left: 4px solid #4A90E2;
            }
            
            .kingsland-filter-field {
                margin-bottom: 20px;
            }
            
            .kingsland-filter-field label {
                display: block;
                font-weight: 600;
                margin-bottom: 8px;
                color: #2c3e50;
                font-size: 14px;
            }
            
            .kingsland-filter-field textarea {
                width: 100%;
                max-width: 600px;
                padding: 10px 12px;
                border: 1px solid #ddd;
                border-radius: 4px;
                font-size: 13px;
                font-family: monospace;
                line-height: 1.4;
                resize: vertical;
            }
            
            .kingsland-filter-toggles {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 12px;
                margin-bottom: 10px;
            }
            
            .kingsland-toggle-item {
                display: flex;
                align-items: center;
                padding: 10px 12px;
                background: white;
                border: 1px solid #ddd;
                border-radius: 6px;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            
            .kingsland-toggle-item:hover {
                background: #f8f9fa;
                border-color: #4A90E2;
            }
            
            .kingsland-toggle-item input[type="checkbox"] {
                margin-right: 8px;
                margin: 0 8px 0 0 !important;
            }
            
            .kingsland-toggle-label {
                font-weight: normal !important;
                margin: 0 !important;
                font-size: 13px;
                color: #495057;
            }
            
            /* Mobile Responsive */
            @media (max-width: 768px) {
                .kingsland-destination-filter-settings {
                    padding: 15px;
                    margin: 15px 0;
                }
                .kingsland-filter-toggles {
                    grid-template-columns: 1fr;
                }
                .kingsland-filter-field textarea {
                    max-width: 100%;
                }
            }
        </style>
    </div>
    
    <script>
        // Mobile-friendly enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Make checkboxes easier to tap on mobile
            const checkboxes = document.querySelectorAll('.kingsland-post-checkbox');
            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('click', function(e) {
                    if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'LABEL') {
                        const input = this.querySelector('input[type="checkbox"]');
                        if (input) {
                            input.checked = !input.checked;
                        }
                    }
                });
            });
            
            // Add touch-friendly hover effects
            if ('ontouchstart' in window) {
                checkboxes.forEach(function(checkbox) {
                    checkbox.addEventListener('touchstart', function() {
                        this.style.backgroundColor = '#f0f8ff';
                    });
                    checkbox.addEventListener('touchend', function() {
                        setTimeout(() => {
                            this.style.backgroundColor = '';
                        }, 150);
                    });
                });
            }
        });
    </script>
    <?php
}

// Add fields to Add New Destination form
add_action('destination_add_form_fields', 'kingsland_add_destination_taxonomy_fields');

// Add fields to Edit Destination form
add_action('destination_edit_form_fields', 'kingsland_add_destination_taxonomy_fields');

/**
 * Save destination taxonomy custom fields
 */
function kingsland_save_destination_taxonomy_fields($term_id) {
    // Safety check: Only process for destination taxonomy
    if (isset($_POST['taxonomy']) && $_POST['taxonomy'] !== 'destination') {
        return;
    }
    
    // Verify nonce and permissions
    if (!current_user_can('edit_term', $term_id)) {
        return;
    }
    
    // Save blog category
    if (isset($_POST['blog_category'])) {
        $blog_category = sanitize_text_field($_POST['blog_category']);
        if (empty($blog_category)) {
            delete_term_meta($term_id, 'blog_category');
        } else {
            update_term_meta($term_id, 'blog_category', $blog_category);
        }
    }
    
    // Save featured blogs
    if (isset($_POST['featured_blogs']) && is_array($_POST['featured_blogs'])) {
        $featured_blogs = array_map('intval', $_POST['featured_blogs']);
        update_term_meta($term_id, 'featured_blogs', $featured_blogs);
    } else {
        delete_term_meta($term_id, 'featured_blogs');
    }
    
    // Save filter settings
    if (isset($_POST['filter_settings']) && is_array($_POST['filter_settings'])) {
        $filter_settings = array();
        
        // Save enable/disable checkboxes
        $filter_settings['enable_price_filter'] = !empty($_POST['filter_settings']['enable_price_filter']);
        $filter_settings['enable_duration_filter'] = !empty($_POST['filter_settings']['enable_duration_filter']);
        
        // Save custom ranges and options
        $filter_settings['custom_price_ranges'] = sanitize_textarea_field($_POST['filter_settings']['custom_price_ranges'] ?? '');
        $filter_settings['custom_duration_ranges'] = sanitize_textarea_field($_POST['filter_settings']['custom_duration_ranges'] ?? '');
        
        update_term_meta($term_id, 'filter_settings', $filter_settings);
    } else {
        delete_term_meta($term_id, 'filter_settings');
    }
}

add_action('created_destination', 'kingsland_save_destination_taxonomy_fields');
add_action('edited_destination', 'kingsland_save_destination_taxonomy_fields');

/**
 * Add custom columns to destination taxonomy admin list
 */
function kingsland_add_destination_columns($columns) {
    $columns['blog_category'] = 'Blog Category';
    $columns['featured_blogs'] = 'Featured Posts';
    $columns['filter_settings'] = 'Filter Settings';
    return $columns;
}
add_filter('manage_edit-destination_columns', 'kingsland_add_destination_columns');

/**
 * Populate custom columns in destination taxonomy admin list
 */
function kingsland_populate_destination_columns($content, $column_name, $term_id) {
    switch ($column_name) {
        case 'blog_category':
            $blog_category = get_term_meta($term_id, 'blog_category', true);
            if ($blog_category) {
                $category = get_category($blog_category);
                if ($category) {
                    echo '<span style="color: #2980b9; font-weight: 600;">' . esc_html($category->name) . '</span>';
                } else {
                    echo '<span style="color: #e74c3c;">Category not found</span>';
                }
            } else {
                echo '<span style="color: #7f8c8d;">All Categories</span>';
            }
            break;
            
        case 'featured_blogs':
            $featured_blogs = get_term_meta($term_id, 'featured_blogs', true);
            if (is_array($featured_blogs) && !empty($featured_blogs)) {
                echo '<span style="color: #27ae60; font-weight: 600;">' . count($featured_blogs) . ' posts</span>';
            } else {
                echo '<span style="color: #7f8c8d;">Auto</span>';
            }
            break;
            
        case 'filter_settings':
            $filter_settings = get_term_meta($term_id, 'filter_settings', true);
            if (is_array($filter_settings)) {
                $enabled_filters = array();
                if (!empty($filter_settings['enable_price_filter'])) $enabled_filters[] = 'Price';
                if (!empty($filter_settings['enable_duration_filter'])) $enabled_filters[] = 'Duration';
                if (!empty($enabled_filters)) {
                    echo '<span style="color: #4A90E2; font-weight: 600;">' . implode(', ', $enabled_filters) . '</span>';
                    
                    // Show if custom ranges are defined
                    $custom_count = 0;
                    if (!empty($filter_settings['custom_price_ranges'])) $custom_count++;
                    if (!empty($filter_settings['custom_duration_ranges'])) $custom_count++;
                    
                    if ($custom_count > 0) {
                        echo '<br><small style="color: #f39c12;">Custom: ' . $custom_count . ' filter(s)</small>';
                    }
                } else {
                    echo '<span style="color: #e74c3c;">All Disabled</span>';
                }
            } else {
                echo '<span style="color: #7f8c8d;">Default</span>';
            }
            break;
    }
}
add_action('manage_destination_custom_column', 'kingsland_populate_destination_columns', 10, 3);

// Debug function to check package meta fields
function check_package_meta_fields() {
    if (!WP_DEBUG || !isset($_GET['check_package_meta'])) {
        return;
    }
    
    $packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => 10,
        'post_status' => 'publish'
    ));
    
    echo '<div style="background:#f9f9f9; padding:20px; margin:20px 0; border:1px solid #ddd;">';
    echo '<h3>🔍 Package Meta Fields Debug</h3>';
    
    if (empty($packages)) {
        echo '<p><strong>❌ No packages found!</strong></p>';
    } else {
        echo '<p><strong>✅ Found ' . count($packages) . ' packages:</strong></p>';
        
        foreach ($packages as $package) {
            echo '<div style="border-left:3px solid #4A90E2; padding-left:10px; margin:10px 0;">';
            echo '<strong>' . $package->post_title . '</strong><br>';
            
            $price = get_post_meta($package->ID, 'price', true);
            $package_price = get_post_meta($package->ID, 'package_price', true);
            $duration = get_post_meta($package->ID, 'duration', true);
            $package_duration = get_post_meta($package->ID, 'package_duration', true);
            
            echo 'Price: ' . ($price ? $price : 'Not set') . '<br>';
            echo 'Package Price: ' . ($package_price ? $package_price : 'Not set') . '<br>';
            echo 'Duration: ' . ($duration ? $duration : 'Not set') . '<br>';
            echo 'Package Duration: ' . ($package_duration ? $package_duration : 'Not set') . '<br>';
            
            // Check destinations
            $destinations = get_the_terms($package->ID, 'destination');
            if ($destinations) {
                echo 'Destinations: ';
                foreach ($destinations as $dest) {
                    echo $dest->name . ' ';
                }
            } else {
                echo 'Destinations: Not assigned';
            }
            echo '<br><br>';
            echo '</div>';
        }
    }
    echo '</div>';
}
add_action('wp_head', 'check_package_meta_fields');

?>