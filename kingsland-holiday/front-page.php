        <?php 
/**
 * Front Page Template
 * This template is used when a static page is set as the homepage
 * It will display the full page template with all styling and layout
 */

// Get the page that's set as the homepage
$front_page_id = get_option('page_on_front');

if ($front_page_id) {
    // Get the page object
    $front_page = get_post($front_page_id);
    
    if ($front_page) {
        // Set up post data so we can use WordPress template functions
        setup_postdata($front_page);
        
        // Get the header
        get_header();
        
        // Instead of just showing content, let's load the full page template
        // This will include all the styling, layout, and design elements
        
        // Check if the page has a custom template
        $page_template = get_page_template_slug($front_page);
        
        if ($page_template) {
            // Load the custom template if it exists
            include get_page_template();
            } else {
            // Load the default page template
            get_template_part('page');
        }
        
        // Reset post data
                wp_reset_postdata();
        
        // Get the footer
        get_footer();
        
                    } else {
        // Fallback if page not found
        get_header();
        ?>
        <div class="container" style="padding: 100px 20px; text-align: center;">
            <h1>Page Not Found</h1>
            <p>The homepage page you selected could not be found. Please check your Reading Settings.</p>
            <a href="<?php echo admin_url('options-reading.php'); ?>" class="button button-primary">Go to Reading Settings</a>
        </div>
            <?php 
        get_footer();
    }
} else {
    // Fallback if no static page is set
    get_header();
    ?>
    <div class="container" style="padding: 100px 20px; text-align: center;">
        <h1>Homepage Not Configured</h1>
        <p>Please set a static page as your homepage in Settings → Reading.</p>
        <a href="<?php echo admin_url('options-reading.php'); ?>" class="button button-primary">Go to Reading Settings</a>
    </div>
            <?php
    get_footer();
}
?>