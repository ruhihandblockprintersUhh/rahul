<?php
/**
 * Quick destination creation and test script
 * Access this file to create test destinations and check if the taxonomy-destination.php loads
 */

// Load WordPress environment
require_once('../../../../../wp-load.php');

// Only allow this in development/debug mode
if (!WP_DEBUG) {
    die('This script only runs in debug mode. Enable WP_DEBUG in wp-config.php');
}

echo '<h1>Destination Creation and Test</h1>';

// Check if destination taxonomy exists
if (!taxonomy_exists('destination')) {
    echo '<p style="color: red;">❌ Destination taxonomy does not exist!</p>';
    exit;
}

echo '<p style="color: green;">✅ Destination taxonomy exists!</p>';

// Create test destinations if they don't exist
$test_destinations = array(
    'kashmir' => 'Kashmir - Heaven on Earth',
    'goa' => 'Goa - Beach Paradise',
    'rajasthan' => 'Rajasthan - Royal Heritage',
    'kerala' => 'Kerala - God\'s Own Country'
);

echo '<h2>Creating Test Destinations:</h2>';

foreach ($test_destinations as $slug => $name) {
    // Check if term already exists
    $existing_term = get_term_by('slug', $slug, 'destination');
    
    if ($existing_term) {
        echo '<p>✅ Destination "' . $name . '" already exists (ID: ' . $existing_term->term_id . ')</p>';
    } else {
        // Create the destination term
        $result = wp_insert_term($name, 'destination', array(
            'slug' => $slug,
            'description' => 'Beautiful destination: ' . $name
        ));
        
        if (is_wp_error($result)) {
            echo '<p style="color: red;">❌ Failed to create "' . $name . '": ' . $result->get_error_message() . '</p>';
        } else {
            echo '<p style="color: green;">✅ Created destination "' . $name . '" (ID: ' . $result['term_id'] . ')</p>';
            
            // Add some meta data for the hero section
            update_term_meta($result['term_id'], 'destination_highlight', 'Discover Amazing Experiences');
            update_term_meta($result['term_id'], 'destination_image', 'https://images.unsplash.com/photo-1587474260584-136574528ed5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
        }
    }
}

// List all destinations with links
echo '<h2>All Destinations:</h2>';
$destinations = get_terms(array(
    'taxonomy' => 'destination',
    'hide_empty' => false,
));

if (!empty($destinations) && !is_wp_error($destinations)) {
    echo '<ul>';
    foreach ($destinations as $dest) {
        $dest_url = get_term_link($dest);
        echo '<li>';
        echo '<strong>' . $dest->name . '</strong> (ID: ' . $dest->term_id . ', Count: ' . $dest->count . ')';
        echo '<br>URL: <a href="' . $dest_url . '" target="_blank">' . $dest_url . '</a>';
        echo '<br><em>Description: ' . $dest->description . '</em>';
        echo '</li><br>';
    }
    echo '</ul>';
} else {
    echo '<p style="color: red;">❌ No destination terms found!</p>';
}

echo '<h2>Test Links:</h2>';
echo '<p>Try accessing these destination pages to test the hero section:</p>';
echo '<ul>';
foreach ($test_destinations as $slug => $name) {
    $url = home_url('/destinations/' . $slug . '/');
    echo '<li><a href="' . $url . '" target="_blank">' . $name . ' - ' . $url . '</a></li>';
}
echo '</ul>';

// Flush rewrite rules to ensure URLs work
flush_rewrite_rules();
echo '<p style="color: blue;">🔄 Rewrite rules flushed to ensure destination URLs work properly.</p>';

?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    h1 { color: #2c5282; }
    h2 { color: #4A90E2; margin-top: 30px; }
    ul { background: #f8f9fa; padding: 20px; border-radius: 8px; }
    li { margin-bottom: 10px; }
    a { color: #ff6b35; }
</style>
