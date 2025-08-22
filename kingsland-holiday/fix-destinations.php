<?php
/**
 * Emergency destination fix script
 * This will create destinations, flush rewrite rules, and test the setup
 */

// Load WordPress environment
require_once('../../../../../wp-load.php');

echo '<h1>🔧 Emergency Destination Fix</h1>';

// Step 1: Check if taxonomy exists
if (!taxonomy_exists('destination')) {
    echo '<p style="color: red;">❌ CRITICAL: Destination taxonomy does not exist!</p>';
    
    // Register it manually for testing
    register_taxonomy('destination', 'tour_package', array(
        'labels' => array(
            'name' => 'Destinations',
            'singular_name' => 'Destination',
        ),
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'destinations'),
        'show_in_rest' => true,
        'public' => true,
    ));
    
    echo '<p style="color: green;">✅ Destination taxonomy registered manually</p>';
} else {
    echo '<p style="color: green;">✅ Destination taxonomy exists</p>';
}

// Step 2: Create Kashmir destination if it doesn't exist
$kashmir = get_term_by('slug', 'kashmir', 'destination');
if (!$kashmir) {
    $result = wp_insert_term('Kashmir - Heaven on Earth', 'destination', array(
        'slug' => 'kashmir',
        'description' => 'Beautiful Kashmir destination'
    ));
    
    if (!is_wp_error($result)) {
        $kashmir_id = $result['term_id'];
        update_term_meta($kashmir_id, 'destination_highlight', 'Paradise on Earth');
        update_term_meta($kashmir_id, 'destination_image', 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
        echo '<p style="color: green;">✅ Created Kashmir destination (ID: ' . $kashmir_id . ')</p>';
    } else {
        echo '<p style="color: red;">❌ Failed to create Kashmir: ' . $result->get_error_message() . '</p>';
    }
} else {
    echo '<p style="color: green;">✅ Kashmir destination exists (ID: ' . $kashmir->term_id . ')</p>';
}

// Step 3: Flush rewrite rules HARD
flush_rewrite_rules(true);
echo '<p style="color: blue;">🔄 Rewrite rules flushed (hard flush)</p>';

// Step 4: Test template hierarchy
$template_files = array(
    'taxonomy-destination-kashmir.php',
    'taxonomy-destination.php', 
    'taxonomy.php',
    'archive.php',
    'index.php'
);

echo '<h2>Template Hierarchy Check:</h2>';
foreach ($template_files as $template) {
    $path = get_template_directory() . '/' . $template;
    $exists = file_exists($path);
    echo '<p>' . $template . ': ' . ($exists ? '✅ EXISTS' : '❌ Missing') . '</p>';
}

// Step 5: Test URLs
echo '<h2>🔗 Test These URLs:</h2>';
$test_urls = array(
    home_url('/destinations/'),
    home_url('/destinations/kashmir/'),
    get_term_link(get_term_by('slug', 'kashmir', 'destination') ?: 1, 'destination')
);

foreach ($test_urls as $url) {
    if (!is_wp_error($url)) {
        echo '<p><a href="' . $url . '" target="_blank" style="color: #ff6b35; font-weight: bold;">' . $url . '</a></p>';
    }
}

// Step 6: Debug current URL structure
echo '<h2>🐛 Debug Info:</h2>';
echo '<p>Home URL: ' . home_url() . '</p>';
echo '<p>Site URL: ' . site_url() . '</p>';
echo '<p>Template Directory: ' . get_template_directory() . '</p>';
echo '<p>Current Theme: ' . get_stylesheet() . '</p>';

// Step 7: Check .htaccess
$htaccess_path = ABSPATH . '.htaccess';
if (file_exists($htaccess_path)) {
    echo '<p style="color: green;">✅ .htaccess file exists</p>';
} else {
    echo '<p style="color: red;">❌ .htaccess file missing - this might cause URL issues</p>';
}

?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    h1 { color: #2c5282; }
    h2 { color: #4A90E2; margin-top: 30px; }
    p { margin: 10px 0; }
    a { color: #ff6b35; text-decoration: none; }
    a:hover { text-decoration: underline; }
</style>
