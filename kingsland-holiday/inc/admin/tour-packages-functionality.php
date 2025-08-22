<?php
// Policies Meta Box
function kingsland_theme_tour_package_policies_callback($post) {
    $show_policies = get_post_meta($post->ID, 'show_policies', true);
    if ($show_policies === '') { $show_policies = '1'; }
    $package_policy = get_post_meta($post->ID, 'package_policy', true);
    $payment_policy = get_post_meta($post->ID, 'payment_policy', true);

    $package_policy = kingsland_safe_to_string($package_policy);
    $payment_policy = kingsland_safe_to_string($payment_policy);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="show_policies"><?php _e('Show Policies Section', 'kingsland-holiday'); ?></label></th>
            <td>
                <label>
                    <input type="checkbox" id="show_policies" name="show_policies" value="1" <?php checked($show_policies, '1'); ?> />
                    <?php _e('Display the Policies section on the package page', 'kingsland-holiday'); ?>
                </label>
            </td>
        </tr>
        <tr>
            <th><label for="package_policy"><?php _e('Package Policy', 'kingsland-holiday'); ?></label></th>
            <td>
                <?php
                $pp_settings = array(
                    'textarea_name' => 'package_policy',
                    'editor_height' => 220,
                    'media_buttons' => false,
                    'teeny' => true,
                    'quicktags' => true,
                );
                wp_editor($package_policy, 'package_policy_editor', $pp_settings);
                ?>
                <small><?php _e('You can paste a table here. Tables will render on the client side.', 'kingsland-holiday'); ?></small>
            </td>
        </tr>
        <tr>
            <th><label for="payment_policy"><?php _e('Payment Policy', 'kingsland-holiday'); ?></label></th>
            <td>
                <?php
                $pay_settings = array(
                    'textarea_name' => 'payment_policy',
                    'editor_height' => 220,
                    'media_buttons' => false,
                    'teeny' => true,
                    'quicktags' => true,
                );
                wp_editor($payment_policy, 'payment_policy_editor', $pay_settings);
                ?>
                <small><?php _e('Paste tables or write text. Basic formatting is supported.', 'kingsland-holiday'); ?></small>
            </td>
        </tr>
    </table>
    <?php
}

// Age Limits Meta Box (repeater-like simple UI)
function kingsland_theme_tour_package_age_limits_callback($post) {
    $show_age_limits = get_post_meta($post->ID, 'show_age_limits', true);
    if ($show_age_limits === '') { $show_age_limits = '1'; }
    $age_limits = get_post_meta($post->ID, 'age_limits', true);
    if (!is_array($age_limits)) { $age_limits = array(); }

    wp_nonce_field('kingsland_age_limits_nonce', 'kingsland_age_limits_nonce');
    ?>
    <style>
        .kings-age-items { display:flex; flex-wrap:wrap; gap:12px; }
        .kings-age-item { background:#fff; border:1px solid #e5e7eb; border-radius:8px; padding:12px; width:calc(33.333% - 8px); min-width:260px; }
        .kings-age-item .row { display:flex; gap:8px; margin-bottom:8px; }
        .kings-age-item .row input { width:100%; }
        .kings-age-actions { margin-top:10px; }
    </style>
    <p>
        <label>
            <input type="checkbox" name="show_age_limits" value="1" <?php checked($show_age_limits, '1'); ?>>
            <?php _e('Display Age Limit section on client side', 'kingsland-holiday'); ?>
        </label>
    </p>
    <div class="kings-age-items" id="kings-age-items">
        <?php if (!empty($age_limits)) : foreach ($age_limits as $i => $item) :
            $title = isset($item['title']) ? $item['title'] : '';
            $subtitle = isset($item['subtitle']) ? $item['subtitle'] : '';
            $range = isset($item['range']) ? $item['range'] : '';
        ?>
        <div class="kings-age-item" data-index="<?php echo esc_attr($i); ?>">
            <div class="row">
                <input type="text" name="age_limits[<?php echo esc_attr($i); ?>][title]" value="<?php echo esc_attr($title); ?>" placeholder="Backpacking Trips" />
            </div>
            <div class="row">
                <input type="text" name="age_limits[<?php echo esc_attr($i); ?>][subtitle]" value="<?php echo esc_attr($subtitle); ?>" placeholder="Trips / Getaways / Treks" />
            </div>
            <div class="row">
                <input type="text" name="age_limits[<?php echo esc_attr($i); ?>][range]" value="<?php echo esc_attr($range); ?>" placeholder="18–40 or No Limit" />
            </div>
            <div class="kings-age-actions">
                <button type="button" class="button remove-age-item"><?php _e('Remove', 'kingsland-holiday'); ?></button>
            </div>
        </div>
        <?php endforeach; endif; ?>
    </div>
    <p><button type="button" class="button button-primary" id="add-age-item"><?php _e('Add Age Tile', 'kingsland-holiday'); ?></button></p>
    <script>
    (function(){
        const container = document.getElementById('kings-age-items');
        const addBtn = document.getElementById('add-age-item');
        let idx = <?php echo count($age_limits); ?>;
        function itemHtml(i){
            return '<div class="kings-age-item" data-index="'+i+'">\
                <div class="row">\
                    <input type="text" name="age_limits['+i+'][title]" placeholder="Backpacking Trips" />\
                </div>\
                <div class="row">\
                    <input type="text" name="age_limits['+i+'][subtitle]" placeholder="Trips / Getaways / Treks" />\
                </div>\
                <div class="row">\
                    <input type="text" name="age_limits['+i+'][range]" placeholder="18–40 or No Limit" />\
                </div>\
                <div class="kings-age-actions">\
                    <button type="button" class="button remove-age-item"><?php _e('Remove', 'kingsland-holiday'); ?></button>\
                </div>\
            </div>';
        }
        if(addBtn){
            addBtn.addEventListener('click', function(){
                container.insertAdjacentHTML('beforeend', itemHtml(idx++));
            });
        }
        container.addEventListener('click', function(e){
            if(e.target && e.target.classList.contains('remove-age-item')){
                e.preventDefault();
                const wrap = e.target.closest('.kings-age-item');
                if(wrap) wrap.remove();
            }
        });
    })();
    </script>
    <?php
}
/**
 * Tour Packages Functionality - CLEANED & ENHANCED
 * Enhanced admin functionality for Tour Packages CPT with multi-image gallery
 * 
 * @package Kingsland_Holiday
 * @version 2.2.0 - Plugin Compatibility Enhanced
 * @author Jitendra Ghodela
 */

if (!defined('ABSPATH')) {
    exit;
}

// Prevent double loading
if (defined('KINGSLAND_TOUR_FUNCTIONALITY_LOADED')) {
    return;
}
define('KINGSLAND_TOUR_FUNCTIONALITY_LOADED', true);

/**
 * HELPER FUNCTIONS FOR TYPE SAFETY
 * These functions prevent "Array to string conversion" errors
 */

/**
 * Safely convert array to string with proper handling of serialized data
 */
function kingsland_safe_array_to_string($value) {
    // Handle null/empty values
    if (empty($value)) {
        return '';
    }
    
    // If it's already a string, check if it's serialized
    if (is_string($value)) {
        // Check if it's serialized data
        if (strlen($value) > 0 && (strpos($value, 'a:') === 0 || strpos($value, 's:') === 0)) {
            $unserialized = maybe_unserialize($value);
            if (is_array($unserialized)) {
                return implode("\n", array_filter(array_map('trim', $unserialized)));
            }
        }
        return $value;
    }
    
    // If it's an array, convert to string
    if (is_array($value)) {
        return implode("\n", array_filter(array_map('trim', $value)));
    }
    
    // For other types, convert to string
    return (string)$value;
}

/**
 * Safely convert any value to string
 */
function kingsland_safe_to_string($value) {
    if (is_array($value)) {
        return kingsland_safe_array_to_string($value);
    }
    if (is_object($value)) {
        return '';
    }
    if (is_null($value)) {
        return '';
    }
    return (string)$value;
}

// Plugin Compatibility Check - Prevent conflicts with kingsland-tour-packages plugin
function kingsland_is_plugin_active() {
    // Check if is_plugin_active function is available
    if (!function_exists('is_plugin_active')) {
        include_once(ABSPATH . 'wp-admin/includes/plugin.php');
    }
    
    // Check if the plugin is active first
    if (function_exists('is_plugin_active') && is_plugin_active('kingsland-tour-packages/kingsland-tour-packages.php')) {
        return true;
    }
    
    // Check if plugin functions already exist (most reliable for late loading)
    if (function_exists('kingsland_register_settings') || 
        function_exists('kingsland_get_whatsapp_number') ||
        function_exists('kingsland_render_settings_page') ||
        class_exists('Kingsland_Tour_Packages_Plugin')) {
        return true;
    }
    
    // Check if plugin directory exists and is active
    if (defined('WP_PLUGIN_DIR') && file_exists(WP_PLUGIN_DIR . '/kingsland-tour-packages/kingsland-tour-packages.php')) {
        // Get active plugins
        $active_plugins = get_option('active_plugins', array());
        if (is_array($active_plugins) && in_array('kingsland-tour-packages/kingsland-tour-packages.php', $active_plugins)) {
            return true;
        }
    }
    
    return false;
}

// Use init hook to ensure proper loading order
function kingsland_load_theme_functionality() {
    // Double-check for plugin at init time
    if (kingsland_is_plugin_active()) {
        // Log that we're deferring to the plugin
        error_log('🔌 KINGSLAND: Plugin detected - theme functionality will defer to plugin');
        
        // Only load essential meta boxes for the theme
        add_action('add_meta_boxes', 'kingsland_theme_add_essential_meta_boxes');
        
        if (!function_exists('kingsland_theme_add_essential_meta_boxes')) {
            function kingsland_theme_add_essential_meta_boxes() {
                // Only add theme-specific meta boxes that don't conflict
                add_meta_box(
                    'tour_package_offers',
                    __('Package Offers & Promotional Banners', 'kingsland-holiday'),
                    'kingsland_theme_tour_package_offers_callback',
                    'tour_package',
                    'normal',
                    'default'
                );

                // Blogs section meta box (works even when plugin is active)
                add_meta_box(
                    'tour_package_blogs',
                    __('Blogs Section', 'kingsland-holiday'),
                    'kingsland_theme_tour_package_blogs_callback',
                    'tour_package',
                    'normal',
                    'default'
                );
            }
        }
        
        // Include only the offers callback function
        if (!function_exists('kingsland_theme_tour_package_offers_callback')) {
            function kingsland_theme_tour_package_offers_callback($post) {
                wp_nonce_field('kingsland_tour_package_offers', 'kingsland_tour_package_offers_nonce');
                
                // Get existing values
                $offer_banner_img = get_post_meta($post->ID, 'offer_banner_img', true);
                $package_offers = get_post_meta($post->ID, 'package_offers', true);
                if (!is_array($package_offers)) {
                    $package_offers = array();
                }
                
                // Include the full offers interface here
                include_once(get_template_directory() . '/template-parts/admin/package-offers-meta-box.php');
            }
        }
        
        // Add save functionality for offers only
        if (!function_exists('kingsland_theme_save_package_offers')) {
            function kingsland_theme_save_package_offers($post_id) {
                // Verify nonce
                if (!isset($_POST['kingsland_tour_package_offers_nonce']) || 
                    !wp_verify_nonce($_POST['kingsland_tour_package_offers_nonce'], 'kingsland_tour_package_offers')) {
                    return;
                }

                if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
                    return;
                }

                if (!current_user_can('edit_post', $post_id)) {
                    return;
                }

                // Only handle offers data
                if (get_post_type($post_id) !== 'tour_package') {
                    return;
                }

                // Save offer banner image
                if (isset($_POST['offer_banner_img'])) {
                    $offer_banner_img = esc_url_raw($_POST['offer_banner_img']);
                    if (!empty($offer_banner_img)) {
                        update_post_meta($post_id, 'offer_banner_img', $offer_banner_img);
                    } else {
                        delete_post_meta($post_id, 'offer_banner_img');
                    }
                }
                
                // Save package offers
                if (isset($_POST['package_offers']) && is_array($_POST['package_offers'])) {
                    $package_offers = array();
                    
                    foreach ($_POST['package_offers'] as $offer_data) {
                        if (is_array($offer_data) && !empty($offer_data['title'])) {
                            $cleaned_offer = array(
                                'title' => sanitize_text_field($offer_data['title']),
                                'description' => sanitize_textarea_field($offer_data['description']),
                                'discount' => intval($offer_data['discount']),
                                'type' => sanitize_text_field($offer_data['type']),
                                'valid_from' => sanitize_text_field($offer_data['valid_from']),
                                'valid_until' => sanitize_text_field($offer_data['valid_until']),
                                'active' => isset($offer_data['active']) ? '1' : '0'
                            );
                            $package_offers[] = $cleaned_offer;
                        }
                    }
                    
                    if (!empty($package_offers)) {
                        update_post_meta($post_id, 'package_offers', $package_offers);
                    } else {
                        delete_post_meta($post_id, 'package_offers');
                    }
                } else {
                    delete_post_meta($post_id, 'package_offers');
                }
            }
            add_action('save_post', 'kingsland_theme_save_package_offers');
        }

        // Always add a save handler for Blogs meta
        if (!function_exists('kingsland_theme_save_package_blogs')) {
            function kingsland_theme_save_package_blogs($post_id) {
                if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
                if (!current_user_can('edit_post', $post_id)) return;

                // Checkbox
                $show_blogs = isset($_POST['show_blogs_section']) ? '1' : '0';
                update_post_meta($post_id, 'show_blogs_section', $show_blogs);

                // Title
                if (isset($_POST['package_blogs_title'])) {
                    update_post_meta($post_id, 'package_blogs_title', sanitize_text_field($_POST['package_blogs_title']));
                }

                // Selected post IDs
                if (isset($_POST['package_selected_blog_ids'])) {
                    $raw = sanitize_text_field($_POST['package_selected_blog_ids']);
                    $ids = array_filter(array_map('intval', preg_split('/[\s,]+/', $raw)));
                    update_post_meta($post_id, 'package_selected_blog_ids', $ids);
                }

                // Categories (single or multiple)
                $mode = isset($_POST['package_blog_cat_mode']) ? sanitize_text_field($_POST['package_blog_cat_mode']) : 'multiple';
                update_post_meta($post_id, 'package_blog_cat_mode', in_array($mode, ['single','multiple']) ? $mode : 'multiple');

                $cats = array();
                if ($mode === 'single') {
                    $single = isset($_POST['package_blog_categories_single']) ? absint($_POST['package_blog_categories_single']) : 0;
                    if ($single > 0) { $cats = array($single); }
                } else {
                    if (isset($_POST['package_blog_categories'])) {
                        $cats = array_map('absint', (array) $_POST['package_blog_categories']);
                    }
                }
                if (!empty($cats)) {
                    update_post_meta($post_id, 'package_blog_categories', $cats);
                } else {
                    delete_post_meta($post_id, 'package_blog_categories');
                }

                // Count
                if (isset($_POST['package_blogs_count'])) {
                    update_post_meta($post_id, 'package_blogs_count', intval($_POST['package_blogs_count']));
                }

                // View all URL
                if (isset($_POST['package_blogs_view_all'])) {
                    update_post_meta($post_id, 'package_blogs_view_all', esc_url_raw($_POST['package_blogs_view_all']));
                }
            }
            add_action('save_post', 'kingsland_theme_save_package_blogs');
        }
        
        // Exit early - plugin handles everything else
        return;
    }
    
    // If we get here, plugin is NOT active, so load full theme functionality
    kingsland_load_full_theme_functionality();
}
add_action('init', 'kingsland_load_theme_functionality', 15); // Load after plugins

// Function to load full theme functionality when plugin is not active
function kingsland_load_full_theme_functionality() {
    // Register the custom post type and all the hooks
    add_action('init', 'kingsland_theme_register_tour_packages');
    add_action('add_meta_boxes', 'kingsland_theme_add_tour_package_meta_boxes');
    add_action('save_post', 'kingsland_theme_save_tour_package_meta');
    add_filter('use_block_editor_for_post', 'kingsland_use_classic_editor_for_tour_packages', 10, 2);
    add_filter('use_block_editor_for_post_type', 'kingsland_disable_gutenberg_for_tour_packages', 10, 2);
}

// All the theme functions declared at global scope
// Register custom post type and taxonomies
function kingsland_theme_register_tour_packages() {
    // Only register if the plugin is not active
    if (post_type_exists('tour_package')) {
        return; // Plugin is active, don't register again
    }
    
    // Tour Package Post Type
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
            'not_found_in_trash' => __('No tour packages found in trash', 'kingsland-holiday'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'menu_icon' => 'dashicons-palmtree',
        'rewrite' => array('slug' => 'packages'),
        'show_in_rest' => true,
        'show_in_menu' => 'kingsland-control', // Integrate with Kingsland Control menu
        'menu_position' => 20,
    ));

    // Destination Taxonomy
    register_taxonomy('destination', 'tour_package', array(
        'labels' => array(
            'name' => __('Destinations', 'kingsland-holiday'),
            'singular_name' => __('Destination', 'kingsland-holiday'),
            'add_new_item' => __('Add New Destination', 'kingsland-holiday'),
            'edit_item' => __('Edit Destination', 'kingsland-holiday'),
        ),
        'public' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'destination'),
    ));

    // Tour Category Taxonomy
    register_taxonomy('tour_category', 'tour_package', array(
        'labels' => array(
            'name' => __('Tour Categories', 'kingsland-holiday'),
            'singular_name' => __('Tour Category', 'kingsland-holiday'),
            'add_new_item' => __('Add New Category', 'kingsland-holiday'),
            'edit_item' => __('Edit Category', 'kingsland-holiday'),
        ),
        'public' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'tour-categories'),
    ));
}
add_action('init', 'kingsland_theme_register_tour_packages');

// Add meta boxes for tour packages
function kingsland_theme_add_tour_package_meta_boxes() {
    // Debug logging
    error_log('🔧 KINGSLAND DEBUG: Meta boxes function called for post type: ' . get_post_type());
    
    // Only add meta boxes if we're managing tour packages in the theme
    if (!post_type_exists('tour_package')) {
        error_log('❌ KINGSLAND DEBUG: tour_package post type does not exist');
        return;
    }
    
    error_log('✅ KINGSLAND DEBUG: Adding meta boxes for tour_package');
    
    // Main Package Details
    add_meta_box(
        'tour_package_basic_details',
        __('Basic Package Information', 'kingsland-holiday'),
        'kingsland_theme_tour_package_basic_details_callback',
        'tour_package',
        'normal',
        'high'
    );

    // Pricing Information
    add_meta_box(
        'tour_package_pricing',
        __('Pricing & Deals', 'kingsland-holiday'),
        'kingsland_theme_tour_package_pricing_callback',
        'tour_package',
        'side',
        'high'
    );

    // Advanced Package Details
    add_meta_box(
        'tour_package_advanced_details',
        __('Advanced Package Details', 'kingsland-holiday'),
        'kingsland_theme_tour_package_advanced_details_callback',
        'tour_package',
        'normal',
        'default'
    );

    // Policies Section
    add_meta_box(
        'tour_package_policies',
        __('Policies Section', 'kingsland-holiday'),
        'kingsland_theme_tour_package_policies_callback',
        'tour_package',
        'normal',
        'high'
    );

    // Ensure Blogs meta box is registered in full theme mode too
    if (!function_exists('kingsland_theme_tour_package_blogs_callback')) {
        function kingsland_theme_tour_package_blogs_callback($post) {
            $show = get_post_meta($post->ID, 'show_blogs_section', true);
            if ($show === '') { $show = '1'; }
            $title = get_post_meta($post->ID, 'package_blogs_title', true);
            if ($title === '') { $title = 'Our Blogs'; }
    $selected = (array) get_post_meta($post->ID, 'package_selected_blog_ids', true);
    $cats = (array) get_post_meta($post->ID, 'package_blog_categories', true);
    $cat_mode = get_post_meta($post->ID, 'package_blog_cat_mode', true);
    if ($cat_mode === '') { $cat_mode = 'multiple'; }
            $count = intval(get_post_meta($post->ID, 'package_blogs_count', true));
            if ($count <= 0) { $count = 4; }
            $view_all = get_post_meta($post->ID, 'package_blogs_view_all', true);

            $all_cats = get_categories(array('hide_empty' => false));
            ?>
            <table class="form-table">
                <tr>
                    <th><?php _e('Show Blogs Section', 'kingsland-holiday'); ?></th>
                    <td><label><input type="checkbox" name="show_blogs_section" value="1" <?php checked($show, '1'); ?>/> <?php _e('Display on package page', 'kingsland-holiday'); ?></label></td>
                </tr>
                <tr>
                    <th><?php _e('Section Title', 'kingsland-holiday'); ?></th>
                    <td><input type="text" class="regular-text" name="package_blogs_title" value="<?php echo esc_attr($title); ?>"/></td>
                </tr>
                <tr>
                    <th><?php _e('Selected Blog IDs', 'kingsland-holiday'); ?></th>
                    <td>
                        <input type="text" class="regular-text" name="package_selected_blog_ids" value="<?php echo esc_attr(implode(',', array_map('intval', $selected))); ?>"/>
                        <p class="description"><?php _e('Comma separated post IDs. These will appear first in the same order.', 'kingsland-holiday'); ?></p>
                    </td>
                </tr>
        <tr>
            <th><?php _e('Categories to include', 'kingsland-holiday'); ?></th>
            <td>
                <fieldset>
                    <label style="display:inline-block; margin-right:16px;">
                        <input type="radio" name="package_blog_cat_mode" value="single" <?php checked($cat_mode, 'single'); ?> /> <?php _e('Single category', 'kingsland-holiday'); ?>
                    </label>
                    <label style="display:inline-block;">
                        <input type="radio" name="package_blog_cat_mode" value="multiple" <?php checked($cat_mode, 'multiple'); ?> /> <?php _e('Multiple categories', 'kingsland-holiday'); ?>
                    </label>
                </fieldset>
                <div style="margin-top:10px;">
                    <select name="package_blog_categories_single" style="min-width:260px;" <?php echo ($cat_mode==='single') ? '' : 'disabled'; ?>>
                        <option value="">— Select category —</option>
                        <?php foreach ($all_cats as $c): ?>
                            <option value="<?php echo esc_attr($c->term_id); ?>" <?php selected($cat_mode==='single' && in_array($c->term_id, $cats)); ?>><?php echo esc_html($c->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="margin-top:10px;">
                    <select name="package_blog_categories[]" multiple style="min-width:260px; height: 140px;" <?php echo ($cat_mode==='multiple') ? '' : 'disabled'; ?>>
                        <?php foreach ($all_cats as $c): ?>
                            <option value="<?php echo esc_attr($c->term_id); ?>" <?php selected(in_array($c->term_id, $cats)); ?>><?php echo esc_html($c->name); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <p class="description" style="margin-top:8px;"><?php _e('Pick one or many categories. Selected posts (by ID) are prioritized first.', 'kingsland-holiday'); ?></p>
            </td>
        </tr>
                <tr>
                    <th><?php _e('Total posts to show', 'kingsland-holiday'); ?></th>
                    <td><input type="number" name="package_blogs_count" value="<?php echo esc_attr($count); ?>" min="1" max="8"/></td>
                </tr>
                <tr>
                    <th><?php _e('View All URL', 'kingsland-holiday'); ?></th>
                    <td><input type="url" class="regular-text" name="package_blogs_view_all" value="<?php echo esc_url($view_all); ?>"/></td>
                </tr>
            </table>
            <script>
                (function(){
                    const single = document.querySelector('select[name="package_blog_categories_single"]');
                    const multi = document.querySelector('select[name="package_blog_categories[]"]');
                    const radios = document.querySelectorAll('input[name="package_blog_cat_mode"]');
                    function applyState(){
                        const mode = document.querySelector('input[name="package_blog_cat_mode"]:checked').value;
                        if(mode === 'single'){
                            single.removeAttribute('disabled');
                            multi.setAttribute('disabled','disabled');
                        } else {
                            multi.removeAttribute('disabled');
                            single.setAttribute('disabled','disabled');
                        }
                    }
                    radios.forEach(r => r.addEventListener('change', applyState));
                    applyState();
                })();
            </script>
            <?php
        }
    }

    // Age Limit (Trip Wise)
    add_meta_box(
        'tour_package_age_limits',
        __('Age Limit (Trip Wise)', 'kingsland-holiday'),
        'kingsland_theme_tour_package_age_limits_callback',
        'tour_package',
        'normal',
        'high'
    );

    // Gallery & Media
    add_meta_box(
        'tour_package_media',
        __('Gallery & Media', 'kingsland-holiday'),
        'kingsland_theme_tour_package_media_callback',
        'tour_package',
        'normal',
        'default'
    );

    // SEO & Additional Info
    add_meta_box(
        'tour_package_seo',
        __('SEO & Additional Information', 'kingsland-holiday'),
        'kingsland_theme_tour_package_seo_callback',
        'tour_package',
        'normal',
        'default'
    );

    // Package Icons
    add_meta_box(
        'tour_package_icons',
        __('Package Icons', 'kingsland-holiday'),
        'kingsland_theme_tour_package_icons_callback',
        'tour_package',
        'side',
        'default'
    );

    // Destination Relationship
    add_meta_box(
        'tour_package_destinations',
        __('Destination Relationships', 'kingsland-holiday'),
        'kingsland_theme_tour_package_destinations_callback',
        'tour_package',
        'side',
        'high'
    );

    // FAQ Management
    add_meta_box(
        'tour_package_faqs',
        __('FAQ Section', 'kingsland-holiday'),
        'kingsland_theme_tour_package_faqs_callback',
        'tour_package',
        'normal',
        'default'
    );

    // Hotel Management
    add_meta_box(
        'tour_package_hotels',
        __('Hotel Management', 'kingsland-holiday'),
        'kingsland_theme_tour_package_hotels_callback',
        'tour_package',
        'normal',
        'default'
    );

    // Package Offers & Banners
    add_meta_box(
        'tour_package_offers',
        __('Package Offers & Promotional Banners', 'kingsland-holiday'),
        'kingsland_theme_tour_package_offers_callback',
        'tour_package',
        'normal',
        'default'
    );

    // Blogs Section (after reviews)
    add_meta_box(
        'tour_package_blogs',
        __('Blogs Section', 'kingsland-holiday'),
        'kingsland_theme_tour_package_blogs_callback',
        'tour_package',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'kingsland_theme_add_tour_package_meta_boxes');

// Add a custom Screen Options checkbox to control frontend display of Policies
add_filter('screen_settings', 'kingsland_add_policies_screen_option', 10, 2);
function kingsland_add_policies_screen_option($settings, $screen) {
    if (!isset($screen->id)) {
        return $settings;
    }
    // Only on the Tour Package edit screen
    if ($screen->id !== 'tour_package') {
        return $settings;
    }

    $post_id = 0;
    if (isset($_GET['post'])) {
        $post_id = intval($_GET['post']);
    } elseif (isset($_POST['post_ID'])) {
        $post_id = intval($_POST['post_ID']);
    }

    $checked = '';
    if ($post_id) {
        $val = get_post_meta($post_id, 'show_policies', true);
        if ($val === '' || $val === '1') {
            $checked = 'checked="checked"';
        }
    }

    ob_start();
    ?>
    <div class="kingsland-screen-option">
        <label>
            <input type="checkbox" id="kingsland_show_policies_screen" <?php echo $checked; ?> />
            <?php _e('Display Policies on client side', 'kingsland-holiday'); ?>
        </label>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const screenCb = document.getElementById('kingsland_show_policies_screen');
        if (!screenCb) return;
        // Try to sync from the metabox checkbox if it exists
        const metaCb = document.getElementById('show_policies');
        if (metaCb && metaCb.type === 'checkbox') {
            screenCb.checked = metaCb.checked;
        }
        function ensureHiddenField() {
            let field = document.getElementById('show_policies');
            if (!field) {
                field = document.createElement('input');
                field.type = 'hidden';
                field.id = 'show_policies';
                field.name = 'show_policies';
                const form = document.getElementById('post');
                if (form) form.appendChild(field);
            }
            return field;
        }
        screenCb.addEventListener('change', function() {
            const field = ensureHiddenField();
            field.value = this.checked ? '1' : '';
            if (field.type === 'checkbox') {
                field.checked = this.checked;
            }
        });
    });
    </script>
    <?php
    $settings .= ob_get_clean();
    return $settings;
}

// Basic Package Details Meta Box
function kingsland_theme_tour_package_basic_details_callback($post) {
    wp_nonce_field('kingsland_tour_package_meta', 'kingsland_tour_package_nonce');
    
    // Get existing values from theme fields first
    $duration = get_post_meta($post->ID, 'duration', true);
    $location = get_post_meta($post->ID, 'trip_location', true);
    $accommodation = get_post_meta($post->ID, 'accommodation', true);
    $activities = get_post_meta($post->ID, 'activities', true);
    $stay_info = get_post_meta($post->ID, 'stay_info', true);
    $rating = get_post_meta($post->ID, 'rating', true);
    $hotel_star = get_post_meta($post->ID, 'hotel_star', true);
    $group_size = get_post_meta($post->ID, 'group_size', true);
    $difficulty_level = get_post_meta($post->ID, 'difficulty_level', true);
    $best_time = get_post_meta($post->ID, 'best_time', true);
    $transportation = get_post_meta($post->ID, 'transportation', true);
    $meal_plan = get_post_meta($post->ID, 'meal_plan', true);
    
    // PLUGIN DATA INTEGRATION: Load plugin data if theme data is empty
    if (empty($duration)) {
        $duration = get_post_meta($post->ID, 'duration', true);
    }
    if (empty($location)) {
        $location = get_post_meta($post->ID, 'trip_location', true);
    }
    if (empty($accommodation)) {
        $accommodation = get_post_meta($post->ID, 'accommodation', true);
    }
    if (empty($activities)) {
        $activities = get_post_meta($post->ID, 'activities', true);
    }
    
    // ROBUST TYPE SAFETY: Convert all potential arrays to strings safely
    $accommodation = kingsland_safe_array_to_string($accommodation);
    $activities = kingsland_safe_array_to_string($activities);
    
    // Ensure all are strings with additional safety
    $duration = kingsland_safe_to_string($duration);
    $location = kingsland_safe_to_string($location);
    $accommodation = kingsland_safe_to_string($accommodation);
    $activities = kingsland_safe_to_string($activities);
    $stay_info = kingsland_safe_to_string($stay_info);
    $rating = kingsland_safe_to_string($rating);
    $hotel_star = kingsland_safe_to_string($hotel_star);
    $group_size = kingsland_safe_to_string($group_size);
    $difficulty_level = kingsland_safe_to_string($difficulty_level);
    $best_time = kingsland_safe_to_string($best_time);
    $transportation = kingsland_safe_to_string($transportation);
    $meal_plan = kingsland_safe_to_string($meal_plan);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="duration"><?php _e('Duration', 'kingsland-holiday'); ?></label></th>
            <td><input type="text" id="duration" name="duration" value="<?php echo esc_attr($duration); ?>" class="regular-text" placeholder="e.g., 4 Days 3 Nights" /></td>
        </tr>
        <tr>
            <th><label for="trip_location"><?php _e('Location/Destination', 'kingsland-holiday'); ?></label></th>
            <td><input type="text" id="trip_location" name="trip_location" value="<?php echo esc_attr($location); ?>" class="regular-text" placeholder="e.g., Darjeeling, West Bengal" /></td>
        </tr>
       
        
       
        <tr>
            <th><label for="hotel_star"><?php _e('Hotel Star Rating', 'kingsland-holiday'); ?></label></th>
            <td>
                <select id="hotel_star" name="hotel_star">
                    <option value="">Select Star Rating</option>
                    <option value="2" <?php selected($hotel_star, '2'); ?>>2 Star</option>
                    <option value="3" <?php selected($hotel_star, '3'); ?>>3 Star</option>
                    <option value="4" <?php selected($hotel_star, '4'); ?>>4 Star</option>
                    <option value="5" <?php selected($hotel_star, '5'); ?>>5 Star</option>
                    <option value="Heritage" <?php selected($hotel_star, 'Heritage'); ?>>Heritage</option>
                    <option value="Luxury" <?php selected($hotel_star, 'Luxury'); ?>>Luxury</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="transportation"><?php _e('Transportation', 'kingsland-holiday'); ?></label></th>
            <td>
                <select id="transportation" name="transportation">
                    <option value="">Select Transportation</option>
                    <option value="Private Car" <?php selected($transportation, 'Private Car'); ?>>Private Car</option>
                    <option value="Bus" <?php selected($transportation, 'Bus'); ?>>Bus</option>
                    <option value="Train" <?php selected($transportation, 'Train'); ?>>Train</option>
                    <option value="Flight" <?php selected($transportation, 'Flight'); ?>>Flight</option>
                    <option value="Mixed" <?php selected($transportation, 'Mixed'); ?>>Mixed</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="meal_plan"><?php _e('Meal Plan', 'kingsland-holiday'); ?></label></th>
            <td>
                <select id="meal_plan" name="meal_plan">
                    <option value="">Select Meal Plan</option>
                    <option value="Breakfast Only" <?php selected($meal_plan, 'Breakfast Only'); ?>>Breakfast Only</option>
                    <option value="Half Board" <?php selected($meal_plan, 'Half Board'); ?>>Half Board (Breakfast + Dinner)</option>
                    <option value="Full Board" <?php selected($meal_plan, 'Full Board'); ?>>Full Board (All Meals)</option>
                    <option value="All Inclusive" <?php selected($meal_plan, 'All Inclusive'); ?>>All Inclusive</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="accommodation"><?php _e('Accommodation Details', 'kingsland-holiday'); ?></label></th>
            <td><textarea id="accommodation" name="accommodation" rows="3" class="large-text" placeholder="Describe the accommodation details..."><?php echo esc_textarea($accommodation); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="activities"><?php _e('Activities & Attractions', 'kingsland-holiday'); ?></label></th>
            <td><textarea id="activities" name="activities" rows="3" class="large-text" placeholder="List main activities and attractions..."><?php echo esc_textarea($activities); ?></textarea></td>
        </tr>
    
        <tr>
            <th><label for="rating"><?php _e('Package Rating (1-5)', 'kingsland-holiday'); ?></label></th>
            <td><input type="number" id="rating" name="rating" value="<?php echo esc_attr($rating); ?>" min="1" max="5" step="0.1" placeholder="4.5" /></td>
        </tr>
    </table>
    <?php
}

function kingsland_theme_tour_package_pricing_callback($post) {
    $price = get_post_meta($post->ID, 'price', true);
    $old_price = get_post_meta($post->ID, 'old_price', true);
    $deal = get_post_meta($post->ID, 'deal', true);
    $deal_text = get_post_meta($post->ID, 'deal_text', true);
    $featured = get_post_meta($post->ID, 'featured', true);
    $best_selling = get_post_meta($post->ID, 'best_selling', true);
    ?>
    <p>
        <label for="price"><?php _e('Current Price ($)', 'kingsland-holiday'); ?></label><br>
        <input type="number" id="price" name="price" value="<?php echo esc_attr($price); ?>" step="0.01" class="widefat" />
    </p>
    <p>
        <label for="old_price"><?php _e('Old Price ($)', 'kingsland-holiday'); ?></label><br>
        <input type="number" id="old_price" name="old_price" value="<?php echo esc_attr($old_price); ?>" step="0.01" class="widefat" />
    </p>
    <p>
        <label for="deal"><?php _e('Deal Percentage (%)', 'kingsland-holiday'); ?></label><br>
        <input type="number" id="deal" name="deal" value="<?php echo esc_attr($deal); ?>" class="widefat" />
    </p>
    <p>
        <label for="deal_text"><?php _e('Deal Text', 'kingsland-holiday'); ?></label><br>
        <input type="text" id="deal_text" name="deal_text" value="<?php echo esc_attr($deal_text); ?>" class="widefat" />
    </p>
    <p>
        <label>
            <input type="checkbox" name="featured" value="1" <?php checked($featured, '1'); ?> />
            <?php _e('Featured Package', 'kingsland-holiday'); ?>
        </label>
    </p>
    <p>
        <label>
            <input type="checkbox" name="best_selling" value="1" <?php checked($best_selling, '1'); ?> />
            <?php _e('Best Selling Package', 'kingsland-holiday'); ?>
        </label>
    </p>
    <?php
}

