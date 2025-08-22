<?php
/**
 * Template debugging helper
 * Add this to your functions.php to see which templates are loading
 */

// Add this to functions.php to debug template loading
add_action('wp_head', function() {
    if (current_user_can('administrator') && WP_DEBUG) {
        $template = get_page_template_slug();
        $queried_object = get_queried_object();
        
        echo '<!-- TEMPLATE DEBUG -->';
        echo '<!-- Current template: ' . get_page_template_slug() . ' -->';
        echo '<!-- Queried object type: ' . get_class($queried_object) . ' -->';
        if (is_tax()) {
            echo '<!-- Taxonomy: ' . $queried_object->taxonomy . ' -->';
            echo '<!-- Term: ' . $queried_object->slug . ' -->';
        }
        echo '<!-- Template hierarchy: ';
        if (is_tax('destination')) {
            echo 'taxonomy-destination-{slug}.php > taxonomy-destination.php > taxonomy.php > archive.php > index.php';
        }
        echo ' -->';
    }
});

// You can also add this directly to your template files to see which one is loading:
// echo '<!-- LOADING: ' . basename(__FILE__) . ' -->';
?>
