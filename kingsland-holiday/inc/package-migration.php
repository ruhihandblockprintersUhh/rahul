<?php
/**
 * Package Migration & Marking Script
 * 
 * Helps identify and mark existing packages as plugin or theme created
 * Run this once to set up proper package source tracking
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class Kingsland_Package_Migration {
    
    /**
     * Migrate existing packages - mark their source
     */
    public static function migrate_existing_packages() {
        $packages = get_posts(array(
            'post_type' => 'tour_package',
            'posts_per_page' => -1,
            'post_status' => 'any'
        ));
        
        $results = array(
            'plugin_marked' => 0,
            'theme_marked' => 0,
            'already_marked' => 0
        );
        
        foreach ($packages as $package) {
            // Skip if already marked
            if (get_post_meta($package->ID, '_kingsland_plugin_created', true) || 
                get_post_meta($package->ID, '_kingsland_theme_created', true)) {
                $results['already_marked']++;
                continue;
            }
            
            // Determine source based on creation context
            $source = self::determine_package_source($package);
            
            if ($source === 'plugin') {
                update_post_meta($package->ID, '_kingsland_plugin_created', '1');
                update_post_meta($package->ID, 'kingsland_plugin_version', '1.0.1');
                $results['plugin_marked']++;
            } else {
                update_post_meta($package->ID, '_kingsland_theme_created', '1');
                update_post_meta($package->ID, 'theme_created', $package->post_date);
                $results['theme_marked']++;
            }
        }
        
        return $results;
    }
    
    /**
     * Determine package source for migration
     */
    private static function determine_package_source($package) {
        // Check for plugin-style meta data patterns
        $plugin_indicators = array(
            'slideshow_images',
            'slideshow_captions', 
            'slideshow_positions',
            'hotel_data',
            'elementor_data'
        );
        
        foreach ($plugin_indicators as $meta_key) {
            if (get_post_meta($package->ID, $meta_key, true)) {
                return 'plugin';
            }
        }
        
        // Check for theme-style meta data patterns
        $theme_indicators = array(
            'package_offers',
            'offer_banner_img',
            'theme_gallery_ids'
        );
        
        foreach ($theme_indicators as $meta_key) {
            if (get_post_meta($package->ID, $meta_key, true)) {
                return 'theme';
            }
        }
        
        // Check creation date (packages before theme development = plugin)
        $theme_development_date = '2024-12-01'; // Adjust based on your timeline
        if (strtotime($package->post_date) < strtotime($theme_development_date)) {
            return 'plugin';
        }
        
        // Default to theme for newer packages
        return 'theme';
    }
    
    /**
     * Generate migration report
     */
    public static function generate_migration_report() {
        $packages = get_posts(array(
            'post_type' => 'tour_package',
            'posts_per_page' => -1,
            'post_status' => 'any'
        ));
        
        $unmarked = array();
        $plugin_packages = array();
        $theme_packages = array();
        
        foreach ($packages as $package) {
            $is_plugin = get_post_meta($package->ID, '_kingsland_plugin_created', true);
            $is_theme = get_post_meta($package->ID, '_kingsland_theme_created', true);
            
            if (!$is_plugin && !$is_theme) {
                $unmarked[] = $package;
            } elseif ($is_plugin) {
                $plugin_packages[] = $package;
            } else {
                $theme_packages[] = $package;
            }
        }
        
        ob_start();
        ?>
        <div class="wrap">
            <h1>📦 Package Migration Report</h1>
            
            <div class="card" style="max-width: none;">
                <h2>📊 Current Status</h2>
                <table class="widefat">
                    <tr>
                        <td><strong>Total Packages:</strong></td>
                        <td><?php echo count($packages); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Plugin Packages:</strong></td>
                        <td><?php echo count($plugin_packages); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Theme Packages:</strong></td>
                        <td><?php echo count($theme_packages); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Unmarked Packages:</strong></td>
                        <td><?php echo count($unmarked); ?></td>
                    </tr>
                </table>
            </div>
            
            <?php if (count($unmarked) > 0): ?>
            <div class="card" style="max-width: none; margin-top: 20px;">
                <h2>⚠️ Unmarked Packages</h2>
                <p>These packages need to be marked as plugin or theme created:</p>
                <table class="widefat">
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Created</th>
                            <th>Suggested Source</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($unmarked as $package): ?>
                        <?php $suggested = self::determine_package_source($package); ?>
                        <tr>
                            <td><strong><?php echo esc_html($package->post_title); ?></strong></td>
                            <td><?php echo date('Y-m-d', strtotime($package->post_date)); ?></td>
                            <td>
                                <?php if ($suggested === 'plugin'): ?>
                                    <span style="color: #0073aa;">📦 Plugin</span>
                                <?php else: ?>
                                    <span style="color: #00a32a;">🎨 Theme</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                if ($suggested === 'plugin') {
                                    echo 'Has plugin-style meta data';
                                } else {
                                    echo 'Recent creation or theme-style data';
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <p style="margin-top: 20px;">
                    <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=kingsland_migrate_packages'), 'kingsland_migrate'); ?>" 
                       class="button button-primary">
                        🔄 Mark All Packages Automatically
                    </a>
                </p>
            </div>
            <?php endif; ?>
            
            <div class="card" style="max-width: none; margin-top: 20px;">
                <h2>✅ Marked Packages</h2>
                
                <?php if (count($plugin_packages) > 0): ?>
                <h3>📦 Plugin Packages (will use /tour-packages/)</h3>
                <ul>
                    <?php foreach ($plugin_packages as $package): ?>
                    <li><?php echo esc_html($package->post_title); ?> 
                        <small>(<?php echo date('Y-m-d', strtotime($package->post_date)); ?>)</small>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                
                <?php if (count($theme_packages) > 0): ?>
                <h3>🎨 Theme Packages (will use /packages/)</h3>
                <ul>
                    <?php foreach ($theme_packages as $package): ?>
                    <li><?php echo esc_html($package->post_title); ?> 
                        <small>(<?php echo date('Y-m-d', strtotime($package->post_date)); ?>)</small>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
        
        <style>
        .card {
            background: #fff;
            border: 1px solid #c3c4c7;
            border-radius: 4px;
            padding: 20px;
            box-shadow: 0 1px 1px rgba(0,0,0,.04);
        }
        .widefat th, .widefat td {
            padding: 8px 10px;
        }
        </style>
        <?php
        return ob_get_clean();
    }
}

// Handle migration action
add_action('admin_post_kingsland_migrate_packages', function() {
    if (!wp_verify_nonce($_GET['_wpnonce'], 'kingsland_migrate')) {
        wp_die('Security check failed');
    }
    
    if (!current_user_can('manage_options')) {
        wp_die('Insufficient permissions');
    }
    
    $results = Kingsland_Package_Migration::migrate_existing_packages();
    
    $message = sprintf(
        'Migration completed! Plugin packages marked: %d, Theme packages marked: %d, Already marked: %d',
        $results['plugin_marked'],
        $results['theme_marked'], 
        $results['already_marked']
    );
    
    wp_redirect(add_query_arg(array(
        'page' => 'kingsland-package-migration',
        'message' => urlencode($message)
    ), admin_url('tools.php')));
    exit;
});

// Add admin menu
add_action('admin_menu', function() {
    add_submenu_page(
        'tools.php',
        'Package Migration',
        'Package Migration',
        'manage_options',
        'kingsland-package-migration',
        function() {
            if (isset($_GET['message'])) {
                echo '<div class="notice notice-success"><p>' . esc_html($_GET['message']) . '</p></div>';
            }
            echo Kingsland_Package_Migration::generate_migration_report();
        }
    );
});