function kingsland_theme_tour_package_media_callback($post) {
    // Add nonce field for security
    wp_nonce_field('kingsland_tour_package_meta', 'kingsland_tour_package_nonce');
    
    $gallery_ids = get_post_meta($post->ID, 'package_gallery_ids', true);
    $gallery_ids = !empty($gallery_ids) ? explode(',', $gallery_ids) : array();
    
    $slideshow_images = get_post_meta($post->ID, 'slideshow_images', true);
    $slideshow_captions = get_post_meta($post->ID, 'slideshow_captions', true);
    $video_url = get_post_meta($post->ID, 'video_url', true);
    $virtual_tour = get_post_meta($post->ID, 'virtual_tour', true);
    
    // ROBUST TYPE SAFETY: Ensure slideshow_captions is a string for textarea display
    $slideshow_captions = kingsland_safe_array_to_string($slideshow_captions);
    $slideshow_captions = kingsland_safe_to_string($slideshow_captions);
    ?>
    <style>
    .kingsland-gallery-container {
        margin: 20px 0;
    }
    
    .kingsland-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 15px;
        padding: 15px;
        border: 2px dashed #ddd;
        border-radius: 8px;
        background: #fafafa;
        min-height: 120px;
    }
    
    .kingsland-gallery-item {
        position: relative;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        cursor: move;
    }
    
    .kingsland-gallery-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .kingsland-gallery-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        display: block;
    }
    
    .kingsland-gallery-item .gallery-item-controls {
        position: absolute;
        top: 8px;
        right: 8px;
        display: flex;
        gap: 5px;
    }
    
    .kingsland-gallery-item .gallery-item-badge {
        position: absolute;
        bottom: 8px;
        left: 8px;
        background: rgba(0, 123, 186, 0.9);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }
    
    .gallery-btn {
        width: 24px;
        height: 24px;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
        transition: all 0.2s ease;
    }
    
    .gallery-btn.remove {
        background: #dc3545;
        color: white;
    }
    
    .gallery-btn.featured {
        background: #28a745;
        color: white;
    }
    
    .gallery-btn:hover {
        transform: scale(1.1);
    }
    
    .kingsland-gallery-actions {
        margin: 15px 0;
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .kingsland-gallery-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        grid-column: 1 / -1;
        padding: 40px 20px;
        color: #666;
        text-align: center;
    }
    
    .kingsland-gallery-placeholder .dashicons {
        font-size: 48px;
        margin-bottom: 10px;
        opacity: 0.5;
    }
    
    .ui-sortable-helper {
        transform: rotate(5deg);
        z-index: 1000;
    }
    
    .ui-sortable-placeholder {
        background: #e3f2fd;
        border: 2px dashed #2196f3;
        border-radius: 8px;
        visibility: visible !important;
        height: 120px;
    }
    
    .gallery-stats {
        display: flex;
        gap: 20px;
        margin: 10px 0;
        padding: 10px 15px;
        background: #f8f9fa;
        border-radius: 6px;
        font-size: 13px;
        color: #666;
    }
    
    .legacy-gallery-notice {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 6px;
        padding: 10px 15px;
        margin: 10px 0;
        color: #856404;
    }
    
    /* Slideshow Integration Styles */
    .slideshow-item {
        border: 2px solid #007cba;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .slideshow-item img {
        opacity: 0.9;
    }
    
    .slideshow-badge {
        background: #007cba;
        color: white;
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 3px;
        position: absolute;
        top: 5px;
        left: 5px;
    }
    
    .gallery-item-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.7));
        color: white;
        padding: 5px;
        font-size: 11px;
        text-align: center;
    }
    
    .gallery-btn.convert {
        background: #007cba;
        color: white;
        font-size: 12px;
        padding: 2px;
        line-height: 1;
    }
    
    .slideshow-item:hover {
        border-color: #0056b3;
        transform: translateY(-2px);
    }
    </style>
    
    <table class="form-table">
        <tr>
            <td colspan="2">
                <h3><?php _e('Package Gallery', 'kingsland-holiday'); ?></h3>
                <p><?php _e('Add multiple images to showcase your tour package. The first image will be used as the featured image.', 'kingsland-holiday'); ?></p>
                
                <?php
                // Check for legacy gallery data
                $legacy_gallery = get_post_meta($post->ID, 'gallery', true);
                if (!empty($legacy_gallery) && empty($gallery_ids)) {
                    echo '<div class="legacy-gallery-notice">';
                    echo '<strong>' . __('Legacy Gallery Detected:', 'kingsland-holiday') . '</strong> ';
                    echo __('Old gallery data found. Click "Migrate Legacy Gallery" to convert to the new format.', 'kingsland-holiday');
                    echo ' <button type="button" class="button button-small" id="migrate-legacy-gallery">' . __('Migrate Legacy Gallery', 'kingsland-holiday') . '</button>';
                    echo '</div>';
                }
                ?>
                
                <div class="kingsland-gallery-actions">
                    <button type="button" class="button button-primary" id="kingsland-add-gallery-images">
                        <span class="dashicons dashicons-plus-alt2"></span>
                        <?php _e('Add Images', 'kingsland-holiday'); ?>
                    </button>
                    <button type="button" class="button" id="kingsland-clear-gallery">
                        <span class="dashicons dashicons-trash"></span>
                        <?php _e('Clear All', 'kingsland-holiday'); ?>
                    </button>
                    <span class="gallery-help-text"><?php _e('Drag and drop to reorder images', 'kingsland-holiday'); ?></span>
                </div>
                
                <div class="gallery-stats">
                    <span><strong><?php _e('Total Images:', 'kingsland-holiday'); ?></strong> <span id="gallery-count">0</span></span>
                    <span><strong><?php _e('Featured Image:', 'kingsland-holiday'); ?></strong> <span id="featured-status"><?php _e('None', 'kingsland-holiday'); ?></span></span>
                </div>
                
                <input type="hidden" id="package_gallery_ids" name="package_gallery_ids" value="<?php echo esc_attr(implode(',', $gallery_ids)); ?>" />
                
                <div class="kingsland-gallery-container">
                    <div class="kingsland-gallery-grid" id="kingsland-gallery-grid">
                        <!-- Gallery items will be loaded here via JavaScript -->
                    </div>
                </div>
            </td>
        </tr>
        
        <tr>
            <th><label for="slideshow_images"><?php _e('Hero Slideshow Images (Legacy)', 'kingsland-holiday'); ?></label></th>
            <td>
                <input type="text" id="slideshow_images" name="slideshow_images" value="<?php echo esc_attr($slideshow_images); ?>" class="large-text" />
                <br><small><?php _e('Comma-separated URLs. Plugin-Theme Compatibility: These images will automatically appear in the main Package Gallery above for editing. Consider using the main gallery for all new images.', 'kingsland-holiday'); ?></small>
                
                <!-- Slideshow Preview Section -->
                <div id="slideshow-preview-container" style="margin-top: 15px;">
                    <div id="slideshow-preview-grid" style="display: none;">
                        <strong style="display: block; margin-bottom: 10px;">📸 Current Slideshow Images:</strong>
                        <div id="slideshow-preview-items" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 10px; padding: 10px; background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
                            <!-- Slideshow preview items will be populated here -->
                        </div>
                        <div style="margin-top: 10px; font-size: 12px; color: #666;">
                            <em>To edit these images in the main gallery above, they need to be uploaded to your WordPress Media Library first.</em>
                            <br>
                            <button type="button" class="button button-small" id="import-slideshow-help" style="margin-top: 5px;">
                                ℹ️ How to Import These Images
                            </button>
                        </div>
                    </div>
                    
                    <!-- Import Help Dialog -->
                    <div id="import-help-dialog" style="display: none; margin-top: 10px; padding: 15px; background: #e7f3ff; border: 1px solid #b3d9ff; border-radius: 4px;">
                        <strong>📥 How to Import Slideshow Images to Media Library:</strong>
                        <ol style="margin: 10px 0; padding-left: 20px;">
                            <li>Go to <strong>Media → Add New</strong> in your WordPress admin</li>
                            <li>Upload each slideshow image to your Media Library</li>
                            <li>Come back to this page and refresh</li>
                            <li>The images will automatically appear in the Package Gallery above</li>
                        </ol>
                        <p style="margin: 10px 0;"><strong>💡 Pro Tip:</strong> For external images (like from Unsplash), save them to your computer first, then upload to WordPress Media Library.</p>
                        <button type="button" class="button button-small" id="close-import-help">Close</button>
                    </div>
                </div>
            </td>
        </tr>
        
        <tr>
            <th><label for="slideshow_captions"><?php _e('Slideshow Captions', 'kingsland-holiday'); ?></label></th>
            <td>
                <textarea id="slideshow_captions" name="slideshow_captions" rows="3" class="large-text" placeholder="<?php esc_attr_e('Enter captions for slideshow images, one per line...', 'kingsland-holiday'); ?>"><?php echo esc_textarea($slideshow_captions); ?></textarea>
                <small><?php _e('Enter captions for each slideshow image, one per line', 'kingsland-holiday'); ?></small>
            </td>
        </tr>
        <tr>
            <th><label for="video_url"><?php _e('Package Video URL', 'kingsland-holiday'); ?></label></th>
            <td>
                <input type="url" id="video_url" name="video_url" value="<?php echo esc_attr($video_url); ?>" class="large-text" placeholder="https://youtube.com/watch?v=..." />
                <small>YouTube or Vimeo URL for package video</small>
            </td>
        </tr>
        <tr>
            <th><label for="virtual_tour"><?php _e('Virtual Tour URL', 'kingsland-holiday'); ?></label></th>
            <td>
                <input type="url" id="virtual_tour" name="virtual_tour" value="<?php echo esc_attr($virtual_tour); ?>" class="large-text" placeholder="https://..." />
                <small>360° virtual tour or interactive map URL</small>
            </td>
        </tr>
    </table>
    
    <!-- All JavaScript has been moved to the admin_styles function to prevent conflicts -->
    <?php
}

// Advanced Package Details Meta Box
function kingsland_theme_tour_package_advanced_details_callback($post) {
    // Get existing values - prioritize theme data, fallback to plugin data
    $highlights = get_post_meta($post->ID, 'highlights', true);
    $itinerary = get_post_meta($post->ID, 'itinerary', true);
    $inclusions = get_post_meta($post->ID, 'inclusions', true);
    $exclusions = get_post_meta($post->ID, 'exclusions', true);
    $things_to_do = get_post_meta($post->ID, 'things_to_do', true);
    $cancellation_policy = get_post_meta($post->ID, 'cancellation_policy', true);
    $terms_conditions = get_post_meta($post->ID, 'terms_conditions', true);
    $special_notes = get_post_meta($post->ID, 'special_notes', true);
    
    // PLUGIN DATA INTEGRATION: Load from plugin if theme fields are empty
    // This ensures plugin data appears in the theme admin interface
    
    // ROBUST TYPE SAFETY: Handle all data types safely
    $highlights = kingsland_safe_array_to_string($highlights);
    $inclusions = kingsland_safe_array_to_string($inclusions);
    $exclusions = kingsland_safe_array_to_string($exclusions);
    $things_to_do = kingsland_safe_array_to_string($things_to_do);
    
    // Ensure all are strings with additional safety
    $highlights = kingsland_safe_to_string($highlights);
    $inclusions = kingsland_safe_to_string($inclusions);
    $exclusions = kingsland_safe_to_string($exclusions);
    $things_to_do = kingsland_safe_to_string($things_to_do);
    $cancellation_policy = kingsland_safe_to_string($cancellation_policy);
    $terms_conditions = kingsland_safe_to_string($terms_conditions);
    $special_notes = kingsland_safe_to_string($special_notes);
    $special_notes = (string)$special_notes;
    ?>
    <table class="form-table">
        <tr>
            <th><label for="highlights"><?php _e('Package Highlights', 'kingsland-holiday'); ?></label></th>
            <td>
                <textarea id="highlights" name="highlights" rows="4" class="large-text" placeholder="Enter key highlights, one per line..."><?php echo esc_textarea($highlights); ?></textarea>
                <small>Enter each highlight on a new line</small>
            </td>
        </tr>
        <tr>
            <th><label for="things_to_do"><?php _e('Things to Do', 'kingsland-holiday'); ?></label></th>
            <td>
                <textarea id="things_to_do" name="things_to_do" rows="4" class="large-text" placeholder="List activities and attractions..."><?php echo esc_textarea($things_to_do); ?></textarea>
            </td>
        </tr>
       
        <tr>
            <th><label><?php _e('Package Itinerary', 'kingsland-holiday'); ?></label></th>
            <td>
                <div style="background: #e8f5e8; border: 1px solid #4caf50; border-radius: 4px; padding: 12px; margin-bottom: 15px;">
                    <strong>🔄 Plugin-Theme Data Mapping Active:</strong>
                    <ul style="margin: 8px 0 0 20px; font-size: 12px;">
                        <li><code>day_description</code> (plugin) ↔ <code>day_overview</code> (theme admin)</li>
                        <li><code>day_tags</code> (plugin) ↔ <code>Day Highlights</code> (theme admin)</li>
                        <li>Changes made here will be visible in both plugin and theme interfaces</li>
                    </ul>
                </div>
                <?php
                // Get itinerary days
                $itinerary_days = get_post_meta($post->ID, 'itinerary_days', true);
                if (!is_array($itinerary_days)) {
                    $itinerary_days = [];
                }
                
                if (empty($itinerary_days)) {
                    // Check for plugin itinerary data and convert it
                    $plugin_itinerary = get_post_meta($post->ID, 'itinerary', true);
                    if (!empty($plugin_itinerary) && is_array($plugin_itinerary)) {
                        $itinerary_days = [];
                        foreach ($plugin_itinerary as $index => $plugin_day) {
                            // Map plugin fields to theme admin format
                            $converted_day = [
                                'day_number' => $index + 1,
                                'title' => isset($plugin_day['day_title']) ? $plugin_day['day_title'] : '',
                                'overview' => '',
                                'highlights' => '',
                                'image' => isset($plugin_day['image']) ? $plugin_day['image'] : ''
                            ];
                            
                            // PLUGIN DATA MAPPING:
                            // 1. Plugin 'description' → Admin 'overview'
                            if (isset($plugin_day['description']) && !empty($plugin_day['description'])) {
                                $converted_day['overview'] = $plugin_day['description'];
                            }
                            // Fallback: use 'day_label' if 'description' is empty
                            elseif (isset($plugin_day['day_label']) && !empty($plugin_day['day_label'])) {
                                $converted_day['overview'] = wp_strip_all_tags($plugin_day['day_label']);
                            }
                            // Another fallback: use existing 'overview' if it exists
                            elseif (isset($plugin_day['overview']) && !empty($plugin_day['overview'])) {
                                $converted_day['overview'] = $plugin_day['overview'];
                            }
                            
                            // 2. Plugin 'day_tags' → Admin 'highlights'
                            if (isset($plugin_day['day_tags']) && is_array($plugin_day['day_tags'])) {
                                // Convert tags array to newline-separated string for highlights
                                $converted_day['highlights'] = implode("\n", $plugin_day['day_tags']);
                            }
                            // Fallback: use existing 'highlights' if it exists
                            elseif (isset($plugin_day['highlights']) && !empty($plugin_day['highlights'])) {
                                $converted_day['highlights'] = $plugin_day['highlights'];
                            }
                            
                            $itinerary_days[] = $converted_day;
                        }
                    }
                    
                    // If still empty, add default day
                    if (empty($itinerary_days)) {
                        $itinerary_days = [
                            [
                                'day_number' => 1,
                                'title' => '',
                                'overview' => '',
                                'highlights' => '',
                                'image' => ''
                            ]
                        ];
                    }
                }
                ?>
                <div id="itinerary-days-container">
                    <?php foreach ($itinerary_days as $index => $day): ?>
                        <?php
                        $day_number = isset($day['day_number']) ? $day['day_number'] : $index + 1;
                        $title = isset($day['title']) ? $day['title'] : '';
                        $overview = isset($day['overview']) ? $day['overview'] : '';
                        $day_highlights = isset($day['highlights']) ? $day['highlights'] : '';
                        $image = isset($day['image']) ? $day['image'] : '';
                        
                        // PLUGIN COMPATIBILITY: Map plugin data to admin fields if needed
                        // 1. Plugin 'description' → Admin 'overview'
                        if (empty($overview) && isset($day['description']) && !empty($day['description'])) {
                            $overview = $day['description'];
                        }
                        // Also check for day_label as fallback
                        if (empty($overview) && isset($day['day_label']) && !empty($day['day_label'])) {
                            $overview = wp_strip_all_tags($day['day_label']);
                        }
                        
                        // 2. Plugin 'day_tags' → Admin 'highlights' 
                        if (empty($day_highlights) && isset($day['day_tags']) && is_array($day['day_tags'])) {
                            $day_highlights = implode("\n", $day['day_tags']);
                        }
                        
                        // ROBUST TYPE SAFETY: Ensure all are strings for display
                        $title = kingsland_safe_to_string($title);
                        $overview = kingsland_safe_to_string($overview);
                        $day_highlights = kingsland_safe_to_string($day_highlights);
                        $image = kingsland_safe_to_string($image);
                        ?>
                        <div class="itinerary-day-item" data-day-index="<?php echo $index; ?>">
                            <div class="day-header">
                                <h4><?php _e('Day', 'kingsland-holiday'); ?> <span class="day-number"><?php echo $day_number; ?></span></h4>
                                <button type="button" class="remove-day-btn button" style="background: #dc3545; color: white;">
                                    <span class="dashicons dashicons-trash"></span> <?php _e('Remove Day', 'kingsland-holiday'); ?>
                                </button>
                            </div>
                            
                            <div class="day-content">
                                <div class="day-field">
                                    <label><strong><?php _e('Day Title', 'kingsland-holiday'); ?></strong></label>
                                    <input type="text" name="itinerary_days[<?php echo $index; ?>][title]" value="<?php echo esc_attr($title); ?>" placeholder="e.g., Arrival & City Tour" class="widefat" />
                                </div>
                                
                                <div class="day-field">
                                    <label><strong><?php _e('Day Overview', 'kingsland-holiday'); ?></strong> <small style="color: #666;">(Maps to plugin "day_description")</small></label>
                                    <textarea name="itinerary_days[<?php echo $index; ?>][overview]" rows="3" class="widefat" placeholder="Detailed description of the day's activities..."><?php echo esc_textarea($overview); ?></textarea>
                                </div>
                                
                                <div class="day-field">
                                    <label><strong><?php _e('Day Highlights', 'kingsland-holiday'); ?></strong> <small style="color: #666;">(Maps to plugin "day_tags")</small></label>
                                    <textarea name="itinerary_days[<?php echo $index; ?>][highlights]" rows="2" class="widefat" placeholder="Key highlights for this day, one per line..."><?php echo esc_textarea($day_highlights); ?></textarea>
                                </div>
                                
                                <div class="day-field">
                                   
                                    <button type="button" class="select-day-image button" data-day-index="<?php echo $index; ?>">
                                        <?php echo $image ? __('Change Image', 'kingsland-holiday') : __('Select Image', 'kingsland-holiday'); ?>
                                    </button>
                                    <?php if ($image): ?>
                                        <button type="button" class="remove-day-image button" data-day-index="<?php echo $index; ?>" style="margin-left: 5px;">
                                            <?php _e('Remove Image', 'kingsland-holiday'); ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                                
                                <input type="hidden" name="itinerary_days[<?php echo $index; ?>][day_number]" value="<?php echo $day_number; ?>" class="day-number-input" />
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="itinerary-actions" style="margin-top: 15px;">
                    <button type="button" id="add-itinerary-day" class="button button-primary">
                        <span class="dashicons dashicons-plus"></span> <?php _e('Add New Day', 'kingsland-holiday'); ?>
                    </button>
                </div>
                
                <small style="display: block; margin-top: 10px; color: #666;">
                    <?php _e('Create a detailed day-by-day itinerary with titles, descriptions, highlights, and images for each day.', 'kingsland-holiday'); ?>
                </small>
            </td>
        </tr>
        <tr>
            <th><label for="inclusions"><?php _e('Package Inclusions', 'kingsland-holiday'); ?></label></th>
            <td>
                <textarea id="inclusions" name="inclusions" rows="4" class="large-text" placeholder="What's included in the package..."><?php echo esc_textarea($inclusions); ?></textarea>
                <small>Enter each inclusion on a new line</small>
            </td>
        </tr>
        <tr>
            <th><label for="exclusions"><?php _e('Package Exclusions', 'kingsland-holiday'); ?></label></th>
            <td>
                <textarea id="exclusions" name="exclusions" rows="4" class="large-text" placeholder="What's not included..."><?php echo esc_textarea($exclusions); ?></textarea>
                <small>Enter each exclusion on a new line</small>
            </td>
        </tr>
        
       
        
    </table>
    <?php
}

// SEO & Additional Information Meta Box
function kingsland_theme_tour_package_seo_callback($post) {
    // Get existing values
    $meta_description = get_post_meta($post->ID, 'meta_description', true);
    $meta_keywords = get_post_meta($post->ID, 'meta_keywords', true);
    $featured_tag = get_post_meta($post->ID, 'featured_tag', true);
    $booking_deadline = get_post_meta($post->ID, 'booking_deadline', true);
    $package_status = get_post_meta($post->ID, 'package_status', true);
    $priority = get_post_meta($post->ID, 'priority', true);
    $contact_person = get_post_meta($post->ID, 'contact_person', true);
    $contact_phone = get_post_meta($post->ID, 'contact_phone', true);
    $contact_email = get_post_meta($post->ID, 'contact_email', true);
    
    // ROBUST TYPE SAFETY: Ensure all are strings
    $meta_description = kingsland_safe_to_string($meta_description);
    $meta_keywords = kingsland_safe_to_string($meta_keywords);
    $featured_tag = kingsland_safe_to_string($featured_tag);
    $booking_deadline = kingsland_safe_to_string($booking_deadline);
    $package_status = kingsland_safe_to_string($package_status);
    $priority = kingsland_safe_to_string($priority);
    $contact_person = (string)$contact_person;
    $contact_phone = (string)$contact_phone;
    $contact_email = (string)$contact_email;
    ?>
    <table class="form-table">
        <tr>
            <th><label for="meta_description"><?php _e('Meta Description', 'kingsland-holiday'); ?></label></th>
            <td>
                <textarea id="meta_description" name="meta_description" rows="3" class="large-text" placeholder="SEO meta description..."><?php echo esc_textarea($meta_description); ?></textarea>
                <small>Recommended length: 150-160 characters</small>
            </td>
        </tr>
        <tr>
            <th><label for="meta_keywords"><?php _e('Meta Keywords', 'kingsland-holiday'); ?></label></th>
            <td>
                <input type="text" id="meta_keywords" name="meta_keywords" value="<?php echo esc_attr($meta_keywords); ?>" class="large-text" placeholder="keyword1, keyword2, keyword3" />
                <small>Separate keywords with commas</small>
            </td>
        </tr>
        <tr>
            <th><label for="featured_tag"><?php _e('Featured Tag', 'kingsland-holiday'); ?></label></th>
            <td>
                <input type="text" id="featured_tag" name="featured_tag" value="<?php echo esc_attr($featured_tag); ?>" class="regular-text" placeholder="e.g., BESTSELLER, NEW, POPULAR" />
            </td>
        </tr>
        <tr>
            <th><label for="package_status"><?php _e('Package Status', 'kingsland-holiday'); ?></label></th>
            <td>
                <select id="package_status" name="package_status">
                    <option value="Available" <?php selected($package_status, 'Available'); ?>>Available</option>
                    <option value="Limited" <?php selected($package_status, 'Limited'); ?>>Limited Availability</option>
                    <option value="Sold Out" <?php selected($package_status, 'Sold Out'); ?>>Sold Out</option>
                    <option value="Discontinued" <?php selected($package_status, 'Discontinued'); ?>>Discontinued</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="priority"><?php _e('Display Priority', 'kingsland-holiday'); ?></label></th>
            <td>
                <select id="priority" name="priority">
                    <option value="Normal" <?php selected($priority, 'Normal'); ?>>Normal</option>
                    <option value="High" <?php selected($priority, 'High'); ?>>High</option>
                    <option value="Featured" <?php selected($priority, 'Featured'); ?>>Featured</option>
                    <option value="Promoted" <?php selected($priority, 'Promoted'); ?>>Promoted</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="booking_deadline"><?php _e('Booking Deadline', 'kingsland-holiday'); ?></label></th>
            <td>
                <input type="date" id="booking_deadline" name="booking_deadline" value="<?php echo esc_attr($booking_deadline); ?>" />
                <small>Last date for booking this package</small>
            </td>
        </tr>
        <tr>
            <th><label for="contact_person"><?php _e('Contact Person', 'kingsland-holiday'); ?></label></th>
            <td>
                <input type="text" id="contact_person" name="contact_person" value="<?php echo esc_attr($contact_person); ?>" class="regular-text" placeholder="Person responsible for this package" />
            </td>
        </tr>
        <tr>
            <th><label for="contact_phone"><?php _e('Contact Phone', 'kingsland-holiday'); ?></label></th>
            <td>
                <input type="tel" id="contact_phone" name="contact_phone" value="<?php echo esc_attr($contact_phone); ?>" class="regular-text" placeholder="+91 9876543210" />
            </td>
        </tr>
        <tr>
            <th><label for="contact_email"><?php _e('Contact Email', 'kingsland-holiday'); ?></label></th>
            <td>
                <input type="email" id="contact_email" name="contact_email" value="<?php echo esc_attr($contact_email); ?>" class="regular-text" placeholder="contact@example.com" />
            </td>
        </tr>
    </table>
    <?php
}

// Package Icons Meta Box
function kingsland_theme_tour_package_icons_callback($post) {
    // Get existing selected icons
    $selected_icons = get_post_meta($post->ID, 'package_icons', true);
    if (!is_array($selected_icons)) {
        $selected_icons = array();
    }
    
    // Available icons with their Font Awesome classes and labels
    $available_icons = array(
        'guide' => array(
            'label' => 'Guide',
            'icon' => 'fa-user-tie'
        ),
        'hotel' => array(
            'label' => 'Hotel',
            'icon' => 'fa-bed'
        ),
        'meal' => array(
            'label' => 'Meal',
            'icon' => 'fa-utensils'
        ),
        'cab' => array(
            'label' => 'Transportation',
            'icon' => 'fa-car'
        ),
        'sightseeing' => array(
            'label' => 'Sightseeing',
            'icon' => 'fa-camera'
        )
    );
    ?>
    <div class="package-icons-admin">
        <p><strong><?php _e('Select package features to display:', 'kingsland-holiday'); ?></strong></p>
        <div class="icons-selection">
            <?php foreach ($available_icons as $key => $icon_data): ?>
                <label class="icon-option">
                    <input type="checkbox" 
                           name="package_icons[]" 
                           value="<?php echo esc_attr($key); ?>" 
                           <?php checked(in_array($key, $selected_icons)); ?> />
                    <i class="fas <?php echo esc_attr($icon_data['icon']); ?>"></i>
                    <span><?php echo esc_html($icon_data['label']); ?></span>
                </label>
            <?php endforeach; ?>
        </div>
        <p class="description"><?php _e('Selected icons will appear in the package features section on the frontend.', 'kingsland-holiday'); ?></p>
    </div>
    
    <style>
        .package-icons-admin .icons-selection {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 15px 0;
        }
        .package-icons-admin .icon-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .package-icons-admin .icon-option:hover {
            background-color: #f5f5f5;
        }
        .package-icons-admin .icon-option input[type="checkbox"] {
            margin: 0;
        }
        .package-icons-admin .icon-option i {
            width: 20px;
            text-align: center;
            color: #0073aa;
        }
        .package-icons-admin .icon-option span {
            font-weight: 500;
        }
    </style>
    <?php
}

// Destination Relationship Meta Box
function kingsland_theme_tour_package_destinations_callback($post) {
    // Get current destination terms assigned to this package
    $selected_destinations = wp_get_post_terms($post->ID, 'destination', array('fields' => 'ids'));
    if (is_wp_error($selected_destinations)) {
        $selected_destinations = array();
    }
    
    // Get all available destinations
    $all_destinations = get_terms(array(
        'taxonomy' => 'destination',
        'hide_empty' => false,
    ));
    
    ?>
    <div class="destination-relationship-meta">
        <style>
        .destination-relationship-meta {
            padding: 10px 0;
        }
        .destination-checkbox-list {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ddd;
            padding: 10px;
            background: #f9f9f9;
        }
        .destination-checkbox-item {
            margin: 8px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .destination-checkbox-item label {
            margin: 0;
            font-weight: normal;
        }
        .destination-meta-info {
            font-size: 11px;
            color: #666;
            margin-left: 20px;
        }
        .create-destination-section {
            margin-top: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            background: #fff;
        }
        .destination-actions {
            margin-top: 10px;
        }
        </style>
        
        <p><strong><?php _e('Select Destinations for this Package:', 'kingsland-holiday'); ?></strong></p>
        
        <?php if (!empty($all_destinations) && !is_wp_error($all_destinations)): ?>
            <div class="destination-checkbox-list">
                <?php foreach ($all_destinations as $destination): ?>
                    <div class="destination-checkbox-item">
                        <input type="checkbox" 
                               id="destination_<?php echo $destination->term_id; ?>" 
                               name="tour_package_destinations[]" 
                               value="<?php echo $destination->term_id; ?>"
                               <?php checked(in_array($destination->term_id, $selected_destinations)); ?>
                        >
                        <label for="destination_<?php echo $destination->term_id; ?>">
                            <?php echo esc_html($destination->name); ?>
                        </label>
                        <div class="destination-meta-info">
                            <?php 
                            $package_count = $destination->count;
                            printf(_n('(%d package)', '(%d packages)', $package_count, 'kingsland-holiday'), $package_count);
                            ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p><?php _e('No destinations available. Create some destinations first.', 'kingsland-holiday'); ?></p>
        <?php endif; ?>
        
        <div class="create-destination-section">
            <h4><?php _e('Quick Create Destination', 'kingsland-holiday'); ?></h4>
            <input type="text" id="new_destination_name" placeholder="<?php _e('Destination name', 'kingsland-holiday'); ?>" style="width: 100%; margin-bottom: 10px;">
            <button type="button" id="create_destination_btn" class="button button-secondary" style="width: 100%;">
                <?php _e('Create & Assign Destination', 'kingsland-holiday'); ?>
            </button>
        </div>
        
        <div class="destination-actions">
            <a href="<?php echo admin_url('edit-tags.php?taxonomy=destination&post_type=tour_package'); ?>" 
               class="button button-primary" target="_blank">
                <?php _e('Manage All Destinations', 'kingsland-holiday'); ?>
            </a>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            $('#create_destination_btn').on('click', function() {
                var destinationName = $('#new_destination_name').val().trim();
                if (!destinationName) {
                    alert('<?php _e('Please enter a destination name', 'kingsland-holiday'); ?>');
                    return;
                }
                
                var button = $(this);
                button.prop('disabled', true).text('<?php _e('Creating...', 'kingsland-holiday'); ?>');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'create_destination_quick',
                        destination_name: destinationName,
                        nonce: '<?php echo wp_create_nonce('create_destination_quick'); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            // Add new checkbox to the list
                            var newItem = '<div class="destination-checkbox-item">' +
                                '<input type="checkbox" id="destination_' + response.data.term_id + '" ' +
                                'name="tour_package_destinations[]" value="' + response.data.term_id + '" checked>' +
                                '<label for="destination_' + response.data.term_id + '">' + response.data.name + '</label>' +
                                '<div class="destination-meta-info">(0 packages)</div>' +
                                '</div>';
                            $('.destination-checkbox-list').append(newItem);
                            $('#new_destination_name').val('');
                            alert('<?php _e('Destination created and assigned successfully!', 'kingsland-holiday'); ?>');
                        } else {
                            alert('<?php _e('Error creating destination: ', 'kingsland-holiday'); ?>' + response.data);
                        }
                    },
                    error: function() {
                        alert('<?php _e('Error creating destination. Please try again.', 'kingsland-holiday'); ?>');
                    },
                    complete: function() {
                        button.prop('disabled', false).text('<?php _e('Create & Assign Destination', 'kingsland-holiday'); ?>');
                    }
                });
            });
        });
        </script>
    </div>
    <?php
}

