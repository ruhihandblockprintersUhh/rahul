<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    
    <!-- Critical CSS Variables -->
    <style>
    :root {
        --primary-color: #007BFF;
        --primary-hover: #0056b3;
        --text-dark: #2c3e50;
        --text-light: #6c757d;
        --white: #ffffff;
        --light-gray: #f8f9fa;
        --border-color: #e9ecef;
        --font-family: 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        --transition: all 0.3s ease;
    }
    </style>
    
    <!-- Google Fonts - Roboto (optimized loading) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip to content link for accessibility -->
<a class="skip-link screen-reader-text" href="#main">Skip to content</a>

<!-- Main Header -->
<header class="modern-header">
    <div class="header-container">
        <!-- Brand/Logo Section -->
        <div class="brand-section">
            <?php 
            // Check for logo from admin settings first
            $admin_logo = get_option('kingsland_logo', '');
            if ($admin_logo) : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="brand-logo">
                    <img src="<?php echo esc_url($admin_logo); ?>" alt="<?php bloginfo('name'); ?>" />
                </a>
            <?php elseif (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="brand-name">
                    <?php bloginfo('name'); ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- Modern Navigation Menu with Accessibility Features -->
        <nav class="main-nav" role="navigation" aria-label="Main navigation">
            <!-- Mobile Menu Toggle - Must be first for proper mobile layout -->
            <button class="mobile-toggle" 
                    aria-expanded="false" 
                    aria-controls="mainNav" 
                    aria-label="Toggle navigation menu"
                    type="button"
                    data-toggle="mobile-menu">
                <span class="hamburger-line" aria-hidden="true"></span>
                <span class="hamburger-line" aria-hidden="true"></span>
                <span class="hamburger-line" aria-hidden="true"></span>
                <span class="sr-only">Menu</span>
            </button>

            <?php
            /**
             * Modern Travel Agency Navigation
             * - Always includes "Packages" link for tour package website
             * - Uses WordPress menu system for easy management
             * - Follows WCAG 2.1 AA accessibility standards
             * - Mobile-responsive with proper ARIA attributes
             */
            // Load unified navigation menu
            if (function_exists('kingsland_modern_accessible_menu')) {
                kingsland_modern_accessible_menu();
            }
            ?>
            
            <!-- Primary CTA Button - Desktop Only -->
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" 
               class="primary-cta" 
               role="button"
               aria-describedby="cta-description">
                <i class="fas fa-route" aria-hidden="true"></i>
                <span>Plan Your Journey</span>
                <span id="cta-description" class="sr-only">Contact us to start planning your travel adventure</span>
            </a>
        </nav>
    </div>
</header>

<!-- Breadcrumbs (hidden on single tour_package pages) -->
<?php if (!is_front_page() && !is_singular('tour_package')) : ?>
    <div class="container">
        <?php 
        // Ensure SEO enhancements are loaded before calling breadcrumbs
        if (function_exists('kingsland_breadcrumbs')) {
            kingsland_breadcrumbs(); 
        } elseif (class_exists('Kingsland_Breadcrumbs')) {
            $breadcrumbs = new Kingsland_Breadcrumbs();
            $breadcrumbs->display();
        } else {
            // Fallback breadcrumbs if SEO enhancements not loaded
            echo '<nav class="breadcrumbs" aria-label="Breadcrumbs">';
            echo '<ol class="breadcrumb-list">';
            echo '<li class="breadcrumb-item"><a href="' . home_url('/') . '">Home</a></li>';
            if (is_single() || is_page()) {
                echo '<li class="breadcrumb-item current">' . get_the_title() . '</li>';
            } elseif (is_archive()) {
                echo '<li class="breadcrumb-item current">' . get_the_archive_title() . '</li>';
            }
            echo '</ol>';
            echo '</nav>';
        }
        ?>
    </div>
<?php endif; ?>

<main class="site-main" id="main">
