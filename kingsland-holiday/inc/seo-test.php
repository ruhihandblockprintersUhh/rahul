<?php
/**
 * SEO Enhancements Test File
 * 
 * This file provides simple tests to verify SEO functionality
 * Remove this file in production
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Test breadcrumbs functionality
 */
function kingsland_test_breadcrumbs() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    echo '<div style="padding: 20px; background: #f0f0f1; margin: 20px; border-left: 4px solid #72aee6;">';
    echo '<h3>Breadcrumbs Test</h3>';
    
    if (function_exists('kingsland_breadcrumbs')) {
        echo '<p><strong>Breadcrumbs function available:</strong> ✓</p>';
        
        echo '<h4>Sample Breadcrumb:</h4>';
        ob_start();
        kingsland_breadcrumbs(array(
            'home_text' => 'Home',
            'separator' => ' → ',
            'container_class' => 'test-breadcrumbs'
        ));
        $breadcrumb_output = ob_get_clean();
        
        if ($breadcrumb_output) {
            echo $breadcrumb_output;
        } else {
            echo '<p>Breadcrumbs not shown (may be homepage or no content)</p>';
        }
    } else {
        echo '<p><strong>Error:</strong> Breadcrumbs function not available</p>';
    }
    
    echo '</div>';
}

/**
 * Test meta tags functionality
 */
function kingsland_test_meta_tags() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    echo '<div style="padding: 20px; background: #f0f0f1; margin: 20px; border-left: 4px solid #00a32a;">';
    echo '<h3>Meta Tags Test</h3>';
    
    if (class_exists('Kingsland_SEO_Enhancements')) {
        echo '<p><strong>SEO Enhancement class available:</strong> ✓</p>';
        
        // Test description
        echo '<h4>Current Page Meta Description:</h4>';
        $seo = new Kingsland_SEO_Enhancements();
        
        // Use reflection to access private method for testing
        $reflection = new ReflectionClass($seo);
        $method = $reflection->getMethod('get_meta_description');
        $method->setAccessible(true);
        $description = $method->invoke($seo);
        
        if ($description) {
            echo '<p><code>' . esc_html($description) . '</code></p>';
        } else {
            echo '<p>No meta description generated</p>';
        }
        
    } else {
        echo '<p><strong>Error:</strong> SEO Enhancement class not available</p>';
    }
    
    echo '</div>';
}

/**
 * Test sitemap functionality
 */
function kingsland_test_sitemap() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    echo '<div style="padding: 20px; background: #f0f0f1; margin: 20px; border-left: 4px solid #d63638;">';
    echo '<h3>Sitemap Test</h3>';
    
    if (class_exists('Kingsland_XML_Sitemap')) {
        echo '<p><strong>Sitemap class available:</strong> ✓</p>';
        
        echo '<h4>Sitemap URLs:</h4>';
        echo '<ul>';
        echo '<li><a href="' . home_url('/sitemap.xml') . '" target="_blank">Main Sitemap</a></li>';
        echo '<li><a href="' . home_url('/sitemap-posts.xml') . '" target="_blank">Posts Sitemap</a></li>';
        echo '<li><a href="' . home_url('/sitemap-pages.xml') . '" target="_blank">Pages Sitemap</a></li>';
        echo '<li><a href="' . home_url('/sitemap-packages.xml') . '" target="_blank">Packages Sitemap</a></li>';
        echo '<li><a href="' . home_url('/sitemap-destinations.xml') . '" target="_blank">Destinations Sitemap</a></li>';
        echo '</ul>';
        
        // Check if rewrite rules are flushed
        $flushed = get_option('kingsland_sitemap_rules_flushed');
        if ($flushed) {
            echo '<p><strong>Rewrite rules flushed:</strong> ✓</p>';
        } else {
            echo '<p><strong>Warning:</strong> Rewrite rules may need flushing</p>';
        }
        
    } else {
        echo '<p><strong>Error:</strong> Sitemap class not available</p>';
    }
    
    echo '</div>';
}

/**
 * Display all tests
 */
function kingsland_display_seo_tests() {
    if (!current_user_can('manage_options')) {
        wp_die('You do not have sufficient permissions to access this page.');
    }
    
    echo '<div class="wrap">';
    echo '<h1>Kingsland SEO Enhancements Test</h1>';
    echo '<p>This page tests the SEO functionality. <strong>Remove this file in production.</strong></p>';
    
    kingsland_test_breadcrumbs();
    kingsland_test_meta_tags();
    kingsland_test_sitemap();
    
    echo '<div style="padding: 20px; background: #fff2e6; margin: 20px; border-left: 4px solid #ff8c00;">';
    echo '<h3>Manual Tests</h3>';
    echo '<ol>';
    echo '<li>View source of different page types and check for meta tags</li>';
    echo '<li>Test breadcrumbs on various pages (blog posts, tour packages, archives)</li>';
    echo '<li>Verify sitemaps are accessible and contain correct URLs</li>';
    echo '<li>Check robots.txt contains sitemap reference: <a href="' . home_url('/robots.txt') . '" target="_blank">' . home_url('/robots.txt') . '</a></li>';
    echo '<li>Validate structured data using <a href="https://search.google.com/test/rich-results" target="_blank">Google Rich Results Test</a></li>';
    echo '</ol>';
    echo '</div>';
    
    echo '</div>';
}

// Add admin menu for tests (only for administrators)
if (current_user_can('manage_options')) {
    add_action('admin_menu', function() {
        add_submenu_page(
            'tools.php',
            'SEO Tests',
            'SEO Tests',
            'manage_options',
            'kingsland-seo-tests',
            'kingsland_display_seo_tests'
        );
    });
}
