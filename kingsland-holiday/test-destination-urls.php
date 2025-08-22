<?php
/**
 * Test script to verify destination URL changes
 * Run this in your browser to test the new /destinations/ URLs
 */

// Include WordPress
require_once('../../../wp-load.php');

echo "<h1>Destination URL Test</h1>";

// Check if destination taxonomy exists
if (taxonomy_exists('destination')) {
    echo "<p>✅ Destination taxonomy is registered</p>";
    
    // Get all destinations
    $destinations = get_terms(array(
        'taxonomy' => 'destination',
        'hide_empty' => false,
    ));
    
    if (!empty($destinations) && !is_wp_error($destinations)) {
        echo "<p>✅ Found " . count($destinations) . " destinations:</p>";
        echo "<ul>";
        foreach ($destinations as $dest) {
            $link = get_term_link($dest);
            echo "<li><strong>{$dest->name}</strong> - <a href='{$link}' target='_blank'>{$link}</a></li>";
        }
        echo "</ul>";
        
        // Test the new URL structure
        echo "<h2>Testing New URL Structure</h2>";
        echo "<p>Old URLs (should redirect):</p>";
        echo "<ul>";
        foreach ($destinations as $dest) {
            $old_url = home_url('/destination/' . $dest->slug . '/');
            echo "<li><a href='{$old_url}' target='_blank'>{$old_url}</a></li>";
        }
        echo "</ul>";
        
        echo "<p>New URLs (should work):</p>";
        echo "<ul>";
        foreach ($destinations as $dest) {
            $new_url = home_url('/destinations/' . $dest->slug . '/');
            echo "<li><a href='{$new_url}' target='_blank'>{$new_url}</a></li>";
        }
        echo "</ul>";
        
    } else {
        echo "<p>❌ No destinations found or error occurred</p>";
    }
} else {
    echo "<p>❌ Destination taxonomy is NOT registered</p>";
}

// Force flush rewrite rules
echo "<h2>Flushing Rewrite Rules</h2>";
flush_rewrite_rules();
echo "<p>✅ Rewrite rules flushed</p>";

// Check current rewrite rules
echo "<h2>Current Rewrite Rules</h2>";
$rewrite_rules = get_option('rewrite_rules');
if (isset($rewrite_rules['destinations/([^/]+)/?$'])) {
    echo "<p>✅ New destination rewrite rule found</p>";
} else {
    echo "<p>❌ New destination rewrite rule NOT found</p>";
}

if (isset($rewrite_rules['destination/([^/]+)/?$'])) {
    echo "<p>⚠️ Old destination rewrite rule still exists (will be removed on next flush)</p>";
} else {
    echo "<p>✅ Old destination rewrite rule removed</p>";
}

echo "<hr>";
echo "<p><strong>Note:</strong> After testing, you may need to:</p>";
echo "<ol>";
echo "<li>Go to WordPress Admin → Settings → Permalinks</li>";
echo "<li>Click 'Save Changes' to force a rewrite rules flush</li>";
echo "<li>Test the new URLs in a new browser tab</li>";
echo "</ol>";
?>
