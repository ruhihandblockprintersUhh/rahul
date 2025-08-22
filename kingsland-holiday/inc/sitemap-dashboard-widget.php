<?php
/**
 * Sitemap Dashboard Widget
 * Adds a sitemap overview widget to the WordPress admin dashboard
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add sitemap dashboard widget
 */
function kingsland_add_sitemap_dashboard_widget() {
    wp_add_dashboard_widget(
        'kingsland_sitemap_widget',
        __('Sitemap Status', 'kingsland-holiday'),
        'kingsland_sitemap_dashboard_widget_content'
    );
}
add_action('wp_dashboard_setup', 'kingsland_add_sitemap_dashboard_widget');

/**
 * Sitemap dashboard widget content
 */
function kingsland_sitemap_dashboard_widget_content() {
    // Get counts
    $packages_count = wp_count_posts('tour_package');
    $posts_count = wp_count_posts('post');
    $pages_count = wp_count_posts('page');
    $destinations_count = wp_count_terms('destination', array('hide_empty' => false));
    
    $total_published = 0;
    if ($packages_count) $total_published += $packages_count->publish;
    if ($posts_count) $total_published += $posts_count->publish;
    if ($pages_count) $total_published += $pages_count->publish;
    if ($destinations_count) $total_published += $destinations_count;
    
    ?>
    <div class="sitemap-widget-content">
        <style>
            .sitemap-widget-content {
                font-size: 14px;
            }
            .sitemap-stats {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 10px;
                margin-bottom: 15px;
            }
            .sitemap-stat {
                text-align: center;
                padding: 10px;
                background: #f9f9f9;
                border-radius: 4px;
            }
            .sitemap-stat-number {
                font-size: 24px;
                font-weight: bold;
                color: #0073aa;
                display: block;
            }
            .sitemap-stat-label {
                font-size: 12px;
                color: #666;
                text-transform: uppercase;
            }
            .sitemap-links {
                margin-top: 15px;
            }
            .sitemap-links a {
                display: inline-block;
                margin-right: 10px;
                padding: 5px 10px;
                background: #0073aa;
                color: white;
                text-decoration: none;
                border-radius: 3px;
                font-size: 12px;
            }
            .sitemap-links a:hover {
                background: #005a87;
                color: white;
            }
            .sitemap-status {
                margin-top: 15px;
                padding: 10px;
                background: #dff0d8;
                border: 1px solid #d6e9c6;
                border-radius: 4px;
                color: #3c763d;
            }
        </style>
        
        <div class="sitemap-stats">
            <div class="sitemap-stat">
                <span class="sitemap-stat-number"><?php echo $total_published; ?></span>
                <span class="sitemap-stat-label"><?php _e('Total URLs', 'kingsland-holiday'); ?></span>
            </div>
            <div class="sitemap-stat">
                <span class="sitemap-stat-number"><?php echo $packages_count ? $packages_count->publish : 0; ?></span>
                <span class="sitemap-stat-label"><?php _e('Tour Packages', 'kingsland-holiday'); ?></span>
            </div>
            <div class="sitemap-stat">
                <span class="sitemap-stat-number"><?php echo $destinations_count ? $destinations_count : 0; ?></span>
                <span class="sitemap-stat-label"><?php _e('Destinations', 'kingsland-holiday'); ?></span>
            </div>
            <div class="sitemap-stat">
                <span class="sitemap-stat-number"><?php echo ($posts_count ? $posts_count->publish : 0) + ($pages_count ? $pages_count->publish : 0); ?></span>
                <span class="sitemap-stat-label"><?php _e('Posts & Pages', 'kingsland-holiday'); ?></span>
            </div>
        </div>
        
        <div class="sitemap-status">
            <strong><?php _e('✓ Sitemap Active', 'kingsland-holiday'); ?></strong><br>
            <?php _e('Your sitemap is automatically updated when content changes.', 'kingsland-holiday'); ?>
        </div>
        
        <div class="sitemap-links">
            <a href="<?php echo esc_url(home_url('/sitemap.xml')); ?>" target="_blank">
                <?php _e('Main Sitemap', 'kingsland-holiday'); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/sitemap-packages.xml')); ?>" target="_blank">
                <?php _e('Packages', 'kingsland-holiday'); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/sitemap-destinations.xml')); ?>" target="_blank">
                <?php _e('Destinations', 'kingsland-holiday'); ?>
            </a>
            <a href="<?php echo esc_url(admin_url('tools.php?page=kingsland-sitemap')); ?>">
                <?php _e('Manage', 'kingsland-holiday'); ?>
            </a>
        </div>
        
        <p style="margin-top: 15px; font-size: 12px; color: #666;">
            <?php _e('Last updated:', 'kingsland-holiday'); ?> 
            <strong><?php echo get_lastpostmodified('blog'); ?></strong>
        </p>
    </div>
    <?php
}