// FAQ Management Meta Box
function kingsland_theme_tour_package_faqs_callback($post) {
    $faqs = get_post_meta($post->ID, 'faqs', true);
    if (!is_array($faqs)) {
        $faqs = array();
    }
    
    ?>
    <div class="faqs-meta-box">
        <style>
        .faqs-meta-box {
            padding: 10px 0;
        }
        .faq-item {
            border: 1px solid #ddd;
            margin: 10px 0;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .faq-item h4 {
            margin: 0 0 10px 0;
            color: #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .faq-question, .faq-answer {
            width: 100%;
            margin-bottom: 10px;
        }
        .faq-question {
            font-weight: bold;
            padding: 8px;
            border: 1px solid #ccc;
        }
        .faq-answer {
            padding: 8px;
            border: 1px solid #ccc;
            min-height: 80px;
            resize: vertical;
        }
        .remove-faq {
            background: #dc3232;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }
        .add-faq {
            background: #0085ba;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 3px;
            cursor: pointer;
            margin-top: 10px;
        }
        </style>
        
        <div id="faqs-container">
            <?php if (!empty($faqs)): ?>
                <?php foreach ($faqs as $index => $faq): ?>
                    <div class="faq-item">
                        <h4>
                            <?php _e('FAQ #', 'kingsland-holiday'); ?><?php echo $index + 1; ?>
                            <button type="button" class="remove-faq"><?php _e('Remove', 'kingsland-holiday'); ?></button>
                        </h4>
                        <input type="text" 
                               name="faqs[<?php echo $index; ?>][question]" 
                               class="faq-question"
                               placeholder="<?php _e('Enter FAQ question...', 'kingsland-holiday'); ?>"
                               value="<?php echo esc_attr($faq['question'] ?? ''); ?>">
                        <textarea name="faqs[<?php echo $index; ?>][answer]" 
                                  class="faq-answer"
                                  placeholder="<?php _e('Enter FAQ answer...', 'kingsland-holiday'); ?>"><?php echo esc_textarea($faq['answer'] ?? ''); ?></textarea>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <button type="button" id="add-faq" class="add-faq"><?php _e('Add FAQ', 'kingsland-holiday'); ?></button>
        
        <script>
        jQuery(document).ready(function($) {
            var faqIndex = <?php echo count($faqs); ?>;
            
            $('#add-faq').on('click', function() {
                var faqHtml = '<div class="faq-item">' +
                    '<h4><?php _e('FAQ #', 'kingsland-holiday'); ?>' + (faqIndex + 1) + 
                    '<button type="button" class="remove-faq"><?php _e('Remove', 'kingsland-holiday'); ?></button></h4>' +
                    '<input type="text" name="faqs[' + faqIndex + '][question]" class="faq-question" placeholder="<?php _e('Enter FAQ question...', 'kingsland-holiday'); ?>">' +
                    '<textarea name="faqs[' + faqIndex + '][answer]" class="faq-answer" placeholder="<?php _e('Enter FAQ answer...', 'kingsland-holiday'); ?>"></textarea>' +
                    '</div>';
                
                $('#faqs-container').append(faqHtml);
                faqIndex++;
                updateFaqNumbers();
            });
            
            $(document).on('click', '.remove-faq', function() {
                if (confirm('<?php _e('Are you sure you want to remove this FAQ?', 'kingsland-holiday'); ?>')) {
                    $(this).closest('.faq-item').remove();
                    updateFaqNumbers();
                    updateFaqIndexes();
                }
            });
            
            // Convert all slideshow images to media library
            $(document).on('click', '#convert-all-slideshow', function() {
                if (!confirm('Convert all slideshow images to media library? This will remove them from the plugin slideshow.')) {
                    return;
                }
                
                var $slideshowItems = $('.gallery-item[data-type="slideshow"]');
                if ($slideshowItems.length === 0) {
                    alert('No slideshow images to convert.');
                    return;
                }
                
                var converted = 0;
                var total = $slideshowItems.length;
                
                $slideshowItems.each(function() {
                    var $item = $(this);
                    var url = $item.find('img').attr('src');
                    
                    // Convert to media library
                    $.post(ajaxurl, {
                        action: 'convert_slideshow_to_media',
                        url: url,
                        post_id: <?php echo $post->ID; ?>,
                        nonce: '<?php echo wp_create_nonce('convert_slideshow_nonce'); ?>'
                    }, function(response) {
                        if (response.success) {
                            // Update item to regular gallery item
                            $item.attr('data-id', response.data.attachment_id)
                                .attr('data-type', 'gallery')
                                .find('.gallery-item-badge')
                                .remove();
                            $item.find('img').css('border', '');
                            $item.find('.slideshow-actions').remove();
                            
                            // Add to gallery IDs and remove from slideshow
                            var galleryIds = $('#gallery_ids').val() ? $('#gallery_ids').val().split(',') : [];
                            galleryIds.push(response.data.attachment_id);
                            $('#gallery_ids').val(galleryIds.join(','));
                            
                            // Remove from slideshow field
                            var slideshowImages = $('#slideshow_images').val() ? JSON.parse($('#slideshow_images').val()) : [];
                            slideshowImages = slideshowImages.filter(function(img) {
                                return img !== url;
                            });
                            $('#slideshow_images').val(JSON.stringify(slideshowImages));
                            
                            converted++;
                            if (converted === total) {
                                alert('All ' + total + ' slideshow images have been converted to media library!');
                                updateGalleryStats();
                                $('#slideshow-integration-notice').remove();
                            }
                        }
                    });
                });
            });
            
            function updateFaqNumbers() {
                $('.faq-item').each(function(index) {
                    $(this).find('h4').html('<?php _e('FAQ #', 'kingsland-holiday'); ?>' + (index + 1) + 
                        '<button type="button" class="remove-faq"><?php _e('Remove', 'kingsland-holiday'); ?></button>');
                });
            }
            
            function updateFaqIndexes() {
                $('.faq-item').each(function(index) {
                    $(this).find('input[name*="[question]"]').attr('name', 'faqs[' + index + '][question]');
                    $(this).find('textarea[name*="[answer]"]').attr('name', 'faqs[' + index + '][answer]');
                });
                faqIndex = $('.faq-item').length;
            }
        });
        </script>
    </div>
    <?php
}

// Hotel Management Meta Box
function kingsland_theme_tour_package_hotels_callback($post) {
    $manual_hotels = get_post_meta($post->ID, 'manual_hotels', true);
    if (!is_array($manual_hotels)) {
        $manual_hotels = array();
    }
    
    $api_hotels = get_post_meta($post->ID, 'api_hotels', true);
    if (!is_array($api_hotels)) {
        $api_hotels = array();
    }
    
    // Plugin-Theme compatibility: Load plugin hotel data if admin data is empty
    if (empty($manual_hotels)) {
        $plugin_hotels = get_post_meta($post->ID, 'hotels', true);
        if (!empty($plugin_hotels)) {
            $plugin_hotels = maybe_unserialize($plugin_hotels);
            if (is_array($plugin_hotels)) {
                // Convert plugin hotel format to admin manual hotel format
                foreach ($plugin_hotels as $plugin_hotel) {
                    if (is_array($plugin_hotel) && !empty($plugin_hotel['name'])) {
                        $manual_hotels[] = array(
                            'name' => sanitize_text_field($plugin_hotel['name'] ?? ''),
                            'location' => sanitize_text_field($plugin_hotel['address'] ?? ''), // Plugin uses 'address', admin uses 'location'
                            'rating' => sanitize_text_field($plugin_hotel['rating'] ?? ''),
                            'description' => '', // Plugin doesn't have description field
                            'image_id' => 0, // Plugin uses URLs, not attachment IDs
                            'image_url' => esc_url_raw($plugin_hotel['image'] ?? '') // Plugin 'image' → Admin 'image_url'
                        );
                    }
                }
                
                // Add a notice that plugin data was loaded
                if (!empty($manual_hotels)) {
                    echo '<div style="background: #d1ecf1; border: 1px solid #bee5eb; border-radius: 4px; color: #0c5460; padding: 10px; margin: 10px 0;">';
                    echo '<strong>Plugin-Theme Compatibility:</strong> ' . count($manual_hotels) . ' hotel(s) have been imported from plugin data. ';
                    echo 'You can now edit them below and save to store them in the admin format.';
                    echo '</div>';
                }
            }
        }
    }
    
    ?>
    <div class="hotels-meta-box">
        <style>
        .hotels-meta-box {
            padding: 10px 0;
        }
        .hotel-tabs {
            border-bottom: 1px solid #ccc;
            margin-bottom: 20px;
        }
        .hotel-tab {
            display: inline-block;
            padding: 10px 20px;
            background: #f1f1f1;
            border: 1px solid #ccc;
            cursor: pointer;
            margin-right: 5px;
            border-bottom: none;
        }
        .hotel-tab.active {
            background: #fff;
            border-bottom: 1px solid #fff;
            margin-bottom: -1px;
        }
        .hotel-tab-content {
            display: none;
        }
        .hotel-tab-content.active {
            display: block;
        }
        .hotel-item {
            border: 1px solid #ddd;
            margin: 10px 0;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        .hotel-item h4 {
            margin: 0 0 10px 0;
            color: #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .hotel-field {
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
            border: 1px solid #ccc;
        }
        .hotel-field.small {
            width: 48%;
            display: inline-block;
            margin-right: 2%;
        }
        .remove-hotel {
            background: #dc3232;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }
        .hotel-image-section {
            margin-top: 15px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
        .hotel-field-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .hotel-image-container {
            border: 1px dashed #ccc;
            padding: 15px;
            text-align: center;
            background: #fafafa;
            border-radius: 4px;
            position: relative;
        }
        .hotel-image-preview {
            margin-bottom: 10px;
        }
        .hotel-image-preview img {
            max-width: 150px;
            height: auto;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .hotel-image-preview img:hover {
            transform: scale(1.05);
        }
        .image-source-indicator {
            font-size: 11px;
            margin: 5px 0;
            font-weight: 500;
        }
        .upload-hotel-image {
            background: #0073aa;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.2s ease;
        }
        .upload-hotel-image:hover {
            background: #005a87;
        }
        .remove-hotel-image {
            background: #dc3232;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            transition: background-color 0.2s ease;
        }
        .remove-hotel-image:hover {
            background: #a00;
        }
        .hotel-image-url {
            border: 1px solid #ddd !important;
            transition: border-color 0.2s ease;
        }
        .hotel-image-url:focus {
            border-color: #0073aa !important;
            box-shadow: 0 0 0 1px #0073aa;
        }
        .hotel-image-url.has-preview {
            border-color: #46b450 !important;
        }
        .hotel-image-url.invalid-url {
            border-color: #dc3232 !important;
            background-color: #fff2f2;
        }
        .add-hotel {
            background: #0085ba;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 3px;
            cursor: pointer;
            margin-top: 10px;
        }
        </style>
        
        <div class="hotel-tabs">
            <div class="hotel-tab active" data-tab="manual"><?php _e('Manual Hotels', 'kingsland-holiday'); ?></div>
            <div class="hotel-tab" data-tab="api"><?php _e('API Hotels', 'kingsland-holiday'); ?></div>
        </div>
        
        <!-- Manual Hotels Tab -->
        <div class="hotel-tab-content active" id="manual-hotels">
            <p><strong><?php _e('Add hotels manually:', 'kingsland-holiday'); ?></strong></p>
            
            <div id="manual-hotels-container">
                <?php if (!empty($manual_hotels)): ?>
                    <?php foreach ($manual_hotels as $index => $hotel): ?>
                        <div class="hotel-item">
                            <h4>
                                <?php _e('Hotel #', 'kingsland-holiday'); ?><?php echo $index + 1; ?>
                                <button type="button" class="remove-hotel"><?php _e('Remove', 'kingsland-holiday'); ?></button>
                            </h4>
                            <input type="text" 
                                   name="manual_hotels[<?php echo $index; ?>][name]" 
                                   class="hotel-field"
                                   placeholder="<?php _e('Hotel name', 'kingsland-holiday'); ?>"
                                   value="<?php echo esc_attr($hotel['name'] ?? ''); ?>">
                            <input type="text" 
                                   name="manual_hotels[<?php echo $index; ?>][location]" 
                                   class="hotel-field small"
                                   placeholder="<?php _e('Location', 'kingsland-holiday'); ?>"
                                   value="<?php echo esc_attr($hotel['location'] ?? ''); ?>">
                            <input type="text" 
                                   name="manual_hotels[<?php echo $index; ?>][rating]" 
                                   class="hotel-field small"
                                   placeholder="<?php _e('Rating (e.g., 4.5)', 'kingsland-holiday'); ?>"
                                   value="<?php echo esc_attr($hotel['rating'] ?? ''); ?>">
                            <textarea name="manual_hotels[<?php echo $index; ?>][description]" 
                                      class="hotel-field"
                                      placeholder="<?php _e('Hotel description...', 'kingsland-holiday'); ?>"
                                      rows="3"><?php echo esc_textarea($hotel['description'] ?? ''); ?></textarea>
                            
                            <!-- Hotel Image Upload Section -->
                            <div class="hotel-image-section">
                                <label class="hotel-field-label"><?php _e('Hotel Image', 'kingsland-holiday'); ?></label>
                                <div class="hotel-image-container">
                                    <?php 
                                    $image_id = $hotel['image_id'] ?? '';
                                    $external_url = $hotel['image_url'] ?? '';
                                    $display_image_url = '';
                                    $image_source = '';
                                    
                                    // Priority: Media Library image first, then external URL
                                    if ($image_id) {
                                        $display_image_url = wp_get_attachment_image_url($image_id, 'medium');
                                        $image_source = 'library';
                                    } elseif ($external_url) {
                                        $display_image_url = $external_url;
                                        $image_source = 'url';
                                    }
                                    ?>
                                    <div class="hotel-image-preview" <?php echo $display_image_url ? '' : 'style="display: none;"'; ?>>
                                        <img src="<?php echo esc_url($display_image_url); ?>" alt="Hotel Image" style="max-width: 150px; height: auto; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 5px;">
                                        <?php if ($image_source): ?>
                                            <div class="image-source-indicator" style="font-size: 11px; color: #666; margin-bottom: 5px;">
                                                <?php if ($image_source === 'library'): ?>
                                                    <span style="color: #0073aa;">📁 <?php _e('Media Library', 'kingsland-holiday'); ?></span>
                                                <?php else: ?>
                                                    <span style="color: #d63638;">🌐 <?php _e('External URL', 'kingsland-holiday'); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <button type="button" class="remove-hotel-image button" style="display: block; margin-top: 5px;"><?php _e('Remove Image', 'kingsland-holiday'); ?></button>
                                    </div>
                                    <button type="button" class="upload-hotel-image button" <?php echo $display_image_url ? 'style="display: none;"' : ''; ?>>
                                        <?php _e('Upload Hotel Image', 'kingsland-holiday'); ?>
                                    </button>
                                    <input type="hidden" 
                                           name="manual_hotels[<?php echo $index; ?>][image_id]" 
                                           class="hotel-image-id"
                                           value="<?php echo esc_attr($image_id); ?>">
                                    <!-- External URL field for external images -->
                                    <input type="url" 
                                           name="manual_hotels[<?php echo $index; ?>][image_url]" 
                                           class="hotel-field hotel-image-url"
                                           placeholder="<?php _e('Or enter external image URL', 'kingsland-holiday'); ?>"
                                           value="<?php echo esc_url($external_url); ?>"
                                           style="margin-top: 10px;">
                                    <p style="font-size: 11px; color: #666; margin: 5px 0 0 0;">
                                        <?php _e('💡 Tip: Media library images load faster than external URLs', 'kingsland-holiday'); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <button type="button" id="add-manual-hotel" class="add-hotel"><?php _e('Add Hotel', 'kingsland-holiday'); ?></button>
        </div>
        
        <!-- API Hotels Tab -->
        <div class="hotel-tab-content" id="api-hotels">
            <p><strong><?php _e('Search Hotels (Database + API):', 'kingsland-holiday'); ?></strong></p>
            
            <div style="margin-bottom: 20px; padding: 15px; background: #f9f9f9; border-radius: 4px;">
                <label for="hotel-search-input" style="display: block; font-weight: bold; margin-bottom: 10px;">
                    <?php _e('Search Location:', 'kingsland-holiday'); ?>
                </label>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" id="hotel-search-input" placeholder="<?php _e('e.g., Jaipur, Mumbai, Darjeeling', 'kingsland-holiday'); ?>" 
                           style="flex: 1; padding: 8px;" value="<?php echo esc_attr($location ?: ''); ?>">
                    <button type="button" id="search-hotels-btn" class="button button-primary">
                        <?php _e('Search Hotels', 'kingsland-holiday'); ?>
                    </button>
                </div>
                <p style="margin: 10px 0 0 0; font-size: 12px; color: #666;">
                    <?php _e('This will search both your manual hotel database and external APIs for the best results.', 'kingsland-holiday'); ?>
                </p>
            </div>
            
            <div id="hotel-search-results" style="min-height: 50px;">
                <p style="text-align: center; color: #666; font-style: italic;">
                    <?php _e('Enter a location and click "Search Hotels" to find available hotels.', 'kingsland-holiday'); ?>
                </p>
            </div>
            
            <?php if (!empty($api_hotels)): ?>
                <div id="selected-api-hotels" style="margin-top: 20px; border-top: 1px solid #ddd; padding-top: 20px;">
                    <h4><?php _e('Selected Hotels for this Package:', 'kingsland-holiday'); ?></h4>
                    <?php foreach ($api_hotels as $hotel): ?>
                        <div class="hotel-item">
                            <h4><?php echo esc_html($hotel['name'] ?? 'Unnamed Hotel'); ?></h4>
                            <p><strong><?php _e('Location:', 'kingsland-holiday'); ?></strong> <?php echo esc_html($hotel['location'] ?? 'N/A'); ?></p>
                            <p><strong><?php _e('Rating:', 'kingsland-holiday'); ?></strong> <?php echo esc_html($hotel['rating'] ?? 'N/A'); ?></p>
                            <?php if (!empty($hotel['description'])): ?>
                                <p><?php echo esc_html($hotel['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            var hotelIndex = <?php echo count($manual_hotels); ?>;
            
            // Tab switching
            $('.hotel-tab').on('click', function() {
                var tab = $(this).data('tab');
                $('.hotel-tab').removeClass('active');
                $('.hotel-tab-content').removeClass('active');
                $(this).addClass('active');
                $('#' + tab + '-hotels').addClass('active');
            });
            
            // Add manual hotel
            $('#add-manual-hotel').on('click', function() {
                var hotelHtml = '<div class="hotel-item">' +
                    '<h4><?php _e('Hotel #', 'kingsland-holiday'); ?>' + (hotelIndex + 1) + 
                    '<button type="button" class="remove-hotel"><?php _e('Remove', 'kingsland-holiday'); ?></button></h4>' +
                    '<input type="text" name="manual_hotels[' + hotelIndex + '][name]" class="hotel-field" placeholder="<?php _e('Hotel name', 'kingsland-holiday'); ?>">' +
                    '<input type="text" name="manual_hotels[' + hotelIndex + '][location]" class="hotel-field small" placeholder="<?php _e('Location', 'kingsland-holiday'); ?>">' +
                    '<input type="text" name="manual_hotels[' + hotelIndex + '][rating]" class="hotel-field small" placeholder="<?php _e('Rating (e.g., 4.5)', 'kingsland-holiday'); ?>">' +
                    '<textarea name="manual_hotels[' + hotelIndex + '][description]" class="hotel-field" placeholder="<?php _e('Hotel description...', 'kingsland-holiday'); ?>" rows="3"></textarea>' +
                    '<div class="hotel-image-section">' +
                        '<label class="hotel-field-label"><?php _e('Hotel Image', 'kingsland-holiday'); ?></label>' +
                        '<div class="hotel-image-container">' +
                            '<div class="hotel-image-preview" style="display: none;">' +
                                '<img src="" alt="Hotel Image" style="max-width: 150px; height: auto; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 5px;">' +
                                '<div class="image-source-indicator" style="font-size: 11px; color: #666; margin-bottom: 5px; display: none;"></div>' +
                                '<button type="button" class="remove-hotel-image button" style="display: block; margin-top: 5px;"><?php _e('Remove Image', 'kingsland-holiday'); ?></button>' +
                            '</div>' +
                            '<button type="button" class="upload-hotel-image button"><?php _e('Upload Hotel Image', 'kingsland-holiday'); ?></button>' +
                            '<input type="hidden" name="manual_hotels[' + hotelIndex + '][image_id]" class="hotel-image-id" value="">' +
                            '<input type="url" name="manual_hotels[' + hotelIndex + '][image_url]" class="hotel-field hotel-image-url" placeholder="<?php _e('Or enter external image URL', 'kingsland-holiday'); ?>" style="margin-top: 10px;">' +
                            '<p style="font-size: 11px; color: #666; margin: 5px 0 0 0;"><?php _e('💡 Tip: Media library images load faster than external URLs', 'kingsland-holiday'); ?></p>' +
                        '</div>' +
                    '</div>' +
                    '</div>';
                
                $('#manual-hotels-container').append(hotelHtml);
                hotelIndex++;
                updateHotelNumbers();
            });
            
            // Hotel search functionality
            $('#search-hotels-btn').on('click', function() {
                var location = $('#hotel-search-input').val();
                var $resultsContainer = $('#hotel-search-results');
                var $button = $(this);
                
                if (!location) {
                    alert('<?php _e('Please enter a location to search', 'kingsland-holiday'); ?>');
                    return;
                }
                
                $button.prop('disabled', true).text('<?php _e('Searching...', 'kingsland-holiday'); ?>');
                $resultsContainer.html('<p style="text-align: center;"><i class="dashicons dashicons-update"></i> <?php _e('Searching hotels...', 'kingsland-holiday'); ?></p>');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'kingsland_search_hotels',
                        location: location,
                        nonce: '<?php echo wp_create_nonce('kingsland_hotel_search'); ?>'
                    },
                    success: function(response) {
                        if (response.success && response.hotels && response.hotels.length > 0) {
                            var html = '<h4><?php _e('Found Hotels:', 'kingsland-holiday'); ?> ' + response.hotels.length + '</h4>';
                            html += '<div style="max-height: 400px; overflow-y: auto;">';
                            
                            $.each(response.hotels, function(i, hotel) {
                                var sourceLabel = hotel.source === 'database' ? '<?php _e('Database', 'kingsland-holiday'); ?>' : '<?php _e('API', 'kingsland-holiday'); ?>';
                                var priceDisplay = hotel.price > 0 ? hotel.currency + ' ' + hotel.price : '<?php _e('Price on request', 'kingsland-holiday'); ?>';
                                
                                html += '<div class="hotel-search-result" style="border: 1px solid #ddd; margin: 10px 0; padding: 15px; background: #fff; border-radius: 4px;">';
                                html += '<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">';
                                html += '<h5 style="margin: 0; color: #333;">' + hotel.name + '</h5>';
                                html += '<span style="background: ' + (hotel.source === 'database' ? '#4CAF50' : '#2196F3') + '; color: white; padding: 2px 8px; border-radius: 12px; font-size: 11px;">' + sourceLabel + '</span>';
                                html += '</div>';
                                html += '<p style="margin: 5px 0;"><strong><?php _e('Location:', 'kingsland-holiday'); ?></strong> ' + (hotel.city || hotel.location || '') + '</p>';
                                if (hotel.address) {
                                    html += '<p style="margin: 5px 0;"><strong><?php _e('Address:', 'kingsland-holiday'); ?></strong> ' + hotel.address + '</p>';
                                }
                                html += '<p style="margin: 5px 0;"><strong><?php _e('Rating:', 'kingsland-holiday'); ?></strong> ' + (hotel.rating || 'N/A') + ' stars</p>';
                                html += '<p style="margin: 5px 0;"><strong><?php _e('Price:', 'kingsland-holiday'); ?></strong> ' + priceDisplay + '</p>';
                                if (hotel.description) {
                                    html += '<p style="margin: 5px 0; color: #666; font-size: 13px;">' + hotel.description.substring(0, 150) + '...</p>';
                                }
                                html += '<button type="button" class="button button-secondary add-api-hotel" data-hotel="' + encodeURIComponent(JSON.stringify(hotel)) + '">';
                                html += '<?php _e('Add to Package', 'kingsland-holiday'); ?></button>';
                                html += '</div>';
                            });
                            
                            html += '</div>';
                            $resultsContainer.html(html);
                        } else {
                            $resultsContainer.html('<div class="notice notice-warning inline"><p><?php _e('No hotels found for this location.', 'kingsland-holiday'); ?></p></div>');
                        }
                    },
                    error: function() {
                        $resultsContainer.html('<div class="notice notice-error inline"><p><?php _e('Search failed. Please try again.', 'kingsland-holiday'); ?></p></div>');
                    },
                    complete: function() {
                        $button.prop('disabled', false).text('<?php _e('Search Hotels', 'kingsland-holiday'); ?>');
                    }
                });
            });
            
            // Add hotel from search results
            $(document).on('click', '.add-api-hotel', function() {
                var hotelData = JSON.parse(decodeURIComponent($(this).data('hotel')));
                
                // Add to manual hotels section as a pre-filled entry
                var hotelHtml = '<div class="hotel-item api-hotel-item" style="border-left: 4px solid #2196F3;">' +
                    '<h4><?php _e('Hotel #', 'kingsland-holiday'); ?>' + (hotelIndex + 1) + 
                    ' <span style="color: #2196F3; font-size: 12px;">(<?php _e('From API', 'kingsland-holiday'); ?>)</span>' +
                    '<button type="button" class="remove-hotel"><?php _e('Remove', 'kingsland-holiday'); ?></button></h4>' +
                    '<input type="text" name="manual_hotels[' + hotelIndex + '][name]" class="hotel-field" value="' + hotelData.name + '">' +
                    '<input type="text" name="manual_hotels[' + hotelIndex + '][location]" class="hotel-field small" value="' + (hotelData.city || hotelData.location || '') + '">' +
                    '<input type="text" name="manual_hotels[' + hotelIndex + '][rating]" class="hotel-field small" value="' + (hotelData.rating || '') + '">' +
                    '<textarea name="manual_hotels[' + hotelIndex + '][description]" class="hotel-field" rows="3">' + (hotelData.description || '') + '</textarea>' +
                    '<input type="hidden" name="manual_hotels[' + hotelIndex + '][api_source]" value="1">' +
                    '</div>';
                
                $('#manual-hotels-container').append(hotelHtml);
                hotelIndex++;
                updateHotelNumbers();
                
                // Switch to manual hotels tab to show the added hotel
                $('.hotel-tab[data-tab="manual"]').click();
                
                // Show success message
                $(this).text('<?php _e('Added!', 'kingsland-holiday'); ?>').prop('disabled', true);
                setTimeout(() => {
                    $(this).text('<?php _e('Add to Package', 'kingsland-holiday'); ?>').prop('disabled', false);
                }, 2000);
            });
            
            // Remove manual hotel
            $(document).on('click', '.remove-hotel', function() {
                if (confirm('<?php _e('Are you sure you want to remove this hotel?', 'kingsland-holiday'); ?>')) {
                    $(this).closest('.hotel-item').remove();
                    updateHotelNumbers();
                    updateHotelIndexes();
                }
            });
            
            function updateHotelNumbers() {
                $('#manual-hotels-container .hotel-item').each(function(index) {
                    var $hotelItem = $(this);
                    var headerHtml = '<?php _e('Hotel #', 'kingsland-holiday'); ?>' + hotelNumber;
                    
                    // Add source indicator if it's from API
                    if ($hotelItem.hasClass('api-hotel-item')) {
                        headerHtml += ' <span style="color: #2196F3; font-size: 12px;">(<?php _e('From API', 'kingsland-holiday'); ?>)</span>';
                    }
                    
                    headerHtml += '<button type="button" class="remove-hotel"><?php _e('Remove', 'kingsland-holiday'); ?></button>';
                    
                    $hotelItem.find('h4').html(headerHtml);
                    
                    // Update data attribute for debugging
                    $hotelItem.attr('data-hotel-index', index);
                });
            }
            
            function updateHotelIndexes() {
                $('#manual-hotels-container .hotel-item').each(function(index) {
                    $(this).find('input[name*="[name]"]').attr('name', 'manual_hotels[' + index + '][name]');
                    $(this).find('input[name*="[location]"]').attr('name', 'manual_hotels[' + index + '][location]');
                    $(this).find('input[name*="[rating]"]').attr('name', 'manual_hotels[' + index + '][rating]');
                    $(this).find('textarea[name*="[description]"]').attr('name', 'manual_hotels[' + index + '][description]');
                    $(this).find('input[name*="[image_id]"]').attr('name', 'manual_hotels[' + index + '][image_id]');
                    $(this).find('input[name*="[image_url]"]').attr('name', 'manual_hotels[' + index + '][image_url]');
                });
                hotelIndex = $('#manual-hotels-container .hotel-item').length;
            }
            
            // Hotel Image Upload Functionality - FIXED: Unique uploader per hotel
            
            // Handle external URL input changes for live preview
            $(document).on('input blur', '.hotel-image-url', function() {
                var $input = $(this);
                var url = $input.val().trim();
                var $container = $input.closest('.hotel-image-container');
                var $preview = $container.find('.hotel-image-preview');
                var $img = $preview.find('img');
                var $indicator = $preview.find('.image-source-indicator');
                var $uploadBtn = $container.find('.upload-hotel-image');
                
                if (url && isValidImageUrl(url)) {
                    // Clear any media library selection first
                    $container.find('.hotel-image-id').val('');
                    
                    // Show external URL preview
                    $img.attr('src', url);
                    $indicator.html('<span style="color: #d63638;">🌐 <?php _e('External URL', 'kingsland-holiday'); ?></span>').show();
                    $preview.show();
                    $uploadBtn.hide();
                    $input.addClass('has-preview').removeClass('invalid-url');
                } else if (url && !isValidImageUrl(url)) {
                    // Show invalid URL indicator
                    $input.addClass('invalid-url').removeClass('has-preview');
                    if (!$container.find('.hotel-image-id').val()) {
                        $preview.hide();
                        $uploadBtn.show();
                    }
                } else {
                    // Empty URL
                    $input.removeClass('has-preview invalid-url');
                    if (!$container.find('.hotel-image-id').val()) {
                        // Hide preview if no valid URL and no media library image
                        $preview.hide();
                        $uploadBtn.show();
                    }
                }
            });
            
            // Validate image URL
            function isValidImageUrl(url) {
                return /\.(jpg|jpeg|png|gif|webp|svg)(\?.*)?$/i.test(url) || 
                       url.includes('unsplash.com') || 
                       url.includes('pixabay.com') || 
                       url.includes('pexels.com') ||
                       url.startsWith('data:image/');
            }
            
            // Handle upload button click - FIXED: Create unique uploader per hotel
            $(document).on('click', '.upload-hotel-image', function(e) {
                e.preventDefault();
                
                var button = $(this);
                var container = button.closest('.hotel-image-container');
                var hotelItem = button.closest('.hotel-item');
                var hotelIndex = $('#manual-hotels-container .hotel-item').index(hotelItem);
                
                // Create a NEW media uploader for each hotel to prevent conflicts
                var hotelMediaUploader = wp.media({
                    title: '<?php _e('Choose Hotel Image', 'kingsland-holiday'); ?> (#' + (hotelIndex + 1) + ')',
                    button: {
                        text: '<?php _e('Use this image', 'kingsland-holiday'); ?>'
                    },
                    multiple: false
                });
                
                // When an image is selected, run a callback specific to this hotel
                hotelMediaUploader.on('select', function() {
                    var attachment = hotelMediaUploader.state().get('selection').first().toJSON();
                    
                    console.log('Hotel #' + (hotelIndex + 1) + ' - Selected image:', attachment.filename);
                    
                    // Clear external URL first
                    container.find('.hotel-image-url').val('');
                    
                    // Set the image ID for THIS specific hotel
                    container.find('.hotel-image-id').val(attachment.id);
                    
                    // Show the image preview for THIS specific hotel
                    var preview = container.find('.hotel-image-preview');
                    var img = preview.find('img');
                    var indicator = preview.find('.image-source-indicator');
                    
                    img.attr('src', attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url);
                    indicator.html('<span style="color: #0073aa;">📁 <?php _e('Media Library', 'kingsland-holiday'); ?></span>').show();
                    preview.show();
                    
                    // Hide the upload button for THIS specific hotel
                    button.hide();
                    
                    console.log('Hotel #' + (hotelIndex + 1) + ' - Image updated successfully');
                });
                
                // Open the uploader dialog
                hotelMediaUploader.open();
            });
            
            // Handle remove image button click
            $(document).on('click', '.remove-hotel-image', function(e) {
                e.preventDefault();
                
                var container = $(this).closest('.hotel-image-container');
                
                // Clear both image ID and URL
                container.find('.hotel-image-id').val('');
                container.find('.hotel-image-url').val('');
                
                // Hide the preview
                container.find('.hotel-image-preview').hide();
                
                // Show the upload button
                container.find('.upload-hotel-image').show();
            });
        });
        </script>
    </div>
    <?php
}

// Save meta box data - ENHANCED with Multi-Image Gallery Support
function kingsland_theme_save_tour_package_meta($post_id) {
    if (!isset($_POST['kingsland_tour_package_nonce']) || !wp_verify_nonce($_POST['kingsland_tour_package_nonce'], 'kingsland_tour_package_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Handle Multi-Image Gallery (PRIORITY FEATURE)
    if (isset($_POST['package_gallery_ids'])) {
        $gallery_ids = sanitize_text_field($_POST['package_gallery_ids']);
        
        if (!empty($gallery_ids)) {
            // Clean and validate gallery IDs
            $gallery_array = array_filter(array_map('intval', explode(',', $gallery_ids)));
            
            // Verify all IDs are valid attachments
            $valid_ids = array();
            foreach ($gallery_array as $attachment_id) {
                if (wp_attachment_is_image($attachment_id)) {
                    $valid_ids[] = $attachment_id;
                }
            }
            
            if (!empty($valid_ids)) {
                update_post_meta($post_id, 'package_gallery_ids', implode(',', $valid_ids));
                
                // Set first image as featured image if none exists
                if (!has_post_thumbnail($post_id) && !empty($valid_ids[0])) {
                    set_post_thumbnail($post_id, $valid_ids[0]);
                }
                
                // Plugin-Theme Compatibility: Sync gallery changes to slideshow_images
                // Convert attachment IDs to URLs for plugin compatibility
                $gallery_urls = array();
                foreach ($valid_ids as $attachment_id) {
                    $url = wp_get_attachment_url($attachment_id);
                    if ($url) {
                        $gallery_urls[] = $url;
                    }
                }
                
                if (!empty($gallery_urls)) {
                    // Update slideshow_images with gallery URLs to maintain plugin compatibility
                    $existing_slideshow = get_post_meta($post_id, 'slideshow_images', true);
                    if (empty($existing_slideshow)) {
                        // Only update if slideshow_images is empty to avoid overwriting user data
                        update_post_meta($post_id, 'slideshow_images', implode(',', $gallery_urls));
                    }
                }
            } else {
                delete_post_meta($post_id, 'package_gallery_ids');
            }
        } else {
            delete_post_meta($post_id, 'package_gallery_ids');
        }
    }

    $fields = array(
        // Basic Details
        'duration', 'trip_location', 'accommodation', 'activities', 'stay_info', 
        'rating', 'hotel_star', 'group_size', 'difficulty_level', 'best_time',
        'transportation', 'meal_plan',
        
        // Pricing
        'price', 'old_price', 'deal', 'deal_text',
        
        // Advanced Details
        'highlights', 'itinerary', 'inclusions', 'exclusions', 'things_to_do',
        'cancellation_policy', 'terms_conditions', 'special_notes',
        
        // Media (Legacy Support)
        'gallery', 'slideshow_images', 'slideshow_captions', 'video_url', 'virtual_tour',
        
        // SEO & Additional
        'meta_description', 'meta_keywords', 'featured_tag', 'booking_deadline',
        'package_status', 'priority', 'contact_person', 'contact_phone', 'contact_email'
    );

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            // Use appropriate sanitization based on field type
            if (in_array($field, ['accommodation', 'activities', 'stay_info', 'highlights', 'itinerary', 'inclusions', 'exclusions', 'things_to_do', 'cancellation_policy', 'terms_conditions', 'special_notes', 'meta_description', 'slideshow_captions'])) {
                update_post_meta($post_id, $field, sanitize_textarea_field($_POST[$field]));
            } elseif (in_array($field, ['video_url', 'virtual_tour'])) {
                update_post_meta($post_id, $field, esc_url_raw($_POST[$field]));
            } elseif (in_array($field, ['contact_email'])) {
                update_post_meta($post_id, $field, sanitize_email($_POST[$field]));
            } elseif (in_array($field, ['price', 'old_price', 'rating'])) {
                update_post_meta($post_id, $field, floatval($_POST[$field]));
            } elseif (in_array($field, ['deal'])) {
                update_post_meta($post_id, $field, intval($_POST[$field]));
            } else {
                update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
            }
        }
    }

    // Save Policies meta fields separately to allow checkbox handling
    $show_policies = isset($_POST['show_policies']) ? '1' : '0';
    update_post_meta($post_id, 'show_policies', $show_policies);
    if (isset($_POST['package_policy'])) {
        $allowed = wp_kses_allowed_html('post');
        update_post_meta($post_id, 'package_policy', wp_kses_post($_POST['package_policy']));
    }
    if (isset($_POST['payment_policy'])) {
        update_post_meta($post_id, 'payment_policy', wp_kses_post($_POST['payment_policy']));
    }

    // Save Age Limits
    $show_age_limits = isset($_POST['show_age_limits']) ? '1' : '0';
    update_post_meta($post_id, 'show_age_limits', $show_age_limits);
    if (isset($_POST['age_limits']) && is_array($_POST['age_limits'])) {
        $clean = array();
        foreach ($_POST['age_limits'] as $item) {
            if (!is_array($item)) continue;
            $title = isset($item['title']) ? sanitize_text_field($item['title']) : '';
            $subtitle = isset($item['subtitle']) ? sanitize_text_field($item['subtitle']) : '';
            $range = isset($item['range']) ? sanitize_text_field($item['range']) : '';
            if ($title === '' && $range === '' && $subtitle === '') continue;
            $clean[] = array(
                'title' => $title,
                'subtitle' => $subtitle,
                'range' => $range,
            );
        }
        if (!empty($clean)) {
            update_post_meta($post_id, 'age_limits', $clean);
        } else {
            delete_post_meta($post_id, 'age_limits');
        }
    } else {
        delete_post_meta($post_id, 'age_limits');
    }

    // Handle destination relationships
    if (isset($_POST['tour_package_destinations']) && is_array($_POST['tour_package_destinations'])) {
        $selected_destination_ids = array_map('intval', $_POST['tour_package_destinations']);
        wp_set_post_terms($post_id, $selected_destination_ids, 'destination');
    } else {
        // Clear all destination relationships if none selected
        wp_set_post_terms($post_id, array(), 'destination');
    }

    // Handle selected hotels from API
    if (isset($_POST['selected_hotels']) && is_array($_POST['selected_hotels'])) {
        $selected_hotels = array();
        
        foreach ($_POST['selected_hotels'] as $hotel_data) {
            if (is_array($hotel_data)) {
                $cleaned_hotel = array(
                    'name' => sanitize_text_field($hotel_data['name']),
                    'city' => sanitize_text_field($hotel_data['city']),
                    'rating' => floatval($hotel_data['rating']),
                    'image' => esc_url_raw($hotel_data['image']),
                    'address' => sanitize_text_field($hotel_data['address']),
                    'price' => floatval($hotel_data['price'])
                );
                $selected_hotels[] = $cleaned_hotel;
            }
        }
        
        update_post_meta($post_id, 'selected_hotels', $selected_hotels);
    } else {
        delete_post_meta($post_id, 'selected_hotels');
    }

    // Handle itinerary days
    if (isset($_POST['itinerary_days']) && is_array($_POST['itinerary_days'])) {
        $itinerary_days = array();
        
        foreach ($_POST['itinerary_days'] as $day_data) {
            if (is_array($day_data)) {
                $cleaned_day = array(
                    'day_number' => intval($day_data['day_number']),
                    'title' => sanitize_text_field($day_data['title']),
                    'overview' => sanitize_textarea_field($day_data['overview']),
                    'highlights' => sanitize_textarea_field($day_data['highlights']),
                    'image' => esc_url_raw($day_data['image'])
                );
                $itinerary_days[] = $cleaned_day;
            }
        }
        
        // Sort by day number
        usort($itinerary_days, function($a, $b) {
            return $a['day_number'] - $b['day_number'];
        });
        
        // REVERSE MAPPING: Save in theme format
        update_post_meta($post_id, 'itinerary_days', $itinerary_days);
        
        // PLUGIN COMPATIBILITY: Also save in plugin format for dual compatibility
        $plugin_itinerary = array();
        foreach ($itinerary_days as $day) {
            $plugin_day = array(
                'day_title' => $day['title'],
                'day_label' => $day['title'], // Fallback
                'description' => $day['overview'], // Admin 'overview' → Plugin 'description'
                'day_tags' => !empty($day['highlights']) ? array_map('trim', explode("\n", $day['highlights'])) : array(), // Admin 'highlights' → Plugin 'day_tags'
                'overview' => $day['overview'], // Keep for compatibility
                'highlights' => $day['highlights'], // Keep for compatibility
                'image' => $day['image']
            );
            $plugin_itinerary[] = $plugin_day;
        }
        
        // Save in plugin format for cross-compatibility
        update_post_meta($post_id, 'itinerary', $plugin_itinerary);
        
    } else {
        delete_post_meta($post_id, 'itinerary_days');
        delete_post_meta($post_id, 'itinerary'); // Also clean up plugin format
    }

    // Handle package icons
    if (isset($_POST['package_icons']) && is_array($_POST['package_icons'])) {
        $package_icons = array_map('sanitize_text_field', $_POST['package_icons']);
        update_post_meta($post_id, 'package_icons', $package_icons);
    } else {
        delete_post_meta($post_id, 'package_icons');
    }

    // Handle FAQs
    if (isset($_POST['faqs']) && is_array($_POST['faqs'])) {
        $faqs = array();
        
        foreach ($_POST['faqs'] as $faq_data) {
            if (is_array($faq_data) && !empty($faq_data['question']) && !empty($faq_data['answer'])) {
                $cleaned_faq = array(
                    'question' => sanitize_text_field($faq_data['question']),
                    'answer' => sanitize_textarea_field($faq_data['answer'])
                );
                $faqs[] = $cleaned_faq;
            }
        }
        
        update_post_meta($post_id, 'faqs', $faqs);
    } else {
        delete_post_meta($post_id, 'faqs');
    }

    // Handle manual hotels
    if (isset($_POST['manual_hotels']) && is_array($_POST['manual_hotels'])) {
        $manual_hotels = array();
        
        foreach ($_POST['manual_hotels'] as $hotel_data) {
            if (is_array($hotel_data) && !empty($hotel_data['name'])) {
                $cleaned_hotel = array(
                    'name' => sanitize_text_field($hotel_data['name']),
                    'location' => sanitize_text_field($hotel_data['location']),
                    'rating' => sanitize_text_field($hotel_data['rating']),
                    'description' => sanitize_textarea_field($hotel_data['description']),
                    'image_id' => intval($hotel_data['image_id']),
                    'image_url' => esc_url_raw($hotel_data['image_url'])
                );
                $manual_hotels[] = $cleaned_hotel;
            }
        }
        
        update_post_meta($post_id, 'manual_hotels', $manual_hotels);
    } else {
        delete_post_meta($post_id, 'manual_hotels');
    }

    // Handle package offers save
    if (isset($_POST['kingsland_tour_package_offers_nonce']) && wp_verify_nonce($_POST['kingsland_tour_package_offers_nonce'], 'kingsland_tour_package_offers')) {
        
        // Save offer banner image
        if (isset($_POST['offer_banner_img'])) {
            $offer_banner_img = esc_url_raw($_POST['offer_banner_img']);
            if (!empty($offer_banner_img)) {
                update_post_meta($post_id, 'offer_banner_img', $offer_banner_img);
            } else {
                delete_post_meta($post_id, 'offer_banner_img');
            }
        }
        
        // Save package offers
        if (isset($_POST['package_offers']) && is_array($_POST['package_offers'])) {
            $package_offers = array();
            
            foreach ($_POST['package_offers'] as $offer_data) {
                if (is_array($offer_data) && !empty($offer_data['title'])) {
                    $cleaned_offer = array(
                        'title' => sanitize_text_field($offer_data['title']),
                        'description' => sanitize_textarea_field($offer_data['description']),
                        'discount' => intval($offer_data['discount']),
                        'type' => sanitize_text_field($offer_data['type']),
                        'valid_from' => sanitize_text_field($offer_data['valid_from']),
                        'valid_until' => sanitize_text_field($offer_data['valid_until']),
                        'active' => isset($offer_data['active']) ? '1' : '0'
                    );
                    $package_offers[] = $cleaned_offer;
                }
            }
            
            if (!empty($package_offers)) {
                update_post_meta($post_id, 'package_offers', $package_offers);
            } else {
                delete_post_meta($post_id, 'package_offers');
            }
        } else {
            delete_post_meta($post_id, 'package_offers');
        }
    }

    // Handle featured checkbox
    if (isset($_POST['featured'])) {
        update_post_meta($post_id, 'featured', '1');
    } else {
        delete_post_meta($post_id, 'featured');
    }

    // Handle best_selling checkbox
    if (isset($_POST['best_selling'])) {
        update_post_meta($post_id, 'best_selling', '1');
    } else {
        delete_post_meta($post_id, 'best_selling');
    }
}
add_action('save_post', 'kingsland_theme_save_tour_package_meta');

// Helper function to get package gallery for front-end display
if (!function_exists('kingsland_get_package_gallery')) {
function kingsland_get_package_gallery($post_id, $size = 'large') {
    if (empty($post_id)) {
        return array();
    }
    
    $gallery_images = array();
    
    // Always try to include featured image first
    if (has_post_thumbnail($post_id)) {
        $featured_id = get_post_thumbnail_id($post_id);
        $featured_url = wp_get_attachment_image_url($featured_id, $size);
        $featured_meta = wp_get_attachment_metadata($featured_id);
        $featured_alt = get_post_meta($featured_id, '_wp_attachment_image_alt', true);
        $featured_title = get_the_title($featured_id);
        
        if ($featured_url) {
            $gallery_images[] = array(
                'id' => $featured_id,
                'url' => $featured_url,
                'full_url' => wp_get_attachment_image_url($featured_id, 'full'),
                'thumbnail_url' => wp_get_attachment_image_url($featured_id, 'thumbnail'),
                'alt' => $featured_alt ?: $featured_title ?: 'Featured Image',
                'title' => $featured_title ?: 'Featured Image',
                'description' => get_post_field('post_content', $featured_id),
                'width' => isset($featured_meta['width']) ? $featured_meta['width'] : 0,
                'height' => isset($featured_meta['height']) ? $featured_meta['height'] : 0,
                'is_featured' => true
            );
        }
    }
    
    // Then add gallery images
    $gallery_ids = get_post_meta($post_id, 'package_gallery_ids', true);
    
    if (!empty($gallery_ids)) {
        $ids = explode(',', $gallery_ids);
        $featured_id = has_post_thumbnail($post_id) ? get_post_thumbnail_id($post_id) : 0;
        
        foreach ($ids as $attachment_id) {
            $attachment_id = intval($attachment_id);
            
            // Skip if this is the featured image (already added)
            if ($attachment_id === $featured_id) {
                continue;
            }
            
            if (wp_attachment_is_image($attachment_id)) {
                $image_url = wp_get_attachment_image_url($attachment_id, $size);
                $image_meta = wp_get_attachment_metadata($attachment_id);
                $image_alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
                $image_title = get_the_title($attachment_id);
                $image_description = get_post_field('post_content', $attachment_id);
                
                if ($image_url) {
                    $gallery_images[] = array(
                        'id' => $attachment_id,
                        'url' => $image_url,
                        'full_url' => wp_get_attachment_image_url($attachment_id, 'full'),
                        'thumbnail_url' => wp_get_attachment_image_url($attachment_id, 'thumbnail'),
                        'alt' => $image_alt ?: $image_title,
                        'title' => $image_title,
                        'description' => $image_description,
                        'width' => isset($image_meta['width']) ? $image_meta['width'] : 0,
                        'height' => isset($image_meta['height']) ? $image_meta['height'] : 0,
                        'is_featured' => false
                    );
                }
            }
        }
    }
    
    // Fallback to legacy gallery if no gallery images found (but still have featured image)
    if (empty($gallery_ids) || count($gallery_images) <= 1) {
        $legacy_gallery = get_post_meta($post_id, 'gallery', true);
        if (!empty($legacy_gallery)) {
            $urls = array_filter(array_map('trim', explode(',', $legacy_gallery)));
            foreach ($urls as $index => $url) {
                $gallery_images[] = array(
                    'id' => 0,
                    'url' => $url,
                    'full_url' => $url,
                    'thumbnail_url' => $url,
                    'alt' => 'Gallery Image ' . ($index + 1),
                    'title' => 'Gallery Image ' . ($index + 1),
                    'description' => '',
                    'width' => 0,
                    'height' => 0,
                    'is_featured' => false
                );
            }
        }
    }
    
    return $gallery_images;
}
} // End function_exists check

/**
 * Get FAQ data for a tour package
 */
if (!function_exists('kingsland_get_package_faqs')) {
function kingsland_get_package_faqs($post_id) {
    if (empty($post_id)) {
        return array();
    }
    
    $faqs = get_post_meta($post_id, 'faqs', true);
    return is_array($faqs) ? $faqs : array();
}
}

/**
 * Get manual hotels data for a tour package
 */
if (!function_exists('kingsland_get_package_hotels')) {
function kingsland_get_package_hotels($post_id) {
    if (empty($post_id)) {
        return array();
    }
    
    $manual_hotels = get_post_meta($post_id, 'manual_hotels', true);
    $api_hotels = get_post_meta($post_id, 'api_hotels', true);
    
    return array(
        'manual' => is_array($manual_hotels) ? $manual_hotels : array(),
        'api' => is_array($api_hotels) ? $api_hotels : array()
    );
}
}

/**
 * Display FAQ section for tour package
 */
if (!function_exists('kingsland_display_package_faqs')) {
function kingsland_display_package_faqs($post_id, $options = array()) {
    $faqs = kingsland_get_package_faqs($post_id);
    
    if (empty($faqs)) {
        return '';
    }
    
    $defaults = array(
        'show_title' => true,
        'title' => __('Frequently Asked Questions', 'kingsland-holiday'),
        'accordion' => true,
        'container_class' => 'package-faqs-section'
    );
    
    $options = array_merge($defaults, $options);
    
    ob_start();
    ?>
    <div class="<?php echo esc_attr($options['container_class']); ?>">
        <?php if ($options['show_title']): ?>
            <h3 class="faqs-title"><?php echo esc_html($options['title']); ?></h3>
        <?php endif; ?>
        
        <div class="faqs-container">
            <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item" data-index="<?php echo $index; ?>">
                    <div class="faq-question" <?php if ($options['accordion']): ?>onclick="toggleFAQ(<?php echo $index; ?>)"<?php endif; ?>>
                        <h4><?php echo esc_html($faq['question']); ?></h4>
                        <?php if ($options['accordion']): ?>
                            <span class="faq-toggle">+</span>
                        <?php endif; ?>
                    </div>
                    <div class="faq-answer <?php echo $options['accordion'] ? 'accordion-content' : ''; ?>">
                        <p><?php echo wp_kses_post(nl2br($faq['answer'])); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php if ($options['accordion']): ?>
    <style>
    .faqs-container .faq-item {
        border: 1px solid #ddd;
        margin-bottom: 10px;
        border-radius: 5px;
        overflow: hidden;
    }
    .faq-question {
        background: #f8f9fa;
        padding: 15px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0;
        border-bottom: 1px solid #ddd;
    }
    .faq-question h4 {
        margin: 0;
        font-size: 16px;
        color: #333;
    }
    .faq-toggle {
        font-size: 20px;
        font-weight: bold;
        color: #666;
        transition: transform 0.3s ease;
    }
    .faq-item.active .faq-toggle {
        transform: rotate(45deg);
    }
    .accordion-content {
        display: none;
        padding: 15px;
        background: #fff;
    }
    .faq-item.active .accordion-content {
        display: block;
    }
    .faq-answer p {
        margin: 0;
        line-height: 1.6;
    }
    </style>
    
    <script>
    function toggleFAQ(index) {
        const faqItem = document.querySelector('.faq-item[data-index="' + index + '"]');
        faqItem.classList.toggle('active');
    }
    </script>
    <?php endif; ?>
    
    <?php
    return ob_get_clean();
}
}

/**
 * Display hotels section for tour package
 */
if (!function_exists('kingsland_display_package_hotels')) {
function kingsland_display_package_hotels($post_id, $options = array()) {
    $hotels_data = kingsland_get_package_hotels($post_id);
    $manual_hotels = $hotels_data['manual'];
    $api_hotels = $hotels_data['api'];
    
    if (empty($manual_hotels) && empty($api_hotels)) {
        return '';
    }
    
    $defaults = array(
        'show_title' => true,
        'title' => __('Accommodation Options', 'kingsland-holiday'),
        'show_manual' => true,
        'show_api' => true,
        'container_class' => 'package-hotels-section'
    );
    
    $options = array_merge($defaults, $options);
    
    ob_start();
    ?>
    <div class="<?php echo esc_attr($options['container_class']); ?>">
        <?php if ($options['show_title']): ?>
            <h3 class="hotels-title"><?php echo esc_html($options['title']); ?></h3>
        <?php endif; ?>
        
        <div class="hotels-container">
            <?php if ($options['show_manual'] && !empty($manual_hotels)): ?>
                <div class="manual-hotels">
                    <?php foreach ($manual_hotels as $hotel): ?>
                        <div class="hotel-item">
                            <div class="hotel-content">
                                <h4 class="hotel-name"><?php echo esc_html($hotel['name']); ?></h4>
                                
                                <?php if (!empty($hotel['location'])): ?>
                                    <p class="hotel-location">
                                        <span class="location-icon">📍</span>
                                        <?php echo esc_html($hotel['location']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if (!empty($hotel['rating'])): ?>
                                    <p class="hotel-rating">
                                        <span class="rating-icon">⭐</span>
                                        <?php echo esc_html($hotel['rating']); ?> Rating
                                    </p>
                                <?php endif; ?>
                                
                                <?php if (!empty($hotel['description'])): ?>
                                    <p class="hotel-description"><?php echo wp_kses_post(nl2br($hotel['description'])); ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <?php 
                            // Priority: uploaded image (image_id) over external URL (image_url)
                            $hotel_image_url = '';
                            $hotel_image_alt = esc_attr($hotel['name']);
                            
                            if (!empty($hotel['image_id'])) {
                                // Use uploaded image from media library
                                $hotel_image_url = wp_get_attachment_image_url($hotel['image_id'], 'medium');
                                $attachment = get_post($hotel['image_id']);
                                if ($attachment) {
                                    $hotel_image_alt = get_post_meta($hotel['image_id'], '_wp_attachment_image_alt', true) ?: $hotel_image_alt;
                                }
                            } elseif (!empty($hotel['image_url'])) {
                                // Fallback to external URL
                                $hotel_image_url = $hotel['image_url'];
                            }
                            ?>
                            
                            <?php if ($hotel_image_url): ?>
                                <div class="hotel-image">
                                    <img src="<?php echo esc_url($hotel_image_url); ?>" 
                                         alt="<?php echo $hotel_image_alt; ?>"
                                         loading="lazy">
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($options['show_api'] && !empty($api_hotels)): ?>
                <div class="api-hotels">
                    <h4><?php _e('Recommended Hotels', 'kingsland-holiday'); ?></h4>
                    <?php foreach ($api_hotels as $hotel): ?>
                        <div class="hotel-item api-hotel">
                            <div class="hotel-content">
                                <h5 class="hotel-name"><?php echo esc_html($hotel['name'] ?? 'Unnamed Hotel'); ?></h5>
                                
                                <?php if (!empty($hotel['location'])): ?>
                                    <p class="hotel-location">
                                        <span class="location-icon">📍</span>
                                        <?php echo esc_html($hotel['location']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if (!empty($hotel['rating'])): ?>
                                    <p class="hotel-rating">
                                        <span class="rating-icon">⭐</span>
                                        <?php echo esc_html($hotel['rating']); ?> Rating
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <style>
    .package-hotels-section {
        margin: 20px 0;
    }
    .hotels-container .hotel-item {
        display: flex;
        gap: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .hotel-content {
        flex: 1;
    }
    .hotel-name {
        margin: 0 0 10px 0;
        color: #333;
        font-size: 18px;
    }
    .hotel-location, .hotel-rating {
        margin: 5px 0;
        color: #666;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .hotel-description {
        margin: 10px 0 0 0;
        line-height: 1.6;
        color: #555;
    }
    .hotel-image {
        flex: 0 0 200px;
    }
    .hotel-image img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 5px;
    }
    .api-hotel {
        border-left: 4px solid #007cba;
    }
    @media (max-width: 768px) {
        .hotel-item {
            flex-direction: column;
        }
        .hotel-image {
            flex: none;
        }
    }
    </style>
    
    <?php
    return ob_get_clean();
}
}

// Helper function to display package gallery slider
if (!function_exists('kingsland_display_package_gallery')) {
function kingsland_display_package_gallery($post_id, $options = array()) {
    $defaults = array(
        'show_thumbnails' => true,
        'show_captions' => true,
        'autoplay' => false,
        'autoplay_delay' => 3000,
        'show_controls' => true,
        'lazy_load' => true,
        'image_size' => 'large'
    );
    
    $options = wp_parse_args($options, $defaults);
    $gallery_images = kingsland_get_package_gallery($post_id, $options['image_size']);
    
    if (empty($gallery_images)) {
        return '';
    }
    
    $unique_id = 'gallery-' . $post_id . '-' . wp_rand(1000, 9999);
    
    ob_start();
    ?>
    <div class="kingsland-package-gallery" id="<?php echo esc_attr($unique_id); ?>">
        <div class="gallery-main-slider">
            <?php foreach ($gallery_images as $index => $image) : ?>
                <div class="gallery-slide" data-index="<?php echo $index; ?>">
                    <?php if (isset($image['is_featured']) && $image['is_featured']) : ?>
                        <div class="featured-badge">
                            <i class="fas fa-star"></i>
                            <span>Featured</span>
                        </div>
                    <?php endif; ?>
                    <img 
                        src="<?php echo $options['lazy_load'] && $index > 0 ? 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7' : esc_url($image['url']); ?>"
                        <?php if ($options['lazy_load'] && $index > 0) : ?>
                            data-src="<?php echo esc_url($image['url']); ?>"
                            class="lazy-load"
                        <?php endif; ?>
                        alt="<?php echo esc_attr($image['alt']); ?>"
                        title="<?php echo esc_attr($image['title']); ?>"
                        data-full="<?php echo esc_url($image['full_url']); ?>"
                    >
                    <?php if ($options['show_captions'] && !empty($image['title'])) : ?>
                        <div class="gallery-caption">
                            <h4><?php echo esc_html($image['title']); ?></h4>
                            <?php if (!empty($image['description'])) : ?>
                                <p><?php echo esc_html($image['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if ($options['show_controls'] && count($gallery_images) > 1) : ?>
            <div class="gallery-controls">
                <button type="button" class="gallery-btn gallery-prev" aria-label="Previous Image">
                    <i class="dashicons dashicons-arrow-left-alt2"></i>
                </button>
                <button type="button" class="gallery-btn gallery-next" aria-label="Next Image">
                    <i class="dashicons dashicons-arrow-right-alt2"></i>
                </button>
            </div>
            <!-- Fullscreen button positioned separately for better UX -->
            <button type="button" class="gallery-btn gallery-fullscreen" aria-label="Fullscreen">
                <i class="dashicons dashicons-fullscreen-alt"></i>
            </button>
        <?php endif; ?>
        
        <?php if ($options['show_thumbnails'] && count($gallery_images) > 1) : ?>
            <div class="gallery-thumbnails">
                <?php foreach ($gallery_images as $index => $image) : ?>
                    <button type="button" class="gallery-thumb <?php echo $index === 0 ? 'active' : ''; ?> <?php echo isset($image['is_featured']) && $image['is_featured'] ? 'featured-thumb' : ''; ?>" data-index="<?php echo $index; ?>">
                        <img src="<?php echo esc_url($image['thumbnail_url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                        <?php if (isset($image['is_featured']) && $image['is_featured']) : ?>
                            <div class="thumb-featured-indicator">
                                <i class="fas fa-star"></i>
                            </div>
                        <?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <div class="gallery-counter">
            <span class="current">1</span> / <span class="total"><?php echo count($gallery_images); ?></span>
        </div>
    </div>
    
    <style>
    .kingsland-package-gallery {
        position: relative;
        background: #000;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    }
    
    .gallery-main-slider {
        position: relative;
        width: 100%;
        height: 400px;
        overflow: hidden;
    }
    
    .gallery-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 0.5s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .gallery-slide.active {
        opacity: 1;
    }
    
    .gallery-slide img {
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
        cursor: pointer;
    }
    
    .gallery-slide img.lazy-load {
        filter: blur(5px);
        transition: filter 0.3s ease;
    }
    
    .gallery-slide img.loaded {
        filter: none;
    }
    
    .gallery-caption {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.8));
        color: white;
        padding: 20px;
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }
    
    .gallery-slide:hover .gallery-caption {
        transform: translateY(0);
    }
    
    .gallery-caption h4 {
        margin: 0 0 5px 0;
        font-size: 18px;
    }
    
    .gallery-caption p {
        margin: 0;
        font-size: 14px;
        opacity: 0.9;
    }
    
    .gallery-controls {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        transform: translateY(-50%);
        display: flex;
        justify-content: space-between;
        pointer-events: none;
        padding: 0 20px;
    }
    
    .gallery-btn {
        background: rgba(255,255,255,0.9);
        border: none;
        border-radius: 50%;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        pointer-events: auto;
        color: #333;
    }
    
    .gallery-btn:hover {
        background: white;
        transform: scale(1.1);
    }
    
    .gallery-fullscreen {
        position: absolute !important;
        top: 15px;
        right: 15px;
        z-index: 10;
        background: rgba(0,0,0,0.7) !important;
        color: white !important;
        border: 2px solid rgba(255,255,255,0.3);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    
    .gallery-fullscreen:hover {
        background: rgba(0,0,0,0.9) !important;
        border-color: rgba(255,255,255,0.6);
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }
    
    .gallery-fullscreen:active {
        transform: scale(0.95);
    }
    
    .gallery-fullscreen i {
        font-size: 18px;
    }
    
    .gallery-thumbnails {
        border: black 2px solid;
    border-radius: 12px;
    
        display: flex;
        justify-content: center;
        gap: 8px;
        padding: 15px;
        background: white;
        overflow-x: auto;
        scrollbar-width: thin;
    }
    
    .gallery-thumb {
        flex-shrink: 0;
        border: 2px solid transparent;
        border-radius: 6px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s ease;
        background: none;
        padding: 0;
    }
    
    .gallery-thumb.active {
        border-color: #007cba;
        transform: scale(1.05);
    }
    
    .gallery-thumb img {
        width: 60px;
        height: 40px;
        object-fit: cover;
        display: block;
    }
    
    .gallery-counter {
        position: absolute;
        top: 20px;
        left: 20px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 500;
    }
    
    @media (max-width: 768px) {
        .gallery-main-slider {
            height: 250px;
        }
        
        .gallery-controls {
            padding: 0 10px;
        }
        
        .gallery-btn {
            width: 36px;
            height: 36px;
        }
        
        .gallery-fullscreen {
            top: 10px;
            right: 10px;
            width: 40px !important;
            height: 40px !important;
            background: rgba(0,0,0,0.8) !important;
        }
        
        .gallery-fullscreen i {
            font-size: 16px;
        }
        
        .gallery-thumbnails {
            padding: 10px;
            gap: 5px;
        }
        
        .gallery-thumb img {
            width: 50px;
            height: 35px;
        }
    }
    </style>
    
    <script>
    (function() {
        var gallery = document.getElementById('<?php echo esc_js($unique_id); ?>');
        if (!gallery) return;
        
        var slides = gallery.querySelectorAll('.gallery-slide');
        var thumbs = gallery.querySelectorAll('.gallery-thumb');
        var currentSlide = 0;
        var totalSlides = slides.length;
        
        // Initialize first slide
        if (slides[0]) slides[0].classList.add('active');
        
        // Navigation functions
        function showSlide(index) {
            slides.forEach(function(slide) { slide.classList.remove('active'); });
            thumbs.forEach(function(thumb) { thumb.classList.remove('active'); });
            
            if (slides[index]) {
                slides[index].classList.add('active');
                // Lazy load image
                var img = slides[index].querySelector('img.lazy-load');
                if (img && img.dataset.src) {
                    img.src = img.dataset.src;
                    img.classList.remove('lazy-load');
                    img.classList.add('loaded');
                }
            }
            
            if (thumbs[index]) thumbs[index].classList.add('active');
            
            currentSlide = index;
            updateCounter();
        }
        
        function nextSlide() {
            showSlide((currentSlide + 1) % totalSlides);
        }
        
        function prevSlide() {
            showSlide((currentSlide - 1 + totalSlides) % totalSlides);
        }
        
        function updateCounter() {
            var counter = gallery.querySelector('.gallery-counter .current');
            if (counter) counter.textContent = currentSlide + 1;
        }
        
        // Event listeners
        var nextBtn = gallery.querySelector('.gallery-next');
        var prevBtn = gallery.querySelector('.gallery-prev');
        var fullscreenBtn = gallery.querySelector('.gallery-fullscreen');
        
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);
        
        // Thumbnail clicks
        thumbs.forEach(function(thumb, index) {
            thumb.addEventListener('click', function() {
                showSlide(index);
            });
        });
        
        // Image clicks for fullscreen
        slides.forEach(function(slide) {
            var img = slide.querySelector('img');
            if (img) {
                img.addEventListener('click', function() {
                    var fullUrl = img.dataset.full || img.src;
                    window.open(fullUrl, '_blank');
                });
            }
        });
        
        // Fullscreen button
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', function() {
                var currentImg = slides[currentSlide].querySelector('img');
                if (currentImg) {
                    var fullUrl = currentImg.dataset.full || currentImg.src;
                    
                    // Try native fullscreen API first
                    if (gallery.requestFullscreen) {
                        gallery.requestFullscreen().catch(function() {
                            // Fallback to opening in new tab
                            window.open(fullUrl, '_blank');
                        });
                    } else if (gallery.webkitRequestFullscreen) {
                        gallery.webkitRequestFullscreen();
                    } else if (gallery.msRequestFullscreen) {
                        gallery.msRequestFullscreen();
                    } else {
                        // Fallback for older browsers
                        window.open(fullUrl, '_blank');
                    }
                }
            });
            
            // Add touch-friendly events for mobile
            fullscreenBtn.addEventListener('touchstart', function(e) {
                e.preventDefault();
                this.style.transform = 'scale(0.95)';
            });
            
            fullscreenBtn.addEventListener('touchend', function(e) {
                e.preventDefault();
                this.style.transform = 'scale(1)';
            });
        }
        
        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (gallery.querySelector('.gallery-slide.active')) {
                if (e.key === 'ArrowLeft') prevSlide();
                if (e.key === 'ArrowRight') nextSlide();
            }
        });
        
        // Touch/swipe support
        var startX = 0;
        var startY = 0;
        
        gallery.addEventListener('touchstart', function(e) {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
        });
        
        gallery.addEventListener('touchend', function(e) {
            if (!startX || !startY) return;
            
            var endX = e.changedTouches[0].clientX;
            var endY = e.changedTouches[0].clientY;
            
            var diffX = startX - endX;
            var diffY = startY - endY;
            
            // Only consider horizontal swipes
            if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 50) {
                if (diffX > 0) {
                    nextSlide(); // Swipe left - next
                } else {
                    prevSlide(); // Swipe right - prev
                }
            }
            
            startX = 0;
            startY = 0;
        });
        
        <?php if ($options['autoplay'] && count($gallery_images) > 1) : ?>
        // Autoplay
        setInterval(function() {
            nextSlide();
        }, <?php echo intval($options['autoplay_delay']); ?>);
        <?php endif; ?>
    })();
    </script>
    <?php
    
    return ob_get_clean();
}
} // End function_exists check

