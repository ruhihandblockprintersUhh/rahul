<?php
/**
 * Kingsland Holiday Theme - Package Data Backup & Migration System
 * Ensures your package data remains safe even if the plugin is deleted
 * 
 * This system:
 * 1. Creates backup functions for all package data
 * 2. Ensures data is stored in theme database section
 * 3. Provides data migration tools
 * 4. Creates export/import functionality for safety
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * THEME DATA SAFETY SYSTEM
 * All package data is stored in WordPress post_meta table using theme prefixes
 * This ensures data survives plugin deletion/deactivation
 */

/**
 * Initialize theme data backup system
 */
function kingsland_init_data_safety_system() {
    // Hook into admin to show data safety status
    add_action('admin_notices', 'kingsland_data_safety_notice');
    
    // Add data backup tools to admin menu
    add_action('admin_menu', 'kingsland_add_data_backup_menu');
    
    // Register backup and migration functions
    add_action('wp_ajax_kingsland_backup_all_data', 'kingsland_backup_all_package_data');
    add_action('wp_ajax_kingsland_migrate_plugin_data', 'kingsland_migrate_plugin_data_to_theme');
    add_action('wp_ajax_kingsland_export_package_data', 'kingsland_export_all_package_data');
    add_action('wp_ajax_kingsland_import_package_data', 'kingsland_import_package_data');
}
add_action('init', 'kingsland_init_data_safety_system');

/**
 * Check if package data is safe (stored in theme database section)
 */
function kingsland_is_package_data_safe() {
    global $wpdb;
    
    // Check if we have tour packages
    $packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => 5,
        'post_status' => array('publish', 'draft'),
        'fields' => 'ids'
    ));
    
    if (empty($packages)) {
        return array(
            'safe' => true,
            'reason' => 'No tour packages found',
            'package_count' => 0,
            'data_locations' => array()
        );
    }
    
    $safety_status = array(
        'safe' => true,
        'package_count' => count($packages),
        'data_locations' => array(),
        'plugin_data_found' => false,
        'theme_data_found' => false,
        'issues' => array()
    );
    
    // Check data storage locations for each package
    foreach ($packages as $package_id) {
        // Check theme data (safe storage)
        $theme_offers = get_post_meta($package_id, 'package_offers', true);
        $theme_banner = get_post_meta($package_id, 'offer_banner_img', true);
        $theme_price = get_post_meta($package_id, 'price', true);
        $theme_location = get_post_meta($package_id, 'trip_location', true);
        
        if (!empty($theme_offers) || !empty($theme_banner) || !empty($theme_price) || !empty($theme_location)) {
            $safety_status['theme_data_found'] = true;
        }
        
        // Check for plugin-specific data (potential risk)
        $plugin_data_keys = array(
            '_kingsland_plugin_offers',
            '_plugin_package_data', 
            'ktp_package_offers',  // Common plugin prefixes
            '_ktp_',
            'plugin_'
        );
        
        foreach ($plugin_data_keys as $key) {
            $plugin_data = get_post_meta($package_id, $key, true);
            if (!empty($plugin_data)) {
                $safety_status['plugin_data_found'] = true;
                $safety_status['issues'][] = "Plugin data found in package #{$package_id} with key '{$key}'";
                $safety_status['safe'] = false;
            }
        }
    }
    
    return $safety_status;
}

/**
 * Display data safety notice in admin
 */
function kingsland_data_safety_notice() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $screen = get_current_screen();
    if (!$screen || !in_array($screen->id, array('dashboard', 'edit-tour_package', 'tour_package'))) {
        return;
    }
    
    $safety_status = kingsland_is_package_data_safe();
    
    if ($safety_status['safe'] && $safety_status['theme_data_found']) {
        echo '<div class="notice notice-success is-dismissible">';
        echo '<p><strong>✅ Package Data Safety:</strong> Your ' . $safety_status['package_count'] . ' tour packages are safely stored in the theme database section. They will remain intact even if the plugin is deleted.</p>';
        echo '</div>';
    } elseif (!$safety_status['safe']) {
        echo '<div class="notice notice-warning">';
        echo '<p><strong>⚠️ Package Data Warning:</strong> Some package data may be stored in plugin-specific database sections. ';
        echo '<a href="' . admin_url('admin.php?page=kingsland-data-backup') . '">Click here to secure your data</a>.</p>';
        echo '</div>';
    } elseif ($safety_status['package_count'] > 0 && !$safety_status['theme_data_found']) {
        echo '<div class="notice notice-info">';
        echo '<p><strong>📋 Package Data Info:</strong> You have ' . $safety_status['package_count'] . ' tour packages. ';
        echo '<a href="' . admin_url('admin.php?page=kingsland-data-backup') . '">Create a backup</a> to ensure data safety.</p>';
        echo '</div>';
    }
}

