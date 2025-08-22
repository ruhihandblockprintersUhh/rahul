<?php
/**
 * Cache Clearing Utility
 * Visit this page in your browser to clear WordPress caches
 * Example: yourdomain.com/wp-content/themes/kingsland-holiday/clear-cache-now.php
 */

// Basic security check
if (!defined('ABSPATH')) {
    define('ABSPATH', dirname(dirname(dirname(dirname(__FILE__)))) . '/');
}

// Load WordPress
require_once(ABSPATH . 'wp-config.php');
require_once(ABSPATH . 'wp-includes/wp-db.php');
require_once(ABSPATH . 'wp-includes/pluggable.php');

// Set content type
header('Content-Type: text/html; charset=utf-8');

echo '<!DOCTYPE html>
<html>
<head>
    <title>Cache Clearing Utility</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: green; background: #e8f5e8; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .info { color: blue; background: #e8f0ff; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .instructions { background: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>🧹 WordPress Cache Clearing Utility</h1>';

// Clear WordPress object cache
if (function_exists('wp_cache_flush')) {
    wp_cache_flush();
    echo '<div class="success">✅ WordPress object cache cleared</div>';
}

// Clear rewrite rules
if (function_exists('flush_rewrite_rules')) {
    flush_rewrite_rules(true);
    echo '<div class="success">✅ WordPress rewrite rules flushed</div>';
}

// Clear any opcache if available
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo '<div class="success">✅ OPCache cleared</div>';
}

echo '<div class="info">ℹ️ Cache clearing completed at ' . date('Y-m-d H:i:s') . '</div>';

echo '<div class="instructions">
    <h3>📋 Additional Steps to Clear All Caches:</h3>
    <ol>
        <li><strong>Browser Cache:</strong> Press Ctrl+F5 (Windows) or Cmd+Shift+R (Mac) to force reload</li>
        <li><strong>WordPress Plugin Caches:</strong> If you have caching plugins like WP Rocket, W3 Total Cache, or WP Super Cache, clear them from your admin panel</li>
        <li><strong>Theme Cache:</strong> CSS and template files should now be reloaded</li>
        <li><strong>CDN Cache:</strong> If using a CDN like Cloudflare, clear cache from their dashboard</li>
    </ol>
</div>';

echo '<div class="info">
    <h3>🔍 Debug Information:</h3>
    <p><strong>Current Theme:</strong> ' . get_template() . '</p>
    <p><strong>Theme Directory:</strong> ' . get_template_directory() . '</p>
    <p><strong>WordPress Version:</strong> ' . get_bloginfo('version') . '</p>
    <p><strong>PHP Version:</strong> ' . PHP_VERSION . '</p>
</div>';

echo '</body></html>';
?>