// Add admin styles for meta boxes
function kingsland_theme_admin_styles() {
    global $post_type;
    if ($post_type === 'tour_package') {
        wp_enqueue_media();
        wp_enqueue_script('jquery-ui-sortable');
        wp_enqueue_script('jquery-ui-draggable');
        wp_enqueue_script('jquery-ui-droppable');
        
        // Localize script for gallery functionality
        wp_localize_script('jquery', 'kingslandGalleryL10n', array(
            'noImagesYet' => __('No images added yet', 'kingsland-holiday'),
            'clickToStart' => __('Click "Add Images" to start building your gallery', 'kingsland-holiday'),
            'removeImage' => __('Remove Image', 'kingsland-holiday'),
            'setFeatured' => __('Set as Featured', 'kingsland-holiday'),
            'featured' => __('Featured', 'kingsland-holiday'),
            'confirmClearGallery' => __('Are you sure you want to remove all gallery images?', 'kingsland-holiday'),
            'migrating' => __('Migrating...', 'kingsland-holiday'),
            'noLegacyData' => __('No legacy gallery data found.', 'kingsland-holiday'),
            'migrateLegacy' => __('Migrate Legacy Gallery', 'kingsland-holiday'),
            'migrationSuccess' => __('Legacy gallery migrated successfully!', 'kingsland-holiday'),
            'addImages' => __('Add Images', 'kingsland-holiday'),
            'selectGalleryImages' => __('Select Gallery Images', 'kingsland-holiday')
        ));
        
        // Localize script for itinerary functionality
        wp_localize_script('jquery', 'kingslandItineraryL10n', array(
            'confirmRemoveDay' => __('Are you sure you want to remove this day?', 'kingsland-holiday'),
            'selectImage' => __('Select Image', 'kingsland-holiday'),
            'changeImage' => __('Change Image', 'kingsland-holiday'),
            'removeImage' => __('Remove Image', 'kingsland-holiday'),
          
            'useThisImage' => __('Use this image', 'kingsland-holiday'),
            'mediaLibraryNotAvailable' => __('WordPress media library is not available. Please refresh the page.', 'kingsland-holiday')
        ));
        
        ?>
        <script>
        console.log('🎯 Kingsland Admin Scripts: Tour package admin loaded');
        console.log('🎯 WordPress Media Available:', typeof wp !== 'undefined' && wp.media ? 'Yes' : 'No');
        console.log('🎯 jQuery Available:', typeof jQuery !== 'undefined' ? 'Yes' : 'No');
        console.log('🎯 Localization Objects:', typeof kingslandGalleryL10n !== 'undefined' && typeof kingslandItineraryL10n !== 'undefined' ? 'Yes' : 'No');
        
        // Master Gallery Admin JavaScript - Consolidated
        jQuery(document).ready(function($) {
            console.log('🎯 Initializing Gallery Admin JavaScript...');
            
            // Check if wp.media is available
            if (typeof wp === 'undefined' || !wp.media) {
                console.error('🎯 WordPress media library not available');
                return;
            }
            
            // Enhanced Gallery Management System
            var galleryData = {
                ids: [],
                featuredIndex: 0
            };
            
            // Initialize gallery
            initializeGallery();
            
            function initializeGallery() {
                console.log('🎯 Gallery: Initializing...');
                var galleryIds = $('#package_gallery_ids').val();
                if (galleryIds) {
                    galleryData.ids = galleryIds.split(',').filter(function(id) {
                        return id.trim() !== '';
                    });
                }
                
                // Plugin-Theme compatibility: Always attempt to show slideshow images in gallery interface
                var slideshowImages = $('#slideshow_images').val();
                if (slideshowImages && slideshowImages.trim()) {
                    console.log('🎯 Gallery: Found slideshow images, integrating with gallery interface...');
                    
                    // Always update slideshow preview
                    updateSlideshowPreview(slideshowImages);
                    
                    // NEW: Show slideshow images directly in gallery interface
                    integrateSlideshowIntoGallery(slideshowImages);
                } else {
                    // Clean up any slideshow integration notices
                    $('#slideshow-compatibility-notice, #slideshow-migration-notice, #slideshow-external-notice').remove();
                }
                
                console.log('🎯 Gallery: Found ' + galleryData.ids.length + ' existing images');
                renderGallery();
                updateGalleryStats();
            }
            
            function renderGallery() {
                var $grid = $('#kingsland-gallery-grid');
                $grid.empty();
                
                var totalItems = galleryData.ids.length + (galleryData.slideshowImages ? galleryData.slideshowImages.length : 0);
                
                if (totalItems === 0) {
                    showGalleryPlaceholder();
                    return;
                }
                
                // Render regular gallery images first
                galleryData.ids.forEach(function(attachmentId, index) {
                    loadGalleryItem(attachmentId, index, 'gallery');
                });
                
                // Render slideshow images
                if (galleryData.slideshowImages && galleryData.slideshowImages.length > 0) {
                    galleryData.slideshowImages.forEach(function(slideshowItem, index) {
                        loadSlideshowItem(slideshowItem, galleryData.ids.length + index);
                    });
                }
                
                // Make gallery sortable (including slideshow items)
                setTimeout(function() {
                    if ($grid.hasClass('ui-sortable')) {
                        $grid.sortable('destroy');
                    }
                    $grid.sortable({
                        items: '.kingsland-gallery-item',
                        placeholder: 'ui-sortable-placeholder',
                        helper: 'clone',
                        cursor: 'move',
                        tolerance: 'pointer',
                        update: function(event, ui) {
                            updateGalleryOrder();
                        }
                    });
                }, 500);
            }
            
            function showGalleryPlaceholder() {
                var $grid = $('#kingsland-gallery-grid');
                var noImagesText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.noImagesYet : 'No images added yet';
                var clickToStartText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.clickToStart : 'Click "Add Images" to start building your gallery';
                
                $grid.html(
                    '<div class="kingsland-gallery-placeholder">' +
                        '<span class="dashicons dashicons-format-gallery"></span>' +
                        '<p><strong>' + noImagesText + '</strong></p>' +
                        '<p>' + clickToStartText + '</p>' +
                    '</div>'
                );
            }
            
            function loadGalleryItem(attachmentId, index, type) {
                type = type || 'gallery';
                wp.media.attachment(attachmentId).fetch().then(function(attachment) {
                    var isFeatured = index === galleryData.featuredIndex;
                    var removeText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.removeImage : 'Remove Image';
                    var setFeaturedText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.setFeatured : 'Set as Featured';
                    var featuredText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.featured : 'Featured';
                    
                    var itemHtml = 
                        '<div class="kingsland-gallery-item" data-attachment-id="' + attachmentId + '" data-index="' + index + '" data-type="' + type + '">' +
                            '<img src="' + (attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url) + '" alt="' + (attachment.alt || '') + '" />' +
                            '<div class="gallery-item-controls">' +
                                '<button type="button" class="gallery-btn remove" title="' + removeText + '">×</button>' +
                                '<button type="button" class="gallery-btn featured ' + (isFeatured ? 'active' : '') + '" title="' + setFeaturedText + '">★</button>' +
                            '</div>' +
                            (isFeatured ? '<div class="gallery-item-badge">' + featuredText + '</div>' : '') +
                        '</div>';
                    
                    $('#kingsland-gallery-grid').append(itemHtml);
                    console.log('🎯 Gallery: Loaded ' + type + ' image ' + (index + 1));
                }).catch(function(error) {
                    console.error('🎯 Gallery: Error loading attachment ' + attachmentId, error);
                    // Remove invalid attachment ID
                    galleryData.ids = galleryData.ids.filter(function(id) {
                        return id !== attachmentId;
                    });
                    updateGalleryInput();
                });
            }
            
            function loadSlideshowItem(slideshowItem, index) {
                var removeText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.removeImage : 'Remove Image';
                
                var itemHtml = 
                    '<div class="kingsland-gallery-item slideshow-item" data-slideshow-id="' + slideshowItem.id + '" data-index="' + index + '" data-type="slideshow">' +
                        '<img src="' + slideshowItem.url + '" alt="' + slideshowItem.title + '" onerror="this.src=\'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTUwIiBoZWlnaHQ9IjEyMCIgdmlld0JveD0iMCAwIDE1MCAxMjAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxNTAiIGhlaWdodD0iMTIwIiBmaWxsPSIjZjVmNWY1Ii8+CjxwYXRoIGQ9Ik03NSA2MEM3My44OTU0IDYwIDczIDYwLjg5NTQgNzMgNjJWNjZINzdWNjJDNzcgNjAuODk1NCA3Ni4xMDQ2IDYwIDc1IDYwWiIgZmlsbD0iIzk5OTk5OSIvPgo8cGF0aCBkPSJNNTUgNDVDNTUuNTUyMyA0NSA1NiA0NS40NDc3IDU2IDQ2Vjc0QzU2IDc0LjU1MjMgNTUuNTUyMyA3NSA1NSA3NUg0NUM0NC40NDc3IDc1IDQ0IDc0LjU1MjMgNDQgNzRWNDZDNDQgNDUuNDQ3NyA0NC40NDc3IDQ1IDQ1IDQ1SDU1WiIgZmlsbD0iIzk5OTk5OSIvPgo8L3N2Zz4K\'" />' +
                        '<div class="gallery-item-controls">' +
                            '<button type="button" class="gallery-btn remove" title="' + removeText + '">×</button>' +
                            '<button type="button" class="gallery-btn convert" title="Convert to Media Library">📥</button>' +
                        '</div>' +
                        '<div class="gallery-item-badge slideshow-badge">Plugin Image</div>' +
                        '<div class="gallery-item-info">' +
                            '<small>' + slideshowItem.title + '</small>' +
                        '</div>' +
                    '</div>';
                
                $('#kingsland-gallery-grid').append(itemHtml);
                console.log('🎯 Gallery: Loaded slideshow image ' + (index + 1) + ': ' + slideshowItem.url);
            }
            
            function updateGalleryOrder() {
                var newOrder = [];
                $('#kingsland-gallery-grid .kingsland-gallery-item').each(function(index) {
                    var attachmentId = $(this).data('attachment-id');
                    newOrder.push(attachmentId);
                    $(this).attr('data-index', index);
                });
                
                galleryData.ids = newOrder;
                updateGalleryInput();
                updateGalleryStats();
                
                // Update featured badges
                var featuredText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.featured : 'Featured';
                $('#kingsland-gallery-grid .kingsland-gallery-item').each(function(index) {
                    var $item = $(this);
                    var $badge = $item.find('.gallery-item-badge');
                    var $featuredBtn = $item.find('.gallery-btn.featured');
                    
                    if (index === galleryData.featuredIndex) {
                        if ($badge.length === 0) {
                            $item.append('<div class="gallery-item-badge">' + featuredText + '</div>');
                        }
                        $featuredBtn.addClass('active');
                    } else {
                        $badge.remove();
                        $featuredBtn.removeClass('active');
                    }
                });
                
                console.log('🎯 Gallery: Order updated, new order:', galleryData.ids);
            }
            
            function updateGalleryInput() {
                $('#package_gallery_ids').val(galleryData.ids.join(','));
            }
            
            function updateSlideshowField() {
                if (galleryData.slideshowImages && galleryData.slideshowImages.length > 0) {
                    var urls = galleryData.slideshowImages.map(function(item) {
                        return item.url;
                    });
                    $('#slideshow_images').val(urls.join(','));
                    console.log('🎯 Gallery: Updated slideshow field to:', urls.join(','));
                } else {
                    $('#slideshow_images').val('');
                    console.log('🎯 Gallery: Cleared slideshow field');
                }
            }
            
            function updateGalleryStats() {
                var totalImages = galleryData.ids.length + (galleryData.slideshowImages ? galleryData.slideshowImages.length : 0);
                var slideshowCount = galleryData.slideshowImages ? galleryData.slideshowImages.length : 0;
                
                $('#gallery-count').text(totalImages);
                $('#featured-status').text(galleryData.ids.length > 0 ? 'Set' : 'None');
                
                // Add slideshow info to stats if present
                if (slideshowCount > 0) {
                    if ($('#slideshow-count').length === 0) {
                        $('.gallery-stats').append('<span id="slideshow-count"><strong>Plugin Images:</strong> ' + slideshowCount + '</span>');
                    } else {
                        $('#slideshow-count').html('<strong>Plugin Images:</strong> ' + slideshowCount);
                    }
                } else {
                    $('#slideshow-count').remove();
                }
            }
            
            // Add images button
            $('#kingsland-add-gallery-images').off('click.gallery').on('click.gallery', function(e) {
                e.preventDefault();
                console.log('🎯 Gallery: Add images button clicked');
                
                if (typeof wp === 'undefined' || !wp.media) {
                    alert('WordPress media library is not available. Please refresh the page.');
                    return;
                }
                
                var frameTitle = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.selectGalleryImages : 'Select Gallery Images';
                var buttonText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.addImages : 'Add to Gallery';
                
                var frame = wp.media({
                    title: frameTitle,
                    button: { text: buttonText },
                    multiple: true,
                    library: { type: 'image' }
                });
                
                frame.on('select', function() {
                    var attachments = frame.state().get('selection').toJSON();
                    console.log('🎯 Gallery: Selected ' + attachments.length + ' images');
                    
                    attachments.forEach(function(attachment) {
                        if (galleryData.ids.indexOf(attachment.id.toString()) === -1) {
                            galleryData.ids.push(attachment.id.toString());
                        }
                    });
                    
                    updateGalleryInput();
                    renderGallery();
                    updateGalleryStats();
                });
                
                frame.open();
            });
            
            // Clear gallery button
            $('#kingsland-clear-gallery').off('click.gallery').on('click.gallery', function(e) {
                e.preventDefault();
                
                if (galleryData.ids.length === 0) {
                    return;
                }
                
                var confirmText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.confirmClearGallery : 'Are you sure you want to remove all gallery images?';
                
                if (confirm(confirmText)) {
                    galleryData.ids = [];
                    galleryData.featuredIndex = 0;
                    updateGalleryInput();
                    renderGallery();
                    updateGalleryStats();
                    console.log('🎯 Gallery: All images cleared');
                }
            });
            
            // Merge slideshow to gallery button (Plugin-Theme compatibility)
            $(document).off('click.gallery', '#merge-slideshow-to-gallery').on('click.gallery', '#merge-slideshow-to-gallery', function(e) {
                e.preventDefault();
                
                var slideshowImages = $('#slideshow_images').val();
                if (!slideshowImages || !slideshowImages.trim()) {
                    alert('No slideshow images found to merge.');
                    return;
                }
                
                var confirmText = 'This will add slideshow images to the main gallery. Continue?';
                if (confirm(confirmText)) {
                    console.log('🎯 Gallery: User confirmed slideshow merge');
                    migrateSlideshowImages(slideshowImages, true); // true = append to existing gallery
                    $('#slideshow-compatibility-notice').fadeOut();
                }
            });
            
            // Gallery item controls (using event delegation)
            $(document).off('click.gallery', '.gallery-btn.remove').on('click.gallery', '.gallery-btn.remove', function(e) {
                e.preventDefault();
                var $item = $(this).closest('.kingsland-gallery-item');
                var itemType = $item.data('type');
                
                if (itemType === 'slideshow') {
                    // Handle slideshow item removal
                    var slideshowId = $item.data('slideshow-id');
                    console.log('🎯 Gallery: Removing slideshow image:', slideshowId);
                    
                    // Remove from slideshow images array
                    if (galleryData.slideshowImages) {
                        galleryData.slideshowImages = galleryData.slideshowImages.filter(function(item) {
                            return item.id !== slideshowId;
                        });
                    }
                    
                    // Update slideshow_images field
                    updateSlideshowField();
                    renderGallery();
                    updateGalleryStats();
                } else {
                    // Handle regular gallery item removal
                    var index = parseInt($item.data('index'));
                    var attachmentId = $item.data('attachment-id');
                    
                    console.log('🎯 Gallery: Removing image at index ' + index + ' (ID: ' + attachmentId + ')');
                    
                    // Remove from array
                    galleryData.ids.splice(index, 1);
                    
                    // Adjust featured index if necessary
                    if (galleryData.featuredIndex > index) {
                        galleryData.featuredIndex--;
                    } else if (galleryData.featuredIndex === index) {
                        galleryData.featuredIndex = 0; // Reset to first image
                    }
                    
                    updateGalleryInput();
                    renderGallery();
                    updateGalleryStats();
                }
            });
            
            // Convert slideshow image to media library
            $(document).off('click.gallery', '.gallery-btn.convert').on('click.gallery', '.gallery-btn.convert', function(e) {
                e.preventDefault();
                var $item = $(this).closest('.kingsland-gallery-item');
                var slideshowId = $item.data('slideshow-id');
                
                // Find the slideshow item
                var slideshowItem = null;
                if (galleryData.slideshowImages) {
                    slideshowItem = galleryData.slideshowImages.find(function(item) {
                        return item.id === slideshowId;
                    });
                }
                
                if (slideshowItem) {
                    console.log('🎯 Gallery: Converting slideshow image to media library:', slideshowItem.url);
                    
                    // Show loading state
                    $(this).text('⏳').prop('disabled', true);
                    
                    // Try to import the image
                    findOrImportSlideshowImage(slideshowItem.url, slideshowItem.index + 1).then(function(result) {
                        if (result.success && result.attachmentId) {
                            // Add to gallery
                            galleryData.ids.push(result.attachmentId.toString());
                            
                            // Remove from slideshow
                            galleryData.slideshowImages = galleryData.slideshowImages.filter(function(item) {
                                return item.id !== slideshowId;
                            });
                            
                            updateGalleryInput();
                            updateSlideshowField();
                            renderGallery();
                            updateGalleryStats();
                            
                            console.log('🎯 Gallery: Successfully converted slideshow image to attachment ID:', result.attachmentId);
                        } else {
                            alert('Could not convert image to media library: ' + (result.message || 'Unknown error'));
                            $(this).text('📥').prop('disabled', false);
                        }
                    }).catch(function(error) {
                        console.error('🎯 Gallery: Error converting slideshow image:', error);
                        alert('Error converting image: ' + error.message);
                        $(this).text('📥').prop('disabled', false);
                    });
                }
            });
            
            $(document).off('click.gallery', '.gallery-btn.featured').on('click.gallery', '.gallery-btn.featured', function(e) {
                e.preventDefault();
                var $item = $(this).closest('.kingsland-gallery-item');
                var index = parseInt($item.data('index'));
                
                console.log('🎯 Gallery: Setting featured image to index ' + index);
                
                // Update featured index
                galleryData.featuredIndex = index;
                
                // Update visual indicators
                var featuredText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.featured : 'Featured';
                $('#kingsland-gallery-grid .gallery-btn.featured').removeClass('active');
                $('#kingsland-gallery-grid .gallery-item-badge').remove();
                
                $(this).addClass('active');
                $item.append('<div class="gallery-item-badge">' + featuredText + '</div>');
                
                updateGalleryStats();
            });
            
            // Migrate legacy gallery
            $('#migrate-legacy-gallery').off('click.gallery').on('click.gallery', function(e) {
                e.preventDefault();
                var $button = $(this);
                
                var migratingText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.migrating : 'Migrating...';
                var noLegacyText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.noLegacyData : 'No legacy gallery data found.';
                var migrateButtonText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.migrateLegacy : 'Migrate Legacy Gallery';
                var successText = typeof kingslandGalleryL10n !== 'undefined' ? kingslandGalleryL10n.migrationSuccess : 'Legacy gallery migrated successfully!';
                
                $button.text(migratingText).prop('disabled', true);
                
                // Get legacy gallery URLs
                var legacyGallery = $('#legacy-gallery-data').val() || '';
                if (!legacyGallery) {
                    alert(noLegacyText);
                    $button.text(migrateButtonText).prop('disabled', false);
                    return;
                }
                
                var urls = legacyGallery.split(',').map(function(url) { return url.trim(); });
                var processed = 0;
                var newIds = [];
                
                urls.forEach(function(url) {
                    if (url) {
                        // Try to find attachment by URL
                        wp.media.library.query({ search: url }).more().then(function(attachments) {
                            processed++;
                            
                            if (attachments && attachments.length > 0) {
                                newIds.push(attachments[0].id.toString());
                            }
                            
                            if (processed === urls.length) {
                                galleryData.ids = newIds;
                                updateGalleryInput();
                                renderGallery();
                                updateGalleryStats();
                                
                                $('.legacy-gallery-notice').fadeOut();
                                alert(successText);
                                console.log('🎯 Gallery: Legacy migration completed');
                            }
                        });
                    }
                });
            });
            
            // Plugin-Theme Compatibility: Integrate slideshow images into gallery interface
            function integrateSlideshowIntoGallery(slideshowImageString) {
                var urls = slideshowImageString.split(',').map(function(url) { return url.trim(); }).filter(function(url) { return url.length > 0; });
                
                if (urls.length === 0) {
                    return;
                }
                
                console.log('🎯 Gallery: Integrating ' + urls.length + ' slideshow images into gallery interface');
                
                // Create slideshow gallery items
                galleryData.slideshowImages = [];
                
                urls.forEach(function(url, index) {
                    var slideshowItem = {
                        id: 'slideshow_' + index,
                        url: url,
                        type: 'slideshow',
                        isPlugin: true,
                        title: 'Plugin Slideshow Image ' + (index + 1),
                        index: index
                    };
                    galleryData.slideshowImages.push(slideshowItem);
                });
                
                // Show integration notice
                if ($('#slideshow-integration-notice').length === 0) {
                    $('#slideshow_images').after(
                        '<div id="slideshow-integration-notice" style="margin-top: 10px; padding: 10px; background: #e7f3ff; border: 1px solid #b3d9ff; border-radius: 4px; color: #004085;">' +
                        '<strong>🔗 Plugin Integration:</strong> ' + urls.length + ' slideshow images are now shown in the gallery above with blue borders. ' +
                        'You can reorder them with other gallery images or convert them individually. ' +
                        '<button type="button" class="button button-small" id="convert-all-slideshow" style="margin-left: 10px;">Convert All to Media Library</button>' +
                        '</div>'
                    );
                }
                
                console.log('🎯 Gallery: Slideshow integration complete');
            }
            
            // Plugin-Theme Compatibility: Migrate slideshow images to gallery (Enhanced Version)
            function migrateSlideshowImages(slideshowImageString, appendToExisting) {
                appendToExisting = appendToExisting || false;
                console.log('🎯 Gallery: Starting enhanced slideshow migration for:', slideshowImageString, 'Append mode:', appendToExisting);
                var urls = slideshowImageString.split(',').map(function(url) { return url.trim(); }).filter(function(url) { return url.length > 0; });
                
                if (urls.length === 0) {
                    console.log('🎯 Gallery: No valid slideshow URLs found');
                    renderGallery();
                    return;
                }
                
                console.log('🎯 Gallery: Migrating ' + urls.length + ' slideshow images...');
                var processed = 0;
                var migratedIds = [];
                var unmatchedUrls = [];
                
                urls.forEach(function(url, index) {
                    console.log('🎯 Gallery: Processing slideshow URL ' + (index + 1) + ':', url);
                    
                    // Try multiple methods to find or import the image
                    findOrImportSlideshowImage(url, index + 1).then(function(result) {
                        processed++;
                        
                        if (result.success && result.attachmentId) {
                            // Found or imported successfully
                            var attachmentId = result.attachmentId.toString();
                            
                            // Check if it's already in the gallery to avoid duplicates
                            if (galleryData.ids.indexOf(attachmentId) === -1) {
                                migratedIds.push(attachmentId);
                                console.log('🎯 Gallery: Successfully processed URL ' + (index + 1) + ' as attachment ID ' + attachmentId);
                            } else {
                                console.log('🎯 Gallery: Image already in gallery, skipping URL ' + (index + 1));
                            }
                        } else {
                            // Could not find or import
                            unmatchedUrls.push(url);
                            console.log('🎯 Gallery: Could not process URL ' + (index + 1) + ':', result.message || 'Unknown error');
                        }
                        
                        // Check if all URLs have been processed
                        if (processed === urls.length) {
                            if (migratedIds.length > 0) {
                                if (appendToExisting) {
                                    // Append to existing gallery
                                    galleryData.ids = galleryData.ids.concat(migratedIds);
                                    console.log('🎯 Gallery: Appended ' + migratedIds.length + ' new images to existing gallery');
                                } else {
                                    // Replace gallery
                                    galleryData.ids = migratedIds;
                                    console.log('🎯 Gallery: Replaced gallery with ' + migratedIds.length + ' migrated images');
                                }
                                updateGalleryInput();
                                
                                // Show success notice
                                var noticeHtml = '<div id="slideshow-migration-notice" style="margin-top: 10px; padding: 10px; background: #d1ecf1; border: 1px solid #bee5eb; border-radius: 4px; color: #0c5460;">' +
                                    '<strong>Plugin-Theme Compatibility:</strong> ' + migratedIds.length + ' slideshow images have been migrated to the main gallery above. ';
                                    
                                if (unmatchedUrls.length > 0) {
                                    noticeHtml += unmatchedUrls.length + ' images could not be automatically migrated (external URLs or missing files). ';
                                }
                                
                                noticeHtml += 'You can now manage the migrated images in the gallery above.' +
                                    '</div>';
                                
                                if ($('#slideshow-migration-notice').length === 0) {
                                    $('#slideshow_images').after(noticeHtml);
                                }
                            } else {
                                console.log('🎯 Gallery: No slideshow images could be migrated');
                                
                                // Show info notice about external URLs
                                if (unmatchedUrls.length > 0 && $('#slideshow-external-notice').length === 0) {
                                    $('#slideshow_images').after(
                                        '<div id="slideshow-external-notice" style="margin-top: 10px; padding: 10px; background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 4px; color: #856404;">' +
                                        '<strong>Slideshow Images Detected:</strong> ' + unmatchedUrls.length + ' slideshow images found but they are external URLs or not in your WordPress media library. ' +
                                        'To manage these images in the gallery above, please upload them to your WordPress media library first.' +
                                        '</div>'
                                    );
                                }
                            }
                            
                            renderGallery();
                            updateGalleryStats();
                        }
                    }).catch(function(error) {
                        processed++;
                        console.error('🎯 Gallery: Error processing slideshow URL ' + (index + 1) + ':', error);
                        unmatchedUrls.push(url);
                        
                        if (processed === urls.length) {
                            console.log('🎯 Gallery: Migration completed with errors');
                            renderGallery();
                            updateGalleryStats();
                        }
                    });
                });
            }
            
            // Enhanced function to find or import slideshow images
            function findOrImportSlideshowImage(url, urlIndex) {
                return new Promise(function(resolve, reject) {
                    // Method 1: Search media library by URL
                    wp.media.library.query({ search: url }).more().then(function(attachments) {
                        if (attachments && attachments.length > 0) {
                            resolve({
                                success: true,
                                attachmentId: attachments[0].id,
                                method: 'found_in_library'
                            });
                            return;
                        }
                        
                        // Method 2: Search by filename if URL contains one
                        var urlParts = url.split('/');
                        var filename = urlParts[urlParts.length - 1];
                        if (filename && filename.indexOf('.') > -1) {
                            wp.media.library.query({ search: filename }).more().then(function(filenameAttachments) {
                                if (filenameAttachments && filenameAttachments.length > 0) {
                                    resolve({
                                        success: true,
                                        attachmentId: filenameAttachments[0].id,
                                        method: 'found_by_filename'
                                    });
                                    return;
                                }
                                
                                // Method 3: Check if it's a local WordPress URL that we can match
                                var wpUploadsMatch = url.match(/\/wp-content\/uploads\/(.+)/);
                                if (wpUploadsMatch) {
                                    var uploadPath = wpUploadsMatch[1];
                                    wp.media.library.query({ search: uploadPath }).more().then(function(pathAttachments) {
                                        if (pathAttachments && pathAttachments.length > 0) {
                                            resolve({
                                                success: true,
                                                attachmentId: pathAttachments[0].id,
                                                method: 'found_by_path'
                                            });
                                            return;
                                        }
                                        
                                        // Could not find or import
                                        resolve({
                                            success: false,
                                            message: 'Image not found in media library and could not be imported automatically'
                                        });
                                    }).catch(function(pathError) {
                                        resolve({
                                            success: false,
                                            message: 'Error searching by path: ' + pathError.message
                                        });
                                    });
                                } else {
                                    // External URL or unrecognized format
                                    resolve({
                                        success: false,
                                        message: 'External URL or unrecognized format - manual upload required'
                                    });
                                }
                            }).catch(function(filenameError) {
                                resolve({
                                    success: false,
                                    message: 'Error searching by filename: ' + filenameError.message
                                });
                            });
                        } else {
                            resolve({
                                success: false,
                                message: 'Invalid URL format'
                            });
                        }
                    }).catch(function(searchError) {
                        resolve({
                            success: false,
                            message: 'Error searching media library: ' + searchError.message
                        });
                    });
                });
            }
            
            // Slideshow Preview Functions
            function updateSlideshowPreview(slideshowImageString) {
                var $previewContainer = $('#slideshow-preview-grid');
                var $previewItems = $('#slideshow-preview-items');
                
                if (!slideshowImageString || !slideshowImageString.trim()) {
                    $previewContainer.hide();
                    return;
                }
                
                var urls = slideshowImageString.split(',').map(function(url) { return url.trim(); }).filter(function(url) { return url.length > 0; });
                
                if (urls.length === 0) {
                    $previewContainer.hide();
                    return;
                }
                
                console.log('🎯 Gallery: Updating slideshow preview with ' + urls.length + ' images');
                
                $previewItems.empty();
                
                urls.forEach(function(url, index) {
                    var $item = $('<div>', {
                        'class': 'slideshow-preview-item',
                        'style': 'position: relative; text-align: center; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; background: #fff;'
                    });
                    
                    var $img = $('<img>', {
                        'src': url,
                        'alt': 'Slideshow Image ' + (index + 1),
                        'style': 'width: 100%; height: 80px; object-fit: cover; display: block;',
                        'loading': 'lazy'
                    });
                    
                    var $label = $('<div>', {
                        'style': 'padding: 4px; font-size: 11px; background: #f0f0f0; color: #333;',
                        'text': 'Image ' + (index + 1)
                    });
                    
                    // Handle image load errors
                    $img.on('error', function() {
                        $(this).attr('src', 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIwIiBoZWlnaHQ9IjgwIiB2aWV3Qm94PSIwIDAgMTIwIDgwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPgo8cmVjdCB3aWR0aD0iMTIwIiBoZWlnaHQ9IjgwIiBmaWxsPSIjZjVmNWY1Ii8+CjxwYXRoIGQ9Ik02MCA0MEM1OC44OTU0IDQwIDU4IDQwLjg5NTQgNTggNDJWNDZINjJWNDJDNjIgNDAuODk1NCA2MS4xMDQ2IDQwIDYwIDQwWiIgZmlsbD0iIzk5OTk5OSIvPgo8cGF0aCBkPSJNNDQgMzJDNDQuNTUyMyAzMiA0NSAzMi40NDc3IDQ1IDMzVjQ3QzQ1IDQ3LjU1MjMgNDQuNTUyMyA0OCA0NCA0OEgzNkMzNS40NDc3IDQ4IDM1IDQ3LjU1MjMgMzUgNDdWMzNDMzUgMzIuNDQ3NyAzNS40NDc3IDMyIDM2IDMySDQ0WiIgZmlsbD0iIzk5OTk5OSIvPgo8L3N2Zz4K');
                        $(this).parent().find('.slideshow-preview-label').text('Image ' + (index + 1) + ' (Error)');
                    });
                    
                    $item.append($img);
                    $item.append($label);
                    $previewItems.append($item);
                });
                
                $previewContainer.show();
            }
            
            // Listen for changes to slideshow images field
            $('#slideshow_images').on('input paste keyup', function() {
                var slideshowImages = $(this).val();
                updateSlideshowPreview(slideshowImages);
            });
            
            // Import help dialog functionality
            $('#import-slideshow-help').on('click', function(e) {
                e.preventDefault();
                $('#import-help-dialog').slideToggle();
            });
            
            $('#close-import-help').on('click', function(e) {
                e.preventDefault();
                $('#import-help-dialog').slideUp();
            });
            
            console.log('🎯 Gallery Admin JavaScript initialized successfully');
        });
        
        // Master Itinerary Admin JavaScript - Consolidated
        jQuery(document).ready(function($) {
            console.log('🎯 Initializing Itinerary Admin JavaScript...');
            
            // Check for required elements
            var $addButton = $('#add-itinerary-day');
            var $container = $('#itinerary-days-container');
            
            console.log('🎯 Add Day Button Found:', $addButton.length > 0);
            console.log('🎯 Container Found:', $container.length > 0);
            
            if ($addButton.length === 0 || $container.length === 0) {
                console.warn('🎯 Required elements not found - itinerary functionality may not work');
                return;
            }
            
            // Add New Day functionality for itinerary
            $addButton.off('click.itinerary').on('click.itinerary', function(e) {
                e.preventDefault();
                console.log('🎯 Add New Day button clicked');
                
                var dayCount = $container.find('.itinerary-day-item').length;
                var newIndex = dayCount;
                var dayNumber = dayCount + 1;
                
                console.log('🎯 Adding day number:', dayNumber, 'with index:', newIndex);
                
                var dayHtml = '<div class="itinerary-day-item" data-day-index="' + newIndex + '">' +
                    '<div class="day-header">' +
                        '<h4>Day <span class="day-number">' + dayNumber + '</span></h4>' +
                        '<button type="button" class="remove-day-btn button" style="background: #dc3545; color: white;">' +
                            '<span class="dashicons dashicons-trash"></span> Remove Day' +
                        '</button>' +
                    '</div>' +
                    '<div class="day-content">' +
                        '<div class="day-field">' +
                            '<label><strong>Day Title</strong></label>' +
                            '<input type="text" name="itinerary_days[' + newIndex + '][title]" value="" placeholder="e.g., Arrival & City Tour" class="widefat" />' +
                        '</div>' +
                        '<div class="day-field">' +
                            '<label><strong>Day Overview</strong> <small style="color: #666;">(Maps to plugin "day_description")</small></label>' +
                            '<textarea name="itinerary_days[' + newIndex + '][overview]" rows="3" class="widefat" placeholder="Detailed description of the day activities..."></textarea>' +
                        '</div>' +
                        '<div class="day-field">' +
                            '<label><strong>Day Highlights</strong> <small style="color: #666;">(Maps to plugin "day_tags")</small></label>' +
                            '<textarea name="itinerary_days[' + newIndex + '][highlights]" rows="2" class="widefat" placeholder="Key highlights for this day, one per line..."></textarea>' +
                        '</div>' +
                        '<div class="day-field">' +
                          
                            '<input type="hidden" name="itinerary_days[' + newIndex + '][image]" value="" class="day-image-input" />' +
                            '<div class="day-image-preview" style="margin-bottom: 10px;"></div>' +
                            '<button type="button" class="select-day-image button" data-day-index="' + newIndex + '">' +
                                (typeof kingslandItineraryL10n !== 'undefined' ? kingslandItineraryL10n.selectImage : 'Select Image') +
                            '</button>' +
                        '</div>' +
                        '<input type="hidden" name="itinerary_days[' + newIndex + '][day_number]" value="' + dayNumber + '" class="day-number-input" />' +
                    '</div>' +
                '</div>';
                
                $container.append(dayHtml);
                console.log('🎯 Day added successfully');
                
                // Update day numbers
                updateDayNumbers();
            });
            
            // Remove day functionality (using event delegation)
            $(document).off('click.itinerary', '.remove-day-btn').on('click.itinerary', '.remove-day-btn', function(e) {
                e.preventDefault();
                console.log('🎯 Remove day button clicked');
                
                var confirmMessage = typeof kingslandItineraryL10n !== 'undefined' ? 
                    kingslandItineraryL10n.confirmRemoveDay : 
                    'Are you sure you want to remove this day?';
                
                if (confirm(confirmMessage)) {
                    var dayNumber = $(this).closest('.itinerary-day-item').find('.day-number').text();
                    $(this).closest('.itinerary-day-item').remove();
                    console.log('🎯 Day removed:', dayNumber);
                    updateDayNumbers();
                }
            });
            
           
            
            
            // Function to update day numbers and indices
            function updateDayNumbers() {
                console.log('🎯 Updating day numbers...');
                $container.find('.itinerary-day-item').each(function(index) {
                    var $item = $(this);
                    var dayNumber = index + 1;
                    
                    // Update day header with proper structure
                    $item.find('.day-header h4 .day-number').text(dayNumber);
                    if ($item.find('.day-header h4 .day-number').length === 0) {
                        $item.find('.day-header h4').html('Day <span class="day-number">' + dayNumber + '</span>');
                    }
                    
                    // Update data attribute
                    $item.attr('data-day-index', index);
                    
                    // Update form field names
                    $item.find('input, textarea').each(function() {
                        var $field = $(this);
                        var name = $field.attr('name');
                        if (name && name.indexOf('itinerary_days[') === 0) {
                            var newName = name.replace(/itinerary_days\[\d+\]/, 'itinerary_days[' + index + ']');
                            $field.attr('name', newName);
                        }
                    });
                    
                  
                    
                    // Update hidden day number field
                    $item.find('.day-number-input').val(dayNumber);
                });
                
                var totalDays = $container.find('.itinerary-day-item').length;
                console.log('🎯 Day numbers updated. Total days:', totalDays);
            }
            
            console.log('🎯 Itinerary Admin JavaScript initialized successfully');
        });
        </script>
        <?php
        ?>
        <style>
        /* Clean admin interface for tour packages */
        .form-table th {
            width: 180px;
            vertical-align: top;
            padding-top: 15px;
        }
        
        .form-table td input[type="text"],
        .form-table td input[type="number"],
        .form-table td input[type="email"],
        .form-table td input[type="tel"],
        .form-table td input[type="url"],
        .form-table td input[type="date"],
        .form-table td textarea,
        .form-table td select {
            width: 100%;
            max-width: 500px;
        }
        
        .form-table td small {
            display: block;
            margin-top: 5px;
            color: #666;
            font-style: italic;
        }
        
        .form-table td .button {
            margin-top: 5px;
        }
        
        #tour_package_basic_details .form-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        #tour_package_advanced_details .form-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        #tour_package_seo .form-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .postbox-header h2 {
            font-size: 16px;
            font-weight: 600;
        }
        
        .inside {
            margin: 10px 0;
        }
        
        /* Sidebar styling */
        .postbox#tour_package_pricing {
            border-left: 4px solid #0073aa;
        }
        
        .postbox#tour_package_pricing .inside p {
            margin: 8px 0;
        }
        
        .postbox#tour_package_pricing .inside label {
            font-weight: 600;
        }

        /* Dashboard styling */
        .kingsland-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .kingsland-stat-card {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #0073aa;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .kingsland-stat-card:nth-child(2) { border-left-color: #00a32a; }
        .kingsland-stat-card:nth-child(3) { border-left-color: #ff6900; }
        .kingsland-stat-card:nth-child(4) { border-left-color: #8b5a2b; }
        .kingsland-stat-card:nth-child(5) { border-left-color: #8b5a2b; }
        .stat-icon {
            font-size: 24px;
            color: #0073aa;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            background: rgba(0,115,170,0.1);
            border-radius: 50%;
        }
        .stat-content h3 {
            margin: 0 0 5px 0;
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        .stat-content p {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
        }
        .stat-link {
            text-decoration: none;
            font-size: 13px;
            color: #0073aa;
        }
        .kingsland-dashboard-sections {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        .kingsland-recent-section {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .kingsland-recent-section h2 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #0073aa;
            padding-bottom: 10px;
        }
        @media (max-width: 768px) {
            .kingsland-stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
            .kingsland-dashboard-sections {
                grid-template-columns: 1fr;
            }
        }

        /* Itinerary Styles */
        .itinerary-day-item {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            position: relative;
        }
        .day-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        .day-header h4 {
            margin: 0;
            color: #0073aa;
            font-size: 16px;
            font-weight: bold;
        }
        .day-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .day-field {
            margin-bottom: 10px;
        }
        .day-field label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }
        .day-image-container {
            position: relative;
        }
        .day-image-preview {
            margin-bottom: 10px;
        }
        .no-image-placeholder {
            background: #fafafa;
        }
        .remove-day-btn {
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 12px;
        }
        .remove-day-btn:hover {
            background: #c82333 !important;
        }
        .itinerary-actions {
            text-align: center;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 4px;
        }
        @media (max-width: 768px) {
            .day-content {
                grid-template-columns: 1fr;
            }
            .day-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        /* Hotel Search Styling */
        #hotel-search-section {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background: #f9f9f9;
        }
        
        #hotel-search-input {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        
        #hotel-search-input:focus {
            border-color: #0073aa;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 115, 170, 0.3);
        }
        
        #search-hotels-btn {
            padding: 10px 20px;
            font-weight: 600;
        }
        
        .hotel-result-item {
            transition: all 0.3s ease;
        }
        
        .hotel-result-item:hover {
            background-color: #f0f8ff !important;
            border-color: #0073aa !important;
        }
        
        .selected-hotel-item {
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hotel-rating {
            font-size: 12px;
        }
        
        #selected-hotels-container h4 {
            color: #0073aa;
            border-bottom: 2px solid #0073aa;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        
        .notice {
            border-radius: 4px;
        }
        
        .remove-selected-hotel {
            background: #dc3545 !important;
            color: white !important;
            border-color: #dc3545 !important;
        }
        
        .remove-selected-hotel:hover {
            background: #c82333 !important;
            border-color: #c82333 !important;
        }
        </style>
    <?php
    }
}

// Package Offers & Banners Meta Box
function kingsland_theme_tour_package_offers_callback($post) {
    wp_nonce_field('kingsland_tour_package_offers', 'kingsland_tour_package_offers_nonce');
    
    // Get existing values
    $offer_banner_img = get_post_meta($post->ID, 'offer_banner_img', true);
    $package_offers = get_post_meta($post->ID, 'package_offers', true);
    if (!is_array($package_offers)) {
        $package_offers = array();
    }
    
    ?>
    <div class="package-offers-meta-box">
        <style>
        .package-offers-meta-box {
            padding: 10px 0;
        }
        .offer-tabs {
            border-bottom: 1px solid #ccc;
            margin-bottom: 20px;
        }
        .offer-tab {
            display: inline-block;
            padding: 10px 20px;
            background: #f1f1f1;
            border: 1px solid #ccc;
            cursor: pointer;
            margin-right: 5px;
            border-bottom: none;
        }
        .offer-tab.active {
            background: #fff;
            border-bottom: 1px solid #fff;
            margin-bottom: -1px;
        }
        .offer-tab-content {
            display: none;
        }
        .offer-tab-content.active {
            display: block;
        }
        .banner-upload-section {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background: #f9f9f9;
            margin-bottom: 20px;
        }
        .banner-preview {
            margin-bottom: 15px;
            text-align: center;
        }
        .banner-preview img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .offer-item {
            border: 1px solid #ddd;
            margin: 15px 0;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .offer-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .offer-header h4 {
            margin: 0;
            color: #0073aa;
            font-size: 16px;
        }
        .offer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .offer-field {
            margin-bottom: 15px;
        }
        .offer-field label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        .offer-field input,
        .offer-field textarea,
        .offer-field select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .offer-field textarea {
            height: 80px;
            resize: vertical;
        }
        .remove-offer {
            background: #dc3232;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        .remove-offer:hover {
            background: #a00;
        }
        .add-offer-btn {
            background: #0073aa;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .add-offer-btn:hover {
            background: #005a87;
        }
        .offer-type-selector {
            display: flex;
            gap: 15px;
            margin-top: 5px;
        }
        .offer-type-option label {
            font-weight: normal;
            margin-left: 5px;
        }
        @media (max-width: 768px) {
            .offer-grid {
                grid-template-columns: 1fr;
            }
        }
        </style>
        
        <div class="offer-tabs">
            <div class="offer-tab active" data-tab="banner"><?php _e('Offer Banner', 'kingsland-holiday'); ?></div>
            <div class="offer-tab" data-tab="multiple"><?php _e('Multiple Offers', 'kingsland-holiday'); ?></div>
        </div>
        
        <!-- Banner Upload Tab -->
        <div class="offer-tab-content active" id="banner-tab">
            <div class="banner-upload-section">
                <h4><?php _e('Single Offer Banner Image', 'kingsland-holiday'); ?></h4>
                <p class="description"><?php _e('Upload a promotional banner image for this package. This will be displayed at the top of the package details.', 'kingsland-holiday'); ?></p>
                
                <div class="banner-preview" id="banner-preview">
                    <?php if ($offer_banner_img): ?>
                        <img src="<?php echo esc_url($offer_banner_img); ?>" alt="Offer Banner" />
                        <button type="button" id="remove-banner" class="button" style="display: block; margin: 10px auto;"><?php _e('Remove Banner', 'kingsland-holiday'); ?></button>
                    <?php endif; ?>
                </div>
                
                <input type="hidden" id="offer_banner_img" name="offer_banner_img" value="<?php echo esc_attr($offer_banner_img); ?>" />
                <button type="button" id="upload-banner" class="button button-primary" <?php echo $offer_banner_img ? 'style="display: none;"' : ''; ?>>
                    <?php _e('Upload Offer Banner', 'kingsland-holiday'); ?>
                </button>
            </div>
        </div>
        
        <!-- Multiple Offers Tab -->
        <div class="offer-tab-content" id="multiple-tab">
            <div class="multiple-offers-section">
                <h4><?php _e('Package-Specific Offers', 'kingsland-holiday'); ?></h4>
                <p class="description"><?php _e('Create multiple promotional offers specific to this package. These offers will be displayed alongside the package details.', 'kingsland-holiday'); ?></p>
                
                <div id="package-offers-container">
                    <?php if (!empty($package_offers)): ?>
                        <?php foreach ($package_offers as $index => $offer): ?>
                            <div class="offer-item" data-index="<?php echo $index; ?>">
                                <div class="offer-header">
                                    <h4><?php _e('Offer #', 'kingsland-holiday'); ?><?php echo $index + 1; ?></h4>
                                    <button type="button" class="remove-offer"><?php _e('Remove', 'kingsland-holiday'); ?></button>
                                </div>
                                
                                <div class="offer-grid">
                                    <div class="offer-field">
                                        <label><?php _e('Offer Title', 'kingsland-holiday'); ?></label>
                                        <input type="text" name="package_offers[<?php echo $index; ?>][title]" 
                                               value="<?php echo esc_attr($offer['title'] ?? ''); ?>" 
                                               placeholder="<?php _e('e.g., Early Bird Discount', 'kingsland-holiday'); ?>" />
                                    </div>
                                    
                                    <div class="offer-field">
                                        <label><?php _e('Discount Percentage', 'kingsland-holiday'); ?></label>
                                        <input type="number" name="package_offers[<?php echo $index; ?>][discount]" 
                                               value="<?php echo esc_attr($offer['discount'] ?? ''); ?>" 
                                               min="0" max="100" placeholder="25" />
                                    </div>
                                </div>
                                
                                <div class="offer-field">
                                    <label><?php _e('Offer Description', 'kingsland-holiday'); ?></label>
                                    <textarea name="package_offers[<?php echo $index; ?>][description]" 
                                              placeholder="<?php _e('Describe the offer details...', 'kingsland-holiday'); ?>"><?php echo esc_textarea($offer['description'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="offer-grid">
                                    <div class="offer-field">
                                        <label><?php _e('Valid From', 'kingsland-holiday'); ?></label>
                                        <input type="date" name="package_offers[<?php echo $index; ?>][valid_from]" 
                                               value="<?php echo esc_attr($offer['valid_from'] ?? ''); ?>" />
                                    </div>
                                    
                                    <div class="offer-field">
                                        <label><?php _e('Valid Until', 'kingsland-holiday'); ?></label>
                                        <input type="date" name="package_offers[<?php echo $index; ?>][valid_until]" 
                                               value="<?php echo esc_attr($offer['valid_until'] ?? ''); ?>" />
                                    </div>
                                </div>
                                
                                <div class="offer-field">
                                    <label><?php _e('Offer Type', 'kingsland-holiday'); ?></label>
                                    <div class="offer-type-selector">
                                        <div class="offer-type-option">
                                            <input type="radio" name="package_offers[<?php echo $index; ?>][type]" 
                                                   id="offer_type_percentage_<?php echo $index; ?>" 
                                                   value="percentage" <?php checked($offer['type'] ?? '', 'percentage'); ?> />
                                            <label for="offer_type_percentage_<?php echo $index; ?>"><?php _e('Percentage Discount', 'kingsland-holiday'); ?></label>
                                        </div>
                                        <div class="offer-type-option">
                                            <input type="radio" name="package_offers[<?php echo $index; ?>][type]" 
                                                   id="offer_type_fixed_<?php echo $index; ?>" 
                                                   value="fixed" <?php checked($offer['type'] ?? '', 'fixed'); ?> />
                                            <label for="offer_type_fixed_<?php echo $index; ?>"><?php _e('Fixed Amount Discount', 'kingsland-holiday'); ?></label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="offer-field">
                                    <label>
                                        <input type="checkbox" name="package_offers[<?php echo $index; ?>][active]" 
                                               value="1" <?php checked($offer['active'] ?? '', '1'); ?> />
                                        <?php _e('Active (Show this offer)', 'kingsland-holiday'); ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <button type="button" id="add-package-offer" class="add-offer-btn">
                    <?php _e('Add New Offer', 'kingsland-holiday'); ?>
                </button>
            </div>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            var offerIndex = <?php echo count($package_offers); ?>;
            
            // Tab switching
            $('.offer-tab').on('click', function() {
                var tab = $(this).data('tab');
                $('.offer-tab').removeClass('active');
                $('.offer-tab-content').removeClass('active');
                $(this).addClass('active');
                $('#' + tab + '-tab').addClass('active');
            });
            
            // Banner upload
            $('#upload-banner').on('click', function(e) {
                e.preventDefault();
                var button = $(this);
                
                if (typeof wp === 'undefined' || !wp.media) {
                    alert('WordPress media library is not available.');
                    return;
                }
                
                var frame = wp.media({
                    title: '<?php _e('Select Offer Banner', 'kingsland-holiday'); ?>',
                    button: {
                        text: '<?php _e('Use this banner', 'kingsland-holiday'); ?>'
                    },
                    multiple: false,
                    library: {
                        type: 'image'
                    }
                });
                
                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();
                    $('#offer_banner_img').val(attachment.url);
                    $('#banner-preview').html(
                        '<img src="' + attachment.url + '" alt="Offer Banner" />' +
                        '<button type="button" id="remove-banner" class="button" style="display: block; margin: 10px auto;"><?php _e('Remove Banner', 'kingsland-holiday'); ?></button>'
                    );
                    button.hide();
                });
                
                frame.open();
            });
            
            // Remove banner
            $(document).on('click', '#remove-banner', function(e) {
                e.preventDefault();
                $('#offer_banner_img').val('');
                $('#banner-preview').html('');
                $('#upload-banner').show();
            });
            
            // Add new offer
            $('#add-package-offer').on('click', function(e) {
                e.preventDefault();
                
                var offerHtml = '<div class="offer-item" data-index="' + offerIndex + '">' +
                    '<div class="offer-header">' +
                        '<h4><?php _e('Offer #', 'kingsland-holiday'); ?>' + (offerIndex + 1) + '</h4>' +
                        '<button type="button" class="remove-offer"><?php _e('Remove', 'kingsland-holiday'); ?></button>' +
                    '</div>' +
                    '<div class="offer-grid">' +
                        '<div class="offer-field">' +
                            '<label><?php _e('Offer Title', 'kingsland-holiday'); ?></label>' +
                            '<input type="text" name="package_offers[' + offerIndex + '][title]" placeholder="<?php _e('e.g., Early Bird Discount', 'kingsland-holiday'); ?>" />' +
                        '</div>' +
                        '<div class="offer-field">' +
                            '<label><?php _e('Discount Percentage', 'kingsland-holiday'); ?></label>' +
                            '<input type="number" name="package_offers[' + offerIndex + '][discount]" min="0" max="100" placeholder="25" />' +
                        '</div>' +
                    '</div>' +
                    '<div class="offer-field">' +
                        '<label><?php _e('Offer Description', 'kingsland-holiday'); ?></label>' +
                        '<textarea name="package_offers[' + offerIndex + '][description]" placeholder="<?php _e('Describe the offer details...', 'kingsland-holiday'); ?>"></textarea>' +
                    '</div>' +
                    '<div class="offer-grid">' +
                        '<div class="offer-field">' +
                            '<label><?php _e('Valid From', 'kingsland-holiday'); ?></label>' +
                            '<input type="date" name="package_offers[' + offerIndex + '][valid_from]" />' +
                        '</div>' +
                        '<div class="offer-field">' +
                            '<label><?php _e('Valid Until', 'kingsland-holiday'); ?></label>' +
                            '<input type="date" name="package_offers[' + offerIndex + '][valid_until]" />' +
                        '</div>' +
                    '</div>' +
                    '<div class="offer-field">' +
                        '<label><?php _e('Offer Type', 'kingsland-holiday'); ?></label>' +
                        '<div class="offer-type-selector">' +
                            '<div class="offer-type-option">' +
                                '<input type="radio" name="package_offers[' + offerIndex + '][type]" id="offer_type_percentage_' + offerIndex + '" value="percentage" checked />' +
                                '<label for="offer_type_percentage_' + offerIndex + '"><?php _e('Percentage Discount', 'kingsland-holiday'); ?></label>' +
                            '</div>' +
                            '<div class="offer-type-option">' +
                                '<input type="radio" name="package_offers[' + offerIndex + '][type]" id="offer_type_fixed_' + offerIndex + '" value="fixed" />' +
                                '<label for="offer_type_fixed_' + offerIndex + '"><?php _e('Fixed Amount Discount', 'kingsland-holiday'); ?></label>' +
                            '</div>' +
                        '</div>' +
                    '</div>' +
                    '<div class="offer-field">' +
                        '<label>' +
                            '<input type="checkbox" name="package_offers[' + offerIndex + '][active]" value="1" checked />' +
                            '<?php _e('Active (Show this offer)', 'kingsland-holiday'); ?>' +
                        '</label>' +
                    '</div>' +
                '</div>';
                
                $('#package-offers-container').append(offerHtml);
                offerIndex++;
                updateOfferNumbers();
            });
            
            // Remove offer
            $(document).on('click', '.remove-offer', function(e) {
                e.preventDefault();
                if (confirm('<?php _e('Are you sure you want to remove this offer?', 'kingsland-holiday'); ?>')) {
                    $(this).closest('.offer-item').remove();
                    updateOfferNumbers();
                }
            });
            
            // Update offer numbers
            function updateOfferNumbers() {
                $('#package-offers-container .offer-item').each(function(index) {
                    $(this).find('.offer-header h4').text('<?php _e('Offer #', 'kingsland-holiday'); ?>' + (index + 1));
                    $(this).attr('data-index', index);
                    
                    // Update form field names
                    $(this).find('input, textarea, select').each(function() {
                        var name = $(this).attr('name');
                        if (name && name.indexOf('package_offers[') === 0) {
                            var newName = name.replace(/package_offers\[\d+\]/, 'package_offers[' + index + ']');
                            $(this).attr('name', newName);
                        }
                    });
                    
                    // Update radio button IDs
                    $(this).find('input[type="radio"]').each(function() {
                        var id = $(this).attr('id');
                        if (id) {
                            var newId = id.replace(/_\d+$/, '_' + index);
                            $(this).attr('id', newId);
                            $(this).siblings('label').attr('for', newId);
                        }
                    });
                });
                offerIndex = $('#package-offers-container .offer-item').length;
            }
        });
        </script>
    </div>
    <?php
}

add_action('admin_head', 'kingsland_theme_admin_styles');

// Settings page function
if (!function_exists('kingsland_settings_page')) {
    function kingsland_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php _e('Kingsland Theme Settings', 'kingsland-holiday'); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('kingsland_settings_group');
                do_settings_sections('kingsland_settings_group');
                ?>
                <table class="form-table">
                <tr>
                    <th scope="row"><?php _e('Phone Number', 'kingsland-holiday'); ?></th>
                    <td>
                        <input type="text" name="kingsland_phone_number" value="<?php echo esc_attr(get_option('kingsland_phone_number', '+916376983416')); ?>" />
                        <p class="description"><?php _e('Enter your business phone number with country code', 'kingsland-holiday'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('WhatsApp Number', 'kingsland-holiday'); ?></th>
                    <td>
                        <input type="text" name="kingsland_whatsapp_number" value="<?php echo esc_attr(get_option('kingsland_whatsapp_number', '916376983416')); ?>" />
                        <p class="description"><?php _e('Enter your WhatsApp number without + sign', 'kingsland-holiday'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Email Address', 'kingsland-holiday'); ?></th>
                    <td>
                        <input type="email" name="kingsland_email" value="<?php echo esc_attr(get_option('kingsland_email', get_option('admin_email'))); ?>" />
                        <p class="description"><?php _e('Email address for receiving callback requests', 'kingsland-holiday'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Enable Callback Email Notifications', 'kingsland-holiday'); ?></th>
                    <td>
                        <input type="checkbox" name="kingsland_enable_callback_email" value="1" <?php checked(get_option('kingsland_enable_callback_email', '1'), '1'); ?> />
                        <p class="description"><?php _e('Send email notifications for new callback requests', 'kingsland-holiday'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php _e('Callback Form Banner Image', 'kingsland-holiday'); ?></th>
                    <td>
                        <input type="url" name="kingsland_callback_banner" value="<?php echo esc_attr(get_option('kingsland_callback_banner', '')); ?>" class="regular-text" placeholder="https://example.com/banner-image.jpg" />
                        <button type="button" class="button button-secondary" onclick="openMediaUploader('kingsland_callback_banner')"><?php _e('Choose Image', 'kingsland-holiday'); ?></button>
                        <p class="description"><?php _e('Add a banner image to display above the callback form (optional). Recommended size: 600x200px', 'kingsland-holiday'); ?></p>
                        <?php 
                        $banner_url = get_option('kingsland_callback_banner', '');
                        if (!empty($banner_url)): ?>
                            <div style="margin-top: 10px;">
                                <img src="<?php echo esc_url($banner_url); ?>" alt="Current Banner" style="max-width: 300px; height: auto; border: 1px solid #ddd; border-radius: 4px;" />
                                <br><small><?php _e('Current banner preview', 'kingsland-holiday'); ?></small>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        
        <script>
        function openMediaUploader(fieldName) {
            var mediaUploader = wp.media({
                title: 'Choose Callback Banner Image',
                button: {
                    text: 'Use this image'
                },
                multiple: false
            });

            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                document.querySelector('input[name="' + fieldName + '"]').value = attachment.url;
                
                // Update preview
                var previewContainer = document.querySelector('input[name="' + fieldName + '"]').closest('td').querySelector('div');
                if (previewContainer) {
                    previewContainer.innerHTML = '<div style="margin-top: 10px;"><img src="' + attachment.url + '" alt="Current Banner" style="max-width: 300px; height: auto; border: 1px solid #ddd; border-radius: 4px;" /><br><small>Current banner preview</small></div>';
                }
            });

            mediaUploader.open();
        }
        </script>
    </div>
    <?php
    }
}

// Reports page function
if (!function_exists('kingsland_reports_page')) {
    function kingsland_reports_page() {
        // Get statistics
        $total_packages = wp_count_posts('tour_package')->publish;
        $total_destinations = wp_count_terms(array('taxonomy' => 'destination', 'hide_empty' => false));
        $total_callbacks = count(get_posts(['post_type' => 'callback_request', 'posts_per_page' => -1, 'post_status' => 'private']));
    
    // Get callback requests by status
    $pending_callbacks = count(get_posts([
        'post_type' => 'callback_request',
        'posts_per_page' => -1,
        'post_status' => 'private',
        'meta_query' => [['key' => 'request_status', 'value' => 'pending', 'compare' => '=']]
    ]));
    
    $contacted_callbacks = count(get_posts([
        'post_type' => 'callback_request',
        'posts_per_page' => -1,
        'post_status' => 'private',
        'meta_query' => [['key' => 'request_status', 'value' => 'contacted', 'compare' => '=']]
    ]));
    
    $completed_callbacks = count(get_posts([
        'post_type' => 'callback_request',
        'posts_per_page' => -1,
        'post_status' => 'private',
        'meta_query' => [['key' => 'request_status', 'value' => 'completed', 'compare' => '=']]
    ]));
    
    // Get monthly callback data
    $monthly_callbacks = [];
    for ($i = 11; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $count = count(get_posts([
            'post_type' => 'callback_request',
            'posts_per_page' => -1,
            'post_status' => 'private',
            'date_query' => [
                [
                    'year' => date('Y', strtotime("-$i months")),
                    'month' => date('n', strtotime("-$i months"))
                ]
            ]
        ]));
        $monthly_callbacks[$month] = $count;
    }
    
    ?>
    <div class="wrap">
        <h1><?php _e('Kingsland Reports', 'kingsland-holiday'); ?></h1>
        
        <div class="kingsland-reports-dashboard">
            <!-- Overview Cards -->
            <div class="kingsland-stats-grid">
                <div class="kingsland-stat-card">
                    <div class="stat-icon">
                        <i class="dashicons dashicons-palmtree"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo esc_html($total_packages); ?></h3>
                        <p><?php _e('Total Tour Packages', 'kingsland-holiday'); ?></p>
                    </div>
                </div>
                
                <div class="kingsland-stat-card">
                    <div class="stat-icon">
                        <i class="dashicons dashicons-location"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo esc_html($total_destinations); ?></h3>
                        <p><?php _e('Total Destinations', 'kingsland-holiday'); ?></p>
                    </div>
                </div>
                
                <div class="kingsland-stat-card">
                    <div class="stat-icon">
                        <i class="dashicons dashicons-phone"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo esc_html($total_callbacks); ?></h3>
                        <p><?php _e('Total Callback Requests', 'kingsland-holiday'); ?></p>
                    </div>
                </div>
                
                <div class="kingsland-stat-card">
                    <div class="stat-icon">
                        <i class="dashicons dashicons-chart-area"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo esc_html($completed_callbacks); ?></h3>
                        <p><?php _e('Completed Callbacks', 'kingsland-holiday'); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Callback Status Breakdown -->
            <div class="kingsland-section">
                <h2><?php _e('Callback Request Status Breakdown', 'kingsland-holiday'); ?></h2>
                <div class="kingsland-status-grid">
                    <div class="status-item pending">
                        <div class="status-count"><?php echo $pending_callbacks; ?></div>
                        <div class="status-label"><?php _e('Pending', 'kingsland-holiday'); ?></div>
                    </div>
                    <div class="status-item contacted">
                        <div class="status-count"><?php echo $contacted_callbacks; ?></div>
                        <div class="status-label"><?php _e('Contacted', 'kingsland-holiday'); ?></div>
                    </div>
                    <div class="status-item completed">
                        <div class="status-count"><?php echo $completed_callbacks; ?></div>
                        <div class="status-label"><?php _e('Completed', 'kingsland-holiday'); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Monthly Callback Chart -->
            <div class="kingsland-section">
                <h2><?php _e('Monthly Callback Requests (Last 12 Months)', 'kingsland-holiday'); ?></h2>
                <div class="kingsland-chart-container">
                    <table class="wp-list-table widefat fixed striped">
                        <thead>
                            <tr>
                                <th><?php _e('Month', 'kingsland-holiday'); ?></th>
                                <th><?php _e('Callback Requests', 'kingsland-holiday'); ?></th>
                                <th><?php _e('Chart', 'kingsland-holiday'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($monthly_callbacks as $month => $count): ?>
                                <tr>
                                    <td><?php echo date('F Y', strtotime($month . '-01')); ?></td>
                                    <td><?php echo $count; ?></td>
                                    <td>
                                        <div class="chart-bar">
                                            <div class="chart-fill" style="width: <?php echo ($count > 0) ? min(100, ($count / max($monthly_callbacks)) * 100) : 0; ?>%"></div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="kingsland-section">
                <h2><?php _e('Quick Actions', 'kingsland-holiday'); ?></h2>
                <div class="kingsland-actions">
                    <a href="<?php echo admin_url('admin.php?page=callback-requests'); ?>" class="button button-primary">
                        <?php _e('View All Callback Requests', 'kingsland-holiday'); ?>
                    </a>
                    <a href="<?php echo admin_url('edit.php?post_type=tour_package'); ?>" class="button button-secondary">
                        <?php _e('Manage Tour Packages', 'kingsland-holiday'); ?>
                    </a>
                    <a href="<?php echo admin_url('edit-tags.php?taxonomy=destination&post_type=tour_package'); ?>" class="button button-secondary">
                        <?php _e('Manage Destinations', 'kingsland-holiday'); ?>
                    </a>
                </div>
            </div>
        </div>
        
        <style>
            .kingsland-reports-dashboard {
                margin-top: 20px;
            }
            
            .kingsland-section {
                background: white;
                padding: 20px;
                margin-bottom: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            
            .kingsland-status-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
                margin-top: 20px;
            }
            
            .status-item {
                padding: 20px;
                border-radius: 8px;
                text-align: center;
                color: white;
            }
            
            .status-item.pending { background: #e74c3c; }
            .status-item.contacted { background: #f39c12; }
            .status-item.completed { background: #27ae60; }
            
            .status-count {
                font-size: 2em;
                font-weight: bold;
                margin-bottom: 5px;
            }
            
            .chart-bar {
                background: #f1f1f1;
                height: 20px;
                border-radius: 10px;
                overflow: hidden;
            }
            
            .chart-fill {
                background: linear-gradient(90deg, #3498db, #2ecc71);
                height: 100%;
                transition: width 0.5s ease;
            }
            
            .kingsland-actions {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
            }
        </style>
    </div>
    <?php
}

// Register settings - Only if plugin is not active
if (!function_exists('kingsland_register_settings')) {
    function kingsland_register_settings() {
        register_setting('kingsland_settings_group', 'kingsland_phone_number');
        register_setting('kingsland_settings_group', 'kingsland_whatsapp_number');
        register_setting('kingsland_settings_group', 'kingsland_email');
        register_setting('kingsland_settings_group', 'kingsland_enable_callback_email');
        register_setting('kingsland_settings_group', 'kingsland_callback_banner');
    }
    add_action('admin_init', 'kingsland_register_settings');
}

// Register callback request post type - Only if plugin is not active
if (!function_exists('kingsland_register_callback_request_post_type')) {
    function kingsland_register_callback_request_post_type() {
        register_post_type('callback_request', array(
            'labels' => array(
                'name' => __('Callback Requests', 'kingsland-holiday'),
                'singular_name' => __('Callback Request', 'kingsland-holiday'),
            ),
            'public' => false,
            'publicly_queryable' => false,
            'show_ui' => true,
            'show_in_menu' => false,
            'query_var' => true,
            'rewrite' => false,
            'capability_type' => 'post',
            'has_archive' => false,
            'hierarchical' => false,
            'menu_position' => null,
            'supports' => array('title', 'editor', 'custom-fields'),
            'menu_icon' => 'dashicons-phone',
        ));
    }
}

// Register the callback request post type - Only if plugin is not active
if (!function_exists('kingsland_theme_register_callback_posts')) {
    function kingsland_theme_register_callback_posts() {
        kingsland_register_callback_request_post_type();
    }
    add_action('init', 'kingsland_theme_register_callback_posts');
}

// Callback requests page function
function kingsland_callback_requests_page() {
    error_log('🎯 kingsland_callback_requests_page function called');
    
    // Handle status updates
    if (isset($_POST['update_status']) && isset($_POST['request_id'])) {
        error_log('📝 Updating status for request');
        $request_id = intval($_POST['request_id']);
        $new_status = sanitize_text_field($_POST['new_status']);
        update_post_meta($request_id, 'request_status', $new_status);
        echo '<div class="notice notice-success is-dismissible"><p>Status updated successfully!</p></div>';
    }
    
    // Handle deletion
    if (isset($_POST['delete_request']) && isset($_POST['request_id'])) {
        error_log('🗑️ Deleting request');
        $request_id = intval($_POST['request_id']);
        wp_delete_post($request_id, true);
        echo '<div class="notice notice-success is-dismissible"><p>Request deleted successfully!</p></div>';
    }
    
    error_log('📊 Fetching callback requests');
    
    // Get callback requests
    $paged = isset($_GET['paged']) ? intval($_GET['paged']) : 1;
    $per_page = 20;
    
    $args = array(
        'post_type' => 'callback_request',
        'posts_per_page' => $per_page,
        'paged' => $paged,
        'post_status' => 'private',
        'orderby' => 'date',
        'order' => 'DESC'
    );
    
    $callback_requests = new WP_Query($args);
    $total_requests = $callback_requests->found_posts;
    
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">
            <?php _e('Callback Requests', 'kingsland-holiday'); ?>
            <span class="count">(<?php echo $total_requests; ?>)</span>
        </h1>
        
        <?php if ($callback_requests->have_posts()) : ?>
            <div class="kingsland-callback-requests">
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th style="width: 180px;"><?php _e('Customer Details', 'kingsland-holiday'); ?></th>
                            <th style="width: 200px;"><?php _e('Package Info', 'kingsland-holiday'); ?></th>
                            <th style="width: 120px;"><?php _e('Travel Date', 'kingsland-holiday'); ?></th>
                            <th><?php _e('Requirements', 'kingsland-holiday'); ?></th>
                            <th style="width: 100px;"><?php _e('Status', 'kingsland-holiday'); ?></th>
                            <th style="width: 120px;"><?php _e('Date', 'kingsland-holiday'); ?></th>
                            <th style="width: 150px;"><?php _e('Actions', 'kingsland-holiday'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($callback_requests->have_posts()) : $callback_requests->the_post(); 
                            $request_id = get_the_ID();
                            $full_name = get_post_meta($request_id, 'full_name', true);
                            $email_address = get_post_meta($request_id, 'email_address', true);
                            $phone_number = get_post_meta($request_id, 'phone_number', true);
                            $travel_date = get_post_meta($request_id, 'travel_date', true);
                            $package_title = get_post_meta($request_id, 'package_title', true);
                            $package_url = get_post_meta($request_id, 'package_url', true);
                            $additional_requirements = get_post_meta($request_id, 'additional_requirements', true);
                            $request_status = get_post_meta($request_id, 'request_status', true);
                            $request_date = get_post_meta($request_id, 'request_date', true);
                        ?>
                            <tr>
                                <td>
                                    <strong><?php echo esc_html($full_name); ?></strong><br>
                                    <small>
                                        <?php echo esc_html($email_address); ?><br>
                                        <?php echo esc_html($phone_number); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php if ($package_title) : ?>
                                        <strong><?php echo esc_html($package_title); ?></strong><br>
                                        <?php if ($package_url) : ?>
                                            <a href="<?php echo esc_url($package_url); ?>" target="_blank" class="row-title">View Package</a>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <em><?php _e('No package specified', 'kingsland-holiday'); ?></em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $travel_date_labels = array(
                                        'within_1_week' => __('Within 1 Week', 'kingsland-holiday'),
                                        'within_1_month' => __('Within 1 Month', 'kingsland-holiday'),
                                        'within_3_months' => __('Within 3 Months', 'kingsland-holiday'),
                                        'within_6_months' => __('Within 6 Months', 'kingsland-holiday'),
                                        'flexible' => __('Flexible', 'kingsland-holiday'),
                                    );
                                    echo isset($travel_date_labels[$travel_date]) ? $travel_date_labels[$travel_date] : esc_html($travel_date);
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($additional_requirements) {
                                        echo esc_html(wp_trim_words($additional_requirements, 10));
                                    } else {
                                        echo '<em>' . __('No additional requirements', 'kingsland-holiday') . '</em>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $status_colors = array(
                                        'pending' => '#e74c3c',
                                        'contacted' => '#f39c12',
                                        'completed' => '#27ae60',
                                        'cancelled' => '#95a5a6'
                                    );
                                    $status_labels = array(
                                        'pending' => __('Pending', 'kingsland-holiday'),
                                        'contacted' => __('Contacted', 'kingsland-holiday'),
                                        'completed' => __('Completed', 'kingsland-holiday'),
                                        'cancelled' => __('Cancelled', 'kingsland-holiday')
                                    );
                                    $current_status = $request_status ? $request_status : 'pending';
                                    $status_color = isset($status_colors[$current_status]) ? $status_colors[$current_status] : '#666';
                                    $status_label = isset($status_labels[$current_status]) ? $status_labels[$current_status] : ucfirst($current_status);
                                    ?>
                                    <span class="status-badge" style="background: <?php echo $status_color; ?>; color: white; padding: 4px 8px; border-radius: 3px; font-size: 12px;">
                                        <?php echo $status_label; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php 
                                    $display_date = $request_date ? $request_date : get_the_date('Y-m-d H:i:s');
                                    echo date('M j, Y', strtotime($display_date)); 
                                    ?>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <!-- Status Update Form -->
                                        <form method="post" style="display: inline;">
                                            <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                                            <select name="new_status" onchange="this.form.submit()" style="font-size: 11px;">
                                                <option value="">Change Status</option>
                                                <option value="pending" <?php selected($current_status, 'pending'); ?>>Pending</option>
                                                <option value="contacted" <?php selected($current_status, 'contacted'); ?>>Contacted</option>
                                                <option value="completed" <?php selected($current_status, 'completed'); ?>>Completed</option>
                                                <option value="cancelled" <?php selected($current_status, 'cancelled'); ?>>Cancelled</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                        
                                        <!-- Delete Form -->
                                        <form method="post" style="display: inline; margin-left: 5px;">
                                            <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                                            <button type="submit" name="delete_request" value="1" class="button button-small button-link-delete" 
                                                    onclick="return confirm('Are you sure you want to delete this request?')" style="color: #a00;">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
                <!-- Pagination -->
                <?php
                $total_pages = ceil($total_requests / $per_page);
                if ($total_pages > 1) {
                    $current_page = max(1, $paged);
                    echo '<div class="tablenav bottom">';
                    echo '<div class="tablenav-pages">';
                    echo paginate_links(array(
                        'base' => add_query_arg('paged', '%#%'),
                        'format' => '',
                        'current' => $current_page,
                        'total' => $total_pages,
                        'prev_text' => '&laquo;',
                        'next_text' => '&raquo;'
                    ));
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        <?php else : ?>
            <div class="no-requests" style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 8px; margin: 20px 0;">
                <h3><?php _e('No callback requests found', 'kingsland-holiday'); ?></h3>
                <p><?php _e('When customers submit callback requests, they will appear here.', 'kingsland-holiday'); ?></p>
                <p>
                    <a href="<?php echo admin_url('edit.php?post_type=tour_package'); ?>" class="button button-primary">
                        <?php _e('Manage Tour Packages', 'kingsland-holiday'); ?>
                    </a>
                </p>
            </div>
        <?php endif; ?>
        
        <style>
            .kingsland-callback-requests .wp-list-table td {
                vertical-align: top;
                padding: 12px 8px;
            }
            .kingsland-callback-requests .status-badge {
                display: inline-block;
                white-space: nowrap;
            }
            .kingsland-callback-requests .row-actions {
                margin-top: 5px;
            }
            .kingsland-callback-requests .row-actions select {
                margin-right: 5px;
            }
            .no-requests {
                border: 1px solid #ddd;
            }
        </style>
    </div>
    <?php
    wp_reset_postdata();
}

// AJAX handlers for booking and wishlist
function kingsland_theme_handle_booking_request() {
    check_ajax_referer('kingsland_booking', 'nonce');
    
    $package_id = intval($_POST['package_id']);
    $user_email = sanitize_email($_POST['user_email']);
    $user_name = sanitize_text_field($_POST['user_name']);
    $message = sanitize_textarea_field($_POST['message']);
    
    // Send email or save to database
    wp_send_json_success(array('message' => __('Booking request submitted successfully!', 'kingsland-holiday')));
}
add_action('wp_ajax_kingsland_booking', 'kingsland_theme_handle_booking_request');
add_action('wp_ajax_nopriv_kingsland_booking', 'kingsland_theme_handle_booking_request');

// Localize scripts for AJAX
function kingsland_theme_localize_scripts() {
    wp_localize_script('kingsland-main', 'kingsland_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('kingsland_booking'),
    ));
}
add_action('wp_enqueue_scripts', 'kingsland_theme_localize_scripts');

// Add Kingsland Control admin menu
if (!function_exists('kingsland_admin_menu')) {
    function kingsland_admin_menu() {
        // Main menu page - DISABLED (Using unified admin controller instead)
        /*
        add_menu_page(
            'Kingsland Control',
            'Kingsland Control',
            'manage_options',
            'kingsland-control',
            'kingsland_control_dashboard_page',
            'dashicons-admin-tools',
            3
        );
        */
        
        // Sub-menu pages
        add_submenu_page(
            'kingsland-control',
            'Callback Requests',
            'Callback Requests',
            'manage_options',
            'callback-requests',
            'kingsland_callback_requests_page'
        );
        
        add_submenu_page(
            'kingsland-control',
            'Settings',
            'Settings',
            'manage_options',
            'kingsland-settings',
            'kingsland_settings_page'
        );
        
        add_submenu_page(
            'kingsland-control',
            'Reports',
            'Reports',
            'manage_options',
            'kingsland-reports',
            'kingsland_reports_page'
        );
        
        // Add Tour Packages submenu (direct link to post type)
        add_submenu_page(
            'kingsland-control',
            'Tour Packages',
            'Tour Packages',
            'manage_options',
            'edit.php?post_type=tour_package',
            '', // Empty callback since we're linking to existing page
            1  // Position it first in submenu
        );
        
        // Add Destinations submenu (direct link to taxonomy)
        add_submenu_page(
            'kingsland-control',
            'Destinations',
            'Destinations',
            'manage_options',
            'edit-tags.php?taxonomy=destination&post_type=tour_package',
            '', // Empty callback since we're linking to existing page
            2  // Position it second in submenu
        );
        
        // Add WhatsApp Settings submenu
        add_submenu_page(
            'kingsland-control',
            'WhatsApp Settings',
            'WhatsApp Settings',
            'manage_options',
            'kingsland-whatsapp-settings',
            'kingsland_whatsapp_settings_page'
        );
        
        // Add Email Settings submenu
        add_submenu_page(
            'kingsland-control',
            'Email Settings',
            'Email Settings',
            'manage_options',
            'kingsland-email-settings',
            'kingsland_render_settings_page'
        );
        
        // Add Debug Tools submenu
        add_submenu_page(
            'kingsland-control',
            'Debug Tools',
            'Debug Tools',
            'manage_options',
            'kingsland-debug-tools',
            'kingsland_debug_tools_page'
        );
        
        // Add Destinations Management submenu
        add_submenu_page(
            'kingsland-control',
            'Destinations Management',
            'Destinations Management',
            'manage_options',
            'kingsland-destinations-management',
            'kingsland_test_destinations_simple_page'
        );
    }
    // DISABLED: Admin menu registration to prevent conflicts with unified controller
    // add_action('admin_menu', 'kingsland_admin_menu');
    
    // Note: This file now only provides meta box functionality and data processing
    // All admin menus are handled by the unified-admin-controller.php
}

// Dashboard page function
function kingsland_control_dashboard_page() {
    // Get statistics
    $total_packages = wp_count_posts('tour_package')->publish;
    $total_destinations = wp_count_terms(array('taxonomy' => 'destination', 'hide_empty' => false));
    $total_callbacks = wp_count_posts('callback_request')->publish;

    // Get featured packages (array of posts)
    $featured_packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_key' => 'featured',
        'meta_value' => '1',
    ));
    
    // Ensure featured_packages is always an array
    if (!is_array($featured_packages)) {
        $featured_packages = array();
    }
    
    // Get recent packages
    $recent_packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => 5,
        'post_status' => 'publish',
        'orderby' => 'date',
        'order' => 'DESC'
    ));
    
    // Get recent callbacks
    $recent_callbacks = get_posts(array(
        'post_type' => 'callback_request',
        'posts_per_page' => 5,
        'post_status' => 'private',
        'orderby' => 'date',
        'order' => 'DESC'
    ));
    ?>
    <div class="wrap">
        <h1><?php _e('Kingsland Control Dashboard', 'kingsland-holiday'); ?></h1>
        
        <div class="kingsland-dashboard">
            <!-- Stats Cards -->
            <div class="kingsland-stats-grid">
                <div class="kingsland-stat-card">
                    <div class="stat-icon">
                        <i class="dashicons dashicons-palmtree"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo esc_html($total_packages); ?></h3>
                        <p><?php _e('Total Packages', 'kingsland-holiday'); ?></p>
                        <a href="<?php echo admin_url('edit.php?post_type=tour_package'); ?>" class="stat-link">
                            <?php _e('View All', 'kingsland-holiday'); ?>
                        </a>
                    </div>
                </div>
                
                <div class="kingsland-stat-card">
                    <div class="stat-icon">
                        <i class="dashicons dashicons-location"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo esc_html($total_destinations); ?></h3>
                        <p><?php _e('Destinations', 'kingsland-holiday'); ?></p>
                        <a href="<?php echo admin_url('edit-tags.php?taxonomy=destination&post_type=tour_package'); ?>" class="stat-link">
                            <?php _e('Manage', 'kingsland-holiday'); ?>
                        </a>
                    </div>
                </div>
                
                <div class="kingsland-stat-card">
                    <div class="stat-icon">
                        <i class="dashicons dashicons-star-filled"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo is_array($featured_packages) ? count($featured_packages) : 0; ?></h3>
                        <p><?php _e('Featured Packages', 'kingsland-holiday'); ?></p>
                        <a href="<?php echo admin_url('edit.php?post_type=tour_package&meta_key=featured&meta_value=1'); ?>" class="stat-link">
                            <?php _e('View Featured', 'kingsland-holiday'); ?>
                        </a>
                    </div>
                </div>
                
                <div class="kingsland-stat-card">
                    <div class="stat-icon">
                        <i class="dashicons dashicons-phone"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo esc_html($total_callbacks); ?></h3>
                        <p><?php _e('Callback Requests', 'kingsland-holiday'); ?></p>
                        <a href="<?php echo admin_url('admin.php?page=callback-requests'); ?>" class="stat-link">
                            <?php _e('View All', 'kingsland-holiday'); ?>
                        </a>
                    </div>
                </div>
                
                <div class="kingsland-stat-card">
                    <div class="stat-icon">
                        <i class="dashicons dashicons-plus-alt"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php _e('Quick', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('Add Package', 'kingsland-holiday'); ?></p>
                        <a href="<?php echo admin_url('post-new.php?post_type=tour_package'); ?>" class="stat-link button button-primary">
                            <?php _e('Add New', 'kingsland-holiday'); ?>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Recent Packages -->
            <div class="kingsland-recent-section">
                <h2><?php _e('Recent Tour Packages', 'kingsland-holiday'); ?></h2>
                <div class="kingsland-recent-packages">
                    <?php if ($recent_packages) : ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th><?php _e('Package Name', 'kingsland-holiday'); ?></th>
                                    <th><?php _e('Price', 'kingsland-holiday'); ?></th>
                                    <th><?php _e('Duration', 'kingsland-holiday'); ?></th>
                                    <th><?php _e('Location', 'kingsland-holiday'); ?></th>
                                    <th><?php _e('Status', 'kingsland-holiday'); ?></th>
                                    <th><?php _e('Actions', 'kingsland-holiday'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_packages as $package) : 
                                    $price = get_post_meta($package->ID, 'price', true);
                                    $duration = get_post_meta($package->ID, 'duration', true);
                                    $location = get_post_meta($package->ID, 'trip_location', true);
                                    $featured = get_post_meta($package->ID, 'featured', true);
                                ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo esc_html($package->post_title); ?></strong>
                                            <?php if ($featured) : ?>
                                                <span class="featured-badge"><?php _e('Featured', 'kingsland-holiday'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $price ? '$' . esc_html($price) : '—'; ?></td>
                                        <td><?php echo $duration ? esc_html($duration) : '—'; ?></td>
                                        <td><?php echo $location ? esc_html($location) : '—'; ?></td>
                                        <td>
                                            <span class="status-<?php echo esc_attr($package->post_status); ?>">
                                                <?php echo esc_html(ucfirst($package->post_status)); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?php echo get_edit_post_link($package->ID); ?>" class="button button-small">
                                                <?php _e('Edit', 'kingsland-holiday'); ?>
                                            </a>
                                            <a href="<?php echo get_permalink($package->ID); ?>" class="button button-small" target="_blank">
                                                <?php _e('View', 'kingsland-holiday'); ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <div class="no-packages">
                            <p><?php _e('No tour packages found.', 'kingsland-holiday'); ?></p>
                            <a href="<?php echo admin_url('post-new.php?post_type=tour_package'); ?>" class="button button-primary">
                                <?php _e('Create Your First Package', 'kingsland-holiday'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Callback Requests -->
            <div class="kingsland-recent-section">
                <h2><?php _e('Recent Callback Requests', 'kingsland-holiday'); ?></h2>
                <div class="kingsland-recent-callbacks">
                    <?php if ($recent_callbacks) : ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th><?php _e('Name', 'kingsland-holiday'); ?></th>
                                    <th><?php _e('Email', 'kingsland-holiday'); ?></th>
                                    <th><?php _e('Phone', 'kingsland-holiday'); ?></th>
                                    <th><?php _e('Date', 'kingsland-holiday'); ?></th>
                                    <th><?php _e('Actions', 'kingsland-holiday'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_callbacks as $callback) : ?>
                                    <?php
                                    $content = $callback->post_content;
                                    preg_match('/Email: ([^\n]+)/', $content, $email_match);
                                    preg_match('/Phone: ([^\n]+)/', $content, $phone_match);
                                    $email = isset($email_match[1]) ? $email_match[1] : '';
                                    $phone = isset($phone_match[1]) ? $phone_match[1] : '';
                                    ?>
                                    <tr>
                                        <td><strong><?php echo esc_html($callback->post_title); ?></strong></td>
                                        <td><?php echo esc_html($email); ?></td>
                                        <td><?php echo esc_html($phone); ?></td>
                                        <td><?php echo get_the_date('M j, Y', $callback->ID); ?></td>
                                        <td>
                                            <a href="<?php echo admin_url('admin.php?page=callback-requests'); ?>" class="button button-small">
                                                <?php _e('View All', 'kingsland-holiday'); ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <p><?php _e('No callback requests found.', 'kingsland-holiday'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <style>
        .kingsland-dashboard {
            margin-top: 20px;
        }
        
        .kingsland-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .kingsland-stat-card {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #0073aa;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .kingsland-stat-card:nth-child(2) { border-left-color: #00a32a; }
        .kingsland-stat-card:nth-child(3) { border-left-color: #ff6900; }
        .kingsland-stat-card:nth-child(4) { border-left-color: #8b5a2b; }
        .kingsland-stat-card:nth-child(5) { border-left-color: #8b5a2b; }
        .stat-icon {
            font-size: 24px;
            color: #0073aa;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            background: rgba(0,115,170,0.1);
            border-radius: 50%;
        }
        .stat-content h3 {
            margin: 0 0 5px 0;
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        .stat-content p {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
        }
        .stat-link {
            text-decoration: none;
            font-size: 13px;
            color: #0073aa;
        }
        .kingsland-dashboard-sections {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        .kingsland-recent-section {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .kingsland-recent-section h2 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #0073aa;
            padding-bottom: 10px;
        }
        @media (max-width: 768px) {
            .kingsland-stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
            .kingsland-dashboard-sections {
                grid-template-columns: 1fr;
            }
        }

        /* Itinerary Styles */
        .itinerary-day-item {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            position: relative;
        }
        .day-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        .day-header h4 {
            margin: 0;
            color: #0073aa;
            font-size: 16px;
            font-weight: bold;
        }
        .day-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .day-field {
            margin-bottom: 10px;
        }
        .day-field label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }
        .day-image-container {
            position: relative;
        }
        .day-image-preview {
            margin-bottom: 10px;
        }
        .no-image-placeholder {
            background: #fafafa;
        }
        .remove-day-btn {
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 12px;
        }
        .remove-day-btn:hover {
            background: #c82333 !important;
        }
        .itinerary-actions {
            text-align: center;
            padding: 15px;
            background: #f0f0f0;
            border-radius: 4px;
        }
        @media (max-width: 768px) {
            .day-content {
                grid-template-columns: 1fr;
            }
            .day-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        /* Hotel Search Styling */
        #hotel-search-section {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background: #f9f9f9;
        }
        
        #hotel-search-input {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        
        #hotel-search-input:focus {
            border-color: #0073aa;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 115, 170, 0.3);
        }
        
        #search-hotels-btn {
            padding: 10px 20px;
            font-weight: 600;
        }
        
        .hotel-result-item {
            transition: all 0.3s ease;
        }
        
        .hotel-result-item:hover {
            background-color: #f0f8ff !important;
            border-color: #0073aa !important;
        }
        
        .selected-hotel-item {
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hotel-rating {
            font-size: 12px;
        }
        
        #selected-hotels-container h4 {
            color: #0073aa;
            border-bottom: 2px solid #0073aa;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        
        .notice {
            border-radius: 4px;
        }
        
        .remove-selected-hotel {
            background: #dc3545 !important;
            color: white !important;
            border-color: #dc3545 !important;
        }
        
        .remove-selected-hotel:hover {
            background: #c82333 !important;
            border-color: #c82333 !important;
        }
        </style>
    <?php
}

// Handle callback form submission
function kingsland_handle_callback_form_submission() {
    // Check nonce for security
    if (!isset($_POST['callback_form_nonce']) || !wp_verify_nonce($_POST['callback_form_nonce'], 'callback_form_action')) {
        wp_send_json_error(['message' => 'Security check failed']);
        return;
    }
    
    // Sanitize and validate input
    $full_name = sanitize_text_field($_POST['full_name']);
    $email_address = sanitize_email($_POST['email_address']);
    $phone_number = sanitize_text_field($_POST['phone_number']);
    $travel_date = sanitize_text_field($_POST['travel_date']);
    $additional_requirements = sanitize_textarea_field($_POST['additional_requirements']);
    $package_url = esc_url_raw($_POST['package_url']);
    $package_title = sanitize_text_field($_POST['package_title']);
    
    // Basic validation
    if (empty($full_name) || empty($email_address) || empty($phone_number)) {
        wp_send_json_error(['message' => 'Please fill in all required fields']);
        return;
    }
    
    if (!is_email($email_address)) {
        wp_send_json_error(['message' => 'Please enter a valid email address']);
        return;
    }
    
    // Create callback request post
    $callback_post = [
        'post_title' => 'Callback Request: ' . $full_name,
        'post_content' => $additional_requirements,
        'post_status' => 'private',
        'post_type' => 'callback_request',
        'meta_input' => [
            'full_name' => $full_name,
            'email_address' => $email_address,
            'phone_number' => $phone_number,
            'travel_date' => $travel_date,
            'additional_requirements' => $additional_requirements,
            'package_url' => $package_url,
            'package_title' => $package_title,
            'request_date' => current_time('mysql'),
            'request_status' => 'pending'
        ]
    ];
    
    $post_id = wp_insert_post($callback_post);
    
    if (is_wp_error($post_id)) {
        wp_send_json_error(['message' => 'Failed to submit request. Please try again.']);
        return;
    }
    
    // Send notification email (if enabled)
    if (get_option('kingsland_enable_callback_email', '1') === '1') {
        $admin_email = get_option('kingsland_email', get_option('admin_email'));
        $subject = 'New Callback Request from ' . $full_name;
        $message = "New callback request received:\n\n";
        $message .= "Name: " . $full_name . "\n";
        $message .= "Email: " . $email_address . "\n";
        $message .= "Phone: " . $phone_number . "\n";
        $message .= "Travel Date: " . $travel_date . "\n";
        $message .= "Package: " . $package_title . "\n";
        $message .= "Package URL: " . $package_url . "\n";
        $message .= "Additional Requirements: " . $additional_requirements . "\n";
        $message .= "Request Date: " . current_time('mysql') . "\n";
        
        wp_mail($admin_email, $subject, $message);
    }
    
    wp_send_json_success(['message' => 'Thank you! Your callback request has been submitted successfully. We will contact you soon.']);
}
add_action('wp_ajax_callback_form', 'kingsland_handle_callback_form_submission');
add_action('wp_ajax_nopriv_callback_form', 'kingsland_handle_callback_form_submission');
add_action('admin_post_callback_form', 'kingsland_handle_callback_form_submission');
add_action('admin_post_nopriv_callback_form', 'kingsland_handle_callback_form_submission');

// WhatsApp Settings Functions - Only if plugin is not active
if (!function_exists('kingsland_register_whatsapp_settings')) {
    function kingsland_register_whatsapp_settings() {
        register_setting('kingsland_whatsapp_options', 'kingsland_whatsapp_number');
        
        add_settings_section(
            'kingsland_whatsapp_section',
            'WhatsApp Contact Settings',
            null,
            'kingsland-whatsapp-settings'
        );
        
        add_settings_field(
            'kingsland_whatsapp_number',
            'WhatsApp Number',
            'kingsland_whatsapp_number_callback',
        'kingsland-whatsapp-settings',
        'kingsland_whatsapp_section'
    );
}
add_action('admin_init', 'kingsland_register_whatsapp_settings');
}

// Settings Field Callback - Only if plugin is not active
if (!function_exists('kingsland_whatsapp_number_callback')) {
    function kingsland_whatsapp_number_callback() {
        $number = get_option('kingsland_whatsapp_number');
        ?>
        <input type="text" 
               name="kingsland_whatsapp_number" 
               value="<?php echo esc_attr($number); ?>" 
               class="regular-text"
               placeholder="+91XXXXXXXXXX">
        <p class="description">Enter WhatsApp number with country code</p>
        <?php
    }
}

// Settings Page HTML - Only if plugin is not active
if (!function_exists('kingsland_whatsapp_settings_page')) {
    function kingsland_whatsapp_settings_page() {
        ?>
        <div class="wrap">
            <h1>WhatsApp Contact Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('kingsland_whatsapp_options');
                do_settings_sections('kingsland-whatsapp-settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}

// Helper function to get WhatsApp number - DEPRECATED, kept for backward compatibility
// Use kingsland_get_unified_whatsapp_number() from functions.php instead
// Only declare if plugin is not active to prevent conflicts
if (!function_exists('kingsland_get_whatsapp_number')) {
    function kingsland_get_whatsapp_number() {
        // Log that this deprecated function is being used
        error_log('⚠️ Deprecated function kingsland_get_whatsapp_number() called. Use kingsland_get_unified_whatsapp_number() instead.');
        return kingsland_get_unified_whatsapp_number();
    }
}

// Email Settings Functions - Only if plugin is not active
if (!function_exists('kingsland_register_email_settings')) {
    function kingsland_register_email_settings() {
        register_setting('kingsland_email_settings_group', 'kingsland_email_username');
        register_setting('kingsland_email_settings_group', 'kingsland_email_password');

        add_settings_section(
            'kingsland_email_settings_section',
            'Email Credentials',
            null,
            'kingsland-email-settings'
        );

        add_settings_field(
            'kingsland_email_username',
            'Email Username',
            'kingsland_email_username_callback',
            'kingsland-email-settings',
            'kingsland_email_settings_section'
        );

        add_settings_field(
        'kingsland_email_password',
        'Email Password',
        'kingsland_email_password_callback',
        'kingsland-email-settings',
        'kingsland_email_settings_section'
    );
    }
    add_action('admin_init', 'kingsland_register_email_settings');
}

// Render Email settings page
if (!function_exists('kingsland_render_settings_page')) {
    function kingsland_render_settings_page() {
        ?>
        <div class="wrap">
            <h2>Gmail SMTP Configuration</h2>
            <p>To use Gmail SMTP, you need to:</p>
            <ol>
                <li>Enable 2-Step Verification in your Google Account</li>
                <li>Generate an App Password for this plugin</li>
                <li>Use your Gmail address as username</li>
            </ol>

            <p>Instructions:</p>
            <ol>
                <li>Go to your Google Account settings</li>
                <li>Search for "App Passwords"</li>
                <li>Generate a new app password for "Mail"</li>
                <li>Copy the 16-character password</li>
            </ol>
            <h1>Tour Package Email Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('kingsland_email_settings_group');
                do_settings_sections('kingsland-email-settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}

// Callback functions
if (!function_exists('kingsland_email_username_callback')) {
    function kingsland_email_username_callback() {
        $username = get_option('kingsland_email_username');
        echo '<input type="text" name="kingsland_email_username" value="' . esc_attr($username) . '" class="regular-text">';
    }
}

if (!function_exists('kingsland_email_password_callback')) {
    function kingsland_email_password_callback() {
        $password = get_option('kingsland_email_password');
        echo '<input type="password" name="kingsland_email_password" value="' . esc_attr($password) . '" class="regular-text">';
    }
}

// Debug Tools Page
if (!function_exists('kingsland_debug_tools_page')) {
    function kingsland_debug_tools_page() {
        ?>
        <div class="wrap">
            <h1>Debug Tools</h1>
            
            <div class="card" style="max-width: none;">
                <h2>Create Sample Destinations</h2>
                <?php
                if (isset($_POST['create_destinations'])) {
                    // Use the main function from functions.php
                    if (function_exists('kingsland_create_sample_destinations')) {
                        kingsland_create_sample_destinations();
                        echo '<div class="notice notice-success"><p>Sample destinations created!</p></div>';
                    } else {
                        // Fallback to admin version
                        if (function_exists('kingsland_create_sample_destinations')) {
                            kingsland_create_sample_destinations();
                            echo '<div class="notice notice-success"><p>Sample destinations created!</p></div>';
                        } else {
                            echo '<div class="notice notice-error"><p>Destination creation function not available.</p></div>';
                        }
                    }
                }
                ?>
                <form method="post">
                    <p>This will create sample destinations for testing purposes.</p>
                    <input type="submit" name="create_destinations" class="button button-primary" value="Create Sample Destinations">
                </form>
            </div>
            
            <div class="card" style="max-width: none; margin-top: 20px;">
                <h2>Debug Information</h2>
                <?php kingsland_debug_destinations_info(); ?>
            </div>
        </div>
        <?php
    }
}

// Debug function
if (!function_exists('kingsland_debug_destinations_info')) {
    function kingsland_debug_destinations_info() {
        echo '<div class="notice notice-info"><p><strong>Destination Debug Info:</strong></p>';
        
        // Check if destination taxonomy exists
        if (taxonomy_exists('destination')) {
            echo '<p>✓ Destination taxonomy is registered</p>';
            
            // Get all destinations
            $destinations = get_terms(array(
                'taxonomy' => 'destination',
                'hide_empty' => false,
            ));
            
            if (!is_wp_error($destinations)) {
                echo '<p>✓ Found ' . count($destinations) . ' destinations:</p>';
                echo '<ul>';
                foreach ($destinations as $dest) {
                    $image = get_term_meta($dest->term_id, 'destination_image', true);
                    $highlight = get_term_meta($dest->term_id, 'destination_highlight', true);
                    echo '<li>' . $dest->name . ' (ID: ' . $dest->term_id . ')';
                    echo '<br>- Image: ' . ($image ? 'YES (' . $image . ')' : 'NO');
                    echo '<br>- Highlight: ' . ($highlight ? 'YES (' . $highlight . ')' : 'NO') . '</li>';
                }
                echo '</ul>';
            } else {
                echo '<p>✗ Error getting destinations: ' . $destinations->get_error_message() . '</p>';
            }
        } else {
            echo '<p>✗ Destination taxonomy is NOT registered</p>';
        }
        
        echo '</div>';
    }
}

// Function to create basic sample destinations for admin testing only
if (!function_exists('kingsland_create_sample_destinations')) {
function kingsland_create_sample_destinations() {
    if (!taxonomy_exists('destination')) {
        return false;
    }
    
    // Check if we already have destinations
    $existing_destinations = get_terms(array(
        'taxonomy' => 'destination',
        'hide_empty' => false,
        'number' => 1
    ));
    
    // Only create sample destinations if none exist
    if (!empty($existing_destinations) && !is_wp_error($existing_destinations)) {
        return false; // Destinations already exist
    }
    
    $sample_destinations = array(
        array(
            'name' => 'Rajasthan',
            'description' => 'Land of Kings with magnificent palaces',
            'highlight' => 'Royal Heritage & Palaces',
            'image' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
        ),
        array(
            'name' => 'Kashmir',
            'description' => 'Paradise on earth with beautiful landscapes',
            'highlight' => 'Heaven on Earth',
            'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
        ),
        array(
            'name' => 'Golden Triangle',
            'description' => 'Delhi, Agra, and Jaipur circuit',
            'highlight' => 'Delhi • Agra • Jaipur',
            'image' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
        )
    );
    
    foreach ($sample_destinations as $dest_data) {
        $term = wp_insert_term($dest_data['name'], 'destination', array(
            'description' => $dest_data['description'],
            'slug' => sanitize_title($dest_data['name'])
        ));
        
        if (!is_wp_error($term)) {
            $term_id = $term['term_id'];
            update_term_meta($term_id, 'destination_image', $dest_data['image']);
            update_term_meta($term_id, 'destination_highlight', $dest_data['highlight']);
            update_term_meta($term_id, 'destination_description', $dest_data['description']);
        }
    }
    
    return true;
}
}

// Destinations Management Page (moved from debug-destinations.php)
function kingsland_test_destinations_simple_page() {
    ?>
    <div class="wrap">
        <h1>Destinations Management</h1>
        
        <div class="card" style="max-width: none;">
            <h2>Quick Access Links</h2>
            <p>
                <a href="<?php echo admin_url('edit-tags.php?taxonomy=destination&post_type=tour_package'); ?>" class="button button-primary">
                    Manage Destinations
                </a>
                <a href="<?php echo admin_url('term.php?taxonomy=destination&tag_ID=29'); ?>" class="button">
                    Edit Rajasthan
                </a>
                <a href="<?php echo admin_url('term.php?taxonomy=destination&tag_ID=30'); ?>" class="button">
                    Edit Kashmir
                </a>
                <a href="<?php echo admin_url('term.php?taxonomy=destination&tag_ID=31'); ?>" class="button">
                    Edit Himachal
                </a>
            </p>
        </div>
        
        <div class="card" style="max-width: none; margin-top: 20px;">
            <h2>Current Destinations</h2>
            <?php
            $destinations = get_terms(array(
                'taxonomy' => 'destination',
                'hide_empty' => false,
            ));
            
            if (!is_wp_error($destinations) && !empty($destinations)) {
                echo '<table class="wp-list-table widefat fixed striped">';
                echo '<thead><tr><th>Name</th><th>Image</th><th>Highlight</th><th>Packages</th><th>Actions</th></tr></thead>';
                echo '<tbody>';
                
                foreach ($destinations as $dest) {
                    $image = get_term_meta($dest->term_id, 'destination_image', true);
                    $highlight = get_term_meta($dest->term_id, 'destination_highlight', true);
                    $packages_count = $dest->count;
                    
                    echo '<tr>';
                    echo '<td><strong>' . esc_html($dest->name) . '</strong><br><small>ID: ' . $dest->term_id . '</small></td>';
                    echo '<td>' . ($image ? '<img src="' . esc_url($image) . '" style="max-width: 50px; height: auto;">' : 'No image') . '</td>';
                    echo '<td>' . ($highlight ? esc_html($highlight) : 'No highlight') . '</td>';
                    echo '<td>' . $packages_count . ' packages</td>';
                    echo '<td>';
                    echo '<a href="' . admin_url('term.php?taxonomy=destination&tag_ID=' . $dest->term_id) . '" class="button button-small">Edit</a>';
                    echo '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';
            } else {
                echo '<p>No destinations found.</p>';
            }
            ?>
        </div>
        
        <div class="card" style="max-width: none; margin-top: 20px;">
            <h2>Frontend Display</h2>
            <p>Your destinations will display on:</p>
            <ul>
                <li><a href="<?php echo home_url('/destinations/'); ?>" target="_blank">Destinations Page</a></li>
                <li><a href="<?php echo home_url('/'); ?>" target="_blank">Homepage (Destinations Section)</a></li>
            </ul>
        </div>
    </div>
    <?php
}

// AJAX handler for quick destination creation
function kingsland_handle_create_destination_quick() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'create_destination_quick')) {
        wp_die('Security check failed');
    }
    
    // Check user capabilities
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Insufficient permissions');
        return;
    }
    
    $destination_name = sanitize_text_field($_POST['destination_name']);
    
    if (empty($destination_name)) {
        wp_send_json_error('Destination name is required');
        return;
    }
    
    // Check if destination already exists
    $existing_term = get_term_by('name', $destination_name, 'destination');
    if ($existing_term) {
        wp_send_json_error('Destination already exists');
        return;
    }
    
    // Create new destination
    $term_result = wp_insert_term(
        $destination_name,
        'destination',
        array(
            'description' => sprintf(__('Explore amazing packages for %s', 'kingsland-holiday'), $destination_name),
            'slug' => sanitize_title($destination_name)
        )
    );
    
    if (is_wp_error($term_result)) {
        wp_send_json_error($term_result->get_error_message());
        return;
    }
    
    // Set default term meta
    $term_id = $term_result['term_id'];
    update_term_meta($term_id, 'destination_highlight', sprintf(__('Discover %s', 'kingsland-holiday'), $destination_name));
    
    wp_send_json_success(array(
        'term_id' => $term_id,
        'name' => $destination_name,
        'message' => __('Destination created successfully', 'kingsland-holiday')
    ));
}
add_action('wp_ajax_create_destination_quick', 'kingsland_handle_create_destination_quick');

/**
 * =====================================================================
 * BI-DIRECTIONAL DESTINATION-PACKAGE RELATIONSHIP SYSTEM
 * =====================================================================
 * 
 * This system provides:
 * 1. Many-to-many relationship between Destinations and Packages
 * 2. Automatic bi-directional updates
 * 3. Dynamic content display on both sides
 * 4. Admin management interface
 * 5. Frontend rendering functions
 */

// Helper function to get packages by destination - using function from functions.php
// Note: kingsland_get_packages_by_destination() is already declared in functions.php

// Helper function to get destinations for a package
function kingsland_get_destinations_for_package($package_id) {
    return wp_get_post_terms($package_id, 'destination', array('fields' => 'all'));
}

// Function to get comprehensive relationship statistics
function kingsland_get_relationship_statistics() {
    // Get total destinations
    $total_destinations = wp_count_terms(array(
        'taxonomy' => 'destination',
        'hide_empty' => false
    ));
    if (is_wp_error($total_destinations)) {
        $total_destinations = 0;
    }
    
    // Get total packages
    $total_packages = wp_count_posts('tour_package');
    $total_packages = $total_packages ? $total_packages->publish : 0;
    
    // Get destinations with packages
    $destinations_with_packages = wp_count_terms(array(
        'taxonomy' => 'destination',
        'hide_empty' => true
    ));
    if (is_wp_error($destinations_with_packages)) {
        $destinations_with_packages = 0;
    }
    
    // Get packages with destinations
    $packages_with_destinations = get_posts(array(
        'post_type' => 'tour_package',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'tax_query' => array(
            array(
                'taxonomy' => 'destination',
                'operator' => 'EXISTS'
            )
        ),
        'fields' => 'ids'
    ));
    $linked_packages = count($packages_with_destinations);
    
    return array(
        'total_destinations' => $total_destinations,
        'total_packages' => $total_packages,
        'destinations_with_packages' => $destinations_with_packages,
        'destinations_without_packages' => $total_destinations - $destinations_with_packages,
        'linked_packages' => $linked_packages,
        'unlinked_packages' => $total_packages - $linked_packages
    );
}

// Enhanced function to get related packages from same destinations
function kingsland_get_related_packages_by_destinations($package_id, $limit = 6) {
    $destination_ids = wp_get_post_terms($package_id, 'destination', array('fields' => 'ids'));
    
    if (empty($destination_ids) || is_wp_error($destination_ids)) {
        return array();
    }
    
    $args = array(
        'post_type' => 'tour_package',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'post__not_in' => array($package_id),
        'orderby' => 'menu_order date',
        'order' => 'DESC',
        'tax_query' => array(
            array(
                'taxonomy' => 'destination',
                'field'    => 'term_id',
                'terms'    => $destination_ids,
                'operator' => 'IN',
            ),
        ),
    );
    
    $query = new WP_Query($args);
    return $query->posts;
}

// Function to get destination statistics
function kingsland_get_destination_stats($destination_id) {
    $packages_query = kingsland_get_packages_by_destination($destination_id);
    $total_packages = $packages_query->found_posts;
    
    // Calculate average rating from packages
    $total_rating = 0;
    $rated_packages = 0;
    
    if ($packages_query->have_posts()) {
        while ($packages_query->have_posts()) {
            $packages_query->the_post();
            $rating = get_post_meta(get_the_ID(), 'rating', true);
            if (!empty($rating) && is_numeric($rating)) {
                $total_rating += floatval($rating);
                $rated_packages++;
            }
        }
        wp_reset_postdata();
    }
    
    $average_rating = $rated_packages > 0 ? round($total_rating / $rated_packages, 1) : 0;
    
    return array(
        'total_packages' => $total_packages,
        'average_rating' => $average_rating,
        'rated_packages' => $rated_packages,
    );
}

// Function to get featured packages for a destination
function kingsland_get_featured_packages_by_destination($destination_id, $limit = 3) {
    $args = array(
        'post_type' => 'tour_package',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'orderby' => 'menu_order date',
        'order' => 'DESC',
        'meta_query' => array(
            array(
                'key' => 'featured',
                'value' => '1',
                'compare' => '='
            )
        ),
        'tax_query' => array(
            array(
                'taxonomy' => 'destination',
                'field'    => 'term_id',
                'terms'    => $destination_id,
            ),
        ),
    );
    
    $query = new WP_Query($args);
    return $query->posts;
}

// Function to render package cards on destination page
function kingsland_render_destination_packages($destination_id, $show_filters = true) {
    $packages_query = kingsland_get_packages_by_destination($destination_id, array(
        'posts_per_page' => 12
    ));
    
    if (!$packages_query->have_posts()) {
        echo '<div class="no-packages-message">';
        echo '<h3>' . __('No packages available for this destination', 'kingsland-holiday') . '</h3>';
        echo '<p>' . __('Check back soon for exciting tour packages to this destination.', 'kingsland-holiday') . '</p>';
        echo '</div>';
        return;
    }
    
    if ($show_filters) {
        kingsland_render_package_filters($destination_id);
    }
    
    echo '<div class="destination-packages-grid" id="packages-grid">';
    
    while ($packages_query->have_posts()) {
        $packages_query->the_post();
        kingsland_render_package_card(get_the_ID(), 'destination-context');
    }
    
    echo '</div>';
    
    // Pagination
    if ($packages_query->max_num_pages > 1) {
        kingsland_render_packages_pagination($packages_query);
    }
    
    wp_reset_postdata();
}

// Function to render package filters for destination page
function kingsland_render_package_filters($destination_id) {
    ?>
    <div class="packages-filters" id="packages-filters">
        <div class="filter-group">
            <label for="price-filter"><?php _e('Price Range', 'kingsland-holiday'); ?></label>
            <select id="price-filter" name="price_range">
                <option value=""><?php _e('All Prices', 'kingsland-holiday'); ?></option>
                <option value="0-5000"><?php _e('Under ₹5,000', 'kingsland-holiday'); ?></option>
                <option value="5000-15000"><?php _e('₹5,000 - ₹15,000', 'kingsland-holiday'); ?></option>
                <option value="15000-30000"><?php _e('₹15,000 - ₹30,000', 'kingsland-holiday'); ?></option>
                <option value="30000+"><?php _e('Above ₹30,000', 'kingsland-holiday'); ?></option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="duration-filter"><?php _e('Duration', 'kingsland-holiday'); ?></label>
            <select id="duration-filter" name="duration">
                <option value=""><?php _e('All Durations', 'kingsland-holiday'); ?></option>
                <option value="1-3"><?php _e('1-3 Days', 'kingsland-holiday'); ?></option>
                <option value="4-7"><?php _e('4-7 Days', 'kingsland-holiday'); ?></option>
                <option value="8-15"><?php _e('8-15 Days', 'kingsland-holiday'); ?></option>
                <option value="15+"><?php _e('15+ Days', 'kingsland-holiday'); ?></option>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="type-filter"><?php _e('Package Type', 'kingsland-holiday'); ?></label>
            <select id="type-filter" name="package_type">
                <option value=""><?php _e('All Types', 'kingsland-holiday'); ?></option>
                <option value="adventure"><?php _e('Adventure', 'kingsland-holiday'); ?></option>
                <option value="family"><?php _e('Family', 'kingsland-holiday'); ?></option>
                <option value="romantic"><?php _e('Romantic', 'kingsland-holiday'); ?></option>
                <option value="religious"><?php _e('Religious', 'kingsland-holiday'); ?></option>
                <option value="wildlife"><?php _e('Wildlife', 'kingsland-holiday'); ?></option>
            </select>
        </div>
        
        <div class="filter-actions">
            <button type="button" id="apply-filters" class="btn btn-primary"><?php _e('Apply Filters', 'kingsland-holiday'); ?></button>
            <button type="button" id="clear-filters" class="btn btn-secondary"><?php _e('Clear All', 'kingsland-holiday'); ?></button>
        </div>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        var destinationId = <?php echo intval($destination_id); ?>;
        
        $('#apply-filters').on('click', function() {
            applyPackageFilters();
        });
        
        $('#clear-filters').on('click', function() {
            clearPackageFilters();
        });
        
        function applyPackageFilters() {
            var filters = {
                action: 'filter_destination_packages',
                destination_id: destinationId,
                price_range: $('#price-filter').val(),
                duration: $('#duration-filter').val(),
                package_type: $('#type-filter').val(),
                nonce: '<?php echo wp_create_nonce('filter_packages'); ?>'
            };
            
            $('#packages-grid').html('<div class="loading-spinner">Loading...</div>');
            
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                data: filters,
                success: function(response) {
                    if (response.success) {
                        $('#packages-grid').html(response.data.html);
                    } else {
                        $('#packages-grid').html('<div class="error-message">Error loading packages. Please try again.</div>');
                    }
                },
                error: function() {
                    $('#packages-grid').html('<div class="error-message">Error loading packages. Please try again.</div>');
                }
            });
        }
        
        function clearPackageFilters() {
            $('#packages-filters select').val('');
            applyPackageFilters();
        }
    });
    </script>
    <?php
}

// Screen Options: Age Limits display toggle
add_filter('screen_settings', 'kingsland_add_age_limits_screen_option', 11, 2);
function kingsland_add_age_limits_screen_option($settings, $screen) {
    if (!isset($screen->id) || $screen->id !== 'tour_package') {
        return $settings;
    }
    $post_id = 0;
    if (isset($_GET['post'])) $post_id = intval($_GET['post']);
    elseif (isset($_POST['post_ID'])) $post_id = intval($_POST['post_ID']);
    $checked = '';
    if ($post_id) {
        $val = get_post_meta($post_id, 'show_age_limits', true);
        if ($val === '' || $val === '1') { $checked = 'checked="checked"'; }
    }
    ob_start();
    ?>
    <div class="kingsland-screen-option">
        <label>
            <input type="checkbox" id="kingsland_show_age_limits_screen" <?php echo $checked; ?> />
            <?php _e('Display Age Limit (Trip Wise) on client side', 'kingsland-holiday'); ?>
        </label>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function(){
        const cb = document.getElementById('kingsland_show_age_limits_screen');
        if(!cb) return;
        function ensureHidden(){
            let field = document.querySelector('input#show_age_limits');
            if(!field){
                field = document.createElement('input');
                field.type='hidden'; field.id='show_age_limits'; field.name='show_age_limits';
                const form = document.getElementById('post');
                if(form){ form.appendChild(field); }
            }
            return field;
        }
        const hidden = ensureHidden();
        // Try to sync from metabox checkbox if exists
        const meta = document.querySelector('input[name="show_age_limits"][type="checkbox"]');
        if(meta){ cb.checked = meta.checked; }
        cb.addEventListener('change', function(){ const f = ensureHidden(); f.value = cb.checked ? '1' : '0'; if(meta){ meta.checked = cb.checked; } });
    });
    </script>
    <?php
    $html = ob_get_clean();
    return $settings . $html;
}

// AJAX handler for package filtering
function kingsland_filter_destination_packages() {
    check_ajax_referer('filter_packages', 'nonce');
    
    $destination_id = intval($_POST['destination_id']);
    $price_range = sanitize_text_field($_POST['price_range']);
    $duration = sanitize_text_field($_POST['duration']);
    $package_type = sanitize_text_field($_POST['package_type']);
    
    $args = array(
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
    
    // Add meta queries for filtering
    $meta_query = array('relation' => 'AND');
    
    if (!empty($price_range)) {
        if ($price_range === '30000+') {
            $meta_query[] = array(
                'key' => 'price',
                'value' => 30000,
                'compare' => '>='
            );
        } else {
            $range = explode('-', $price_range);
            if (count($range) === 2) {
                $meta_query[] = array(
                    'key' => 'price',
                    'value' => array(intval($range[0]), intval($range[1])),
                    'compare' => 'BETWEEN',
                    'type' => 'NUMERIC'
                );
            }
        }
    }
    
    if (!empty($package_type)) {
        $meta_query[] = array(
            'key' => 'package_type',
            'value' => $package_type,
            'compare' => 'LIKE'
        );
    }
    
    if (!empty($meta_query) && count($meta_query) > 1) {
        $args['meta_query'] = $meta_query;
    }
    
    $query = new WP_Query($args);
    
    ob_start();
    
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            kingsland_render_package_card(get_the_ID(), 'destination-context');
        }
    } else {
        echo '<div class="no-packages-message">';
        echo '<h3>' . __('No packages match your criteria', 'kingsland-holiday') . '</h3>';
        echo '<p>' . __('Try adjusting your filters or browse all packages.', 'kingsland-holiday') . '</p>';
        echo '</div>';
    }
    
    wp_reset_postdata();
    
    $html = ob_get_clean();
    
    wp_send_json_success(array('html' => $html));
}
add_action('wp_ajax_filter_destination_packages', 'kingsland_filter_destination_packages');
add_action('wp_ajax_nopriv_filter_destination_packages', 'kingsland_filter_destination_packages');

// Function to render a package card
function kingsland_render_package_card($package_id, $context = 'default') {
    $package_title = get_the_title($package_id);
    $package_price = get_post_meta($package_id, 'price', true);
    $package_old_price = get_post_meta($package_id, 'old_price', true);
    $package_duration = get_post_meta($package_id, 'duration', true);
    $package_location = get_post_meta($package_id, 'trip_location', true);
    $package_rating = get_post_meta($package_id, 'rating', true);
    $package_featured = get_post_meta($package_id, 'featured', true);
    $package_deal = get_post_meta($package_id, 'deal', true);
    $package_thumbnail = get_the_post_thumbnail_url($package_id, 'medium');
    $package_permalink = get_permalink($package_id);
    
    // Get package destinations
    $package_destinations = wp_get_post_terms($package_id, 'destination');
    
    $card_classes = array('package-card');
    if ($package_featured) $card_classes[] = 'featured';
    if ($context) $card_classes[] = 'context-' . $context;
    
    ?>
    <div class="<?php echo implode(' ', $card_classes); ?>" data-package-id="<?php echo $package_id; ?>">
        <?php if ($package_deal): ?>
            <div class="package-badge deal-badge">
                <?php echo esc_html($package_deal); ?>% OFF
            </div>
        <?php endif; ?>
        
        <?php if ($package_featured): ?>
            <div class="package-badge featured-badge">
                <?php _e('Featured', 'kingsland-holiday'); ?>
            </div>
        <?php endif; ?>
        
        <div class="package-image">
            <a href="<?php echo esc_url($package_permalink); ?>">
                <?php if ($package_thumbnail): ?>
                    <img src="<?php echo esc_url($package_thumbnail); ?>" alt="<?php echo esc_attr($package_title); ?>">
                <?php else: ?>
                    <div class="placeholder-image">
                        <i class="fas fa-image"></i>
                    </div>
                <?php endif; ?>
            </a>
        </div>
        
        <div class="package-content">
            <h3 class="package-title">
                <a href="<?php echo esc_url($package_permalink); ?>"><?php echo esc_html($package_title); ?></a>
            </h3>
            
            <?php if (!empty($package_destinations) && !is_wp_error($package_destinations)): ?>
                <div class="package-destinations">
                    <i class="fas fa-map-marker-alt"></i>
                    <?php
                    $destination_names = array();
                    foreach ($package_destinations as $dest) {
                        if ($context !== 'destination-context' || count($package_destinations) > 1) {
                            $destination_names[] = '<a href="' . get_term_link($dest) . '">' . $dest->name . '</a>';
                        } else {
                            $destination_names[] = $dest->name;
                        }
                    }
                    echo implode(', ', $destination_names);
                    ?>
                </div>
            <?php endif; ?>
            
            <?php if ($package_duration): ?>
                <div class="package-duration">
                    <i class="fas fa-clock"></i>
                    <?php echo esc_html($package_duration); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($package_rating): ?>
                <div class="package-rating">
                    <?php 
                    $full_stars = floor($package_rating);
                    $half_star = $package_rating - $full_stars >= 0.5;
                    
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $full_stars) {
                            echo '<i class="fas fa-star"></i>';
                        } elseif ($i == $full_stars + 1 && $half_star) {
                            echo '<i class="fas fa-star-half-alt"></i>';
                        } else {
                            echo '<i class="far fa-star"></i>';
                        }
                    }
                    ?>
                    <span class="rating-text">(<?php echo esc_html($package_rating); ?>)</span>
                </div>
            <?php endif; ?>
            
            <div class="package-pricing">
                <?php if ($package_old_price && $package_old_price > $package_price): ?>
                    <span class="old-price">₹<?php echo number_format($package_old_price); ?></span>
                <?php endif; ?>
                
                <?php if ($package_price): ?>
                    <span class="current-price">₹<?php echo number_format($package_price); ?></span>
                    <span class="price-label"><?php _e('per person', 'kingsland-holiday'); ?></span>
                <?php else: ?>
                    <span class="price-on-request"><?php _e('Price on Request', 'kingsland-holiday'); ?></span>
                <?php endif; ?>
            </div>
            
            <div class="package-actions">
                <a href="<?php echo esc_url($package_permalink); ?>" class="btn btn-primary">
                    <?php _e('View Details', 'kingsland-holiday'); ?>
                </a>
                <button type="button" class="btn btn-secondary quick-inquiry" data-package-id="<?php echo $package_id; ?>">
                    <?php _e('Quick Inquiry', 'kingsland-holiday'); ?>
                </button>
            </div>
        </div>
    </div>
    <?php
}

// Function to render destinations section on package page
function kingsland_render_package_destinations($package_id) {
    $destinations = kingsland_get_destinations_for_package($package_id);
    
    if (empty($destinations) || is_wp_error($destinations)) {
        return;
    }
    
    ?>
    <section class="package-destinations-section">
        <div class="container">
            <h2 class="section-title"><?php _e('Destinations Covered', 'kingsland-holiday'); ?></h2>
            <div class="destinations-grid">
                <?php foreach ($destinations as $destination): 
                    $destination_image = get_term_meta($destination->term_id, 'destination_image', true);
                    $destination_highlight = get_term_meta($destination->term_id, 'destination_highlight', true);
                    $destination_description = get_term_meta($destination->term_id, 'destination_description', true);
                    $destination_url = get_term_link($destination);
                    $destination_stats = kingsland_get_destination_stats($destination->term_id);
                    ?>
                    <div class="destination-card">
                        <div class="destination-image">
                            <?php if ($destination_image): ?>
                                <img src="<?php echo esc_url($destination_image); ?>" alt="<?php echo esc_attr($destination->name); ?>">
                            <?php else: ?>
                                <div class="placeholder-image">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="destination-content">
                            <h3 class="destination-name"><?php echo esc_html($destination->name); ?></h3>
                            
                            <?php if ($destination_highlight): ?>
                                <p class="destination-highlight"><?php echo esc_html($destination_highlight); ?></p>
                            <?php endif; ?>
                            
                            <?php if ($destination_description): ?>
                                <p class="destination-description"><?php echo esc_html(wp_trim_words($destination_description, 20)); ?></p>
                            <?php endif; ?>
                            
                            <div class="destination-stats">
                                <span class="packages-count">
                                    <?php printf(_n('%d Package', '%d Packages', $destination_stats['total_packages'], 'kingsland-holiday'), $destination_stats['total_packages']); ?>
                                </span>
                                
                                <?php if ($destination_stats['average_rating'] > 0): ?>
                                    <span class="average-rating">
                                        <i class="fas fa-star"></i>
                                        <?php echo esc_html($destination_stats['average_rating']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!is_wp_error($destination_url)): ?>
                                <a href="<?php echo esc_url($destination_url); ?>" class="destination-link">
                                    <?php _e('Explore All Packages', 'kingsland-holiday'); ?>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
}

// Add destination columns to tour package admin list
function kingsland_add_destination_column_to_packages($columns) {
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['destinations'] = __('Destinations', 'kingsland-holiday');
        }
    }
    return $new_columns;
}
add_filter('manage_tour_package_posts_columns', 'kingsland_add_destination_column_to_packages');

// Display destination column content
function kingsland_display_destination_column_content($column, $post_id) {
    if ($column === 'destinations') {
        $destinations = wp_get_post_terms($post_id, 'destination');
        if (!empty($destinations) && !is_wp_error($destinations)) {
            $destination_links = array();
            foreach ($destinations as $destination) {
                $edit_link = admin_url('term.php?taxonomy=destination&tag_ID=' . $destination->term_id);
                $destination_links[] = '<a href="' . esc_url($edit_link) . '">' . esc_html($destination->name) . '</a>';
            }
            echo implode(', ', $destination_links);
        } else {
            echo '<span style="color: #999;">—</span>';
        }
    }
}
add_action('manage_tour_package_posts_custom_column', 'kingsland_display_destination_column_content', 10, 2);

// Add destination filter to tour package admin list
function kingsland_add_destination_filter_to_packages() {
    global $typenow;
    
    if ($typenow === 'tour_package') {
        $selected = isset($_GET['destination']) ? $_GET['destination'] : '';
        $destinations = get_terms(array(
            'taxonomy' => 'destination',
            'hide_empty' => true,
        ));
        
        if (!empty($destinations) && !is_wp_error($destinations)) {
            echo '<select name="destination" id="destination_filter">';
            echo '<option value="">' . __('All Destinations', 'kingsland-holiday') . '</option>';
            foreach ($destinations as $destination) {
                printf(
                    '<option value="%s"%s>%s (%d)</option>',
                    $destination->slug,
                    selected($selected, $destination->slug, false),
                    $destination->name,
                    $destination->count
                );
            }
            echo '</select>';
        }
    }
}
add_action('restrict_manage_posts', 'kingsland_add_destination_filter_to_packages');

// Process destination filter in admin
function kingsland_process_destination_filter($query) {
    global $pagenow, $typenow;
    
    if ($pagenow === 'edit.php' && $typenow === 'tour_package' && isset($_GET['destination']) && $_GET['destination'] !== '') {
        $query->set('tax_query', array(
            array(
                'taxonomy' => 'destination',
                'field'    => 'slug',
                'terms'    => sanitize_text_field($_GET['destination']),
            ),
        ));
    }
}
add_action('pre_get_posts', 'kingsland_process_destination_filter');

// Add package count column to destination admin list
function kingsland_add_package_count_column_to_destinations($columns) {
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'description') {
            $new_columns['package_count'] = __('Packages', 'kingsland-holiday');
            $new_columns['featured_packages'] = __('Featured', 'kingsland-holiday');
            $new_columns['avg_rating'] = __('Avg Rating', 'kingsland-holiday');
        }
    }
    return $new_columns;
}
add_filter('manage_edit-destination_columns', 'kingsland_add_package_count_column_to_destinations');

// Display package count column content for destinations
function kingsland_display_package_count_column_content($content, $column, $term_id) {
    if ($column === 'package_count') {
        $packages_query = kingsland_get_packages_by_destination($term_id);
        $total_packages = $packages_query->found_posts;
        
        if ($total_packages > 0) {
            $admin_link = admin_url('edit.php?post_type=tour_package&destination=' . get_term($term_id)->slug);
            $content = '<a href="' . $admin_link . '" title="View packages for this destination" style="font-weight: bold; color: #0073aa;">' . $total_packages . '</a>';
        } else {
            $content = '<span style="color: #999;">0</span>';
        }
    }
    
    if ($column === 'featured_packages') {
        $featured_packages = kingsland_get_featured_packages_by_destination($term_id);
        $featured_count = count($featured_packages);
        
        if ($featured_count > 0) {
            $content = '<span class="featured-count" style="background: #00a32a; color: white; padding: 2px 6px; border-radius: 3px; font-size: 11px;">' . $featured_count . '</span>';
        } else {
            $content = '<span style="color: #999;">0</span>';
        }
    }
    
    if ($column === 'avg_rating') {
        $stats = kingsland_get_destination_stats($term_id);
        if ($stats['average_rating'] > 0) {
            $content = '<span style="color: #ffa500;">★ ' . $stats['average_rating'] . '</span>';
        } else {
            $content = '<span style="color: #999;">—</span>';
        }
    }
    
    return $content;
}
add_filter('manage_destination_custom_column', 'kingsland_display_package_count_column_content', 10, 3);

// AJAX handler for quick destination creation
function kingsland_create_destination_quick() {
    check_ajax_referer('create_destination_quick', 'nonce');
    
    if (!current_user_can('manage_options')) {
        wp_send_json_error(__('You do not have permission to create destinations.', 'kingsland-holiday'));
    }
    
    $destination_name = sanitize_text_field($_POST['destination_name']);
    
    if (empty($destination_name)) {
        wp_send_json_error(__('Destination name is required.', 'kingsland-holiday'));
    }
    
    // Check if destination already exists
    $existing_term = get_term_by('name', $destination_name, 'destination');
    if ($existing_term) {
        wp_send_json_error(__('A destination with this name already exists.', 'kingsland-holiday'));
    }
    
    // Create the destination
    $term_result = wp_insert_term($destination_name, 'destination', array(
        'slug' => sanitize_title($destination_name)
    ));
    
    if (is_wp_error($term_result)) {
        wp_send_json_error($term_result->get_error_message());
    }
    
    $term_id = $term_result['term_id'];
    
    // Set default meta for new destination
    update_term_meta($term_id, 'destination_highlight', sprintf(__('Explore %s', 'kingsland-holiday'), $destination_name));
    update_term_meta($term_id, 'destination_description', sprintf(__('Discover amazing tour packages for %s', 'kingsland-holiday'), $destination_name));
    
    wp_send_json_success(array(
        'term_id' => $term_id,
        'name' => $destination_name,
        'slug' => sanitize_title($destination_name)
    ));
}
add_action('wp_ajax_create_destination_quick', 'kingsland_create_destination_quick');

// Relationship management dashboard widget
function kingsland_relationship_dashboard_widget() {
    wp_add_dashboard_widget(
        'kingsland_relationship_stats',
        __('Destination-Package Relationships', 'kingsland-holiday'),
        'kingsland_relationship_dashboard_widget_content'
    );
}
add_action('wp_dashboard_setup', 'kingsland_relationship_dashboard_widget');

function kingsland_relationship_dashboard_widget_content() {
    $total_destinations = wp_count_terms(array('taxonomy' => 'destination', 'hide_empty' => false));
    $total_packages = wp_count_posts('tour_package')->publish;
    
    // Get destinations with most packages
    $top_destinations = get_terms(array(
        'taxonomy' => 'destination',
        'orderby' => 'count',
        'order' => 'DESC',
        'number' => 5,
        'hide_empty' => true
    ));
    
    // Get packages without destinations
    $packages_without_destinations = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => -1,
        'tax_query' => array(
            array(
                'taxonomy' => 'destination',
                'operator' => 'NOT EXISTS'
            )
        )
    ));
    
    ?>
    <div class="relationship-stats">
        <div class="stats-grid">
            <div class="stat-item">
                <strong><?php echo $total_destinations; ?></strong>
                <span><?php _e('Total Destinations', 'kingsland-holiday'); ?></span>
            </div>
            <div class="stat-item">
                <strong><?php echo $total_packages; ?></strong>
                <span><?php _e('Total Packages', 'kingsland-holiday'); ?></span>
            </div>
            <div class="stat-item">
                <strong><?php echo count($packages_without_destinations); ?></strong>
                <span><?php _e('Unlinked Packages', 'kingsland-holiday'); ?></span>
            </div>
        </div>
        
        <?php if (!empty($top_destinations)): ?>
            <div class="top-destinations">
                <h4><?php _e('Top Destinations by Package Count', 'kingsland-holiday'); ?></h4>
                <ul>
                    <?php foreach ($top_destinations as $destination): ?>
                        <li>
                            <a href="<?php echo admin_url('edit.php?post_type=tour_package&destination=' . $destination->slug); ?>">
                                <?php echo esc_html($destination->name); ?>
                            </a>
                            <span class="count">(<?php echo $destination->count; ?>)</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($packages_without_destinations)): ?>
            <div class="unlinked-packages">
                <h4><?php _e('Packages Without Destinations', 'kingsland-holiday'); ?></h4>
                <ul>
                    <?php foreach (array_slice($packages_without_destinations, 0, 5) as $package): ?>
                        <li>
                            <a href="<?php echo get_edit_post_link($package->ID); ?>">
                                <?php echo esc_html($package->post_title); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <?php if (count($packages_without_destinations) > 5): ?>
                        <li><em><?php printf(__('... and %d more', 'kingsland-holiday'), count($packages_without_destinations) - 5); ?></em></li>
                    <?php endif; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <div class="quick-actions">
            <a href="<?php echo admin_url('edit-tags.php?taxonomy=destination&post_type=tour_package'); ?>" class="button button-primary">
                <?php _e('Manage Destinations', 'kingsland-holiday'); ?>
            </a>
            <a href="<?php echo admin_url('edit.php?post_type=tour_package'); ?>" class="button">
                <?php _e('Manage Packages', 'kingsland-holiday'); ?>
            </a>
        </div>
    </div>
    
    <style>
    .relationship-stats .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .relationship-stats .stat-item {
        text-align: center;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 4px;
    }
    
    .relationship-stats .stat-item strong {
        display: block;
        font-size: 24px;
        color: #0073aa;
    }
    
    .relationship-stats .stat-item span {
        font-size: 12px;
        color: #666;
    }
    
    .relationship-stats .top-destinations,
    .relationship-stats .unlinked-packages {
        margin-bottom: 15px;
    }
    
    .relationship-stats h4 {
        margin: 0 0 10px 0;
        font-size: 13px;
        font-weight: 600;
    }
    
    .relationship-stats ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }
    
    .relationship-stats li {
        padding: 5px 0;
        border-bottom: 1px solid #eee;
    }
    
    .relationship-stats li:last-child {
        border-bottom: none;
    }
    
    .relationship-stats .count {
        color: #666;
        font-size: 12px;
    }
    
    .relationship-stats .quick-actions {
        margin-top: 15px;
        text-align: center;
    }
    
    .relationship-stats .quick-actions .button {
        margin: 0 5px;
    }
    </style>
    <?php
}

// Add destination meta fields to destination taxonomy
function kingsland_add_destination_meta_fields($term) {
    $destination_image = get_term_meta($term->term_id, 'destination_image', true);
    $destination_highlight = get_term_meta($term->term_id, 'destination_highlight', true);
    $destination_description = get_term_meta($term->term_id, 'destination_description', true);
    $destination_featured = get_term_meta($term->term_id, 'destination_featured', true);
    $destination_priority = get_term_meta($term->term_id, 'destination_priority', true);
    $destination_best_time = get_term_meta($term->term_id, 'destination_best_time', true);
    $destination_climate = get_term_meta($term->term_id, 'destination_climate', true);
    
    // ROBUST TYPE SAFETY for destination fields
    $destination_description = kingsland_safe_to_string($destination_description);
    ?>
    <tr class="form-field term-image-wrap">
        <th scope="row"><label for="destination_image"><?php _e('Destination Image', 'kingsland-holiday'); ?></label></th>
        <td>
            <input type="hidden" id="destination_image" name="destination_image" value="<?php echo esc_url($destination_image); ?>" />
            <div id="destination_image_preview" style="margin-bottom: 10px;">
                <?php if ($destination_image): ?>
                    <img src="<?php echo esc_url($destination_image); ?>" style="max-width: 300px; height: auto; border: 1px solid #ddd; padding: 5px;" />
                <?php endif; ?>
            </div>
            <button type="button" class="button" id="upload_destination_image"><?php _e('Upload Image', 'kingsland-holiday'); ?></button>
            <button type="button" class="button" id="remove_destination_image" style="<?php echo $destination_image ? '' : 'display:none;'; ?>"><?php _e('Remove Image', 'kingsland-holiday'); ?></button>
            <p class="description"><?php _e('Upload a featured image for this destination. Recommended size: 1200x800px', 'kingsland-holiday'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_highlight"><?php _e('Destination Highlight', 'kingsland-holiday'); ?></label></th>
        <td>
            <input type="text" id="destination_highlight" name="destination_highlight" value="<?php echo esc_attr($destination_highlight); ?>" class="regular-text" />
            <p class="description"><?php _e('A short catchy phrase that highlights this destination (e.g., "Paradise on Earth", "Land of Kings").', 'kingsland-holiday'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_description"><?php _e('Detailed Description', 'kingsland-holiday'); ?></label></th>
        <td>
            <textarea id="destination_description" name="destination_description" rows="5" class="large-text"><?php echo esc_textarea($destination_description); ?></textarea>
            <p class="description"><?php _e('Detailed description for the destination page. This will appear in the hero section.', 'kingsland-holiday'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_best_time"><?php _e('Best Time to Visit', 'kingsland-holiday'); ?></label></th>
        <td>
            <input type="text" id="destination_best_time" name="destination_best_time" value="<?php echo esc_attr($destination_best_time); ?>" class="regular-text" />
            <p class="description"><?php _e('Best months or seasons to visit this destination (e.g., "March to May, September to December").', 'kingsland-holiday'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_climate"><?php _e('Climate Info', 'kingsland-holiday'); ?></label></th>
        <td>
            <input type="text" id="destination_climate" name="destination_climate" value="<?php echo esc_attr($destination_climate); ?>" class="regular-text" />
            <p class="description"><?php _e('Brief climate description (e.g., "Pleasant mountain climate", "Tropical coastal weather").', 'kingsland-holiday'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_featured"><?php _e('Featured Destination', 'kingsland-holiday'); ?></label></th>
        <td>
            <label>
                <input type="checkbox" id="destination_featured" name="destination_featured" value="1" <?php checked($destination_featured, '1'); ?> />
                <?php _e('Mark as featured destination', 'kingsland-holiday'); ?>
            </label>
            <p class="description"><?php _e('Featured destinations appear prominently on the homepage and in destination listings.', 'kingsland-holiday'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_priority"><?php _e('Display Priority', 'kingsland-holiday'); ?></label></th>
        <td>
            <select id="destination_priority" name="destination_priority">
                <option value="normal" <?php selected($destination_priority, 'normal'); ?>><?php _e('Normal', 'kingsland-holiday'); ?></option>
                <option value="high" <?php selected($destination_priority, 'high'); ?>><?php _e('High', 'kingsland-holiday'); ?></option>
                <option value="featured" <?php selected($destination_priority, 'featured'); ?>><?php _e('Featured', 'kingsland-holiday'); ?></option>
                <option value="promoted" <?php selected($destination_priority, 'promoted'); ?>><?php _e('Promoted', 'kingsland-holiday'); ?></option>
            </select>
            <p class="description"><?php _e('Controls the display order in destination listings. Higher priority destinations appear first.', 'kingsland-holiday'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label for="destination_custom_content"><?php _e('Custom Content', 'kingsland-holiday'); ?></label></th>
        <td>
            <?php 
            $destination_custom_content = get_term_meta($term->term_id, 'destination_custom_content', true);
            wp_editor(
                $destination_custom_content,
                'destination_custom_content',
                array(
                    'textarea_name' => 'destination_custom_content',
                    'textarea_rows' => 10,
                    'media_buttons' => true,
                    'teeny' => false,
                    'tinymce' => array(
                        'toolbar1' => 'formatselect,bold,italic,bullist,numlist,blockquote,alignleft,aligncenter,alignright,link,unlink,wp_more,spellchecker,fullscreen,wp_adv',
                        'toolbar2' => 'strikethrough,hr,forecolor,pastetext,removeformat,charmap,outdent,indent,undo,redo,wp_help'
                    )
                )
            );
            ?>
            <p class="description"><?php _e('Add custom content that will appear after the banner on the destination page. You can use HTML, images, and formatting.', 'kingsland-holiday'); ?></p>
        </td>
    </tr>
    
    <tr class="form-field">
        <th scope="row"><label><?php _e('Destination Statistics', 'kingsland-holiday'); ?></label></th>
        <td>
            <?php 
            $stats = kingsland_get_destination_stats($term->term_id);
            $packages_query = kingsland_get_packages_by_destination($term->term_id);
            ?>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 10px;">
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                    <div style="text-align: center;">
                        <strong style="display: block; font-size: 18px; color: #0073aa;"><?php echo $stats['total_packages']; ?></strong>
                        <span style="font-size: 12px; color: #666;"><?php _e('Total Packages', 'kingsland-holiday'); ?></span>
                    </div>
                    <div style="text-align: center;">
                        <strong style="display: block; font-size: 18px; color: #00a32a;"><?php echo count(kingsland_get_featured_packages_by_destination($term->term_id)); ?></strong>
                        <span style="font-size: 12px; color: #666;"><?php _e('Featured Packages', 'kingsland-holiday'); ?></span>
                    </div>
                    <div style="text-align: center;">
                        <strong style="display: block; font-size: 18px; color: #ffa500;">
                            <?php echo $stats['average_rating'] > 0 ? '★ ' . $stats['average_rating'] : '—'; ?>
                        </strong>
                        <span style="font-size: 12px; color: #666;"><?php _e('Avg Rating', 'kingsland-holiday'); ?></span>
                    </div>
                </div>
                
                <?php if ($stats['total_packages'] > 0): ?>
                    <div style="margin-top: 10px; text-align: center;">
                        <a href="<?php echo admin_url('edit.php?post_type=tour_package&destination=' . $term->slug); ?>" class="button button-secondary">
                            <?php _e('View All Packages', 'kingsland-holiday'); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </td>
    </tr>
    
    <script>
    jQuery(document).ready(function($) {
        var mediaUploader;
        
        $('#upload_destination_image').on('click', function(e) {
            e.preventDefault();
            
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            
            mediaUploader = wp.media.frames.file_frame = wp.media({
                title: '<?php _e('Choose Destination Image', 'kingsland-holiday'); ?>',
                button: {
                    text: '<?php _e('Choose Image', 'kingsland-holiday'); ?>'
                },
                multiple: false
            });
            
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#destination_image').val(attachment.url);
                $('#destination_image_preview').html('<img src="' + attachment.url + '" style="max-width: 300px; height: auto; border: 1px solid #ddd; padding: 5px;" />');
                $('#remove_destination_image').show();
            });
            
            mediaUploader.open();
        });
        
        $('#remove_destination_image').on('click', function(e) {
            e.preventDefault();
            $('#destination_image').val('');
            $('#destination_image_preview').html('');
            $(this).hide();
        });
    });
    </script>
    
    <style>
    .term-image-wrap img {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 4px;
    }
    
    .form-field .description {
        font-style: italic;
        color: #666;
        margin-top: 5px;
    }
    </style>
    <?php
}
add_action('destination_edit_form_fields', 'kingsland_add_destination_meta_fields');

// Save destination meta fields
if (!function_exists('kingsland_save_destination_meta_fields')) {
function kingsland_save_destination_meta_fields($term_id) {
    if (isset($_POST['destination_image'])) {
        update_term_meta($term_id, 'destination_image', esc_url_raw($_POST['destination_image']));
    }
    
    if (isset($_POST['destination_highlight'])) {
        update_term_meta($term_id, 'destination_highlight', sanitize_text_field($_POST['destination_highlight']));
    }
    
    if (isset($_POST['destination_description'])) {
        update_term_meta($term_id, 'destination_description', sanitize_textarea_field($_POST['destination_description']));
    }
    
    if (isset($_POST['destination_best_time'])) {
        update_term_meta($term_id, 'destination_best_time', sanitize_text_field($_POST['destination_best_time']));
    }
    
    if (isset($_POST['destination_climate'])) {
        update_term_meta($term_id, 'destination_climate', sanitize_text_field($_POST['destination_climate']));
    }
    
    if (isset($_POST['destination_featured'])) {
        update_term_meta($term_id, 'destination_featured', '1');
    } else {
        delete_term_meta($term_id, 'destination_featured');
    }
    
    if (isset($_POST['destination_priority'])) {
        update_term_meta($term_id, 'destination_priority', sanitize_text_field($_POST['destination_priority']));
    }
    
    if (isset($_POST['destination_custom_content'])) {
        update_term_meta($term_id, 'destination_custom_content', wp_kses_post($_POST['destination_custom_content']));
    }
}
}
add_action('edited_destination', 'kingsland_save_destination_meta_fields');
add_action('created_destination', 'kingsland_save_destination_meta_fields');

/**
 * Force Classic Editor for Tour Packages
 */
function kingsland_use_classic_editor_for_tour_packages($use_block_editor, $post) {
    // Check if we have a post object
    if (!$post) {
        return $use_block_editor;
    }
    
    // Get post type - handle both object and ID
    $post_type = '';
    if (is_object($post)) {
        $post_type = $post->post_type;
    } elseif (is_numeric($post)) {
        $post_obj = get_post($post);
        if ($post_obj) {
            $post_type = $post_obj->post_type;
        }
    }
    
    // Force classic editor for tour packages
    if ($post_type === 'tour_package') {
        return false;
    }
    
    return $use_block_editor;
}
add_filter('use_block_editor_for_post', 'kingsland_use_classic_editor_for_tour_packages', 10, 2);

/**
 * Additional filter to ensure classic editor for tour packages
 */
function kingsland_disable_gutenberg_for_tour_packages($is_enabled, $post_type) {
    if ($post_type === 'tour_package') {
        return false;
    }
    return $is_enabled;
}
add_filter('use_block_editor_for_post_type', 'kingsland_disable_gutenberg_for_tour_packages', 10, 2);
}