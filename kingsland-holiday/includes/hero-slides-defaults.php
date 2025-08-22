<?php
/**
 * Hero Slides Default Data
 * This will be loaded by the theme when no slides are configured
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get default hero slides data
 * This function provides fallback slides when admin hasn't configured any
 */
function kingsland_get_default_hero_slides() {
    return array(
        array(
            'title' => __('Discover Amazing Destinations', 'kingsland-holiday'),
            'subtitle' => __('Explore breathtaking landscapes and create unforgettable memories with our carefully curated travel packages.', 'kingsland-holiday'),
            'button_text' => __('View All Packages', 'kingsland-holiday'),
            'button_url' => home_url('/packages/'),
            'background_image' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80'
        ),
        array(
            'title' => __('Adventure Awaits You', 'kingsland-holiday'),
            'subtitle' => __('From mountain peaks to pristine beaches, embark on extraordinary journeys that will transform your perspective.', 'kingsland-holiday'),
            'button_text' => __('Explore Adventures', 'kingsland-holiday'),
            'button_url' => home_url('/tour-categories/adventure/'),
            'background_image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80'
        ),
        array(
            'title' => __('Luxury Travel Experiences', 'kingsland-holiday'),
            'subtitle' => __('Indulge in premium accommodations and exclusive experiences designed for the discerning traveler.', 'kingsland-holiday'),
            'button_text' => __('View Luxury Packages', 'kingsland-holiday'),
            'button_url' => home_url('/tour-categories/luxury/'),
            'background_image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2080&q=80'
        )
    );
}

/**
 * Initialize default hero slides on theme activation
 */
function kingsland_init_default_hero_slides() {
    $existing_slides = get_option('kingsland_hero_slides', array());
    
    // Only set defaults if no slides exist
    if (empty($existing_slides)) {
        $default_slides = kingsland_get_default_hero_slides();
        update_option('kingsland_hero_slides', $default_slides);
        
        // Mark hero slides as completed in theme setup
        $setup_progress = get_option('kingsland_setup_progress', array());
        $setup_progress['hero_slides'] = true;
        update_option('kingsland_setup_progress', $setup_progress);
        
        return true;
    }
    
    return false;
}

// Hook to initialize on theme activation
add_action('after_switch_theme', 'kingsland_init_default_hero_slides');

// Also run on admin_init for existing installations
add_action('admin_init', function() {
    // Only run once
    if (!get_option('kingsland_default_slides_initialized', false)) {
        kingsland_init_default_hero_slides();
        update_option('kingsland_default_slides_initialized', true);
    }
});
?>