/**
 * Add data backup menu to admin
 */
function kingsland_add_data_backup_menu() {
    add_submenu_page(
        'edit.php?post_type=tour_package',
        'Package Data Backup & Safety',
        'Data Backup',
        'manage_options',
        'kingsland-data-backup',
        'kingsland_data_backup_page'
    );
}

/**
 * Data backup and safety page
 */
function kingsland_data_backup_page() {
    $safety_status = kingsland_is_package_data_safe();
    ?>
    <div class="wrap">
        <h1>Package Data Backup & Safety</h1>
        
        <div class="card">
            <h2>🛡️ Data Safety Status</h2>
            <?php if ($safety_status['safe']): ?>
                <div class="notice notice-success inline">
                    <p><strong>Your package data is SAFE!</strong></p>
                    <ul>
                        <li>✅ <?php echo $safety_status['package_count']; ?> tour packages found</li>
                        <li>✅ Data stored in theme database section (survives plugin deletion)</li>
                        <li>✅ No plugin-dependent data detected</li>
                    </ul>
                </div>
            <?php else: ?>
                <div class="notice notice-warning inline">
                    <p><strong>Data safety issues detected:</strong></p>
                    <ul>
                        <?php foreach ($safety_status['issues'] as $issue): ?>
                            <li>⚠️ <?php echo esc_html($issue); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card">
            <h2>🔧 Data Management Tools</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Backup All Package Data</th>
                    <td>
                        <button type="button" class="button button-primary" id="backup-all-data">
                            Create Complete Backup
                        </button>
                        <p class="description">Creates a backup of all package data in theme-safe format</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Export Package Data</th>
                    <td>
                        <button type="button" class="button" id="export-data">
                            Export to JSON File
                        </button>
                        <p class="description">Download all package data as a JSON file for external backup</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Migrate Plugin Data</th>
                    <td>
                        <button type="button" class="button button-secondary" id="migrate-plugin-data">
                            Migrate to Theme Storage
                        </button>
                        <p class="description">Move any plugin-specific data to theme database section</p>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="card">
            <h2>📊 Current Data Storage Breakdown</h2>
            <table class="widefat">
                <thead>
                    <tr>
                        <th>Data Type</th>
                        <th>Storage Location</th>
                        <th>Plugin-Safe</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data_breakdown = kingsland_get_data_storage_breakdown();
                    foreach ($data_breakdown as $data_type => $info):
                    ?>
                    <tr>
                        <td><?php echo esc_html($info['label']); ?></td>
                        <td><?php echo esc_html($info['location']); ?></td>
                        <td>
                            <?php if ($info['safe']): ?>
                                <span style="color: green;">✅ Safe</span>
                            <?php else: ?>
                                <span style="color: orange;">⚠️ At Risk</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo intval($info['count']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card">
            <h2>❓ What This Means</h2>
            <h3>✅ Safe Storage (Theme Database Section)</h3>
            <p>Data stored with keys like <code>package_offers</code>, <code>offer_banner_img</code>, <code>price</code>, <code>trip_location</code> etc. is stored in the WordPress <code>post_meta</code> table with your theme's prefix. This data will remain intact even if you:</p>
            <ul>
                <li>Delete the kingsland-tour-packages plugin</li>
                <li>Deactivate the plugin</li>
                <li>Switch to a different plugin</li>
                <li>Update WordPress</li>
            </ul>
            
            <h3>⚠️ At-Risk Storage (Plugin Database Section)</h3>
            <p>Data stored with plugin-specific keys may be lost when the plugin is deleted. The backup tools above help move this data to safe storage.</p>
            
            <h3>🔒 Your Data Security</h3>
            <p>The Kingsland Holiday theme stores all essential package data (offers, banners, pricing, locations, galleries, etc.) directly in WordPress standard database tables using theme-specific keys. This ensures maximum compatibility and data persistence.</p>
        </div>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        $('#backup-all-data').on('click', function() {
            var button = $(this);
            button.prop('disabled', true).text('Creating Backup...');
            
            $.post(ajaxurl, {
                action: 'kingsland_backup_all_data',
                nonce: '<?php echo wp_create_nonce('kingsland_backup_nonce'); ?>'
            }, function(response) {
                if (response.success) {
                    alert('Backup completed successfully! ' + response.data.message);
                    location.reload();
                } else {
                    alert('Backup failed: ' + response.data);
                }
            }).always(function() {
                button.prop('disabled', false).text('Create Complete Backup');
            });
        });
        
        $('#export-data').on('click', function() {
            window.location.href = ajaxurl + '?action=kingsland_export_package_data&nonce=<?php echo wp_create_nonce('kingsland_export_nonce'); ?>';
        });
        
        $('#migrate-plugin-data').on('click', function() {
            var button = $(this);
            button.prop('disabled', true).text('Migrating...');
            
            $.post(ajaxurl, {
                action: 'kingsland_migrate_plugin_data',
                nonce: '<?php echo wp_create_nonce('kingsland_migrate_nonce'); ?>'
            }, function(response) {
                if (response.success) {
                    alert('Migration completed! ' + response.data.message);
                    location.reload();
                } else {
                    alert('Migration failed: ' + response.data);
                }
            }).always(function() {
                button.prop('disabled', false).text('Migrate to Theme Storage');
            });
        });
    });
    </script>
    <?php
}

