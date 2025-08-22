<?php
/**
 * EMERGENCY PERFORMANCE PATCH for Kingsland Holiday Theme
 * 
 * This file provides optimized functions to replace inefficient database queries
 * that use 'posts_per_page' => -1 throughout the theme.
 * 
 * CRITICAL: This addresses server performance issues that can cause timeouts
 * 
 * @package Kingsland_Holiday
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Efficiently count posts without loading all data into memory
 * 
 * @param string $post_type Post type to count
 * @param string $status Post status (default: 'publish')
 * @param array $meta_query Optional meta query conditions
 * @return int Post count
 */
function kingsland_get_post_count_efficiently($post_type, $status = 'publish', $meta_query = array()) {
    global $wpdb;
    
    $cache_key = 'kingsland_count_' . md5($post_type . $status . serialize($meta_query));
    $count = get_transient($cache_key);
    
    if (false === $count) {
        $query = "SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p";
        $where = " WHERE p.post_type = %s AND p.post_status = %s";
        $params = array($post_type, $status);
        
        // Add meta query conditions if provided
        if (!empty($meta_query)) {
            $meta_join = '';
            $meta_where = '';
            $meta_count = 0;
            
            foreach ($meta_query as $meta_condition) {
                if (isset($meta_condition['key']) && isset($meta_condition['value'])) {
                    $meta_count++;
                    $meta_join .= " INNER JOIN {$wpdb->postmeta} pm{$meta_count} ON p.ID = pm{$meta_count}.post_id";
                    $meta_where .= " AND pm{$meta_count}.meta_key = %s AND pm{$meta_count}.meta_value = %s";
                    $params[] = $meta_condition['key'];
                    $params[] = $meta_condition['value'];
                }
            }
            
            $query .= $meta_join;
            $where .= $meta_where;
        }
        
        $final_query = $query . $where;
        $count = $wpdb->get_var($wpdb->prepare($final_query, $params));
        
        // Cache for 5 minutes
        set_transient($cache_key, $count, 5 * MINUTE_IN_SECONDS);
    }
    
    return (int) $count;
}

/**
 * Get dashboard statistics with caching
 * Replaces multiple inefficient queries in tour-packages-functionality.php
 * 
 * @return array Dashboard statistics
 */
function kingsland_get_dashboard_stats() {
    $cache_key = 'kingsland_dashboard_stats_v2';
    $stats = get_transient($cache_key);
    
    if (false === $stats) {
        $stats = array(
            'total_packages' => kingsland_get_post_count_efficiently('tour_package', 'publish'),
            'total_callbacks' => kingsland_get_post_count_efficiently('callback_request', 'private'),
            'pending_callbacks' => kingsland_get_post_count_efficiently('callback_request', 'private', array(
                array('key' => 'callback_status', 'value' => 'pending')
            )),
            'contacted_callbacks' => kingsland_get_post_count_efficiently('callback_request', 'private', array(
                array('key' => 'callback_status', 'value' => 'contacted')
            )),
            'completed_callbacks' => kingsland_get_post_count_efficiently('callback_request', 'private', array(
                array('key' => 'callback_status', 'value' => 'completed')
            )),
            'featured_packages' => kingsland_get_post_count_efficiently('tour_package', 'publish', array(
                array('key' => 'featured_package', 'value' => '1')
            ))
        );
        
        // Cache for 15 minutes
        set_transient($cache_key, $stats, 15 * MINUTE_IN_SECONDS);
    }
    
    return $stats;
}

/**
 * Get packages with pagination and caching
 * Replaces queries that load all packages at once
 * 
 * @param array $args Query arguments
 * @return WP_Query
 */
function kingsland_get_packages_paginated($args = array()) {
    $defaults = array(
        'post_type' => 'tour_package',
        'post_status' => 'publish',
        'posts_per_page' => 12, // Reasonable default
        'paged' => 1,
        'meta_query' => array(),
        'orderby' => 'date',
        'order' => 'DESC'
    );
    
    $args = wp_parse_args($args, $defaults);
    
    // Create cache key based on args
    $cache_key = 'kingsland_packages_' . md5(serialize($args));
    $cached_query = get_transient($cache_key);
    
    if (false === $cached_query) {
        $query = new WP_Query($args);
        
        // Cache for 10 minutes
        set_transient($cache_key, $query, 10 * MINUTE_IN_SECONDS);
        
        return $query;
    }
    
    return $cached_query;
}

/**
 * Optimized sitemap data generation
 * Replaces inefficient sitemap queries that load all posts
 * 
 * @param string $post_type Post type for sitemap
 * @param int $limit Maximum number of posts to include
 * @return array Sitemap URLs
 */
function kingsland_get_sitemap_posts($post_type = 'post', $limit = 1000) {
    $cache_key = "kingsland_sitemap_{$post_type}";
    $urls = get_transient($cache_key);
    
    if (false === $urls) {
        global $wpdb;
        
        $query = $wpdb->prepare(
            "SELECT ID, post_title, post_modified 
             FROM {$wpdb->posts} 
             WHERE post_type = %s 
             AND post_status = 'publish' 
             ORDER BY post_modified DESC 
             LIMIT %d",
            $post_type,
            $limit
        );
        
        $posts = $wpdb->get_results($query);
        $urls = array();
        
        foreach ($posts as $post) {
            $urls[] = array(
                'loc' => get_permalink($post->ID),
                'lastmod' => mysql2date('c', $post->post_modified),
                'changefreq' => 'weekly',
                'priority' => ($post_type === 'tour_package') ? '0.8' : '0.6'
            );
        }
        
        // Cache for 1 hour
        set_transient($cache_key, $urls, HOUR_IN_SECONDS);
    }
    
    return $urls;
}

/**
 * Clear all Kingsland performance caches
 * Use this when posts are updated/created
 */
function kingsland_clear_performance_cache() {
    global $wpdb;
    
    // Clear all Kingsland transients
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_kingsland_%'");
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_kingsland_%'");
    
    error_log('🧹 Kingsland: Performance cache cleared');
}

/**
 * Hook to clear cache when posts are updated
 */
add_action('save_post', 'kingsland_clear_performance_cache');
add_action('delete_post', 'kingsland_clear_performance_cache');
add_action('wp_insert_post', 'kingsland_clear_performance_cache');

/**
 * Add admin notice about performance optimizations
 */
add_action('admin_notices', function() {
    if (current_user_can('manage_options')) {
        echo '<div class="notice notice-success is-dismissible">
            <p><strong>🚀 Kingsland Performance:</strong> Emergency performance optimizations are active. 
            Database queries are now cached and optimized. 
            <a href="' . admin_url('admin.php?page=kingsland-tour-packages') . '">View Dashboard</a></p>
        </div>';
    }
});

/**
 * Performance monitoring - add to admin bar
 */
add_action('admin_bar_menu', function($wp_admin_bar) {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $query_count = get_num_queries();
    $memory_usage = round(memory_get_peak_usage() / 1024 / 1024, 2);
    
    $wp_admin_bar->add_node(array(
        'id'    => 'kingsland_performance',
        'title' => "⚡ {$query_count}Q | {$memory_usage}MB",
        'href'  => admin_url('admin.php?page=kingsland-tour-packages')
    ));
}, 999);

// Initialize performance monitoring
error_log('🚀 Kingsland: Emergency performance patch loaded successfully');
