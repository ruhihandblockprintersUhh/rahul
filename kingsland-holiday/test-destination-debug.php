<?php
/**
 * Debug file to test destination taxonomy and template loading
 * Access this file directly to test: /wp-content/themes/kingsland-holiday/test-destination-debug.php
 */

// Load WordPress environment
require_once('../../../../../wp-load.php');

echo '<h1>Destination Debug Test</h1>';

// Check if destination taxonomy exists
$taxonomies = get_taxonomies();
echo '<h2>Available Taxonomies:</h2>';
echo '<pre>' . print_r($taxonomies, true) . '</pre>';

// Check if destination taxonomy is specifically registered
if (taxonomy_exists('destination')) {
    echo '<p style="color: green;">✅ Destination taxonomy exists!</p>';
} else {
    echo '<p style="color: red;">❌ Destination taxonomy does not exist!</p>';
}

// Get all destination terms
$destinations = get_terms(array(
    'taxonomy' => 'destination',
    'hide_empty' => false,
));

echo '<h2>Destination Terms:</h2>';
if (!empty($destinations) && !is_wp_error($destinations)) {
    echo '<p style="color: green;">✅ Found ' . count($destinations) . ' destination terms:</p>';
    echo '<ul>';
    foreach ($destinations as $dest) {
        echo '<li>';
        echo '<strong>' . $dest->name . '</strong> (ID: ' . $dest->term_id . ', Count: ' . $dest->count . ')';
        echo '<br>URL: <a href="' . get_term_link($dest) . '" target="_blank">' . get_term_link($dest) . '</a>';
        echo '</li>';
    }
    echo '</ul>';
} else {
    echo '<p style="color: red;">❌ No destination terms found!</p>';
}

// Check current theme and template hierarchy
echo '<h2>Theme Information:</h2>';
echo '<p>Current theme: ' . get_template() . '</p>';
echo '<p>Current stylesheet: ' . get_stylesheet() . '</p>';

// Check if taxonomy-destination.php exists
$template_path = get_template_directory() . '/taxonomy-destination.php';
if (file_exists($template_path)) {
    echo '<p style="color: green;">✅ taxonomy-destination.php exists at: ' . $template_path . '</p>';
} else {
    echo '<p style="color: red;">❌ taxonomy-destination.php not found!</p>';
}

// Test template hierarchy for destination taxonomy
echo '<h2>Template Hierarchy for Destination Taxonomy:</h2>';
$template_hierarchy = array(
    'taxonomy-destination-{slug}.php',
    'taxonomy-destination.php',
    'taxonomy.php',
    'archive.php',
    'index.php'
);

echo '<ul>';
foreach ($template_hierarchy as $template) {
    $file_path = get_template_directory() . '/' . str_replace('{slug}', 'test', $template);
    $exists = file_exists($file_path);
    echo '<li>' . $template . ' - ' . ($exists ? '✅ Exists' : '❌ Not found') . '</li>';
}
echo '</ul>';

echo '<h2>WordPress Debug Info:</h2>';
echo '<p>WP_DEBUG: ' . (defined('WP_DEBUG') && WP_DEBUG ? 'Enabled' : 'Disabled') . '</p>';
echo '<p>WordPress Version: ' . get_bloginfo('version') . '</p>';
echo '<p>PHP Version: ' . phpversion() . '</p>';

?>