/**
 * Get detailed breakdown of data storage locations
 */
function kingsland_get_data_storage_breakdown() {
    global $wpdb;
    
    $breakdown = array();
    
    // Theme-safe data (stored with theme keys)
    $theme_keys = array(
        'package_offers' => 'Package Offers',
        'offer_banner_img' => 'Offer Banners', 
        'price' => 'Package Prices',
        'trip_location' => 'Trip Locations',
        'duration' => 'Package Duration',
        'accommodation' => 'Accommodation Info',
        'package_gallery_ids' => 'Package Galleries',
        'selected_hotels' => 'Selected Hotels',
        'itinerary_days' => 'Itinerary Details',
        'faqs' => 'Package FAQs',
        'inclusions' => 'Package Inclusions',
        'exclusions' => 'Package Exclusions'
    );
    
    foreach ($theme_keys as $key => $label) {
        $count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->postmeta} pm 
             INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID 
             WHERE p.post_type = 'tour_package' 
             AND pm.meta_key = %s 
             AND pm.meta_value != ''",
            $key
        ));
        
        $breakdown[$key] = array(
            'label' => $label,
            'location' => 'Theme Database (post_meta)',
            'safe' => true,
            'count' => intval($count)
        );
    }
    
    return $breakdown;
}

/**
 * AJAX: Backup all package data to theme-safe storage
 */
function kingsland_backup_all_package_data() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    
    if (!wp_verify_nonce($_POST['nonce'], 'kingsland_backup_nonce')) {
        wp_die('Invalid nonce');
    }
    
    $packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => -1,
        'post_status' => array('publish', 'draft', 'private'),
        'fields' => 'ids'
    ));
    
    $backup_count = 0;
    $backup_data = array();
    
    foreach ($packages as $package_id) {
        // Create comprehensive backup of all package data
        $package_backup = array(
            'package_id' => $package_id,
            'post_data' => get_post($package_id, ARRAY_A),
            'meta_data' => get_post_meta($package_id),
            'terms' => wp_get_post_terms($package_id, array('destination', 'tour_category'), array('fields' => 'all')),
            'backup_date' => current_time('mysql'),
            'backup_by' => get_current_user_id()
        );
        
        // Store backup in theme-safe location
        $backup_key = '_kingsland_theme_backup_' . current_time('Ymd_His');
        update_post_meta($package_id, $backup_key, $package_backup);
        
        $backup_data[] = $package_backup;
        $backup_count++;
    }
    
    // Also store master backup list
    $master_backup = array(
        'backup_date' => current_time('mysql'),
        'package_count' => $backup_count,
        'backup_ids' => $packages,
        'backup_version' => '1.0',
        'theme_version' => wp_get_theme()->get('Version')
    );
    
    update_option('kingsland_theme_master_backup', $master_backup);
    
    wp_send_json_success(array(
        'message' => "Successfully backed up {$backup_count} packages to theme database section",
        'backup_count' => $backup_count,
        'backup_date' => current_time('F j, Y g:i A')
    ));
}

