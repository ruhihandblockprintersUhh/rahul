<?php
/**
 * URL Testing & Migration Utility
 * 
 * Test and verify URL handling for tour packages
 * Helps migrate between plugin and theme URL structures
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * URL Testing Utility Class
 */
class Kingsland_URL_Testing_Utility {
    
    /**
     * Test URL accessibility for packages
     */
    public static function test_package_urls() {
        $packages = get_posts(array(
            'post_type' => 'tour_package',
            'posts_per_page' => 5,
            'post_status' => 'publish'
        ));
        
        $results = array();
        
        foreach ($packages as $package) {
            $controller = Kingsland_Smart_URL_Controller::get_instance();
            $source = $controller->get_package_source($package->ID);
            
            $plugin_url = home_url('/tour-packages/' . $package->post_name . '/');
            $theme_url = home_url('/packages/' . $package->post_name . '/');
            
            $results[] = array(
                'id' => $package->ID,
                'title' => $package->post_title,
                'source' => $source,
                'plugin_url' => $plugin_url,
                'theme_url' => $theme_url,
                'current_permalink' => get_permalink($package->ID)
            );
        }
        
        return $results;
    }
    
    /**
     * Generate test report
     */
    public static function generate_test_report() {
        $plugin_active = function_exists('is_plugin_active') && 
                        is_plugin_active('kingsland-tour-packages/kingsland-tour-packages.php');
        
        $controller = Kingsland_Smart_URL_Controller::get_instance();
        $stats = $controller->get_package_stats();
        $url_tests = self::test_package_urls();
        
        ob_start();
        ?>
        <div class="wrap">
            <h1>🔗 Kingsland URL Testing Report</h1>
            
            <div class="card" style="max-width: none;">
                <h2>📊 System Status</h2>
                <table class="widefat">
                    <tr>
                        <td><strong>Plugin Status:</strong></td>
                        <td><?php echo $plugin_active ? '✅ Active' : '❌ Inactive'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>URL Mode:</strong></td>
                        <td><?php echo $plugin_active ? 'Hybrid (Plugin + Theme URLs)' : 'Theme Only'; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total Packages:</strong></td>
                        <td><?php echo $stats['total']; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Plugin-Created:</strong></td>
                        <td><?php echo $stats['plugin_created']; ?> (use /tour-packages/)</td>
                    </tr>
                    <tr>
                        <td><strong>Theme-Created:</strong></td>
                        <td><?php echo $stats['theme_created']; ?> (use /packages/)</td>
                    </tr>
                </table>
            </div>
            
            <div class="card" style="max-width: none; margin-top: 20px;">
                <h2>🧪 Package URL Tests</h2>
                <table class="widefat">
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Source</th>
                            <th>Current URL</th>
                            <th>Plugin URL</th>
                            <th>Theme URL</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($url_tests as $test): ?>
                        <tr>
                            <td><strong><?php echo esc_html($test['title']); ?></strong></td>
                            <td>
                                <?php if ($test['source'] === 'plugin'): ?>
                                    <span style="color: #0073aa;">📦 Plugin</span>
                                <?php else: ?>
                                    <span style="color: #00a32a;">🎨 Theme</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo $test['current_permalink']; ?>" target="_blank">
                                    <?php echo parse_url($test['current_permalink'], PHP_URL_PATH); ?>
                                </a>
                            </td>
                            <td>
                                <a href="<?php echo $test['plugin_url']; ?>" target="_blank">
                                    <?php echo parse_url($test['plugin_url'], PHP_URL_PATH); ?>
                                </a>
                            </td>
                            <td>
                                <a href="<?php echo $test['theme_url']; ?>" target="_blank">
                                    <?php echo parse_url($test['theme_url'], PHP_URL_PATH); ?>
                                </a>
                            </td>
                            <td>
                                <?php
                                $expected_url = ($test['source'] === 'plugin') ? $test['plugin_url'] : $test['theme_url'];
                                if ($test['current_permalink'] === $expected_url) {
                                    echo '<span style="color: #00a32a;">✅ Correct</span>';
                                } else {
                                    echo '<span style="color: #d63638;">⚠️ Check</span>';
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="card" style="max-width: none; margin-top: 20px;">
                <h2>🎯 Expected Behavior</h2>
                <ul>
                    <li><strong>Plugin Active:</strong>
                        <ul>
                            <li>Existing plugin packages → <code>/tour-packages/package-name/</code></li>
                            <li>New theme packages → <code>/packages/package-name/</code></li>
                            <li>Both URL patterns work and redirect appropriately</li>
                        </ul>
                    </li>
                    <li><strong>Plugin Inactive:</strong>
                        <ul>
                            <li>All packages → <code>/packages/package-name/</code></li>
                            <li>Old <code>/tour-packages/</code> URLs redirect to <code>/packages/</code></li>
                        </ul>
                    </li>
                </ul>
            </div>
            
            <div class="card" style="max-width: none; margin-top: 20px;">
                <h2>🔧 Actions</h2>
                <p>
                    <a href="<?php echo admin_url('options-permalink.php'); ?>" class="button button-secondary">
                        🔄 Flush Rewrite Rules
                    </a>
                    <a href="<?php echo admin_url('edit.php?post_type=tour_package'); ?>" class="button button-primary">
                        📦 Manage Packages
                    </a>
                </p>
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

// Add admin menu for testing
add_action('admin_menu', function() {
    add_submenu_page(
        'tools.php',
        'Kingsland URL Testing',
        'URL Testing',
        'manage_options',
        'kingsland-url-testing',
        function() {
            echo Kingsland_URL_Testing_Utility::generate_test_report();
        }
    );
});