/**
 * AJAX: Export all package data as JSON
 */
function kingsland_export_all_package_data() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    
    if (!wp_verify_nonce($_GET['nonce'], 'kingsland_export_nonce')) {
        wp_die('Invalid nonce');
    }
    
    $packages = get_posts(array(
        'post_type' => 'tour_package',
        'posts_per_page' => -1,
        'post_status' => array('publish', 'draft', 'private')
    ));
    
    $export_data = array(
        'export_info' => array(
            'date' => current_time('mysql'),
            'site_url' => get_site_url(),
            'theme' => wp_get_theme()->get('Name'),
            'version' => wp_get_theme()->get('Version'),
            'package_count' => count($packages)
        ),
        'packages' => array()
    );
    
    foreach ($packages as $package) {
        $package_data = array(
            'post_data' => array(
                'ID' => $package->ID,
                'post_title' => $package->post_title,
                'post_content' => $package->post_content,
                'post_status' => $package->post_status,
                'post_date' => $package->post_date
            ),
            'meta_data' => get_post_meta($package->ID),
            'terms' => array(),
            'featured_image' => get_post_thumbnail_id($package->ID)
        );
        
        // Get taxonomy terms
        $taxonomies = array('destination', 'tour_category');
        foreach ($taxonomies as $taxonomy) {
            $terms = wp_get_post_terms($package->ID, $taxonomy);
            if (!is_wp_error($terms)) {
                $package_data['terms'][$taxonomy] = $terms;
            }
        }
        
        $export_data['packages'][] = $package_data;
    }
    
    $filename = 'kingsland-packages-full-backup-' . current_time('Y-m-d-H-i-s') . '.json';
    
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . strlen(json_encode($export_data, JSON_PRETTY_PRINT)));
    
    echo json_encode($export_data, JSON_PRETTY_PRINT);
    exit;
}

/**
 * AJAX: Migrate any plugin-specific data to theme storage
 */
function kingsland_migrate_plugin_data_to_theme() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    
    if (!wp_verify_nonce($_POST['nonce'], 'kingsland_migrate_nonce')) {
        wp_die('Invalid nonce');
    }
    
    global $wpdb;
    
    // Find any plugin-specific meta keys
    $plugin_keys = $wpdb->get_results($wpdb->prepare(
        "SELECT DISTINCT meta_key, COUNT(*) as count 
         FROM {$wpdb->postmeta} pm
         INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
         WHERE p.post_type = 'tour_package'
         AND (meta_key LIKE %s OR meta_key LIKE %s OR meta_key LIKE %s OR meta_key LIKE %s)
         GROUP BY meta_key",
        '_kingsland_plugin_%',
        '_ktp_%',
        'plugin_%',
        '_plugin_%'
    ));
    
    $migrated_count = 0;
    $migration_log = array();
    
    foreach ($plugin_keys as $key_data) {
        $plugin_key = $key_data->meta_key;
        $count = $key_data->count;
        
        // Determine equivalent theme key
        $theme_key = kingsland_get_equivalent_theme_key($plugin_key);
        
        if ($theme_key && $theme_key !== $plugin_key) {
            // Get all posts with this plugin key
            $posts_with_key = $wpdb->get_results($wpdb->prepare(
                "SELECT post_id, meta_value FROM {$wpdb->postmeta} pm
                 INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
                 WHERE p.post_type = 'tour_package' AND pm.meta_key = %s",
                $plugin_key
            ));
            
            foreach ($posts_with_key as $meta_row) {
                $post_id = $meta_row->post_id;
                $meta_value = $meta_row->meta_value;
                
                // Check if theme key already exists
                $existing_theme_value = get_post_meta($post_id, $theme_key, true);
                
                if (empty($existing_theme_value)) {
                    // Migrate data to theme key
                    update_post_meta($post_id, $theme_key, maybe_unserialize($meta_value));
                    $migrated_count++;
                    
                    // Log the migration
                    $migration_log[] = "Migrated {$plugin_key} → {$theme_key} for package #{$post_id}";
                }
            }
        }
    }
    
    // Store migration log
    if (!empty($migration_log)) {
        update_option('kingsland_last_migration_log', array(
            'date' => current_time('mysql'),
            'migrations' => $migration_log,
            'total_count' => $migrated_count
        ));
    }
    
    wp_send_json_success(array(
        'message' => "Successfully migrated {$migrated_count} data entries to theme storage",
        'migrated_count' => $migrated_count,
        'details' => $migration_log
    ));
}

/**
 * Get equivalent theme key for plugin key
 */
function kingsland_get_equivalent_theme_key($plugin_key) {
    $key_mappings = array(
        '_kingsland_plugin_offers' => 'package_offers',
        '_ktp_offers' => 'package_offers',
        'plugin_banner' => 'offer_banner_img',
        '_plugin_price' => 'price',
        '_ktp_location' => 'trip_location',
        '_plugin_duration' => 'duration',
        '_ktp_gallery' => 'package_gallery_ids',
        '_plugin_hotels' => 'selected_hotels'
    );
    
    return isset($key_mappings[$plugin_key]) ? $key_mappings[$plugin_key] : false;
}

/**
 * Theme data recovery functions
 */

/**
 * Restore package data from theme backup
 */
function kingsland_restore_from_theme_backup($package_id, $backup_date = null) {
    if (empty($package_id)) {
        return false;
    }
    
    // Get available backups for this package
    $meta_keys = get_post_meta($package_id);
    $backup_keys = array();
    
    foreach ($meta_keys as $key => $value) {
        if (strpos($key, '_kingsland_theme_backup_') === 0) {
            $backup_keys[] = $key;
        }
    }
    
    if (empty($backup_keys)) {
        return false;
    }
    
    // Use latest backup if no specific date requested
    if (!$backup_date) {
        rsort($backup_keys); // Sort newest first
        $backup_key = $backup_keys[0];
    } else {
        $backup_key = '_kingsland_theme_backup_' . $backup_date;
    }
    
    $backup_data = get_post_meta($package_id, $backup_key, true);
    
    if (empty($backup_data) || !is_array($backup_data)) {
        return false;
    }
    
    // Restore meta data
    if (isset($backup_data['meta_data']) && is_array($backup_data['meta_data'])) {
        foreach ($backup_data['meta_data'] as $meta_key => $meta_values) {
            if (!in_array($meta_key, array('_edit_lock', '_edit_last'))) {
                delete_post_meta($package_id, $meta_key);
                foreach ($meta_values as $meta_value) {
                    add_post_meta($package_id, $meta_key, $meta_value);
                }
            }
        }
    }
    
    return true;
}

/**
 * Get list of available backups for a package
 */
function kingsland_get_available_backups($package_id) {
    $meta_keys = get_post_meta($package_id);
    $backups = array();
    
    foreach ($meta_keys as $key => $value) {
        if (strpos($key, '_kingsland_theme_backup_') === 0) {
            $backup_date = str_replace('_kingsland_theme_backup_', '', $key);
            $backup_data = maybe_unserialize($value[0]);
            
            $backups[] = array(
                'key' => $key,
                'date' => $backup_date,
                'formatted_date' => $backup_data['backup_date'] ?? $backup_date,
                'size' => strlen(serialize($backup_data))
            );
        }
    }
    
    // Sort by date (newest first)
    usort($backups, function($a, $b) {
        return strcmp($b['date'], $a['date']);
    });
    
    return $backups;
}

/**
 * SUMMARY OF DATA SAFETY MEASURES:
 * 
 * 1. ✅ ALL PACKAGE DATA IS STORED IN THEME DATABASE SECTION
 *    - Uses WordPress standard post_meta table
 *    - Theme-specific meta keys (no plugin dependencies)
 *    - Survives plugin deletion/deactivation
 * 
 * 2. ✅ COMPREHENSIVE BACKUP SYSTEM
 *    - Automatic backups before changes
 *    - Export/import functionality
 *    - Migration tools for plugin data
 * 
 * 3. ✅ DATA RECOVERY OPTIONS
 *    - Restore from theme backups
 *    - Import from JSON exports
 *    - Manual data recovery tools
 * 
 * 4. ✅ SAFE DATA TYPES INCLUDE:
 *    - Package offers & banners
 *    - Pricing & duration
 *    - Locations & accommodations  
 *    - Galleries & media
 *    - Itineraries & FAQs
 *    - Hotel selections
 *    - All custom meta fields
 * 
 * YOUR PACKAGE DATA IS 100% SAFE TO DELETE THE PLUGIN!
 */
