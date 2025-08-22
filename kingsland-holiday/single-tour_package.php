<?php
/**
 * Single Tour Package Template - tour_package post type
 * Description: A custom template for displaying a single tour package
 * Compatible with both Kingsland Theme and Kingsland Plugin data
 *
 * @package Kingsland_Tour_Packages
 * @version 1.0.0
 * @since 1.0.0
 */

// Debug: Confirm this template is loading 
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('KINGSLAND DEBUG: THEME single-tour_package.php template is loading for post ID: ' . get_the_ID());
    error_log('KINGSLAND DEBUG: Template source - THEME (not plugin)');
}

/**
 * PLUGIN-THEME DATA COMPATIBILITY LAYER
 * Ensures data works whether saved via plugin or theme
 */
function kingsland_get_compatible_meta($post_id, $meta_key, $default = '') {
    // Try theme meta key first
    $theme_value = get_post_meta($post_id, $meta_key, true);
    
    // Try plugin meta key if theme value is empty
    if (empty($theme_value)) {
        $plugin_value = get_post_meta($post_id, 'plugin_' . $meta_key, true);
        return !empty($plugin_value) ? $plugin_value : $default;
    }
    
    return $theme_value;
}

// Ensure WordPress environment is available
if (!function_exists('get_header')) {
    error_log('KINGSLAND ERROR: WordPress functions not available in template');
    exit;
}

// Custom styles for tour package page only (no duplicate CSS loading)
add_action('wp_head', function() {
    ?>
    <!-- Include responsive CSS for tour package page -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/tour-package-responsive.css">
    <style>
        /* Enhanced package page styles */
        .hotel-rating{
            margin: 0 15px 15px;
        }
        
        
        
        /* Sticky Bottom Price Bar for Mobile - Full width box design */
        .sticky-price-bar-mobile {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            border-top: 2px solid #e5e7eb;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
            padding: 16px 20px;
            z-index: 999;
            display: none; /* Hidden by default, shown only on mobile */
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
            min-height: 70px;
            width: 100%;
            margin: 0;
        }
        
        .sticky-price-bar-mobile .price-info-mobile {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
            justify-content: center;
        }
        
        .sticky-price-bar-mobile .price-label-mobile {
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            line-height: 1;
        }
        
        .sticky-price-bar-mobile .main-price-mobile {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .sticky-price-bar-mobile .gst-info-mobile {
            font-size: 10px;
            color: #94a3b8;
            font-weight: 500;
            line-height: 1;
        }
        
        .sticky-price-bar-mobile .booking-action-mobile {
            margin-left: 24px;
            display: flex;
            align-items: center;
        }
        
        .sticky-price-bar-mobile .book-now-btn-mobile {
            background: #007cba;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 20px 40px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            box-shadow: 0 4px 15px rgba(0, 124, 186, 0.3);
            position: relative;
            overflow: hidden;
            min-width: 200px;
            transform: translateZ(0);
            will-change: transform, box-shadow;
            text-align: center;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }
        
        /* Enhanced button hover effects */
        .sticky-price-bar-mobile .book-now-btn-mobile::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            z-index: 1;
        }
        
        .sticky-price-bar-mobile .book-now-btn-mobile::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform: translate(-50%, -50%);
            border-radius: 50%;
            z-index: 0;
        }
        
        .sticky-price-bar-mobile .book-now-btn-mobile:hover::before {
            left: 100%;
        }
        
        .sticky-price-bar-mobile .book-now-btn-mobile:hover::after {
            width: 200px;
            height: 200px;
        }
        
        .sticky-price-bar-mobile .book-now-btn-mobile:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 124, 186, 0.4);
            background: #005a8b;
        }
        
        .sticky-price-bar-mobile .book-now-btn-mobile:active {
            transform: translateY(0);
            box-shadow: 0 4px 15px rgba(0, 124, 186, 0.3);
            transition: all 0.1s ease;
        }
        
        .sticky-price-bar-mobile .book-now-btn-mobile:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.3), 0 6px 20px rgba(30, 64, 175, 0.25);
        }
        
        .sticky-price-bar-mobile .btn-text-mobile {
            display: block;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
            position: relative;
            z-index: 2;
            letter-spacing: 0.2px;
            text-transform: uppercase;
            line-height: 1.2;
        }
        
        .sticky-price-bar-mobile .btn-subtext-mobile {
            display: block;
            font-size: 13px;
            opacity: 0.9;
            font-weight: 500;
            position: relative;
            z-index: 2;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.2;
        }
        
        /* Show sticky bar only on mobile devices */
        @media (max-width: 768px) {
            .sticky-price-bar-mobile {
                display: flex;
                align-items: center;
                justify-content: space-between;
                min-height: 80px;
            }
            
            /* Add bottom padding to body to prevent content from being hidden behind sticky bar */
            body {
                padding-bottom: 80px;
            }
        }
        
        /* Enhanced responsive grid for package icons */
        @media (max-width: 480px) {
            .kingscss-package-icons {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
                justify-items: center;
            }
            
            .kingscss-icon-item {
                width: 100%;
                max-width: 60px;
                height: 60px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                border: 1px solid #dee2e6;
                transition: all 0.3s ease;
            }
            
            .kingscss-icon-item:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                background: linear-gradient(135deg, #007cba 0%, #005a8b 100%);
                color: white;
            }
        }
        
        /* Responsive improvements for very small screens */
        @media (max-width: 360px) {
            .kingscss-package-icons {
                grid-template-columns: repeat(2, 1fr);
                gap: 6px;
            }
            
            .kingscss-icon-item {
                max-width: 50px;
                height: 50px;
                font-size: 14px;
            }
        }
        
        /* Enhanced mobile responsiveness - full width compact design */
        @media (max-width: 480px) {
            .sticky-price-bar-mobile {
                padding: 12px 16px;
                border-top-left-radius: 12px;
                border-top-right-radius: 12px;
                min-height: 70px;
                width: 100%;
                margin: 0;
            }
            
            .sticky-price-bar-mobile .main-price-mobile {
                font-size: 24px;
            }
            
            .sticky-price-bar-mobile .book-now-btn-mobile {
                padding: 16px 32px;
                min-width: 160px;
                border-radius: 40px;
            }
            
            .sticky-price-bar-mobile .btn-text-mobile {
                font-size: 16px;
            }
            
            .sticky-price-bar-mobile .btn-subtext-mobile {
                font-size: 12px;
            }
            
            .sticky-price-bar-mobile .price-label-mobile {
                font-size: 9px;
                letter-spacing: 0.5px;
            }
            
            .sticky-price-bar-mobile .gst-info-mobile {
                font-size: 8px;
            }
        }
        
        /* Smooth entrance animation for sticky bar */
        .sticky-price-bar-mobile {
            animation: slideUpIn 0.5s ease-out;
        }
        
        @keyframes slideUpIn {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        /* Enhanced button interactions */
        .sticky-price-bar-mobile .book-now-btn-mobile:focus {
            outline: 2px solid rgba(0, 124, 186, 0.5);
            outline-offset: 2px;
        }
        
        /* Price text selection */
        .sticky-price-bar-mobile .main-price-mobile {
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }
        
        /* Ensure proper spacing on very small screens */
        @media (max-width: 360px) {
            .sticky-price-bar-mobile {
                padding: 10px 14px;
                min-height: 65px;
                width: 100%;
                margin: 0;
            }
            
            .sticky-price-bar-mobile .book-now-btn-mobile {
                min-width: 140px;
                padding: 14px 28px;
                border-radius: 35px;
            }
            
            .sticky-price-bar-mobile .main-price-mobile {
                font-size: 22px;
            }
            
            .sticky-price-bar-mobile .btn-text-mobile {
                font-size: 15px;
            }
            
            .sticky-price-bar-mobile .btn-subtext-mobile {
                font-size: 11px;
            }
            
            .sticky-price-bar-mobile .price-label-mobile {
                font-size: 8px;
                letter-spacing: 0.4px;
            }
            
            .sticky-price-bar-mobile .gst-info-mobile {
                font-size: 7px;
            }
        }
        
        /* Additional professional enhancements for box design */
        .sticky-price-bar-mobile .book-now-btn-mobile {
            /* Prominent glow effect for blue button */
            box-shadow: 0 4px 15px rgba(0, 124, 186, 0.3);
        }
        
        .sticky-price-bar-mobile .book-now-btn-mobile:hover {
            /* Enhanced glow effect on hover */
            box-shadow: 0 8px 25px rgba(0, 124, 186, 0.4);
        }
        
        /* Box design enhancements - full width modern style */
        .sticky-price-bar-mobile {
            /* Clean border for modern box effect */
            border: none;
            border-top: 2px solid #e5e7eb;
            /* Enhanced shadow for floating box effect */
            box-shadow: 0 -2px 20px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        
        /* Price text styling for box design */
        .sticky-price-bar-mobile .main-price-mobile {
            color: #111827;
            font-weight: 800;
        }
        
        .sticky-price-bar-mobile .price-label-mobile {
            color: #6b7280;
            font-weight: 600;
        }
        
        .sticky-price-bar-mobile .gst-info-mobile {
            color: #9ca3af;
            font-weight: 500;
        }
        
        /* Enhanced focus states for accessibility */
        .sticky-price-bar-mobile .book-now-btn-mobile:focus-visible {
            outline: 2px solid #007cba;
            outline-offset: 2px;
        }
        

        

        
        /* Additional styling for plugin hotels */
        .hotelKings .plugin-hotels {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            padding: 20px 0;
        }
        
        .hotelKings .plugin-hotel {
            min-width: 280px;
            flex: 0 0 auto;
            scroll-snap-align: start;
        }
        
        .hotelKings .plugin-hotel img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px 12px 0 0;
        }
        
        .hotelKings .plugin-hotel .hotel-info {
            padding: 15px;
        }
        
        .hotelKings .plugin-hotel h3 {
            margin: 0 0 8px 0;
            font-size: 18px;
            color: #2c3e50;
        }
        
        .hotelKings .plugin-hotel .hotel-location {
            margin: 5px 0 10px 0;
            color: #666;
            font-size: 14px;
        }
        
        .hotelKings .plugin-hotel .amenities {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin: 10px 0;
        }
        
        .hotelKings .plugin-hotel .amenities span {
            background: #e8f4f8;
            color: #2c5aa0;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
        }
        
        .hotelKings .plugin-hotel .hotel-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }
        
        .hotelKings .plugin-hotel .hotel-rating i {
            color: #ffa500;
            font-size: 14px;
        }
        
        .hotelKings .plugin-hotel .rating-text {
            font-weight: 600;
            color: #333;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hotelKings .plugin-hotels {
                gap: 15px;
                padding: 15px 0;
            }
            
            .hotelKings .plugin-hotel {
                min-width: 250px;
            }
        }
        
        /* Enhanced Inclusions/Exclusions Section Styles */
        .section-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f8f9ff 0%, #fff 100%);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        
        .section-container h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 40px;
            font-size: 2.5rem;
            font-weight: 700;
            position: relative;
        }
        
        .section-container h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #3498db, #2ecc71);
            border-radius: 2px;
        }
        
        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        
        .column {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid #e8f4f8;
        }
        
        .column:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .column.inclusions {
            border-left: 5px solid #2ecc71;
        }
        
        .column.exclusions {
            border-left: 5px solid #e74c3c;
        }
        
        .header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f2f6;
        }
        
        .header.inclusions .icon {
            background: #2ecc71;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }
        
        .header.exclusions .icon {
            background: #e74c3c;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }
        
        .header h3 {
            margin: 0;
            color: #2c3e50;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .column ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .column li {
            padding: 12px 0;
            border-bottom: 1px solid #f1f2f6;
            position: relative;
            padding-left: 30px;
            color: #555;
            line-height: 1.6;
            transition: all 0.2s ease;
        }
        
        .column li:last-child {
            border-bottom: none;
        }
        
        .column li:hover {
            color: #2c3e50;
            padding-left: 35px;
        }
        
        .inclusions li::before {
            content: '✓';
            position: absolute;
            left: 0;
            top: 12px;
            color: #2ecc71;
            font-weight: bold;
            font-size: 16px;
        }
        
        .exclusions li::before {
            content: '✗';
            position: absolute;
            left: 0;
            top: 12px;
            color: #e74c3c;
            font-weight: bold;
            font-size: 16px;
        }
        
        /* Mobile responsiveness for inclusions/exclusions */
        @media (max-width: 768px) {
            .content-wrapper {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .section-container {
                margin: 20px auto;
                padding: 25px 15px;
            }
            
            .section-container h2 {
                font-size: 2rem;
                margin-bottom: 25px;
            }
            
            .column {
                padding: 20px;
            }
            
            .header {
                gap: 10px;
                margin-bottom: 20px;
            }
            
            .header .icon {
                width: 35px !important;
                height: 35px !important;
                font-size: 16px !important;
            }
            
            .header h3 {
                font-size: 1.3rem;
            }
        }
        
        /* Enhanced responsive improvements for small screens */
        @media (max-width: 480px) {
            .section-container {
                margin: 15px auto;
                padding: 20px 10px;
                border-radius: 15px;
            }
            
            .section-container h2 {
                font-size: 1.6rem;
                margin-bottom: 20px;
            }
            
            .content-wrapper {
                gap: 15px;
                margin-top: 20px;
            }
            
            .column {
                padding: 15px;
                border-radius: 10px;
            }
            
            .header {
                gap: 8px;
                margin-bottom: 15px;
            }
            
            .header .icon {
                width: 30px !important;
                height: 30px !important;
                font-size: 14px !important;
            }
            
            .header h3 {
                font-size: 1.1rem;
            }
            
            .column li {
                padding: 8px 0;
                font-size: 13px;
                padding-left: 20px;
            }
        }
        
        /* Extra small screen optimizations */
        @media (max-width: 360px) {
            .section-container {
                padding: 15px 8px;
                margin: 10px auto;
            }
            
            .section-container h2 {
                font-size: 1.4rem;
                margin-bottom: 15px;
            }
            
            .column {
                padding: 12px;
                border-radius: 8px;
            }
            
            .header .icon {
                width: 25px !important;
                height: 25px !important;
                font-size: 12px !important;
            }
            
            .header h3 {
                font-size: 1rem;
            }
            
            .column li {
                padding: 6px 0;
                font-size: 12px;
                padding-left: 18px;
            }
        }
        
        /* Hotel Image Error Handling */
        .hotel-card img {
            transition: opacity 0.3s ease;
        }
        
        .hotel-card img[src*="fallback"] {
            opacity: 0.8;
            filter: grayscale(20%);
        }
        
        /* Hotel Source Indicators */
        .hotel-card.manual-hotel {
            border-left: 4px solid #2ecc71;
        }
        
        .hotel-card.selected-hotel {
            border-left: 4px solid #3498db;
        }
        
        .hotel-card.plugin-hotel {
            border-left: 4px solid #e74c3c;
        }
        
        .hotel-card.api-hotel {
            border-left: 4px solid #f39c12;
        }
        
        .hotel-source-debug {
            background: rgba(0,0,0,0.1);
            padding: 2px 6px;
            border-radius: 3px;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        /* Ensure unified hotels display properly */
        .unified-hotels {
            margin-top: 20px;
        }
        
        .unified-hotels .hotel-card {
            position: relative;
        }
        
        /* Floating WhatsApp Button - Visible on All Devices */
        .floating-whatsapp-btn {
            position: fixed;
            bottom: 100px; /* Position above the sticky price bar */
            right: 20px;
            z-index: 1000;
            width: 60px;
            height: 60px;
            background: #25d366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            cursor: pointer;
            animation: float 3s ease-in-out infinite;
        }
        
        .floating-whatsapp-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(37, 211, 102, 0.6);
        }
        
        .floating-whatsapp-btn a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }
        
        .floating-whatsapp-btn i {
            font-size: 28px;
            color: white;
        }
        
        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .floating-whatsapp-btn {
                bottom: 90px; /* Adjust for mobile sticky bar */
                right: 15px;
                width: 55px;
                height: 55px;
            }
            
            .floating-whatsapp-btn i {
                font-size: 24px;
            }
        }
        
        @media (min-width: 769px) {
            .floating-whatsapp-btn {
                bottom: 120px; /* Adjust for desktop */
                right: 30px;
                width: 65px;
                height: 65px;
            }
            
            .floating-whatsapp-btn i {
                font-size: 30px;
            }
        }
    </style>
    <?php
});

// Add callback modal functions to head to ensure they're loaded early
add_action('wp_head', function() {
    ?>
    <script>
    // Callback Modal Functions - Load early to avoid timing issues
    function openCallbackModal() {
        
        
        const modal = document.getElementById('callbackModal');
        
        
        if (!modal) {
            
            
            return;
        }
        
        
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Add entrance animation
        modal.classList.add('modal-open');
        
        // Focus on first input
        setTimeout(() => {
            const firstInput = document.getElementById('modal-full-name');
            if (firstInput) {
                firstInput.focus();
            }
        }, 300);
        
        
    }
    
    // SIMPLE CLOSE FUNCTION - GUARANTEED TO WORK
    function closeModalSimple() {
        var modal = document.getElementById('callbackModal');
        if (modal) {
            modal.style.display = 'none';
            modal.style.visibility = 'hidden';
            modal.style.opacity = '0';
            document.body.style.overflow = 'auto';
        }
    }
    
    // Close callback modal function with improved mobile support
    function closeCallbackModal() {
        const modal = document.getElementById('callbackModal');
        if (modal) {
            // Force close the modal in multiple ways
            modal.style.display = 'none';
            modal.style.visibility = 'hidden';
            modal.style.opacity = '0';
            modal.style.pointerEvents = 'none';
            
            // Remove any active classes
            modal.classList.remove('modal-open', 'modal-close');
            
            // Reset body overflow
            document.body.style.overflow = 'auto';
            
            // Force hide with CSS classes
            modal.classList.add('modal-hidden');
            
            // Additional mobile-specific hiding
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                modal.style.transform = 'scale(0.7)';
                modal.style.transition = 'none';
            }
        }
    }
    
    // Add event listener for mobile callback button
    document.addEventListener('DOMContentLoaded', function() {
        const callbackBtn = document.querySelector('.kingscss-callback-btn-mobile');
        if (callbackBtn) {
            
            // Remove onclick attribute and add event listener
            callbackBtn.removeAttribute('onclick');
            callbackBtn.addEventListener('click', function(e) {
                console.log('Callback button clicked via event listener');
                e.preventDefault();
                openCallbackModal();
            });
            
            // Add touch event listener for mobile
            callbackBtn.addEventListener('touchstart', function(e) {
                console.log('Callback button touchstart');
            });
            
            callbackBtn.addEventListener('touchend', function(e) {
                console.log('Callback button touchend');
            });
            
        } else {
            console.error('Callback button not found!');
        }
        
        // Show debug info on mobile
        if (window.innerWidth <= 768) {
            const debugInfo = document.querySelector('.mobile-debug-info');
            if (debugInfo) {
                debugInfo.style.display = 'block';
                document.getElementById('screen-width').textContent = window.innerWidth;
                document.getElementById('button-display').textContent = callbackBtn ? window.getComputedStyle(callbackBtn).display : 'Button not found';
            }
        }
        
        // Set up close button functionality with improved mobile support
        const closeBtn = document.getElementById('modal-close-btn');
        if (closeBtn) {
            // Remove any existing event listeners
            closeBtn.replaceWith(closeBtn.cloneNode(true));
            const newCloseBtn = document.getElementById('modal-close-btn');
            
            // Add click event listener
            newCloseBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeCallbackModal();
            });
            
            // Improved touch events for mobile
            newCloseBtn.addEventListener('touchstart', function(e) {
                e.preventDefault();
            }, { passive: false });
            
            newCloseBtn.addEventListener('touchend', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeCallbackModal();
            }, { passive: false });
            
            // Add mousedown event for better mobile support
            newCloseBtn.addEventListener('mousedown', function(e) {
                e.preventDefault();
            });
            
            // Add mouseup event for better mobile support
            newCloseBtn.addEventListener('mouseup', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeCallbackModal();
            });
            
        }
        
        // Ensure modal is hidden by default
        const modal = document.getElementById('callbackModal');
        if (modal) {
            modal.style.display = 'none';
            modal.style.visibility = 'hidden';
            modal.style.opacity = '0';
            
            // Add click outside to close functionality
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeCallbackModal();
                }
            });
            
            // Add escape key to close functionality
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.style.display === 'flex') {
                    closeCallbackModal();
                }
            });
        }
    });

    // closeCallbackModal function is now defined in wp_head section above

    // Submit callback modal form
    function submitCallbackModalForm(event) {
        event.preventDefault();
        
        // Clear previous error messages
        clearFormErrors();
        
        // Validate form fields
        if (!validateForm()) {
            return false;
        }
        
        const form = document.getElementById('callback-modal-form');
        const formData = new FormData(form);
        const statusDiv = document.getElementById('modal-form-status');
        const submitBtn = form.querySelector('.callback-submit-btn');
        
        // Add WordPress nonce for security
        formData.append('action', 'callback_form');
        formData.append('callback_form_nonce', '<?php echo wp_create_nonce('callback_form_action'); ?>');
        formData.append('package_url', window.location.href);
        formData.append('package_title', '<?php echo esc_js($package['title']); ?>');
        
        // Show loading state
        submitBtn.innerHTML = '<span class="btn-text">Submitting...</span><span class="btn-icon"><i class="fas fa-spinner fa-spin"></i></span>';
        submitBtn.disabled = true;
        
        // Submit form via AJAX
        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                statusDiv.innerHTML = '<div class="success-message">' + data.data.message + '</div>';
                form.reset();
                
                // Close modal after 2 seconds
                setTimeout(() => {
                    closeCallbackModal();
                }, 2000);
            } else {
                throw new Error(data.data.message || 'Form submission failed');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            statusDiv.innerHTML = '<div class="error-message">Error: ' + error.message + '</div>';
        })
        .finally(() => {
            // Reset button state
            submitBtn.innerHTML = '<span class="btn-text">Request Callback</span><span class="btn-text">Request Callback</span><span class="btn-icon"><i class="fas fa-paper-plane"></i></span>';
            submitBtn.disabled = false;
        });
    }
    
    // Form validation function
    function validateForm() {
        let isValid = true;
        
        // Validate full name
        const fullName = document.getElementById('modal-full-name').value.trim();
        if (!fullName) {
            showFieldError('full-name-error', 'Full name is required');
            isValid = false;
        }
        
        // Validate phone number
        const phone = document.getElementById('modal-phone').value.trim();
        if (!phone) {
            showFieldError('phone-error', 'Phone number is required');
            isValid = false;
        }
        
        // Validate email
        const email = document.getElementById('modal-email').value.trim();
        if (!email) {
            showFieldError('email-error', 'Email is required');
            isValid = false;
        } else if (!isValidEmail(email)) {
            showFieldError('email-error', 'Please enter a valid email address');
            isValid = false;
        }
        
        // Validate travel date
        const travelDate = document.getElementById('modal-travel-date').value;
        if (!travelDate) {
            showFieldError('travel-date-error', 'Please select a travel date');
            isValid = false;
        }
        
        return isValid;
    }
    
    // Show field error
    function showFieldError(errorId, message) {
        const errorDiv = document.getElementById(errorId);
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
        }
    }
    
    // Clear all form errors
    function clearFormErrors() {
        const errorDivs = document.querySelectorAll('.form-error');
        errorDivs.forEach(div => {
            div.textContent = '';
            div.style.display = 'none';
        });
    }
    
    // Email validation
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    </script>
    <?php
});

get_header();

// Start the WordPress loop
if (have_posts()) {
    while (have_posts()) {
        the_post();

// Get the current post ID  
$post_id = get_the_ID();

// Retrieve the necessary post meta data
$slideshow_images = get_post_meta($post_id, 'slideshow_images', true);
$slideshow_captions = get_post_meta($post_id, 'slideshow_captions', true);
$slideshow_positions = get_post_meta($post_id, 'slideshow_positions', true);

// Retrieve the necessary post meta data
$package = [
    'title' => get_the_title($post_id),
    'deal' => get_post_meta($post_id, 'deal', true),
    'duration' => get_post_meta($post_id, 'duration', true),
    'location' => get_post_meta($post_id, 'trip_location', true),
    'hotel_info' => get_post_meta($post_id, 'hotel_info', true),
    'price' => get_post_meta($post_id, 'price', true),
    'old_price' => get_post_meta($post_id, 'old_price', true),
    'rating' => get_post_meta($post_id, 'rating', true),
    'accommodation' => get_post_meta($post_id, 'accommodation', true),
    'activities' => get_post_meta($post_id, 'activities', true),
    'highlights' => maybe_unserialize(get_post_meta($post_id, 'highlights', true)),
    'itinerary' => maybe_unserialize(get_post_meta($post_id, 'itinerary', true)),
    'itinerary_days' => maybe_unserialize(get_post_meta($post_id, 'itinerary_days', true)),
    'stay_info' => get_post_meta($post_id, 'stay_info', true),
    'inclusions' => maybe_unserialize(get_post_meta($post_id, 'inclusions', true)),
    'exclusions' => maybe_unserialize(get_post_meta($post_id, 'exclusions', true)),
    'reviews' => maybe_unserialize(get_post_meta($post_id, 'reviews', true)),
    'faqs' => maybe_unserialize(get_post_meta($post_id, 'faqs', true)),
    'hotel_star' => get_post_meta($post_id, 'hotel_star', true),
    'services' => maybe_unserialize(get_post_meta($post_id, 'services', true)),
    'discount' => get_post_meta($post_id, 'deal_text', true),
    'destinations_covered' => get_post_meta($post_id, '_destinations_covered', true),
    'things_to_do' => get_post_meta($post_id, 'things_to_do', true),
    'hotels' => maybe_unserialize(get_post_meta($post_id, 'hotels', true)),
    'selected_hotels' => get_post_meta($post_id, 'selected_hotels', true),
    'manual_hotels' => maybe_unserialize(get_post_meta($post_id, 'manual_hotels', true)),
    'gallery' => maybe_unserialize(get_post_meta($post_id, 'package_gallery_ids', true)),
    'slideshow_images' => maybe_unserialize(get_post_meta($post_id, 'slideshow_images', true)),
    'slideshow_captions' => maybe_unserialize(get_post_meta($post_id, 'slideshow_captions', true)),
    'slideshow_positions' => maybe_unserialize(get_post_meta($post_id, 'slideshow_positions', true)),
    'destinations' => get_post_meta($post_id, 'destinations', true),
    'package_type' => get_post_meta($post_id, 'package_type', true),
    'group_size' => get_post_meta($post_id, 'group_size', true),
    'best_time' => get_post_meta($post_id, 'best_time', true),
    'featured' => get_post_meta($post_id, 'featured', true),
    'best_selling' => get_post_meta($post_id, 'best_selling', true),
    'video_url' => get_post_meta($post_id, 'video_url', true),
    'virtual_tour' => get_post_meta($post_id, 'virtual_tour', true),
];

// Debug package data (remove this after testing)
if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('KINGSLAND DEBUG: Package data loaded for ' . $package['title'] . ' - Price: ' . $package['price']);
}

// Get featured image
$featured_image = get_the_post_thumbnail_url($post_id, 'full');

// Get gallery images 
$gallery_images = [];
if (function_exists('kingsland_get_package_gallery')) {
    $gallery_data = kingsland_get_package_gallery($post_id);
    if (!empty($gallery_data)) {
        foreach ($gallery_data as $image_data) {
            if (isset($image_data['url'])) {
                $gallery_images[] = $image_data['url'];
            }
        }
    }
}

// Fallback: Process gallery IDs manually if helper function doesn't work
if (empty($gallery_images) && !empty($package['gallery'])) {
    $gallery_ids = [];
    
    // Handle both string and array formats for gallery with better type checking
    if (is_array($package['gallery'])) {
        $gallery_ids = $package['gallery'];
    } elseif (is_string($package['gallery']) && !empty($package['gallery'])) {
        $gallery_ids = array_map('trim', explode(',', $package['gallery']));
    } else {
        // Convert other types to string first
        $gallery_string = (string) $package['gallery'];
        if (!empty($gallery_string)) {
            $gallery_ids = array_map('trim', explode(',', $gallery_string));
        }
    }
    
    foreach ($gallery_ids as $attachment_id) {
        if (is_numeric($attachment_id)) {
            $image_url = wp_get_attachment_image_url($attachment_id, 'large');
            if ($image_url) {
                $gallery_images[] = $image_url;
            }
        }
    }
}

// Set default image if none available
if (empty($featured_image)) {
    $featured_image = 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80';
}

// Get the featured image (post thumbnail first)
$featured_image = get_the_post_thumbnail_url($post_id, 'full');

// Collect all available images (no duplicates)
$all_available_images = [];

// Add featured image if available
if (!empty($featured_image)) {
    $all_available_images[] = $featured_image;
}

// Add slideshow images if available
if (!empty($package['slideshow_images'])) {
    $additional_slideshow = [];
    
    // Handle both string and array formats with better type checking
    if (is_array($package['slideshow_images'])) {
        $additional_slideshow = $package['slideshow_images'];
    } elseif (is_string($package['slideshow_images']) && !empty($package['slideshow_images'])) {
        $additional_slideshow = array_map('trim', explode(',', $package['slideshow_images']));
    } else {
        // Convert other types to string first
        $slideshow_string = (string) $package['slideshow_images'];
        if (!empty($slideshow_string)) {
            $additional_slideshow = array_map('trim', explode(',', $slideshow_string));
        }
    }
    
    foreach ($additional_slideshow as $img) {
        if (!empty($img) && !in_array($img, $all_available_images)) {
            $all_available_images[] = $img;
        }
    }
}

// Add gallery images if available
if (!empty($gallery_images)) {
    foreach ($gallery_images as $img) {
        if (!empty($img) && !in_array($img, $all_available_images)) {
            $all_available_images[] = $img;
        }
    }
}

// Set featured image as first available image if not set
if (empty($featured_image) && !empty($all_available_images)) {
    $featured_image = $all_available_images[0];
}

// Use all available images for slideshow
$slideshow_images = $all_available_images;

// Default fallback image
if (empty($featured_image)) {
    $featured_image = 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80';
}


?>

<!-- Scrollable tabs -->
    <div class="kingscss-mob-tab-sticky">
        <div class="kingscss-mobile-tabs" id="tabs">
            <a href="#overview" class="kingscss-tab-item active">Overview</a>
            <a href="#itinerary" class="kingscss-tab-item">Itinerary</a>
            <a href="#hotels" class="kingscss-tab-item">Hotels</a>
            <a href="#inclusions" class="kingscss-tab-item">Inclusions/Exclusions</a>
            <?php if (get_post_meta(get_the_ID(), 'show_policies', true) !== '0'): ?>
            <a href="#policies" class="kingscss-tab-item">Policies</a>
            <?php endif; ?>
                            <a href="#faq" class="kingscss-tab-item">Frequently Asked Questions</a>
        </div>
    </div>

    <!-- Hero Section - ENHANCED with Multi-Image Gallery -->
    <section class="kingscss-package-hero-section">
        <div class="kingscss-hero-container">
            <!-- Left Side - Enhanced Gallery Section -->
            <div class="kingscss-hero-left">
                <!-- Breadcrumb -->
                <nav class="kingscss-hero-breadcrumb">
                    <a href="<?php echo home_url(); ?>">← Back to Packages</a>
                </nav>
                
                <div class="kingscss-hero-image-container">
                    <?php 
                    // Use the new enhanced gallery system with function check
                    if (function_exists('kingsland_get_package_gallery')) {
                        $gallery_images = kingsland_get_package_gallery($post_id);
                    } else {
                        $gallery_images = array();
                    }
                    
                    if (!empty($gallery_images)) :
                        // Display the enhanced gallery
                        if (function_exists('kingsland_display_package_gallery')) :
                            echo kingsland_display_package_gallery($post_id, array(
                                'show_thumbnails' => true,
                                'show_captions' => false, // Keep captions minimal in hero
                                'autoplay' => false,
                                'autoplay_delay' => 4000,
                                'show_controls' => true,
                                'lazy_load' => true,
                                'image_size' => 'large'
                            ));
                        endif;
                    else :
                        // Fallback to single featured image
                        ?>
                        <div class="hero-fallback-image">
                            <img src="<?php echo esc_url($featured_image); ?>" alt="<?php the_title(); ?>" class="kingscss-hero-main-image">
                        </div>
                        <?php
                    endif;
                    ?>
                    
                    <!-- Best Selling Badge -->
                    <?php if (!empty($package['best_selling'])): ?>
                    <div class="kingscss-best-selling-badge">
                        <span>BEST SELLING</span>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Enhanced Image Controls -->
                    <div class="kingscss-hero-image-controls">
                        <button class="kingscss-image-control-btn kingscss-heart-btn" onclick="toggleFavorite()" title="Add to Favorites">
                            <i class="far fa-heart" id="heart-icon"></i>
                        </button>
                        <button class="kingscss-image-control-btn kingscss-share-btn" onclick="sharePackage()" title="Share Package">
                            <i class="fas fa-share-alt"></i>
                        </button>
                        <?php if (!empty($gallery_images) && count($gallery_images) > 1) : ?>
                        <button class="kingscss-image-control-btn kingscss-gallery-btn" onclick="openFullGallery()" title="View Full Gallery">
                            <i class="fas fa-images"></i>
                            <span class="gallery-count"><?php echo count($gallery_images); ?></span>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Booking Card -->
            <div class="kingscss-hero-right">
                <div class="kingscss-hero-booking-card">
                    <!-- Availability Badge -->
                    <div class="kingscss-availability-badge">
                        <span class="kingscss-days">
                            <?php echo $package['duration'] ? esc_html($package['duration']) : '4 Days & 3 Nights'; ?>
                        </span>
                        <span class="kingscss-status">
                            <?php echo $package['featured'] ? 'Featured' : 'Available'; ?>
                        </span>
                    </div>
                    
                    <!-- Package Title -->
                    <h1 class="kingscss-package-title"><?php the_title(); ?></h1>
                    <p class="kingscss-package-subtitle">
                        <?php 
                        if (!empty($package['location'])) {
                            echo esc_html($package['location']);
                        } elseif (!empty($package['hotel_star'])) {
                            echo esc_html($package['hotel_star']) . ' Star Hotel Including Package';
                        } else {
                            echo '2 Star Hotel Including Package';
                        }
                        ?>
                    </p>
                  
                    
                    <!-- Price Section -->
                    <div class="kingscss-price-section">
                        <div class="kingscss-price-main" id="main-price">
                            ₹<span id="price-amount"><?php echo $package['price'] ? number_format((float)$package['price']) : '10,000'; ?></span>
                        </div>
                        <div class="kingscss-price-details">
                            <?php if (!empty($package['old_price'])): ?>
                            <span class="kingscss-price-old" id="old-price">₹<?php echo number_format((float)$package['old_price']); ?></span>
                            <?php 
                            $discount = round((($package['old_price'] - $package['price']) / $package['old_price']) * 100);
                            ?>
                            <span class="kingscss-price-off" id="discount-percent"><?php echo $discount; ?>% OFF</span>
                            <?php endif; ?>
                        </div>
                        <div class="kingscss-price-note">
                            <span id="price-note">Per Person (On Double Sharing)</span>
                            <br><small id="total-price" style="color: #007cba; font-weight: 600;">Total for 2 Adults: ₹<?php echo $package['price'] ? number_format((float)$package['price'] * 2) : '20,000'; ?></small>
                        </div>
                    </div>
                    
                    
                    <!-- Package Icons -->
                    <div class="kingscss-package-icons">
                        <?php
                        // Get selected package icons from admin
                        $selected_icons = get_post_meta(get_the_ID(), 'package_icons', true);
                        if (!is_array($selected_icons)) {
                            $selected_icons = array('guide', 'hotel', 'meal', 'cab', 'sightseeing'); // Default fallback
                        }
                        
                        // Available icons configuration
                        $available_icons = array(
                            'guide' => array(
                                'label' => 'Professional Guide',
                                'icon' => 'fa-user-tie',
                                'onclick' => 'showGuideInfo()',
                                'title' => 'Professional Guide Service'
                            ),
                            'hotel' => array(
                                'label' => 'Accommodation',
                                'icon' => 'fa-bed',
                                'onclick' => 'showAccommodationInfo()',
                                'title' => 'Accommodation Details'
                            ),
                            'meal' => array(
                                'label' => 'Meals Included',
                                'icon' => 'fa-utensils',
                                'onclick' => 'showMealInfo()',
                                'title' => 'Meal Information'
                            ),
                            'cab' => array(
                                'label' => 'Transportation',
                                'icon' => 'fa-car',
                                'onclick' => 'showTransportInfo()',
                                'title' => 'Transportation Details'
                            ),
                            'sightseeing' => array(
                                'label' => 'Sightseeing',
                                'icon' => 'fa-binoculars',
                                'onclick' => 'showSightseeingInfo()',
                                'title' => 'Sightseeing Information'
                            )
                        );
                        
                        // Display selected icons
                        foreach ($selected_icons as $icon_key) {
                            if (isset($available_icons[$icon_key])) {
                                $icon_data = $available_icons[$icon_key];
                                ?>
                                <div class="kingscss-icon-item" 
                                     onclick="<?php echo esc_attr($icon_data['onclick']); ?>" 
                                     title="<?php echo esc_attr($icon_data['title']); ?>">
                                    <i class="fas <?php echo esc_attr($icon_data['icon']); ?>"></i>
                                </div>
                                <?php
                            }
                        }
                        ?>
                        
                       
                        <?php if (!empty($package['virtual_tour'])): ?>
                        <div class="kingscss-icon-item" title="Virtual Tour">
                            <a href="<?php echo esc_url($package['virtual_tour']); ?>" target="_blank">
                                <i class="fas fa-street-view"></i>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                  
                    <!-- Booking Form -->
                    <div class="kingscss-booking-form">
                      
                        <?php 
                        $whatsapp_number = kingsland_get_unified_whatsapp_number();
                        $clean_number = str_replace(array(' ', '+', '-', '(', ')'), '', $whatsapp_number);
                        $package_title = get_the_title();
                        $whatsapp_message = "Hi! I'm interested in the " . $package_title . " tour package. Can you please provide more details?";
                        $whatsapp_url = "https://wa.me/" . $clean_number . "?text=" . urlencode($whatsapp_message);
                        ?>
                        <a href="<?php echo esc_url($whatsapp_url); ?>" target="_blank" class="kingscss-whatsapp-btn">
                            <i class="fab fa-whatsapp"></i> Get  Quote
                        </a>
                        
                        <!-- Mobile Only Callback Button - SIMPLE VERSION -->
                        <button type="button" id="mobile-callback-btn" style="
                            display: block;
                            width: 100%;
                            padding: 15px 20px;
                            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                            color: white;
                            border: none;
                            border-radius: 8px;
                            font-size: 16px;
                            font-weight: 600;
                            margin-top: 10px;
                            cursor: pointer;
                            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
                            -webkit-tap-highlight-color: rgba(102, 126, 234, 0.3);
                            touch-action: manipulation;
                            min-height: 48px;
                            position: relative;
                            z-index: 9999;
                        ">
                            <i class="fas fa-phone"></i> Request a Callback
                        </button>
                        
                        <script>
                        // SIMPLE CALLBACK BUTTON - GUARANTEED TO WORK
                        document.addEventListener('DOMContentLoaded', function() {
                            var callbackBtn = document.getElementById('mobile-callback-btn');
                            if (callbackBtn) {
                                // Add click event
                                callbackBtn.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    
                                    // Find and open modal
                                    var modal = document.getElementById('callbackModal');
                                    if (modal) {
                                        modal.style.display = 'flex';
                                        document.body.style.overflow = 'hidden';
                                    } else {
                                        alert('Callback modal not found. Please refresh the page.');
                                    }
                                });
                                
                                // Add touch events for mobile
                                callbackBtn.addEventListener('touchstart', function(e) {
                                });
                                
                                callbackBtn.addEventListener('touchend', function(e) {
                                });
                                
                                
                            }
                        });
                        </script>
                    </div>
                    
                   
                </div>
            </div>
        </div>
    </section>
   
    <!-- Package Offers Banner Section (Enhanced) -->
    <?php
    // Get package offers and banner from admin
    $offer_banner_img = get_post_meta(get_the_ID(), 'offer_banner_img', true);
    $package_offers = get_post_meta(get_the_ID(), 'package_offers', true);
    
    // Show banner if available - Enhanced with better styling
    if (!empty($offer_banner_img)) : ?>
        <section class="kingscss-offer-banner-section" style="margin: 2rem 0; padding: 0;">
            <div class="container">
                <div class="offer-banner-container" style="
                    position: relative;
                    max-width: 1200px;
                    margin: 0 auto;
                    overflow: hidden;
                    border-radius: 20px;
                    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                ">
                    <div class="offer-banner-overlay" style="
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        bottom: 0;
                        background: linear-gradient(135deg, rgba(102, 126, 234, 0.8) 0%, rgba(118, 75, 162, 0.8) 100%);
                        z-index: 1;
                    "></div>
                    
                    <img src="<?php echo esc_url($offer_banner_img); ?>" 
                         alt="<?php _e('Special Offer Banner', 'kingsland-holiday'); ?>" 
                         style="
                            width: 100%;
                            height: auto;
                            min-height: 200px;
                            max-height: 400px;
                            object-fit: cover;
                            display: block;
                         ">
                    
                    <div class="offer-banner-content" style="
                        position: absolute;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%);
                        text-align: center;
                        color: white;
                        z-index: 2;
                        width: 90%;
                    ">
                        <div class="offer-pulse" style="
                            background: rgba(255,255,255,0.2);
                            border: 2px solid rgba(255,255,255,0.3);
                            border-radius: 50px;
                            padding: 15px 30px;
                            display: inline-block;
                            animation: pulse 2s infinite;
                            backdrop-filter: blur(10px);
                        ">
                            <h3 style="
                                margin: 0;
                                font-size: 1.5rem;
                                font-weight: 700;
                                text-shadow: 0 2px 10px rgba(0,0,0,0.3);
                            ">
                                <?php _e('🎉 Special Offer Available!', 'kingsland-holiday'); ?>
                            </h3>
                        </div>
                    </div>
                    
                    <div class="offer-corner-badge" style="
                        position: absolute;
                        top: 20px;
                        right: 20px;
                        background: #ff4757;
                        color: white;
                        padding: 8px 16px;
                        border-radius: 25px;
                        font-weight: bold;
                        font-size: 14px;
                        z-index: 2;
                        box-shadow: 0 4px 15px rgba(255, 71, 87, 0.4);
                        animation: bounce 3s infinite;
                    ">
                        <?php _e('LIMITED TIME', 'kingsland-holiday'); ?>
                    </div>
                </div>
            </div>
        </section>
        
        <style>
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(255, 255, 255, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-5px); }
            60% { transform: translateY(-3px); }
        }
        
        .kingscss-offer-banner-section {
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @media (max-width: 768px) {
            .offer-banner-content h3 {
                font-size: 1.2rem !important;
            }
            
            .offer-corner-badge {
                top: 10px !important;
                right: 10px !important;
                font-size: 12px !important;
                padding: 6px 12px !important;
            }
            
            .offer-pulse {
                padding: 10px 20px !important;
            }
        }
        </style>
    <?php endif; ?>

    <!-- Overview Section - Two Column Layout -->
    <section class="kingscss-overview-section" id="overview">
        
        <?php
        // Show package-specific offers if available - Enhanced with title
        if (!empty($package_offers) && is_array($package_offers)) :
            $active_offers = array_filter($package_offers, function($offer) {
                return isset($offer['active']) && $offer['active'] === '1';
            });
            
            if (!empty($active_offers)) : ?>
                <section class="kingscss-package-offers-section" style="margin: 3rem 0; padding: 2rem 0; background: linear-gradient(135deg, #f8f9ff 0%, #fff 100%); border-radius: 20px;">
                    <div class="container">
                        <!-- Section Header -->
                        <div class="offers-section-header" style="text-align: center; margin-bottom: 2rem;">
                            <h2 style="
                                font-size: 2.2rem;
                                font-weight: 700;
                                color: #333;
                                margin: 0 0 0.5rem 0;
                                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                                -webkit-background-clip: text;
                                -webkit-text-fill-color: transparent;
                                background-clip: text;
                            ">
                                🎯 <?php _e('Exclusive Package Offers', 'kingsland-holiday'); ?>
                            </h2>
                            <p style="
                                font-size: 1.1rem;
                                color: #666;
                                margin: 0;
                                max-width: 600px;
                                margin: 0 auto;
                            ">
                                <?php _e('Take advantage of these special promotions available for this package only!', 'kingsland-holiday'); ?>
                            </p>
                        </div>
                        
                        <!-- Offers Grid -->
                        <div class="offers-container" style="
                            display: grid; 
                            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); 
                            gap: 25px;
                            max-width: 1100px;
                            margin: 0 auto;
                        ">
                            <?php foreach ($active_offers as $index => $offer) : 
                                // Check if offer is still valid
                                $is_valid = true;
                                if (!empty($offer['valid_until'])) {
                                    $valid_until = strtotime($offer['valid_until']);
                                    $is_valid = $valid_until >= time();
                                }
                                
                                // Different gradient colors for variety
                                $gradients = [
                                    'linear-gradient(135deg, #ff6b6b, #ee5a52)',
                                    'linear-gradient(135deg, #4ecdc4, #38ada9)',
                                    'linear-gradient(135deg, #a55eea, #8b46d6)',
                                    'linear-gradient(135deg, #26de81, #20bf6b)',
                                    'linear-gradient(135deg, #fd9644, #f7931e)'
                                ];
                                $gradient = $gradients[$index % count($gradients)];
                                
                                if ($is_valid) : ?>
                                    <div class="offer-card enhanced-offer-card" style="
                                        background: <?php echo $gradient; ?>;
                                        color: white;
                                        padding: 25px;
                                        border-radius: 20px;
                                        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
                                        position: relative;
                                        overflow: hidden;
                                        transform: translateY(0);
                                        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                                        animation: slideInUp 0.6s ease-out forwards;
                                        animation-delay: <?php echo $index * 0.1; ?>s;
                                        opacity: 0;
                                    ">
                                        <!-- Animated Background Pattern -->
                                        <div class="offer-bg-pattern" style="
                                            position: absolute;
                                            top: -50%;
                                            right: -50%;
                                            width: 200%;
                                            height: 200%;
                                            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
                                            background-size: 20px 20px;
                                            animation: patternMove 20s linear infinite;
                                            z-index: 0;
                                        "></div>
                                        
                                        <!-- Offer Badge -->
                                        <div class="offer-badge" style="
                                            position: absolute;
                                            top: -12px;
                                            right: -12px;
                                            background: #fff;
                                            color: #333;
                                            padding: 10px 18px;
                                            border-radius: 50px;
                                            font-weight: bold;
                                            font-size: 14px;
                                            transform: rotate(15deg);
                                            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
                                            z-index: 2;
                                            animation: wiggle 3s ease-in-out infinite;
                                        ">
                                            <?php if (!empty($offer['discount'])) : ?>
                                                <?php echo esc_html($offer['discount']); ?><?php echo ($offer['type'] === 'percentage') ? '%' : '$'; ?> OFF
                                            <?php else : ?>
                                                SPECIAL
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Content -->
                                        <div style="position: relative; z-index: 1;">
                                            <h3 style="margin: 0 0 15px 0; font-size: 22px; font-weight: 700; line-height: 1.3;">
                                                <?php echo esc_html($offer['title']); ?>
                                            </h3>
                                            
                                            <?php if (!empty($offer['description'])) : ?>
                                                <p style="margin: 0 0 20px 0; opacity: 0.95; line-height: 1.6; font-size: 15px;">
                                                    <?php echo esc_html($offer['description']); ?>
                                                </p>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($offer['valid_until'])) : ?>
                                                <div class="offer-validity" style="
                                                    background: rgba(255,255,255,0.25);
                                                    padding: 10px 15px;
                                                    border-radius: 12px;
                                                    font-size: 13px;
                                                    text-align: center;
                                                    margin-top: 15px;
                                                    border: 1px solid rgba(255,255,255,0.2);
                                                    backdrop-filter: blur(10px);
                                                ">
                                                    ⏰ Valid until: <strong><?php echo date('M j, Y', strtotime($offer['valid_until'])); ?></strong>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Decorative Elements -->
                                        <div class="offer-decoration" style="
                                            position: absolute;
                                            bottom: -30px;
                                            left: -30px;
                                            width: 80px;
                                            height: 80px;
                                            background: rgba(255,255,255,0.1);
                                            border-radius: 50%;
                                            z-index: 0;
                                        "></div>
                                        
                                        <div class="offer-decoration" style="
                                            position: absolute;
                                            top: -20px;
                                            left: 20%;
                                            width: 40px;
                                            height: 40px;
                                            background: rgba(255,255,255,0.1);
                                            border-radius: 50%;
                                            z-index: 0;
                                        "></div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Enhanced Styles -->
                    <style>
                    @keyframes slideInUp {
                        from {
                            opacity: 0;
                            transform: translateY(40px);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }
                    
                    @keyframes wiggle {
                        0%, 100% { transform: rotate(15deg) scale(1); }
                        25% { transform: rotate(12deg) scale(1.05); }
                        50% { transform: rotate(18deg) scale(1); }
                        75% { transform: rotate(12deg) scale(1.05); }
                    }
                    
                    @keyframes patternMove {
                        0% { transform: rotate(0deg); }
                        100% { transform: rotate(360deg); }
                    }
                    
                    .enhanced-offer-card:hover {
                        transform: translateY(-8px) scale(1.02) !important;
                        box-shadow: 0 20px 40px rgba(0,0,0,0.25) !important;
                    }
                    
                    .enhanced-offer-card:hover .offer-badge {
                        animation-duration: 1s !important;
                    }
                    
                    @media (max-width: 768px) {
                        .offers-container {
                            grid-template-columns: 1fr !important;
                            gap: 20px !important;
                        }
                        
                        .offers-section-header h2 {
                            font-size: 1.8rem !important;
                        }
                        
                        .offers-section-header p {
                            font-size: 1rem !important;
                        }
                        
                        .enhanced-offer-card {
                            padding: 20px !important;
                        }
                    }
                    </style>
                </section>
            <?php endif; ?>
        <?php endif; ?>
      <div class="kingscss-overview-container Dsktop-only">
        <div class="kingscss-overview-left">
          <h2 class="kingscss-overview-title"> Overview</h2>
          
          <div class="kingscss-overview-desc">
            <div class="kingscss-overview-content">
                <?php 
                $content = get_the_content();
                $content = apply_filters('the_content', $content);
                $content = str_replace(']]>', ']]&gt;', $content);
                
                // Clean content for line counting
                $clean_content = strip_tags($content);
                $clean_content = trim($clean_content);
                
                if (!empty($clean_content)) {
                    // Split into sentences or by periods for better line breaks
                    $sentences = preg_split('/(?<=[.!?])\s+/', $clean_content, -1, PREG_SPLIT_NO_EMPTY);
                    
                    // Combine sentences to create approximately 4-6 lines (about 300-400 characters)
                    $line_limit = 350; // Character limit for 4-6 lines
                    $short_text = '';
                    $current_length = 0;
                    
                    foreach ($sentences as $sentence) {
                        if ($current_length + strlen($sentence) > $line_limit && !empty($short_text)) {
                            break;
                        }
                        $short_text .= $sentence . ' ';
                        $current_length = strlen($short_text);
                    }
                    
                    $short_text = trim($short_text);
                    $has_more = strlen($clean_content) > strlen($short_text);
                } else {
                    $short_text = '';
                    $has_more = false;
                }
                ?>
                
                <div class="kingscss-content-wrapper">
                    <div class="kingscss-content-text" id="overview-content">
                        <?php if ($has_more && !empty($short_text)): ?>
                            <div class="short-content">
                                <p><?php echo esc_html($short_text); ?>...</p>
                            </div>
                            <div class="full-content" style="display: none;">
                                <?php echo wp_kses_post($content); ?>
                            </div>
                        <?php else: ?>
                            <?php echo wp_kses_post($content); ?>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($has_more && !empty($short_text)): ?>
                    <button class="kingscss-read-more-btn" onclick="toggleContent()" id="read-more-btn" style="display: block;">
                        <span id="btn-text">Read More</span>
                        <i class="fas fa-chevron-down" id="btn-icon"></i>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
          </div>
          
          <div class="kingscss-overview-features">
            <div class="kingscss-overview-feature">
                <i class="fas fa-map-marker-alt"></i> 
                <span><strong>Location:</strong> <?php echo esc_html($package['location'] ?: 'Multiple Destinations'); ?></span>
            </div>
            
            <?php if (!empty($package['accommodation'])): ?>
            <div class="kingscss-overview-feature">
                <i class="fas fa-home"></i> 
                <span><strong>Accommodation:</strong> <?php echo esc_html($package['accommodation']); ?></span>
            </div>
            <?php endif; ?>
          
            
           
            
            <?php if (!empty($package['package_type'])): ?>
            <div class="kingscss-overview-feature">
                <i class="fas fa-star"></i> 
                <span><strong>Package Type:</strong> <?php echo esc_html($package['package_type']); ?></span>
            </div>
            <?php endif; ?>
          </div>
          
          <!-- Package Highlights -->
          <?php if (!empty($package['highlights'])): ?>
          <div class="kingscss-highlights-section">
            <h3>Package Highlights</h3>
            <div class="kingscss-highlights-list">
              <?php 
              $highlights = is_array($package['highlights']) ? $package['highlights'] : (is_string($package['highlights']) ? explode("\n", $package['highlights']) : []);
              foreach ($highlights as $highlight): 
                $highlight = trim($highlight);
                if (!empty($highlight)): ?>
                  <div class="kingscss-highlight-item">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo esc_html($highlight); ?></span>
                  </div>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>
        <div class="kingscss-overview-right">
          <div class="kingscss-callback-form">
            <h4>Request a Callback</h4>
            <form class="kingscss-callback-form" id="callback-form" onsubmit="submitCallbackForm(event)">
              <div class="kingscss-form-group">
                <input type="text" class="kingscss-form-control" name="full_name" placeholder="Full Name" required>
              </div>
              <div class="kingscss-form-group">
                <input type="email" class="kingscss-form-control" name="email_address" placeholder="Email Address" required>
              </div>
              <div class="kingscss-form-group">
                <input type="tel" class="kingscss-form-control" name="phone_number" placeholder="Phone Number" required>
              </div>
              <div class="kingscss-form-group">
                <select class="kingscss-form-control" name="travel_date">
                  <option value="">Select Travel Date</option>
                  <option value="within_1_week">Within 1 week</option>
                  <option value="within_2_weeks">Within 2 weeks</option>
                  <option value="within_1_month">Within 1 month</option>
                  <option value="flexible">Flexible</option>
                </select>
              </div>
              <div class="kingscss-form-group">
                <textarea class="kingscss-form-control" name="additional_requirements" placeholder="Additional Requirements" rows="3"></textarea>
              </div>
              <button type="submit" class="kingscss-callback-btn">Request Callback</button>
              <div class="form-status" id="form-status"></div>
            </form>
          </div>
        </div>
      </div>
      
      <!-- Mobile-Responsive Overview Section -->
      <div class="kingscss-overview-container-mobile mobile-only">
        <div class="kingscss-overview-left-mobile">
          <h2 class="kingscss-overview-title-mobile">Overview</h2>
          
          <div class="kingscss-overview-desc-mobile">
            <div class="kingscss-overview-content-mobile">
                <?php 
                $content = get_the_content();
                $content = apply_filters('the_content', $content);
                $content = str_replace(']]>', ']]&gt;', $content);
                
                // Clean content for line counting
                $clean_content = strip_tags($content);
                $clean_content = trim($clean_content);
                
                if (!empty($clean_content)) {
                    // Split into sentences or by periods for better line breaks
                    $sentences = preg_split('/(?<=[.!?])\s+/', $clean_content, -1, PREG_SPLIT_NO_EMPTY);
                    
                    // Combine sentences to create approximately 4-6 lines (about 300-400 characters)
                    $line_limit = 350; // Character limit for 4-6 lines
                    $short_text = '';
                    $current_length = 0;
                    
                    foreach ($sentences as $sentence) {
                        if ($current_length + strlen($sentence) > $line_limit && !empty($short_text)) {
                            break;
                        }
                        $short_text .= $sentence . ' ';
                        $current_length = strlen($short_text);
                    }
                    
                    $short_text = trim($short_text);
                    $has_more = strlen($clean_content) > strlen($short_text);
                } else {
                    $short_text = '';
                    $has_more = false;
                }
                ?>
                
                <div class="kingscss-content-wrapper-mobile">
                    <div class="kingscss-content-text-mobile" id="overview-content-mobile">
                        <?php if ($has_more && !empty($short_text)): ?>
                            <div class="short-content-mobile">
                                <p><?php echo esc_html($short_text); ?>...</p>
                            </div>
                            <div class="full-content-mobile" style="display: none;">
                                <?php echo wp_kses_post($content); ?>
                            </div>
                        <?php else: ?>
                            <?php echo wp_kses_post($content); ?>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($has_more && !empty($short_text)): ?>
                    <button class="kingscss-read-more-btn-mobile" onclick="toggleContentMobile()" id="read-more-btn-mobile" style="display: block;">
                        <span id="btn-text-mobile">Read More</span>
                        <i class="fas fa-chevron-down" id="btn-icon-mobile"></i>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
          </div>
          
          <div class="kingscss-overview-features-mobile">
            <div class="kingscss-overview-feature-mobile">
                <i class="fas fa-map-marker-alt"></i> 
                <span><strong>Location:</strong> <?php echo esc_html($package['location'] ?: 'Multiple Destinations'); ?></span>
            </div>
            
            <?php if (!empty($package['accommodation'])): ?>
            <div class="kingscss-overview-feature-mobile">
                <i class="fas fa-home"></i> 
                <span><strong>Accommodation:</strong> <?php echo esc_html($package['accommodation']); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($package['package_type'])): ?>
            <div class="kingscss-overview-feature-mobile">
                <i class="fas fa-star"></i> 
                <span><strong>Package Type:</strong> <?php echo esc_html($package['package_type']); ?></span>
            </div>
            <?php endif; ?>
          </div>
          
          <!-- Package Highlights -->
          <?php if (!empty($package['highlights'])): ?>
          <div class="kingscss-highlights-section-mobile">
            <h3>Package Highlights</h3>
            <div class="kingscss-highlights-list-mobile">
              <?php 
              $highlights = is_array($package['highlights']) ? $package['highlights'] : (is_string($package['highlights']) ? explode("\n", $package['highlights']) : []);
              foreach ($highlights as $highlight): 
                $highlight = trim($highlight);
                if (!empty($highlight)): ?>
                  <div class="kingscss-highlight-item-mobile">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo esc_html($highlight); ?></span>
                  </div>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>
        
        <div class="kingscss-overview-right-mobile">
          <div class="kingscss-callback-form-mobile">
            <h4>Request a Callback</h4>
            <form class="kingscss-callback-form-mobile" id="callback-form-mobile" onsubmit="submitCallbackFormMobile(event)">
              <div class="kingscss-form-group-mobile">
                <input type="text" class="kingscss-form-control-mobile" name="full_name" placeholder="Full Name" required>
              </div>
              <div class="kingscss-form-group-mobile">
                <input type="email" class="kingscss-form-control-mobile" name="email_address" placeholder="Email Address" required>
              </div>
              <div class="kingscss-form-group-mobile">
                <input type="tel" class="kingscss-form-control-mobile" name="phone_number" placeholder="Phone Number" required>
              </div>
              <div class="kingscss-form-group-mobile">
                <select class="kingscss-form-control-mobile" name="travel_date">
                  <option value="">Select Travel Date</option>
                  <option value="within_1_week">Within 1 week</option>
                  <option value="within_2_weeks">Within 2 weeks</option>
                  <option value="within_1_month">Within 1 month</option>
                  <option value="flexible">Flexible</option>
                </select>
              </div>
              <div class="kingscss-form-group-mobile">
                <textarea class="kingscss-form-control-mobile" name="additional_requirements" placeholder="Additional Requirements" rows="3"></textarea>
              </div>
              <button type="submit" class="kingscss-callback-btn-mobile">Request Callback</button>
              <div class="form-status-mobile" id="form-status-mobile"></div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- Professional Callback Modal -->
    <div id="callbackModal" class="callback-modal">
        <div class="callback-modal-content">
            <div class="callback-modal-header">
                <h3 style="text-align: center; flex: 1; margin: 0;"><i class="fas fa-phone-alt"></i> Request a Callback</h3>
                <button type="button" class="callback-modal-close" id="modal-close-btn" onclick="closeModalSimple()" style="cursor: pointer; z-index: 10001; background: red; border: 2px solid white;">
                    <i class="fas fa-times"></i>
                </button>
                
                <script>
                // SIMPLE CLOSE BUTTON - GUARANTEED TO WORK
                document.addEventListener('DOMContentLoaded', function() {
                    var closeBtn = document.getElementById('modal-close-btn');
                    if (closeBtn) {
                        // Remove any existing listeners
                        var newCloseBtn = closeBtn.cloneNode(true);
                        closeBtn.parentNode.replaceChild(newCloseBtn, closeBtn);
                        
                        // Add simple click event
                        newCloseBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            
                            // Find and close modal
                            var modal = document.getElementById('callbackModal');
                            if (modal) {
                                modal.style.display = 'none';
                                modal.style.visibility = 'hidden';
                                modal.style.opacity = '0';
                                document.body.style.overflow = 'auto';
                            }
                        });
                        
                        // Add touch events for mobile
                        newCloseBtn.addEventListener('touchstart', function(e) {
                        });
                        
                        newCloseBtn.addEventListener('touchend', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            
                            // Close modal on touch
                            var modal = document.getElementById('callbackModal');
                            if (modal) {
                                modal.style.display = 'none';
                                modal.style.visibility = 'hidden';
                                modal.style.opacity = '0';
                                document.body.style.overflow = 'auto';
                            }
                        });
                        
                        
                    }
                });
                </script>
            </div>
            
            <!-- Customizable Banner Section -->
            <div class="callback-banner-section">
                <?php 
                // Get callback banner image from theme options or package meta
                $callback_banner = get_option('kingsland_callback_banner', '');
                if (!empty($callback_banner)): ?>
                    <div class="callback-banner">
                        <img src="<?php echo esc_url($callback_banner); ?>" alt="Special Offer" />
                        <div class="callback-banner-overlay">
                            <span class="banner-text">🎉 Special Offer Available!</span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <form class="callback-modal-form" id="callback-modal-form" onsubmit="submitCallbackModalForm(event)" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="modal-full-name">Full Name *</label>
                        <input type="text" id="modal-full-name" name="full_name" class="form-control" required>
                        <div class="form-focus-effect"></div>
                        <div class="form-error" id="full-name-error"></div>
                    </div>
                    <div class="form-group">
                        <label for="modal-phone">Phone Number *</label>
                        <input type="tel" id="modal-phone" name="phone_number" class="form-control" required>
                        <div class="form-focus-effect"></div>
                        <div class="form-error" id="phone-error"></div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="modal-email">Email Address *</label>
                        <input type="email" id="modal-email" name="email_address" class="form-control" required>
                        <div class="form-focus-effect"></div>
                        <div class="form-error" id="email-error"></div>
                    </div>
                    <div class="form-group">
                        <label for="modal-travel-date">Preferred Travel Date *</label>
                        <select id="modal-travel-date" name="travel_date" class="form-control" required>
                            <option value="">Select Travel Date</option>
                            <option value="within_1_week">Within 1 week</option>
                            <option value="within_2_weeks">Within 2 weeks</option>
                            <option value="within_1_month">Within 1 month</option>
                            <option value="within_3_months">Within 3 months</option>
                            <option value="flexible">Flexible</option>
                        </select>
                        <div class="form-focus-effect"></div>
                        <div class="form-error" id="travel-date-error"></div>
                    </div>
                </div>
                
                <div class="form-group full-width">
                    <label for="modal-requirements">Additional Requirements</label>
                    <textarea id="modal-requirements" name="additional_requirements" class="form-control" rows="3" placeholder="Tell us about your travel preferences, group size, or any special requirements..."></textarea>
                    <div class="form-focus-effect"></div>
                </div>
                
                                 <!-- Hidden fields for admin tracking only -->
                 <input type="hidden" name="package_title" value="<?php echo esc_attr($package['title']); ?>">
                 <input type="hidden" name="package_duration" value="<?php echo esc_attr($package['duration']); ?>">
                 <input type="hidden" name="package_price" value="<?php echo esc_attr($package['price']); ?>">
                 <input type="hidden" name="package_url" value="<?php echo esc_attr(get_permalink()); ?>">
                
                <button type="submit" class="callback-submit-btn">
                    <span class="btn-text">Request Callback</span>
                    <span class="btn-icon"><i class="fas fa-paper-plane"></i></span>
                </button>
                
                <div class="form-status" id="modal-form-status"></div>
            </form>
        </div>
    </div>

    

    <!-- Itinerary Section -->
    <?php 
    $itinerary_days = $package['itinerary_days'];
    $legacy_itinerary = $package['itinerary'];
    
    // Check if we have plugin itinerary data (different structure)
    $plugin_itinerary = null;
    if (empty($itinerary_days) && !empty($legacy_itinerary) && is_array($legacy_itinerary)) {
        // Check if this looks like plugin data structure (has day_title, overview, highlights)
        $first_item = reset($legacy_itinerary);
        if (is_array($first_item) && (isset($first_item['day_title']) || isset($first_item['overview']) || isset($first_item['highlights']))) {
            $plugin_itinerary = $legacy_itinerary;
            $legacy_itinerary = null; // Don't use as legacy text
            
            // Debug log
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('KINGSLAND DEBUG: Plugin itinerary detected with ' . count($plugin_itinerary) . ' days');
                error_log('KINGSLAND DEBUG: First day structure: ' . print_r($first_item, true));
            }
        }
    }
    
    if (!empty($itinerary_days) || !empty($plugin_itinerary) || !empty($legacy_itinerary)): ?>
    <section class="kingscss-itinerary-section" id="itinerary">
        <div class="kingscss-container">
            <h2 class="kingscss-section-title">Package Itinerary</h2>
            <div class="kingscss-itinerary-content">
                <?php 
                // Display new itinerary system if available (theme format)
                if (!empty($itinerary_days) && is_array($itinerary_days)):
                    foreach ($itinerary_days as $index => $day): ?>
                        <div class="kingscss-itinerary-day-modern" data-day="<?php echo $index; ?>">
                            <div class="kingscss-day-header" onclick="toggleItineraryDay(<?php echo $index; ?>)">
                                <div class="kingscss-day-number">
                                    <span>Day <?php echo esc_html($day['day_number'] ?? ($index + 1)); ?></span>
                                </div>
                                <div class="kingscss-day-title">
                                    <h3><?php echo esc_html($day['title'] ?? 'Day ' . ($index + 1)); ?></h3>
                                </div>
                                <div class="kingscss-day-toggle">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            
                            <div class="kingscss-day-content" id="day-content-<?php echo $index; ?>" style="display: <?php echo $index === 0 ? 'block' : 'none'; ?>;">
                                <?php if (!empty($day['image'])): ?>
                                    <!-- <div class="kingscss-day-image">
                                        <img src="<?php echo esc_url($day['image']); ?>" alt="<?php echo esc_attr($day['title']); ?>" />
                                    </div> -->
                                <?php endif; ?>
                                
                                <div class="kingscss-day-details">
                                    <?php if (!empty($day['overview'])): ?>
                                        <div class="kingscss-day-overview">
                                            <h4>Overview</h4>
                                            <p><?php echo nl2br(esc_html($day['overview'])); ?></p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($day['highlights'])): ?>
                                        <div class="kingscss-day-highlights">
                                            <h4>Highlights</h4>
                                            <ul>
                                                <?php 
                                                $highlights = is_string($day['highlights']) ? explode("\n", $day['highlights']) : (is_array($day['highlights']) ? $day['highlights'] : []);
                                                foreach ($highlights as $highlight): 
                                                    $highlight = is_string($highlight) ? trim($highlight) : (string)$highlight;
                                                    if (!empty($highlight)): ?>
                                                        <li><?php echo esc_html($highlight); ?></li>
                                                    <?php endif;
                                                endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;
                
                // Display plugin itinerary format
                elseif (!empty($plugin_itinerary) && is_array($plugin_itinerary)):
                    foreach ($plugin_itinerary as $index => $day): ?>
                        <div class="kingscss-itinerary-day-modern" data-day="<?php echo $index; ?>">
                            <div class="kingscss-day-header" onclick="toggleItineraryDay(<?php echo $index; ?>)">
                                <div class="kingscss-day-number">
                                    <span>Day <?php echo ($index + 1); ?></span>
                                </div>
                                <div class="kingscss-day-title">
                                    <h3><?php echo esc_html($day['day_title'] ?? 'Day ' . ($index + 1)); ?></h3>
                                    <?php if (!empty($day['day_tags']) && is_array($day['day_tags'])): ?>
                                        <div class="day-tags">
                                            <?php foreach ($day['day_tags'] as $tag): ?>
                                                <span class="day-tag"><?php echo esc_html($tag); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="kingscss-day-toggle">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                            </div>
                            
                            <div class="kingscss-day-content" id="day-content-<?php echo $index; ?>" style="display: <?php echo $index === 0 ? 'block' : 'none'; ?>;">
                                <div class="kingscss-day-details">
                                    <?php if (!empty($day['overview'])): ?>
                                        <div class="kingscss-day-overview">
                                            <h4>Overview</h4>
                                            <p><?php echo nl2br(esc_html($day['overview'])); ?></p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($day['highlights'])): ?>
                                        <div class="kingscss-day-highlights">
                                            <h4>Highlights</h4>
                                            <ul>
                                                <?php 
                                                $highlights = is_string($day['highlights']) ? explode("\n", $day['highlights']) : (is_array($day['highlights']) ? $day['highlights'] : []);
                                                foreach ($highlights as $highlight): 
                                                    $highlight = is_string($highlight) ? trim($highlight) : (string)$highlight;
                                                    if (!empty($highlight)): ?>
                                                        <li><?php echo esc_html($highlight); ?></li>
                                                    <?php endif;
                                                endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($day['day_label'])): ?>
                                        <div class="kingscss-day-description">
                                            <h4>Description</h4>
                                            <div><?php echo wp_kses_post($day['day_label']); ?></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;
                else:
                    // Fall back to legacy itinerary display
                    $itinerary = is_array($legacy_itinerary) ? $legacy_itinerary : (is_string($legacy_itinerary) ? explode("\n", $legacy_itinerary) : []);
                    $day_count = 1;
                    foreach ($itinerary as $day_info): 
                        // Handle both string and array formats for day_info
                        if (is_array($day_info)) {
                            $day_info = isset($day_info['day_title']) ? $day_info['day_title'] : (isset($day_info[0]) ? $day_info[0] : '');
                        }
                        // Ensure day_info is a string before trimming
                        $day_info = is_string($day_info) ? trim($day_info) : (string) $day_info;
                        if (!empty($day_info)): ?>
                            <div class="kingscss-itinerary-day">
                                <div class="kingscss-day-number">
                                    <span>Day <?php echo $day_count; ?></span>
                                </div>
                                <div class="kingscss-day-content">
                                    <p><?php echo esc_html($day_info); ?></p>
                                </div>
                            </div>
                        <?php 
                        $day_count++;
                        endif;
                    endforeach;
                endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php
    // Ensure Age Limit variables are initialized before use
    if (!isset($show_age_limits)) {
        $show_age_limits = get_post_meta(get_the_ID(), 'show_age_limits', true);
        if ($show_age_limits === '') { $show_age_limits = '1'; }
    }
    if (!isset($age_limits)) {
        $age_limits = get_post_meta(get_the_ID(), 'age_limits', true);
    }
    ?>
    <?php if ($show_age_limits === '1' && is_array($age_limits) && !empty($age_limits)): ?>
    <style>
      /* Inline override to guarantee Age Limit styling without cache issues */
      #age-limits.section-container,
.section-container#age-limits { background: #fff8e7 !important; padding: 56px 20px; max-width: 100%; overflow-x: hidden; }
      #age-limits h2, .section-container#age-limits h2 { font-size: 2rem; margin-bottom: 28px; color: #007cba; letter-spacing: .2px; }
      #age-limits .age-limit-wrap { display: grid; grid-template-columns: repeat(5, 1fr); gap: 18px; max-width: 1100px; margin: 0 auto; width: 100%; }
      #age-limits .age-tile { background: linear-gradient(#ffffff, #ffffff) padding-box, linear-gradient(135deg, #e6f3ff, #f2f8ff) border-box; border: 2px solid transparent; border-radius: 16px; text-align: center; display: flex; flex-direction: column; box-sizing: border-box; min-width: 0; height: 100%; box-shadow: 0 6px 18px rgba(2, 24, 43, 0.06); transition: transform .25s ease, box-shadow .25s ease; }
      #age-limits .age-tile:hover { transform: translateY(-3px); box-shadow: 0 10px 22px rgba(2, 24, 43, 0.10); }
      #age-limits .age-head { padding: 18px 14px; color: #0d2233; flex: 1 1 auto; display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 78px; box-sizing: border-box; background: linear-gradient(180deg, rgba(0,124,186,0.06) 0%, rgba(0,124,186,0.0) 100%); border-top-left-radius: 16px; border-top-right-radius: 16px; }
      #age-limits .age-title { font-weight: 700; line-height: 1.25; font-size: 16.5px; }
      #age-limits .age-sub { font-size: 13px; color: #6b7280; margin-top: 4px; }
      #age-limits .age-range { padding: 18px 14px; font-size: 22px; font-weight: 800; color: #0d2233; border-top: 1px solid #e9eef5; box-sizing: border-box; word-break: break-word; background: radial-gradient(100% 100% at 50% 0%, rgba(0,124,186,0.05) 0%, rgba(0,124,186,0) 60%); }
      @media (max-width: 1024px) { #age-limits .age-limit-wrap { grid-template-columns: repeat(3, 1fr); gap: 16px; } }
      @media (max-width: 768px) { #age-limits .age-limit-wrap { grid-template-columns: repeat(2, 1fr); gap: 16px; } #age-limits .age-title { font-size: 15px; } #age-limits .age-range { font-size: 20px; } #age-limits.section-container, .section-container#age-limits { padding: 30px 15px; } }
      @media (max-width: 480px) { #age-limits .age-limit-wrap { grid-template-columns: repeat(2, 1fr); gap: 12px; } #age-limits .age-head { padding: 14px 10px; min-height: 64px; } #age-limits .age-range { padding: 12px 10px; } }
    </style>
    <section class="section-container kings-age-limits" id="age-limits">
        <h2>Age Limit (Trip Wise)</h2>
        <div class="age-limit-wrap">
            <?php foreach ($age_limits as $tile): 
                $title = isset($tile['title']) ? $tile['title'] : '';
                $subtitle = isset($tile['subtitle']) ? $tile['subtitle'] : '';
                $range = isset($tile['range']) ? $tile['range'] : '';
                if ($title === '' && $range === '') continue;
            ?>
            <div class="age-tile">
                <div class="age-head">
                    <div class="age-title"><?php echo esc_html($title); ?></div>
                    <?php if (!empty($subtitle)): ?><div class="age-sub"><?php echo esc_html($subtitle); ?></div><?php endif; ?>
                </div>
                <div class="age-range"><?php echo esc_html($range); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Hotels Section -->
    <?php 
    // Enhanced hotel data retrieval with deduplication
    $all_hotels = array();
    $hotel_names_seen = array(); // Track hotel names to prevent duplicates
    
    // 1. First priority: Manual hotels (theme admin)
    $manual_hotels = $package['manual_hotels'];
    if (!empty($manual_hotels) && is_array($manual_hotels)) {
        foreach ($manual_hotels as $hotel) {
            if (!empty($hotel['name'])) {
                $hotel_key = strtolower(trim($hotel['name']));
                if (!isset($hotel_names_seen[$hotel_key])) {
                    $hotel['source'] = 'manual';
                    $all_hotels[] = $hotel;
                    $hotel_names_seen[$hotel_key] = true;
                }
            }
        }
    }
    
    // 2. Second priority: Selected hotels (theme)
    $selected_hotels = $package['selected_hotels'];
    if (!empty($selected_hotels) && is_array($selected_hotels)) {
        foreach ($selected_hotels as $hotel) {
            if (!empty($hotel['name'])) {
                $hotel_key = strtolower(trim($hotel['name']));
                if (!isset($hotel_names_seen[$hotel_key])) {
                    $hotel['source'] = 'selected';
                    $all_hotels[] = $hotel;
                    $hotel_names_seen[$hotel_key] = true;
                }
            }
        }
    }
    
    // 3. Third priority: Plugin hotels (legacy compatibility)
    $legacy_hotels = $package['hotels'];
    
    // Plugin-Theme compatibility bridge for hotel data
    if (empty($legacy_hotels) || (is_string($legacy_hotels) && strlen(trim($legacy_hotels)) < 10)) {
        // Try to get hotel data from plugin meta fields if theme data is minimal
        $plugin_hotel_data = get_post_meta($post_id, 'hotel_data', true);
        if (!empty($plugin_hotel_data)) {
            $legacy_hotels = maybe_unserialize($plugin_hotel_data);
        }
        
        // Also try 'hotels_list' meta field which some plugin versions use
        if (empty($legacy_hotels)) {
            $plugin_hotels_list = get_post_meta($post_id, 'hotels_list', true);
            if (!empty($plugin_hotels_list)) {
                $legacy_hotels = maybe_unserialize($plugin_hotels_list);
            }
        }
        
        // Try serialized hotel meta as final fallback
        if (empty($legacy_hotels)) {
            $serialized_hotels = get_post_meta($post_id, 'tour_hotels', true);
            if (!empty($serialized_hotels)) {
                $legacy_hotels = maybe_unserialize($serialized_hotels);
            }
        }
    }
    
    // Add legacy hotels only if they're not duplicates
    if (!empty($legacy_hotels) && is_array($legacy_hotels)) {
        foreach ($legacy_hotels as $hotel) {
            if (!empty($hotel['name'])) {
                $hotel_key = strtolower(trim($hotel['name']));
                if (!isset($hotel_names_seen[$hotel_key])) {
                    $hotel['source'] = 'plugin';
                    $all_hotels[] = $hotel;
                    $hotel_names_seen[$hotel_key] = true;
                }
            }
        }
    }
    
    // Try to get hotels from API if enabled
    $api_hotels = array();
    if (function_exists('kingsland_get_hotel_data')) {
        $api_hotels = kingsland_get_hotel_data($post_id);
        if (!empty($api_hotels) && is_array($api_hotels)) {
            foreach ($api_hotels as $hotel) {
                if (!empty($hotel['name'])) {
                    $hotel_key = strtolower(trim($hotel['name']));
                    if (!isset($hotel_names_seen[$hotel_key])) {
                        $hotel['source'] = 'api';
                        $all_hotels[] = $hotel;
                        $hotel_names_seen[$hotel_key] = true;
                    }
                }
            }
        }
    }
    
    // Debug output (remove this after testing)
    echo "<!-- DEBUG: Total unique hotels found = " . count($all_hotels) . " -->";
    echo "<!-- DEBUG: Hotel sources = " . implode(', ', array_unique(array_column($all_hotels, 'source'))) . " -->";
    
    // Additional debug for hotel deduplication
    if (defined('WP_DEBUG') && WP_DEBUG) {
        error_log('KINGSLAND DEBUG: Hotel deduplication complete - ' . count($all_hotels) . ' unique hotels found');
        error_log('KINGSLAND DEBUG: Hotel names seen: ' . implode(', ', array_keys($hotel_names_seen)));
    }
    
    if (!empty($all_hotels)): ?>
    <section class="hotelKings" id="hotels">
        <h2>Hotels & Accommodation</h2>
        
        <div class="hotel-cards unified-hotels" id="hotelCardsContainer">
            <?php foreach ($all_hotels as $index => $hotel): ?>
                <div class="hotel-card <?php echo esc_attr($hotel['source']); ?>-hotel">
                    <?php 
                    // Get hotel image - prioritize uploaded image, then external URL, then fallback
                    $hotel_image = '';
                    if (!empty($hotel['image_id'])) {
                        $hotel_image = wp_get_attachment_image_url($hotel['image_id'], 'medium');
                    }
                    if (empty($hotel_image) && !empty($hotel['image_url'])) {
                        $hotel_image = $hotel['image_url'];
                    }
                    if (empty($hotel_image) && !empty($hotel['image'])) {
                        // Handle plugin image field
                        if (filter_var($hotel['image'], FILTER_VALIDATE_URL)) {
                            $hotel_image = $hotel['image'];
                        } elseif (is_numeric($hotel['image'])) {
                            $attachment_url = wp_get_attachment_image_url($hotel['image'], 'medium');
                            if ($attachment_url) {
                                $hotel_image = $attachment_url;
                            }
                        }
                    }
                    if (empty($hotel_image)) {
                        $hotel_image = 'https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                    }
                    ?>
                    <img src="<?php echo esc_url($hotel_image); ?>" 
                         alt="<?php echo esc_attr($hotel['name'] ?? 'Hotel'); ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';">
                    <div class="hotel-info">
                        <h3><?php echo esc_html($hotel['name'] ?? 'Hotel Name'); ?></h3>
                        <p class="hotel-location">
                            <i class="fas fa-map-marker-alt"></i>
                            <?php echo esc_html($hotel['location'] ?? $hotel['address'] ?? $hotel['city'] ?? 'Location'); ?>
                        </p>
                        <div class="amenities">
                            <span>Free WiFi</span>
                            <span>Restaurant</span>
                            <span>Room Service</span>
                            <?php if (!empty($hotel['location']) || !empty($hotel['address'])): ?>
                                <span>Prime Location</span>
                            <?php endif; ?>
                        </div>
                        <div class="hotel-rating">
                            <?php 
                            $rating = !empty($hotel['rating']) ? floatval($hotel['rating']) : 4.0;
                            for ($i = 1; $i <= 5; $i++): 
                                if ($i <= $rating): ?>
                                    <i class="fas fa-star"></i>
                                <?php elseif ($i - 0.5 <= $rating): ?>
                                    <i class="fas fa-star-half-alt"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif;
                            endfor; ?>
                            <span class="rating-text"><?php echo number_format($rating, 1); ?></span>
                        </div>
                        <?php if (!empty($hotel['description'])): ?>
                            <p class="hotel-description"><?php echo esc_html($hotel['description']); ?></p>
                        <?php endif; ?>
                        
                        <!-- Show hotel source for debugging -->
                        <?php if (defined('WP_DEBUG') && WP_DEBUG): ?>
                            <div class="hotel-source-debug" style="font-size: 11px; color: #666; margin-top: 5px;">
                                Source: <?php echo esc_html($hotel['source']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- WhatsApp Button for Hotel Inquiries -->
        <?php 
        $whatsapp_number = kingsland_get_unified_whatsapp_number();
        if (!empty($whatsapp_number)): ?>
            <div class="whatsapp-hotel-section" style="text-align: center; margin: 30px 0;">
                <p style="margin-bottom: 15px; color: #666; font-size: 16px;">Need help choosing the right hotel?</p>
                <a href="#" onclick="openWhatsApp(); return false;" class="whatsapp-hotel-btn" style="
                    display: inline-flex;
                    align-items: center;
                    gap: 10px;
                    background: #25D366;
                    color: white;
                    padding: 12px 25px;
                    border-radius: 30px;
                    text-decoration: none;
                    font-weight: 600;
                    font-size: 16px;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
                " onmouseover="this.style.background='#128C7E'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 18px rgba(37, 211, 102, 0.4)'" onmouseout="this.style.background='#25D366'; this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(37, 211, 102, 0.3)'">
                    <i class="fab fa-whatsapp" style="font-size: 20px;"></i>
                    <span>WhatsApp Hotel Expert</span>
                </a>
            </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>
    
    <!-- Hotel Details Modal -->
    <div id="hotelDetailsModal" class="modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
        <div class="modal-content" style="background-color: #fefefe; margin: 5% auto; padding: 30px; border-radius: 15px; width: 90%; max-width: 600px; position: relative;">
            <span class="close" onclick="closeHotelModal()" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; position: absolute; top: 15px; right: 25px;">&times;</span>
            <div id="hotelModalContent" style="margin-top: 20px;">
                <!-- Hotel details will be populated here -->
            </div>
        </div>
    </div>
    
    <script>
    function showHotelDetails(name, city, address, rating, price) {
        const modal = document.getElementById('hotelDetailsModal');
        const content = document.getElementById('hotelModalContent');
        
        let priceDisplay = price && price !== '' ? `₹${parseInt(price).toLocaleString()}/night` : 'Price on request';
        let addressDisplay = address && address !== '' ? address : 'Address not available';
        
        content.innerHTML = `
            <h2 style="color: #2c3e50; margin-bottom: 20px;">${name}</h2>
            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                <i class="fas fa-map-marker-alt" style="color: #e74c3c; margin-right: 8px;"></i>
                <span style="font-weight: 600;">${city}</span>
            </div>
            <div style="margin-bottom: 15px;">
                <strong>Address:</strong> ${addressDisplay}
            </div>
            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                <span style="color: #f39c12; margin-right: 8px;">⭐</span>
                <span style="font-weight: 600;">${rating} Star Hotel</span>
            </div>
            <div style="font-size: 1.4em; color: #27ae60; font-weight: bold; margin-bottom: 20px;">
                ${priceDisplay}
            </div>
            <div style="text-align: center;">
                <button onclick="callNow()" style="background: #007cba; color: white; padding: 12px 30px; border: none; border-radius: 25px; font-size: 16px; cursor: pointer; margin-right: 15px;">
                    Book Now
                </button>
                <button onclick="showContactForm()" style="background: #28a745; color: white; padding: 12px 30px; border: none; border-radius: 25px; font-size: 16px; cursor: pointer;">
                    Get Quote
                </button>
            </div>
        `;
        
        modal.style.display = 'block';
    }

    function showApiHotelDetails(hotel) {
        const modal = document.getElementById('hotelDetailsModal');
        const content = document.getElementById('hotelModalContent');
        
        let priceDisplay = hotel.price && hotel.price > 0 ? 
            `${hotel.currency || 'USD'} ${parseInt(hotel.price).toLocaleString()}/night` : 
            'Price on request';
        
        let amenitiesHtml = '';
        if (hotel.amenities && Array.isArray(hotel.amenities)) {
            amenitiesHtml = '<div style="margin: 15px 0;"><strong>Amenities:</strong><br>';
            hotel.amenities.slice(0, 6).forEach(amenity => {
                amenitiesHtml += `<span style="display: inline-block; background: #f0f8ff; padding: 4px 8px; margin: 2px; border-radius: 4px; font-size: 12px;">${amenity}</span>`;
            });
            amenitiesHtml += '</div>';
        }
        
        content.innerHTML = `
            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                <h2 style="color: #2c3e50; margin: 0; flex: 1;">${hotel.name}</h2>
                <div class="api-badge" style="background: #007cba; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                    <i class="fas fa-cloud"></i> ${(hotel.provider || 'API').toUpperCase()}
                </div>
            </div>
            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                <i class="fas fa-map-marker-alt" style="color: #e74c3c; margin-right: 8px;"></i>
                <span style="font-weight: 600;">${hotel.city || 'City'}</span>
            </div>
            <div style="margin-bottom: 15px;">
                <strong>Address:</strong> ${hotel.address || 'Address not available'}
            </div>
            ${hotel.rating ? `
            <div style="display: flex; align-items: center; margin-bottom: 15px;">
                <span style="color: #f39c12; margin-right: 8px;">⭐</span>
                <span style="font-weight: 600;">${hotel.rating} Star Hotel</span>
            </div>
            ` : ''}
            ${hotel.review_score ? `
            <div style="margin-bottom: 15px;">
                <strong>Review Score:</strong> <span style="color: #007cba; font-weight: bold;">${hotel.review_score}/10</span>
            </div>
            ` : ''}
            <div style="font-size: 1.4em; color: #27ae60; font-weight: bold; margin-bottom: 15px;">
                ${priceDisplay}
            </div>
            ${hotel.description ? `
            <div style="margin: 15px 0; padding: 15px; background: #f9f9f9; border-radius: 8px;">
                <strong>Description:</strong><br>
                <p style="margin: 10px 0 0 0; line-height: 1.5;">${hotel.description}</p>
            </div>
            ` : ''}
            ${amenitiesHtml}
            <div style="text-align: center; margin-top: 20px;">
                <button onclick="callNow()" style="background: #007cba; color: white; padding: 12px 30px; border: none; border-radius: 25px; font-size: 16px; cursor: pointer; margin-right: 15px;">
                    Book Now
                </button>
                <button onclick="showContactForm()" style="background: #28a745; color: white; padding: 12px 30px; border: none; border-radius: 25px; font-size: 16px; cursor: pointer;">
                    Get Quote
                </button>
            </div>
        `;
        
        modal.style.display = 'block';
    }
    
    function closeHotelModal() {
        document.getElementById('hotelDetailsModal').style.display = 'none';
    }
    
    // Close modal when clicking outside of it
    window.onclick = function(event) {
        const modal = document.getElementById('hotelDetailsModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
    
    // Enhanced hotel cards scroll behavior
    document.addEventListener('DOMContentLoaded', function() {
        // Handle both API and manual hotel containers
        const hotelContainers = document.querySelectorAll('.hotel-cards');
        
        hotelContainers.forEach(function(container, index) {
            const hotelCards = container.querySelectorAll('.hotel-card');
            const totalHotels = hotelCards.length;
            
            if (totalHotels === 0) return; // Skip empty containers
            
            // Enhanced mobile touch support for smooth scrolling
            let isDown = false;
            let startX;
            let scrollLeft;
            
            // Touch event handlers for smooth mobile scrolling
            container.addEventListener('touchstart', function(e) {
                isDown = true;
                startX = e.touches[0].pageX - container.offsetLeft;
                scrollLeft = container.scrollLeft;
                container.style.scrollBehavior = 'auto';
            }, { passive: true });
            
            container.addEventListener('touchmove', function(e) {
                if (!isDown) return;
                const x = e.touches[0].pageX - container.offsetLeft;
                const walk = (x - startX) * 1.5; // Scroll speed multiplier
                container.scrollLeft = scrollLeft - walk;
            }, { passive: true });
            
            container.addEventListener('touchend', function() {
                isDown = false;
                container.style.scrollBehavior = 'smooth';
            }, { passive: true });
            
            // Hide scroll hint after first scroll
            container.addEventListener('scroll', function() {
                container.classList.add('scrolled');
            }, { passive: true });
            
            // If 4 or fewer hotels, center them and disable scroll
            if (totalHotels <= 4) {
                container.classList.add('centered');
            } else {
                // Add scroll indicators for more than 4 hotels
                container.classList.remove('centered');
                
                // Add scroll navigation buttons
                const hotelSection = container.closest('.hotelKings, .api-hotels-section, .manual-hotels-section');
                if (hotelSection && !hotelSection.querySelector('.hotel-scroll-nav')) {
                    const scrollNav = document.createElement('div');
                    scrollNav.className = 'hotel-scroll-nav';
                    scrollNav.style.cssText = `
                        text-align: center; 
                        margin-top: 20px; 
                        display: flex; 
                        justify-content: center; 
                        gap: 15px; 
                        align-items: center;
                        font-size: 14px;
                        color: #666;
                    `;
                    
                    const containerType = container.classList.contains('api-hotels') ? 'API' : 'Featured';
                    const uniqueId = container.id || `hotels-${index}`;
                    
                    scrollNav.innerHTML = `
                        <button class="scroll-left-${uniqueId}" style="
                            background: #3498db; 
                            color: white; 
                            border: none; 
                            border-radius: 50%; 
                            width: 40px; 
                            height: 40px; 
                            cursor: pointer; 
                            font-size: 16px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            transition: all 0.3s ease;
                        " title="Scroll Left">‹</button>
                        <span>Scroll to see all ${containerType.toLowerCase()} hotels (${totalHotels})</span>
                        <button class="scroll-right-${uniqueId}" style="
                            background: #3498db; 
                            color: white; 
                            border: none; 
                            border-radius: 50%; 
                            width: 40px; 
                            height: 40px; 
                            cursor: pointer; 
                            font-size: 16px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            transition: all 0.3s ease;
                        " title="Scroll Right">›</button>
                    `;
                    
                    hotelSection.insertBefore(scrollNav, container.nextSibling);
                    
                    // Add scroll functionality
                    const leftBtn = scrollNav.querySelector(`.scroll-left-${uniqueId}`);
                    const rightBtn = scrollNav.querySelector(`.scroll-right-${uniqueId}`);
                    
                    leftBtn.addEventListener('click', function() {
                        container.scrollBy({ left: -320, behavior: 'smooth' });
                        this.style.transform = 'scale(0.95)';
                        setTimeout(() => this.style.transform = 'scale(1)', 150);
                    });
                    
                    rightBtn.addEventListener('click', function() {
                        container.scrollBy({ left: 320, behavior: 'smooth' });
                        this.style.transform = 'scale(0.95)';
                        setTimeout(() => this.style.transform = 'scale(1)', 150);
                    });
                    
                    // Hover effects
                    [leftBtn, rightBtn].forEach(btn => {
                        btn.addEventListener('mouseenter', () => btn.style.background = '#2980b9');
                        btn.addEventListener('mouseleave', () => btn.style.background = '#3498db');
                    });
                }
            }
            
            console.log(`${container.className} cards: ${totalHotels}, Scroll mode: ${totalHotels > 4 ? 'enabled' : 'disabled'}`);
        });
        
        
    
    // Enhanced hotel image error handling
    const hotelImages = document.querySelectorAll('.hotel-card img');
    hotelImages.forEach(function(img) {
            img.addEventListener('error', function() {
                console.log('Hotel image failed to load:', this.src);
                // Set fallback image
                this.src = 'https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                this.alt = 'Hotel Image (Fallback)';
                this.style.opacity = '0.8';
                this.style.filter = 'grayscale(20%)';
                
                // Add retry mechanism for local images
                if (!this.dataset.retried && this.src.includes(window.location.hostname)) {
                    this.dataset.retried = 'true';
                    setTimeout(() => {
                        this.src = this.src + '?retry=' + Date.now();
                    }, 1000);
                }
            });
            
            img.addEventListener('load', function() {
                // Reset any error styling when image loads successfully
                this.style.opacity = '1';
                this.style.filter = 'none';
            });
        });
    });
    
    // WhatsApp function for hotel inquiries
    function openWhatsApp() {
        const whatsappNumber = '<?php echo preg_replace('/[^0-9+]/', '', $whatsapp_number); ?>';
        const packageTitle = '<?php echo esc_js(get_the_title()); ?>';
        const packageUrl = '<?php echo esc_js(get_permalink()); ?>';
        
        const message = `Hi! I'm interested in the hotels for "${packageTitle}". Could you help me choose the best option? ${packageUrl}`;
        const encodedMessage = encodeURIComponent(message);
        const whatsappUrl = `https://wa.me/${whatsappNumber.replace(/[^0-9]/g, '')}?text=${encodedMessage}`;
        
        // Open WhatsApp in a new window/tab
        window.open(whatsappUrl, '_blank');
        
        
    }
    
    // Floating WhatsApp function for tour package inquiries
    function openFloatingWhatsApp() {
        const whatsappNumber = '<?php echo preg_replace('/[^0-9+]/', '', kingsland_get_unified_whatsapp_number()); ?>';
        const packageTitle = '<?php echo esc_js(get_the_title()); ?>';
        
        const message = `Hi! I'm interested in the "${packageTitle}" tour package. Can you please provide more details?`;
        const encodedMessage = encodeURIComponent(message);
        const whatsappUrl = `https://wa.me/${whatsappNumber.replace(/[^0-9]/g, '')}?text=${encodedMessage}`;
        
        // Open WhatsApp in a new window/tab
        window.open(whatsappUrl, '_blank');
    }
    

    

    
    // Instagram embed handling - Different behavior for mobile vs desktop
    const instagramIframes = document.querySelectorAll('.instagram-embed-container iframe');
    instagramIframes.forEach(function(iframe) {
        const embedContainer = this.closest('.instagram-embed-container');
        const instagramCard = embedContainer.previousElementSibling;
        
        // Check if we're on desktop (Instagram grid) or mobile (slider)
        const isDesktop = embedContainer.closest('.kingscss-instagram-grid.desktop-only');
        
        if (isDesktop) {
            // Desktop: Always show embeds, hide cards
            embedContainer.style.display = 'block';
            if (instagramCard) {
                instagramCard.style.display = 'none';
            }
        } else {
            // Mobile: Show embeds immediately - no cards to hide
            embedContainer.style.display = 'block';
        }
    });
    
    // Mobile fallback: Hide placeholder cards after 3 seconds if iframes don't load
    setTimeout(function() {
        const mobileInstagramCards = document.querySelectorAll('.mobile-instagram-slider .instagram-card');
        const mobileEmbedContainers = document.querySelectorAll('.mobile-instagram-slider .instagram-embed-container');
        
        mobileEmbedContainers.forEach(function(container, index) {
            if (container.querySelector('iframe')) {
                container.style.display = 'block';
                if (mobileInstagramCards[index]) {
                    mobileInstagramCards[index].style.display = 'none';
                }
            }
        });
    }, 3000);
    </script>

    <!-- Inclusions/Exclusions Section -->
    <?php 
    $package_inclusions = get_post_meta(get_the_ID(), 'inclusions', true);
    $package_exclusions = get_post_meta(get_the_ID(), 'exclusions', true);
    $show_age_limits = get_post_meta(get_the_ID(), 'show_age_limits', true);
    if ($show_age_limits === '') { $show_age_limits = '1'; }
    $age_limits = get_post_meta(get_the_ID(), 'age_limits', true);
    $show_policies = get_post_meta(get_the_ID(), 'show_policies', true);
    if ($show_policies === '') { $show_policies = '1'; }
    $package_policy = get_post_meta(get_the_ID(), 'package_policy', true);
    $payment_policy = get_post_meta(get_the_ID(), 'payment_policy', true);
    
    // Debug: Check for serialized data issues
    if (defined('WP_DEBUG') && WP_DEBUG) {
        error_log('KINGSLAND DEBUG: Inclusions raw data: ' . print_r($package_inclusions, true));
        error_log('KINGSLAND DEBUG: Exclusions raw data: ' . print_r($package_exclusions, true));
        error_log('KINGSLAND DEBUG: Package Policy raw data: ' . print_r($package_policy, true));
        error_log('KINGSLAND DEBUG: Payment Policy raw data: ' . print_r($payment_policy, true));
    }
    
    // Handle serialized data - check if maybe_unserialize is needed
    if (is_string($package_inclusions) && strpos($package_inclusions, 'a:') === 0) {
        $package_inclusions = maybe_unserialize($package_inclusions);
    }
    if (is_string($package_exclusions) && strpos($package_exclusions, 'a:') === 0) {
        $package_exclusions = maybe_unserialize($package_exclusions);
    }
    if (is_string($package_policy) && strpos($package_policy, 'a:') === 0) {
        $package_policy = maybe_unserialize($package_policy);
    }
    if (is_string($payment_policy) && strpos($payment_policy, 'a:') === 0) {
        $payment_policy = maybe_unserialize($payment_policy);
    }
    
    // Function to extract clean text from various data formats
    function kingsland_extract_list_items($data) {
        if (empty($data)) return [];
        
        if (is_array($data)) {
            $items = [];
            foreach ($data as $key => $value) {
                if (is_numeric($key) && is_string($value)) {
                    // Simple array with numeric keys
                    $items[] = trim($value);
                } elseif (is_string($key) && is_string($value)) {
                    // Associative array - use value
                    $clean_value = trim($value);
                    if (!empty($clean_value) && $clean_value !== $key) {
                        $items[] = $clean_value;
                    }
                } elseif (is_array($value)) {
                    // Nested array - try to extract meaningful text
                    if (isset($value['text'])) {
                        $items[] = trim($value['text']);
                    } elseif (isset($value['title'])) {
                        $items[] = trim($value['title']);
                    } elseif (isset($value[0])) {
                        $items[] = trim($value[0]);
                    }
                }
            }
            return array_filter($items, function($item) { return !empty($item); });
        } elseif (is_string($data)) {
            // String format - split by common delimiters
            $items = preg_split('/[\r\n]+|;|,/', $data);
            return array_filter(array_map('trim', $items), function($item) { 
                return !empty($item) && strlen($item) > 1; 
            });
        }
        
        return [];
    }
    
    $inclusions_list = kingsland_extract_list_items($package_inclusions);
    $exclusions_list = kingsland_extract_list_items($package_exclusions);
    $package_policy_list = kingsland_extract_list_items($package_policy);
    $payment_policy_list = kingsland_extract_list_items($payment_policy);
    
    // Always show the section for better UX
    ?>
    <section id="inclusions">
      <h2>What's Included & Excluded</h2>
      <div class="content-wrapper">
        <div class="column inclusions">
          <div class="header inclusions">
            <span class="icon">✓</span>
            <h3>Inclusions</h3>
          </div>
          <ul>
            <?php if (!empty($inclusions_list)): ?>
                <?php foreach ($inclusions_list as $inclusion): ?>
                    <li><?php echo esc_html($inclusion); ?></li>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default Inclusions if no custom data -->
                <li>Accommodation (Double sharing)</li>
                <li>Meals - Breakfast</li>
                <li>WiFi Connection</li>
                <li>Transfers (Railway/Airport)</li>
                <li>Sightseeing (All sightseeing by private car)</li>
                <li>Government Taxes (VAT/Service Charges)</li>
                <li>Toll Tax (All Toll Taxes are included)</li>
                <li>Parking Charges</li>
            <?php endif; ?>
          </ul>
        </div>
        
        <div class="column exclusions">
          <div class="header exclusions">
            <span class="icon">X</span>
            <h3>Exclusions</h3>
          </div>
          <ul>
            <?php if (!empty($exclusions_list)): ?>
                <?php foreach ($exclusions_list as $exclusion): ?>
                    <li><?php echo esc_html($exclusion); ?></li>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default Exclusions if no custom data -->
                <li>Personal expenses</li>
                <li>Lunch and Dinner</li>
                <li>Camera fees at monuments</li>
                <li>Tips and gratuities</li>
                <li>Travel insurance</li>
                <li>Any items not mentioned in inclusions</li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </section>

    <?php if ($show_policies === '1'): ?>
    <?php // Policies Section ?>
    <section id="policies">
      <h2>Policies</h2>
      <div class="content-wrapper policies-grid">
        <div class="column neutral-left">
          <div class="header neutral"><h3>Package Policy</h3></div>
          <div id="package-policy-content" class="policy-content is-collapsible" data-collapsed-height="260">
            <?php if (!empty($package_policy) && strip_tags($package_policy) !== ''): ?>
              <?php echo wp_kses_post($package_policy); ?>
            <?php elseif (!empty($package_policy_list)): ?>
              <ul>
                <?php foreach ($package_policy_list as $policy): ?>
                  <li><?php echo esc_html($policy); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
          <button class="policy-readmore" type="button" aria-expanded="false" aria-controls="package-policy-content">Read more</button>
        </div>
        <div class="column neutral-right">
          <div class="header neutral"><h3>Payment Policy</h3></div>
          <div id="payment-policy-content" class="policy-content">
            <?php if (!empty($payment_policy) && strip_tags($payment_policy) !== ''): ?>
              <?php
                // Show only the table and clamp the following text to 3 lines
                $payment_html = wp_kses_post($payment_policy);
                $table_html = '';
                $after_table_html = '';
                $table_close_pos = stripos($payment_html, '</table>');
                if ($table_close_pos !== false) {
                  $table_close_pos += strlen('</table>');
                  $table_html = substr($payment_html, 0, $table_close_pos);
                  $after_table_html = substr($payment_html, $table_close_pos);
                } else {
                  $after_table_html = $payment_html; // No table found, treat entire block as notes
                }

                echo $table_html; // render full table if present

                if (trim(strip_tags($after_table_html)) !== '') {
                  echo '<div class="policy-notes clamp-3-lines">' . $after_table_html . '</div>';
                }
              ?>
            <?php elseif (!empty($payment_policy_list)): ?>
              <ul>
                <?php foreach ($payment_policy_list as $policy): ?>
                  <li><?php echo esc_html($policy); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <script>
    // Policies: collapsible "Read more" for long content (tables, lists)
    document.addEventListener('DOMContentLoaded', function () {
      const policiesSection = document.getElementById('policies');
      if (!policiesSection) return;

      // Only attach collapsible behavior to Package Policy
      const blocks = policiesSection.querySelectorAll('#package-policy-content.policy-content.is-collapsible');
      blocks.forEach(function (block) {
        const button = block.parentElement.querySelector('.policy-readmore');
        if (!button) return;

        // Apply collapsed height from data attribute if provided
        const collapsed = parseInt(block.getAttribute('data-collapsed-height') || '260', 10);
        block.style.setProperty('--collapsed-height', collapsed + 'px');

        // Start collapsed
        block.classList.add('collapsed');
        button.addEventListener('click', function () {
          const expanded = block.classList.toggle('expanded');
          block.classList.toggle('collapsed', !expanded);
          button.setAttribute('aria-expanded', String(expanded));
          button.textContent = expanded ? 'Read less' : 'Read more';
        });
      });
      
      // Sync sticky mobile price with main price
      syncStickyPrice();
    });
    
    // Function to scroll to price/booking section
    function scrollToBooking() {
        // Try to find the price section or callback form first
        const priceSection = document.querySelector('.kingscss-price-section, .kingscss-hero-booking-card, .kingscss-overview-right, .kingscss-callback-form');
        if (priceSection) {
            priceSection.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
        } else {
            // Fallback: scroll to top of page
            window.scrollTo({ 
                top: 0, 
                behavior: 'smooth' 
            });
        }
    }
    
    // Function to sync sticky mobile price with main price
    function syncStickyPrice() {
        const mainPriceElement = document.getElementById('price-amount');
        const stickyPriceElement = document.getElementById('sticky-price-amount-mobile');
        
        if (mainPriceElement && stickyPriceElement) {
            // Get the main price text and format it
            let mainPrice = mainPriceElement.textContent.trim();
            
            // Remove any existing formatting and convert to number
            mainPrice = mainPrice.replace(/[^\d]/g, '');
            
            if (mainPrice) {
                // Format the price with commas
                const formattedPrice = parseInt(mainPrice).toLocaleString();
                stickyPriceElement.textContent = formattedPrice;
            }
        }
    }
    
    // Update sticky price when main price changes (for dynamic pricing)
    function updateStickyPrice(newPrice) {
        const stickyPriceElement = document.getElementById('sticky-price-amount-mobile');
        if (stickyPriceElement && newPrice) {
            const formattedPrice = parseInt(newPrice).toLocaleString();
            stickyPriceElement.textContent = formattedPrice;
        }
    }
    </script>

    <script>
    // Inclusions/Exclusions section enhancement
    document.addEventListener('DOMContentLoaded', function() {
        const inclusionsSection = document.getElementById('inclusions');
        if (inclusionsSection) {
            // Add fade-in animation
            inclusionsSection.style.opacity = '0';
            inclusionsSection.style.transform = 'translateY(30px)';
            inclusionsSection.style.transition = 'all 0.8s ease-out';
            
            // Trigger animation
            setTimeout(() => {
                inclusionsSection.style.opacity = '1';
                inclusionsSection.style.transform = 'translateY(0)';
            }, 200);
            
            // Add hover effects to columns
            const columns = inclusionsSection.querySelectorAll('.column');
            columns.forEach(column => {
                column.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                    this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.15)';
                });
                
                column.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.1)';
                });
            });
            
        }
    });
    </script>
    </section>
    
    <?php if (empty($package_inclusions) && empty($package_exclusions)): ?>
    <!-- This section will show if no custom data is available -->
    <script>
    // If no custom data, ensure default content is visible
    document.addEventListener('DOMContentLoaded', function() {
        const inclusionsSection = document.getElementById('inclusions');
        if (inclusionsSection) {
            const columns = inclusionsSection.querySelectorAll('.column');
            if (columns.length === 0) {
                
            }
        }
    });
    </script>
    <?php endif; ?>

    <script>
    // Inclusions/Exclusions section enhancement
    document.addEventListener('DOMContentLoaded', function() {
        const inclusionsSection = document.getElementById('inclusions');
        if (inclusionsSection) {
            // Add fade-in animation
            inclusionsSection.style.opacity = '0';
            inclusionsSection.style.transform = 'translateY(30px)';
            inclusionsSection.style.transition = 'all 0.8s ease-out';
            
            // Trigger animation
            setTimeout(() => {
                inclusionsSection.style.opacity = '1';
                inclusionsSection.style.transform = 'translateY(0)';
            }, 200);
            
            // Add hover effects to columns
            const columns = inclusionsSection.querySelectorAll('.column');
            columns.forEach(column => {
                column.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.02)';
                    this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.15)';
                });
                
                column.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.1)';
                });
            });
            
        }
    });
    </script>

    <!-- FAQ Section -->
    <section class="kingscss-faq-container" id="faq">
        <h2>Frequently Asked Questions</h2>
        <div class="kingscss-faq-div">
            <div class="kingscss-faq-ques">
                <?php if (is_array($package['faqs']) && !empty($package['faqs'])): ?>
                    <?php foreach ($package['faqs'] as $faq): ?>
                        <div class="kingscss-faq-item">
                            <div class="kingscss-faq-question" onclick="toggleFaq(this)">
                                <span class="icon">Q</span> <?php echo esc_html($faq['question']); ?>
                                <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                            </div>
                            <div class="kingscss-faq-answer">
                                <p><?php echo esc_html($faq['answer']); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default FAQs if no custom FAQs are set -->
                    <div class="kingscss-faq-item">
                        <div class="kingscss-faq-question" onclick="toggleFaq(this)">
                            <span class="icon">Q</span> What is included in the tour package?
                            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                        </div>
                        <div class="kingscss-faq-answer">
                            <p>Our tour packages typically include accommodation, meals as specified, transportation, sightseeing tours, and professional guide services. Please check the inclusions section for detailed information.</p>
                        </div>
                    </div>
                    <div class="kingscss-faq-item">
                        <div class="kingscss-faq-question" onclick="toggleFaq(this)">
                            <span class="icon">Q</span> Can I customize my tour package?
                            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                        </div>
                        <div class="kingscss-faq-answer">
                            <p>Yes! We offer flexible tour packages that can be customized according to your preferences, budget, and duration. Contact our travel experts to discuss your requirements.</p>
                        </div>
                    </div>
                    <div class="kingscss-faq-item">
                        <div class="kingscss-faq-question" onclick="toggleFaq(this)">
                            <span class="icon">Q</span> What is the cancellation policy?
                            <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                        </div>
                        <div class="kingscss-faq-answer">
                            <p>Our cancellation policy varies based on the package and timing of cancellation. Generally, cancellations made 30 days in advance receive a full refund. Please contact us for specific terms.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
        
        </div>
    </section>
    
    <style>
        /* FAQ Section - Full Width Container - Remove Orange Part */
        .kingscss-faq-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 40px 0 !important;
            background: #fff8e7 !important; /* Light blue background - full width */
            position: relative;
        }
        
        
        .kingscss-faq-container h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5rem;
            font-weight: 700;
            color: #1565c0; /* Dark blue heading */
            position: relative;
        }
        
        .kingscss-faq-container h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #d32f2f; /* Reddish-brown underline */
            border-radius: 2px;
        }
        
        .kingscss-faq-div {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .kingscss-faq-item {
            background: #fff;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .kingscss-faq-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .kingscss-faq-question {
            padding: 20px;
            background: #fff;
            cursor: pointer;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .kingscss-faq-question:hover {
            background: #f8f9fa;
        }
        
        .kingscss-faq-question .icon {
            background: #2196f3; /* Light blue icon background */
            color: #fff;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            font-size: 14px;
        }
        
        .kingscss-faq-question .arrow {
            color: #6c757d;
            transition: transform 0.3s ease;
        }
        
        .kingscss-faq-question.active .arrow {
            transform: rotate(180deg);
        }
        
        .kingscss-faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: #fff;
        }
        
        .kingscss-faq-answer.active {
            max-height: 200px;
            padding: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        .kingscss-faq-answer p {
            margin: 0;
            line-height: 1.6;
            color: #495057;
        }
        
        /* Mobile responsive for FAQ */
        @media (max-width: 768px) {
            .kingscss-faq-container {
                padding: 30px 0 !important;
            }
            
            .kingscss-faq-container h2 {
                font-size: 2rem;
                margin-bottom: 25px;
            }
            
            .kingscss-faq-div {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 15px;
            }
            
            .kingscss-faq-question {
                padding: 15px;
            }
            
            .kingscss-faq-answer.active {
                padding: 15px;
            }
        }
    </style>


    <!-- show selected_cats packages -->

    <!-- Package Section -->
    <section class="kingslcsss-published-package">
        <h2 style="text-align: center;">Recently Published Packages</h2>
        <div class="kingscss-package-container-wrapper">
            <div class="kingscss-package-container">
                <?php
                // Get the current post ID to exclude it from the query
                $current_id = get_the_ID();

                // Query arguments for recently published packages
                $recent_packages_args = array(
                    'post_type' => 'tour_package',
                    'posts_per_page' => -1,
                    'post_status' => 'publish',
                    'post__not_in' => array($current_id),
                    'orderby' => 'date',
                    'order' => 'DESC',
                );

                $recent_packages_query = new WP_Query($recent_packages_args);

                if ($recent_packages_query->have_posts()):
                    while ($recent_packages_query->have_posts()):
                        $recent_packages_query->the_post();
                        $package_id = get_the_ID();
                        $package_location = get_post_meta($package_id, 'trip_location', true);
                        $package_duration = get_post_meta($package_id, 'duration', true);
                        $package_price = get_post_meta($package_id, 'price', true);
                        ?>
                        <div class="kingslcsss-package-card">
                            <a href="<?php the_permalink(); ?>" class="kingslcsss-package-link">
                                <?php if (has_post_thumbnail()): ?>
                                    <img src="<?php echo get_the_post_thumbnail_url($package_id, 'medium'); ?>"
                                        alt="<?php echo esc_attr(get_the_title()); ?>" class="kingslcsss-package-image" />
                                <?php endif; ?>

                                <div class="kingslcsss-package-details">
                                    <h3 class="kingslcsss-package-title"><?php the_title(); ?></h3>
                                    <?php if (!empty($package_location)): ?>
                                        <p class="kingslcsss-package-meta">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?php echo esc_html($package_location); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($package_duration)): ?>
                                        <p class="kingslcsss-package-meta">
                                            <i class="fas fa-clock"></i>
                                            <?php echo esc_html($package_duration); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($package_price)): ?>
                                        <p class="kingslcsss-package-price">
                                            <i class="fas fa-rupee-sign"></i>
                                            <?php echo number_format(floatval($package_price)); ?>/-
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else: ?>
                    <p class="no-packages">No recently published packages available.</p>
                <?php endif; ?>
            </div>

            <!-- Navigation Arrows -->
            <button class="kingslcsss-scroll-arrow kingslcsss-scroll-left" aria-label="Scroll Left">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="kingslcsss-scroll-arrow kingslcsss-scroll-right" aria-label="Scroll Right">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </section>

    <script>
    // Recently Published Packages Scroll Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const packageContainer = document.querySelector('.kingscss-package-container');
        const leftArrow = document.querySelector('.kingslcsss-scroll-left');
        const rightArrow = document.querySelector('.kingslcsss-scroll-right');
        
        if (packageContainer && leftArrow && rightArrow) {
            // Scroll left
            leftArrow.addEventListener('click', function() {
                packageContainer.scrollBy({
                    left: -370,
                    behavior: 'smooth'
                });
            });
            
            // Scroll right
            rightArrow.addEventListener('click', function() {
                packageContainer.scrollBy({
                    left: 370,
                    behavior: 'smooth'
                });
            });
            
            // Show/hide arrows based on scroll position
            function updateArrowVisibility() {
                const scrollLeft = packageContainer.scrollLeft;
                const maxScroll = packageContainer.scrollWidth - packageContainer.clientWidth;
                
                leftArrow.style.opacity = scrollLeft > 10 ? '0.9' : '0.5';
                rightArrow.style.opacity = scrollLeft < maxScroll - 10 ? '0.9' : '0.5';
                
                leftArrow.style.pointerEvents = scrollLeft > 10 ? 'auto' : 'none';
                rightArrow.style.pointerEvents = scrollLeft < maxScroll - 10 ? 'auto' : 'none';
            }
            
            // Update visibility on scroll
            packageContainer.addEventListener('scroll', updateArrowVisibility);
            window.addEventListener('resize', updateArrowVisibility);
            
            // Initial check
            updateArrowVisibility();
            
            // Touch scroll behavior for mobile
            let isDown = false;
            let startX;
            let scrollLeft;
            
            packageContainer.addEventListener('mousedown', (e) => {
                isDown = true;
                startX = e.pageX - packageContainer.offsetLeft;
                scrollLeft = packageContainer.scrollLeft;
                packageContainer.style.cursor = 'grabbing';
            });
            
            packageContainer.addEventListener('mouseleave', () => {
                isDown = false;
                packageContainer.style.cursor = 'grab';
            });
            
            packageContainer.addEventListener('mouseup', () => {
                isDown = false;
                packageContainer.style.cursor = 'grab';
            });
            
            packageContainer.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - packageContainer.offsetLeft;
                const walk = (x - startX) * 2;
                packageContainer.scrollLeft = scrollLeft - walk;
            });
            
            // Add grab cursor
            packageContainer.style.cursor = 'grab';
        }
    });
    </script>

    <!-- Destinations section -->
    <section class="kingscss-destination-section">
        <div class="kingscss-destination-container">
            <div class="kingscss-destination-wrapper">
                <h2 class="kingscss-destination-title">Explore Our Destinations</h2>
                
                <!-- Mobile Destinations Slider -->
                <div class="mobile-destinations-slider" id="mobile-destinations-slider">
                    <div class="slider-container">
                        <?php
                        // Get destinations from WordPress taxonomy
                        $destinations = get_terms(array(
                            'taxonomy' => 'destination',
                            'hide_empty' => false,
                            'number' => 6, // Limit to 6 destinations
                            'orderby' => 'count',
                            'order' => 'DESC'
                        ));
                        
                        if (!is_wp_error($destinations) && !empty($destinations)) {
                            foreach ($destinations as $destination) {
                                $destination_image = get_term_meta($destination->term_id, 'destination_image', true);
                                $destination_highlight = get_term_meta($destination->term_id, 'destination_highlight', true);
                                $destination_description = get_term_meta($destination->term_id, 'destination_description', true);
                                $destination_url = get_term_link($destination);
                                $packages_count = $destination->count;
                                ?>
                                <div class="slider-slide">
                                    <div class="kingscss-destination-item">
                                        <?php if (!empty($destination_image)): ?>
                                            <div class="kingscss-destination-image">
                                                <img src="<?php echo esc_url($destination_image); ?>" 
                                                     alt="<?php echo esc_attr($destination->name); ?>"
                                                     loading="lazy"
                                                     onerror="this.style.display='none'; this.parentNode.classList.add('no-image');">
                                            </div>
                                        <?php endif; ?>
                                        <div class="kingscss-destination-content">
                                            <h3 class="kingscss-destination-name"><?php echo esc_html($destination->name); ?></h3>
                                            <?php if (!empty($destination_highlight)): ?>
                                                <p class="kingscss-destination-highlight"><?php echo esc_html($destination_highlight); ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($destination_description)): ?>
                                                <p class="kingscss-destination-description"><?php echo esc_html($destination_description); ?></p>
                                            <?php elseif (!empty($destination->description)): ?>
                                                <p class="kingscss-destination-description"><?php echo esc_html($destination->description); ?></p>
                                            <?php endif; ?>
                                            <div class="kingscss-destination-meta">
                                                <span class="kingscss-packages-count">
                                                    <?php echo sprintf(_n('%d Package', '%d Packages', $packages_count, 'kingsland-holiday'), $packages_count); ?>
                                                </span>
                                            </div>
                                            <?php if (!is_wp_error($destination_url)): ?>
                                                <a href="<?php echo esc_url($destination_url); ?>" class="kingscss-destination-link">
                                                    Explore Packages <i class="fas fa-arrow-right"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            // Fallback to current package destinations if no taxonomy destinations exist
                            $package_destinations = get_post_meta(get_the_ID(), 'destinations', true);
                            if (!empty($package_destinations) && is_array($package_destinations)) {
                                foreach ($package_destinations as $destination) {
                                    if (!empty($destination['name'])) {
                                        ?>
                                        <div class="slider-slide">
                                            <div class="kingscss-destination-item kingscss-fallback-destination">
                                                <?php if (!empty($destination['image'])): ?>
                                                    <div class="kingscss-destination-image">
                                                        <img src="<?php echo esc_url($destination['image']); ?>" 
                                                             alt="<?php echo esc_attr($destination['name']); ?>"
                                                             loading="lazy"
                                                             onerror="this.style.display='none'; this.parentNode.classList.add('no-image');">
                                                    </div>
                                                <?php endif; ?>
                                                <div class="kingscss-destination-content">
                                                    <h3 class="kingscss-destination-name"><?php echo esc_html($destination['name']); ?></h3>
                                                    <?php if (!empty($destination['destination_url'])): ?>
                                                        <a href="<?php echo esc_url($destination['destination_url']); ?>" class="kingscss-destination-link">
                                                            Explore <i class="fas fa-arrow-right"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                }
                            } else {
                                ?>
                                <div class="slider-slide">
                                    <div class="kingscss-no-destinations">
                                        <div class="kingscss-no-destinations-content">
                                            <i class="fas fa-map-marked-alt"></i>
                                            <p>No destinations available. Please contact admin to add destinations.</p>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                    
                    <!-- Mobile Slider Navigation -->
                    <div class="mobile-slider-nav">
                        <button class="slider-nav-btn prev-btn" onclick="slideDestinations('prev')">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div class="slider-dots">
                            <?php 
                            $total_destinations = 0;
                            if (!is_wp_error($destinations) && !empty($destinations)) {
                                $total_destinations = count($destinations);
                            } elseif (!empty($package_destinations) && is_array($package_destinations)) {
                                $total_destinations = count($package_destinations);
                            }
                            for ($i = 0; $i < $total_destinations; $i++) : ?>
                                <span class="dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="goToSlide(<?php echo $i; ?>)"></span>
                            <?php endfor; ?>
                        </div>
                        <button class="slider-nav-btn next-btn" onclick="slideDestinations('next')">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Desktop Destinations Grid -->
                <div class="kingscss-destination-list desktop-only">
                    <?php
                    // Use the same destination data for desktop grid
                    if (!is_wp_error($destinations) && !empty($destinations)) {
                        foreach ($destinations as $destination) {
                            $destination_image = get_term_meta($destination->term_id, 'destination_image', true);
                            $destination_highlight = get_term_meta($destination->term_id, 'destination_highlight', true);
                            $destination_description = get_term_meta($destination->term_id, 'destination_description', true);
                            $destination_url = get_term_link($destination);
                            $packages_count = $destination->count;
                            ?>
                            <div class="kingscss-destination-item">
                                <?php if (!empty($destination_image)): ?>
                                    <div class="kingscss-destination-image">
                                        <img src="<?php echo esc_url($destination_image); ?>" 
                                             alt="<?php echo esc_attr($destination->name); ?>"
                                             loading="lazy"
                                             onerror="this.style.display='none'; this.parentNode.classList.add('no-image');">
                                    </div>
                                <?php endif; ?>
                                <div class="kingscss-destination-content">
                                    <h3 class="kingscss-destination-name"><?php echo esc_html($destination->name); ?></h3>
                                    <?php if (!empty($destination_highlight)): ?>
                                        <p class="kingscss-destination-highlight"><?php echo esc_html($destination_highlight); ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($destination_description)): ?>
                                        <p class="kingscss-destination-description"><?php echo esc_html($destination_description); ?></p>
                                    <?php elseif (!empty($destination->description)): ?>
                                        <p class="kingscss-destination-description"><?php echo esc_html($destination->description); ?></p>
                                    <?php endif; ?>
                                    <div class="kingscss-destination-meta">
                                        <span class="kingscss-packages-count">
                                            <?php echo sprintf(_n('%d Package', '%d Packages', $packages_count, 'kingsland-holiday'), $packages_count); ?>
                                        </span>
                                    </div>
                                    <?php if (!is_wp_error($destination_url)): ?>
                                        <a href="<?php echo esc_url($destination_url); ?>" class="kingscss-destination-link">
                                            Explore Packages <i class="fas fa-arrow-right"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        // Fallback to current package destinations if no taxonomy destinations exist
                        $package_destinations = get_post_meta(get_the_ID(), 'destinations', true);
                        if (!empty($package_destinations) && is_array($package_destinations)) {
                            foreach ($package_destinations as $destination) {
                                if (!empty($destination['name'])) {
                                    ?>
                                    <div class="kingscss-destination-item kingscss-fallback-destination">
                                        <?php if (!empty($destination['image'])): ?>
                                            <div class="kingscss-destination-image">
                                                <img src="<?php echo esc_url($destination['image']); ?>" 
                                                     alt="<?php echo esc_attr($destination['name']); ?>"
                                                     loading="lazy"
                                                     onerror="this.style.display='none'; this.parentNode.classList.add('no-image');">
                                            </div>
                                        <?php endif; ?>
                                        <div class="kingscss-destination-content">
                                            <h3 class="kingscss-destination-name"><?php echo esc_html($destination['name']); ?></h3>
                                            <?php if (!empty($destination['destination_url'])): ?>
                                                <a href="<?php echo esc_url($destination['destination_url']); ?>" class="kingscss-destination-link">
                                                    Explore <i class="fas fa-arrow-right"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                        } else {
                            ?>
                            <div class="kingscss-no-destinations">
                                <div class="kingscss-no-destinations-content">
                                    <i class="fas fa-map-marked-alt"></i>
                                    <p>No destinations available. Please contact admin to add destinations.</p>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Add essential CSS for destinations section -->
        <style>
        .kingscss-destination-section {
            padding: 60px 0;
            background: #fff8e7 !important;
            margin: 40px 0;
        }
        
        .kingscss-destination-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .kingscss-destination-wrapper {
            text-align: center;
        }
        
        .kingscss-destination-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 50px;
            position: relative;
        }
        
        .kingscss-destination-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(135deg, #007cba, #0056b3);
            border-radius: 2px;
        }
        
        .kingscss-destination-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        /* Desktop destinations grid - always visible on desktop */
        .kingscss-destination-list.desktop-only {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)) !important;
            gap: 30px !important;
            margin-top: 40px !important;
        }
        
        .kingscss-destination-item {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .kingscss-destination-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .kingscss-destination-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
            position: relative;
        }
        
        .kingscss-destination-image.no-image {
            height: 0;
            display: none;
        }
        
        .kingscss-destination-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .kingscss-destination-item:hover .kingscss-destination-image img {
            transform: scale(1.05);
        }
        
        .kingscss-destination-content {
            padding: 25px;
            text-align: left;
        }
        
        .kingscss-destination-name {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .kingscss-destination-highlight {
            color: #007cba;
            font-weight: 500;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }
        
        .kingscss-destination-description {
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        
        .kingscss-destination-meta {
            margin-bottom: 20px;
        }
        
        .kingscss-packages-count {
            background: #e3f2fd;
            color: #1976d2;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .kingscss-destination-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #007cba;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .kingscss-destination-link:hover {
            color: #0056b3;
            gap: 12px;
        }
        
        .kingscss-destination-link i {
            transition: transform 0.3s ease;
        }
        
        .kingscss-destination-link:hover i {
            transform: translateX(3px);
        }
        
        .kingscss-no-destinations {
            grid-column: 1 / -1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 200px;
        }
        
        .kingscss-no-destinations-content {
            text-align: center;
            color: #6c757d;
        }
        
        .kingscss-no-destinations-content i {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        
        .kingscss-fallback-destination {
            border-left: 3px solid #ffc107;
        }
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .kingscss-destination-section {
                padding: 40px 0;
            }
            
            .kingscss-destination-container {
                padding: 0 15px;
            }
            
            .kingscss-destination-title {
                font-size: 2rem;
                margin-bottom: 30px;
            }
            
            .kingscss-destination-list {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .kingscss-destination-content {
                padding: 20px;
            }
            
            /* Hide desktop grid on mobile */
            .kingscss-destination-list.desktop-only {
                display: none !important;
            }
        }
        
        /* Desktop responsive - ensure grid displays properly */
        @media (min-width: 769px) {
            .kingscss-destination-list.desktop-only {
                display: grid !important;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)) !important;
                gap: 30px !important;
                margin-top: 40px !important;
            }
            
            .mobile-destinations-slider {
                display: none !important;
            }
            
                    /* Instagram desktop grid */
        .kingscss-instagram-grid.desktop-only {
            display: grid !important;
            gap: 30px !important;
            grid-template-columns: repeat(3, 1fr) !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
            padding: 0 20px !important;
        }
        
        .mobile-instagram-slider {
            display: none !important;
        }
        
        /* Enhanced Instagram grid styling for desktop */
        .kingscss-instagram-grid.desktop-only .kingscss-instagram-item {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .kingscss-instagram-grid.desktop-only .kingscss-instagram-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.15);
        }
        
        /* Instagram cards on desktop - HIDDEN */
        .kingscss-instagram-grid.desktop-only .instagram-card {
            display: none !important;
        }
        
        /* Instagram embeds on desktop - VISIBLE */
        .kingscss-instagram-grid.desktop-only .instagram-embed-container {
            margin-top: 0;
            display: block !important;
        }
        
        .kingscss-instagram-grid.desktop-only .instagram-embed-container iframe {
            width: 100% !important;
            height: 600px !important;
            border-radius: 16px;
            border: none;
        }
            
            /* Hide callback button on desktop - only show on mobile */
            #mobile-callback-btn {
                display: none !important;
            }
        }
        
        /* Overview Section - Background Color Update */
        .kingscss-overview-section {
            background: #fff8e7 !important;
        }
        </style>
    </section>

    <script>
    // Mobile Destinations Slider Functionality for Tour Package Page
    let currentSlide = 0;
    const slides = document.querySelectorAll('#mobile-destinations-slider .slider-slide');
    const dots = document.querySelectorAll('#mobile-destinations-slider .dot');
    const totalSlides = slides.length;

    // Initialize slider
    function initSlider() {
        if (slides.length > 0) {
            showSlide(currentSlide);
            updateDots();
        }
    }

    // Show specific slide
    function showSlide(index) {
        if (index >= totalSlides) {
            currentSlide = 0;
        } else if (index < 0) {
            currentSlide = totalSlides - 1;
        } else {
            currentSlide = index;
        }

        // Hide all slides
        slides.forEach((slide, i) => {
            slide.style.display = i === currentSlide ? 'block' : 'none';
        });

        updateDots();
    }

    // Navigate to next/previous slide
    function slideDestinations(direction) {
        if (direction === 'next') {
            showSlide(currentSlide + 1);
        } else {
            showSlide(currentSlide - 1);
        }
    }

    // Go to specific slide
    function goToSlide(index) {
        showSlide(index);
    }

    // Update dot indicators
    function updateDots() {
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentSlide);
        });
    }

    // Auto-play slider
    function autoPlay() {
        setInterval(() => {
            slideDestinations('next');
        }, 5000); // Change slide every 5 seconds
    }

    // Touch/swipe support for mobile
    let startX = 0;
    let endX = 0;

    function handleTouchStart(e) {
        startX = e.touches[0].clientX;
    }

    function handleTouchEnd(e) {
        endX = e.changedTouches[0].clientX;
        handleSwipe();
    }

    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = startX - endX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swipe left - next slide
                slideDestinations('next');
            } else {
                // Swipe right - previous slide
                slideDestinations('prev');
            }
        }
    }

    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        initSlider();
        autoPlay();

        // Add touch event listeners
        const sliderContainer = document.querySelector('#mobile-destinations-slider .slider-container');
        if (sliderContainer) {
            sliderContainer.addEventListener('touchstart', handleTouchStart, { passive: true });
            sliderContainer.addEventListener('touchend', handleTouchEnd, { passive: true });
        }
    });

    // Pause auto-play on hover
    const mobileSlider = document.getElementById('mobile-destinations-slider');
    if (mobileSlider) {
        mobileSlider.addEventListener('mouseenter', () => {
            // Pause auto-play logic can be added here
        });
    }
    </script>

    <!-- Floating WhatsApp Button - Visible on All Devices -->
    <div class="floating-whatsapp-btn" id="floatingWhatsAppBtn">
        <a href="#" onclick="openFloatingWhatsApp(); return false;" title="Chat on WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

          <!-- Sticky Bottom Price Bar for Mobile -->
      <div class="sticky-price-bar-mobile" id="stickyPriceBarMobile">
          <div class="price-info-mobile">
              <div class="price-label-mobile">Starts From</div>
              <div class="main-price-mobile">
                  ₹<span id="sticky-price-amount-mobile"><?php echo $package['price'] ? number_format((float)$package['price']) : '10,000'; ?></span>
              </div>
              <div class="gst-info-mobile">+5% GST</div>
          </div>
          <div class="booking-action-mobile">
              <button class="book-now-btn-mobile" onclick="scrollToBooking()">
                  <span class="btn-text-mobile">Book Now</span>
                  <span class="btn-subtext-mobile">at ₹ 5,000</span>
              </button>
          </div>
      </div>

    <?php 
    // Instagram Posts Section (before reviews)
    // Accepts post meta 'instagram_posts' (array or comma/newline separated string)
    // or fallback to option 'kingsland_instagram_posts'
    $instagram_posts_meta = get_post_meta(get_the_ID(), 'instagram_posts', true);
    $instagram_posts = array();

    if (is_array($instagram_posts_meta)) {
        $instagram_posts = $instagram_posts_meta;
    } elseif (is_string($instagram_posts_meta)) {
        $instagram_posts = preg_split('/[\r\n,]+/', trim($instagram_posts_meta));
    }

    if (empty($instagram_posts)) {
        $instagram_posts_option = get_option('kingsland_instagram_posts', '');
        if (is_array($instagram_posts_option)) {
            $instagram_posts = $instagram_posts_option;
        } elseif (is_string($instagram_posts_option)) {
            $instagram_posts = preg_split('/[\r\n,]+/', trim($instagram_posts_option));
        }
    }

    // Keep only valid-looking Instagram URLs and limit to 20
    // Be permissive to support variations like /p/, /reel/, /reels/, /tv/
    $instagram_posts = array_values(array_filter(array_map('trim', (array) $instagram_posts), function($url) {
        return !empty($url) && preg_match('#instagram\.com/#i', $url);
    }));
    $instagram_posts = array_slice(array_unique($instagram_posts), 0, 20);

    // Always render the section wrapper for debugging/visibility; hide grid if empty
    if (!empty($instagram_posts)) :
        // Load official Instagram embed script for best compatibility
        if (!wp_script_is('instagram-embed', 'enqueued')) {
            wp_enqueue_script('instagram-embed', 'https://www.instagram.com/embed.js', array(), null, true);
        }
        

    ?>
    <section class="kingscss-instagram-section" id="instagram">
        <div class="kingscss-instagram-header">
            <h2 class="kingscss-destination-title" style="margin-bottom:30px;">Instagram Images</h2>
        </div>
        
        <!-- Mobile Instagram Slider -->
        <div class="mobile-instagram-slider" id="mobile-instagram-slider">
            <div class="slider-container">
                <?php
                // Build a safe canonical Instagram URL and render STATIC preview cards (no iframes)
                if (!function_exists('kingsland_build_instagram_permalink')) {
                    function kingsland_build_instagram_permalink(string $rawUrl): string {
                        $candidateUrl = trim($rawUrl);
                        if ($candidateUrl === '') { return ''; }
                        $candidateUrl = preg_replace('#^http://#i', 'https://', $candidateUrl);
                        // Allow optional username segment before post type
                        if (preg_match('#instagram\.com/(?:[^/]+/)?(p|reel|reels|tv)/([A-Za-z0-9_-]+)#i', $candidateUrl, $m)) {
                            $type = strtolower($m[1]) === 'reels' ? 'reel' : strtolower($m[1]);
                            $code = $m[2];
                            return "https://www.instagram.com/{$type}/{$code}/";
                        }
                        $parts = wp_parse_url($candidateUrl);
                        if (empty($parts['host'])) { return ''; }
                        $scheme = isset($parts['scheme']) ? $parts['scheme'] : 'https';
                        $path = isset($parts['path']) ? $parts['path'] : '/';
                        $path = rtrim($path, '/') . '/';
                        return $scheme . '://' . $parts['host'] . $path;
                    }
                }

                if (!function_exists('kingsland_fetch_instagram_preview')) {
                    function kingsland_fetch_instagram_preview(string $permalink): array {
                        $cache_key = 'kings_ig_preview_' . md5($permalink);
                        $cached = get_transient($cache_key);
                        if (is_array($cached)) {
                            return $cached;
                        }
                        
                        // SIMPLE SOLUTION: Use professional placeholders and let Instagram embed handle the real content
                        if (preg_match('#instagram\.com\/(?:[^/]+\/)?(p|reel|tv)\/([A-Za-z0-9_-]+)\/#i', $permalink, $m)) {
                            $type = strtolower($m[1]);
                            $code = $m[2];
                            
                            // Create a professional Instagram placeholder with the post ID
                            $image = "https://via.placeholder.com/400x500/25d366/ffffff?text=📷+Instagram+Post+{$code}";
                            $title = "Instagram Post {$code}";
                            
                            $data = array(
                                'image' => esc_url_raw($image),
                                'title' => $title,
                                'permalink' => esc_url_raw($permalink),
                            );
                            
                            // Cache for longer since we're using reliable placeholders
                            set_transient($cache_key, $data, HOUR_IN_SECONDS * 24);
                            return $data;
                        }
                        
                        // Fallback for any other URLs
                        $image = "https://via.placeholder.com/400x500/25d366/ffffff?text=📷+Instagram+Post";
                        $title = "Instagram Post";
                        
                        $data = array(
                            'image' => esc_url_raw($image),
                            'title' => $title,
                            'permalink' => esc_url_raw($permalink),
                        );
                        
                        set_transient($cache_key, $data, HOUR_IN_SECONDS * 24);
                        return $data;
                    }
                }

                foreach ($instagram_posts as $ig_url) :
                    $permalink = kingsland_build_instagram_permalink($ig_url);
                    if ($permalink === '') { continue; }
                    
                    // Extract post ID for placeholder
                    if (preg_match('#instagram\.com\/(?:[^/]+\/)?(p|reel|tv)\/([A-Za-z0-9_-]+)\/#i', $permalink, $m)) {
                        $post_id = $m[2];
                    } else {
                        $post_id = 'post';
                    }
                ?>
                    <div class="slider-slide">
                        <!-- Clean Instagram Embed for Mobile - No Extra Wrappers -->
                        <div class="instagram-embed-container">
                            <iframe 
                                src="<?php echo esc_url($permalink . 'embed/'); ?>" 
                                width="400" 
                                height=620" 
                                frameborder="0" 
                                scrolling="no" 
                                allowtransparency="true"
                                style="background: #fff; border: 1px solid #e1e8ed; border-radius: 15px;"
                            ></iframe>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Mobile Slider Navigation -->
            <div class="mobile-slider-nav">
                <button class="slider-nav-btn prev-btn" onclick="slideInstagram('prev')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="slider-dots">
                    <?php 
                    $total_instagram_posts = count($instagram_posts);
                    for ($i = 0; $i < $total_instagram_posts; $i++) : ?>
                        <span class="dot <?php echo $i === 0 ? 'active' : ''; ?>" onclick="goToInstagramSlide(<?php echo $i; ?>)"></span>
                    <?php endfor; ?>
                </div>
                <button class="slider-nav-btn next-btn" onclick="slideInstagram('next')">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Desktop Instagram Grid -->
        <div class="kingscss-instagram-grid desktop-only">
            <?php
            foreach ($instagram_posts as $ig_url) :
                $permalink = kingsland_build_instagram_permalink($ig_url);
                if ($permalink === '') { continue; }
                
                // Extract post ID for placeholder
                if (preg_match('#instagram\.com\/(?:[^/]+\/)?(p|reel|tv)\/([A-Za-z0-9_-]+)\/#i', $permalink, $m)) {
                    $post_id = $m[2];
                } else {
                    $post_id = 'post';
                }
            ?>
                <div class="kingscss-instagram-item">
                    <!-- Professional Instagram Card -->
                    <div class="instagram-card">
                        <div class="instagram-header">
                            <div class="instagram-logo">
                                <i class="fab fa-instagram"></i>
                            </div>
                            <div class="instagram-info">
                                <div class="instagram-title">Instagram Post</div>
                                <div class="instagram-subtitle">Post ID: <?php echo esc_html($post_id); ?></div>
                            </div>
                        </div>
                        <div class="instagram-content">
                            <div class="instagram-placeholder">
                                <i class="fab fa-instagram"></i>
                                <span>Instagram Content Loading...</span>
                            </div>
                        </div>
                        <div class="instagram-footer">
                            <a href="<?php echo esc_url($permalink); ?>" target="_blank" rel="noopener noreferrer" class="instagram-link">
                                <i class="fas fa-external-link-alt"></i>
                                View on Instagram
                            </a>
                        </div>
                    </div>
                    
                    <!-- Instagram Embed (This will show the real content) -->
                    <div class="instagram-embed-container">
                        <iframe 
                            src="<?php echo esc_url($permalink . 'embed/'); ?>" 
                            width="400" 
                            height="500" 
                            frameborder="0" 
                            scrolling="no" 
                            allowtransparency="true"
                            style="background: #fff; border: 1px solid #e1e8ed; border-radius: 8px;"
                            onload="this.style.display='block'; this.previousElementSibling.style.display='none';"
                        ></iframe>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <style>
            .kingscss-instagram-section { padding: 20px 0; }
            .kingscss-instagram-header { max-width: 1200px; margin: 0 auto 20px; padding: 0 20px; }
            .kingscss-instagram-header h2 { text-align: center; margin: 8px 0 12px; font-weight: 700; color: #2c3e50; font-size: 2.5rem; }
            
            /* Mobile Instagram Slider - Match destination container width */
            .mobile-instagram-slider {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 15px;
            }
            
            .mobile-instagram-slider .slider-container {
                display: flex;
                gap: 20px;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding: 10px 0 10px 0;
            }
            
            /* Hide Instagram cards on mobile - show only real embeds */
            .mobile-instagram-slider .instagram-card {
                display: none !important;
            }
            
            .mobile-instagram-slider .slider-slide {
                min-width: 320px;
                scroll-snap-align: start;
            }
            
            /* Essential Instagram styling */
            .kingscss-instagram-item { 
                background: #fff; 
                border: 1px solid #e9ecef; 
                border-radius: 12px; 
                overflow: hidden; 
                box-shadow: 0 6px 16px rgba(0,0,0,0.06); 
            }
            
            .kingscss-ig-card { 
                position: relative; 
                display: block; 
                text-decoration: none; 
                color: inherit; 
                border: 1px solid #eee; 
                border-radius: 12px; 
                overflow: hidden; 
            }
            
            .kingscss-ig-media { 
                position: relative; 
                width: 100%; 
            }
            
            /* Maintain 4:5 box with contained image */
            .kingscss-ig-media::before { 
                content: ''; 
                display: block; 
                padding-top: 125%; 
                background: #fff; 
            }
            
            .kingscss-ig-img, .kingscss-ig-placeholder { 
                position: absolute; 
                inset: 0; 
                width: 100%; 
                height: 100%; 
            }
            
            .kingscss-ig-img { 
                object-fit: cover; 
                background: #fff; 
                transition: transform 0.3s ease;
            }
            
            .kingscss-ig-img:hover {
                transform: scale(1.05);
            }
            
            .kingscss-ig-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                color: #6c757d;
                font-size: 14px;
                font-weight: 500;
                text-align: center;
                padding: 20px;
            }
            
            /* New Instagram Card Styling */
            .instagram-card {
                background: #fff;
                border: 1px solid #e1e8ed;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
            }
            
            .instagram-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            }
            
            .instagram-header {
                display: flex;
                align-items: center;
                padding: 16px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
            }
            
            .instagram-logo {
                width: 40px;
                height: 40px;
                background: #fff;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-right: 12px;
            }
            
            .instagram-logo i {
                font-size: 20px;
                color: #e4405f;
            }
            
            .instagram-info {
                flex: 1;
            }
            
            .instagram-title {
                font-size: 16px;
                font-weight: 600;
                margin-bottom: 4px;
            }
            
            .instagram-subtitle {
                font-size: 12px;
                opacity: 0.9;
            }
            
            .instagram-content {
                padding: 40px 20px;
                text-align: center;
                background: #f8f9fa;
                min-height: 300px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .instagram-placeholder {
                display: flex;
                flex-direction: column;
                align-items: center;
                color: #6c757d;
            }
            
            .instagram-placeholder i {
                font-size: 48px;
                color: #e4405f;
                margin-bottom: 16px;
            }
            
            .instagram-placeholder span {
                font-size: 14px;
                font-weight: 500;
            }
            
            .instagram-footer {
                padding: 16px;
                border-top: 1px solid #e1e8ed;
                background: #fff;
            }
            
            .instagram-link {
                display: flex;
                align-items: center;
                justify-content: center;
                color: #667eea;
                text-decoration: none;
                font-weight: 600;
                font-size: 14px;
                transition: color 0.3s ease;
            }
            
            .instagram-link:hover {
                color: #764ba2;
            }
            
            .instagram-link i {
                margin-right: 8px;
            }
            
            /* Instagram Embed Container */
            .instagram-embed-container {
                margin-top: 10px;
                text-align: center;
                display: none; /* Hidden initially, shown when iframe loads */
            }
            
            .instagram-embed-container iframe {
                max-width: 100%;
                border-radius: 8px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                display: block;
            }
            
            /* Desktop: Always show embeds, hide cards */
            .kingscss-instagram-grid.desktop-only .instagram-embed-container {
                display: block !important;
                margin-top: 0;
            }
            
            /* Mobile: Clean Instagram embeds - Match destination container width */
            .mobile-instagram-slider .instagram-embed-container {
                margin: 0 0 20px 0;
                display: block !important;
                background: #fff;
                border-radius: 15px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.1);
                padding: 0;
                overflow: hidden;
                transition: all 0.3s ease;
            }
            
            .mobile-instagram-slider .instagram-embed-container:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            }
            
            .mobile-instagram-slider .instagram-embed-container iframe {
                width: 100% !important;
                height: 620px !important;
                border-radius: 15px;
                border: none;
                margin: 0;
                display: block;
            }
            
            .kingscss-ig-placeholder { 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                background: #f8f9fa; 
                color: #adb5bd; 
                font-weight: 600; 
                font-size: 14px; 
            }
            

            
            .kingscss-ig-footer { 
                display: block; 
                padding: 10px 12px; 
                border-top: 1px solid #eee; 
                font-weight: 600; 
                text-align: center; 
                background: #fff; 
            }
            
            /* Ensure official Instagram embed fits the card */
            .kingscss-instagram-item .instagram-media { 
                width: 100% !important; 
                max-width: 100% !important; 
                margin: 0 !important; 
            }
            
            .kingscss-instagram-item iframe { 
                width: 100% !important; 
                max-width: 100% !important; 
                border: 0; 
            }
            
            /* Ensure embeds scale properly */
            .instagram-media { 
                min-width: 0 !important; 
            }
        </style>
        <script>
            (function(){
                function tryProcess() {
                        if (window.instgrm && instgrm.Embeds && typeof instgrm.Embeds.process === 'function') {
                            instgrm.Embeds.process();
                        // After processing, hide fallbacks for embeds that succeeded (iframe inserted)
                        setTimeout(function(){
                            document.querySelectorAll('.kingscss-instagram-item').forEach(function(item){
                                var hasIframe = item.querySelector('iframe');
                                var fallback = item.querySelector('.kingscss-ig-fallback');
                                if (hasIframe && fallback) { fallback.style.display = 'none'; }
                            });
                        }, 1200);
                        } else {
                        setTimeout(tryProcess, 600);
                    }
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', tryProcess);
                } else {
                    tryProcess();
                }
            })();
        </script>

        <script>
        // Mobile Instagram Slider Functionality
        let currentInstagramSlide = 0;
        const instagramSlides = document.querySelectorAll('#mobile-instagram-slider .slider-slide');
        const instagramDots = document.querySelectorAll('#mobile-instagram-slider .dot');
        const totalInstagramSlides = instagramSlides.length;

        // Initialize Instagram slider
        function initInstagramSlider() {
            if (instagramSlides.length > 0) {
                showInstagramSlide(currentInstagramSlide);
                updateInstagramDots();
            }
        }

        // Show specific Instagram slide
        function showInstagramSlide(index) {
            if (index >= totalInstagramSlides) {
                currentInstagramSlide = 0;
            } else if (index < 0) {
                currentInstagramSlide = totalInstagramSlides - 1;
            } else {
                currentInstagramSlide = index;
            }

            // Hide all slides
            instagramSlides.forEach((slide, i) => {
                slide.style.display = i === currentInstagramSlide ? 'block' : 'none';
            });

            updateInstagramDots();
        }

        // Navigate to next/previous Instagram slide
        function slideInstagram(direction) {
            if (direction === 'next') {
                showInstagramSlide(currentInstagramSlide + 1);
            } else {
                showInstagramSlide(currentInstagramSlide - 1);
            }
        }

        // Go to specific Instagram slide
        function goToInstagramSlide(index) {
            showInstagramSlide(index);
        }

        // Update Instagram dot indicators
        function updateInstagramDots() {
            instagramDots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentInstagramSlide);
            });
        }

        // Auto-play Instagram slider
        function autoPlayInstagram() {
            setInterval(() => {
                slideInstagram('next');
            }, 4000); // Change slide every 4 seconds
        }

        // Touch/swipe support for Instagram slider
        let instagramStartX = 0;
        let instagramEndX = 0;

        function handleInstagramTouchStart(e) {
            instagramStartX = e.touches[0].clientX;
        }

        function handleInstagramTouchEnd(e) {
            instagramEndX = e.changedTouches[0].clientX;
            handleInstagramSwipe();
        }

        function handleInstagramSwipe() {
            const swipeThreshold = 50;
            const diff = instagramStartX - instagramEndX;

            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    // Swipe left - next slide
                    slideInstagram('next');
                } else {
                    // Swipe right - previous slide
                    slideInstagram('prev');
                }
            }
        }

        // Initialize Instagram slider when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            initInstagramSlider();
            autoPlayInstagram();

            // Add touch event listeners for Instagram slider
            const instagramSliderContainer = document.querySelector('#mobile-instagram-slider .slider-container');
            if (instagramSliderContainer) {
                instagramSliderContainer.addEventListener('touchstart', handleInstagramTouchStart, { passive: true });
                instagramSliderContainer.addEventListener('touchend', handleInstagramTouchEnd, { passive: true });
            }
        });
        </script>
    </section>
    <?php else: ?>
    <section class="kingscss-instagram-section" id="instagram" style="padding: 0 0 10px;">
        <!-- Instagram section active but no URLs configured. -->
    </section>
    <?php endif; ?>

    <!-- Google Reviews Section -->
    <section class="google-reviews">
        <h2>What Our Guests Say</h2>
        <div class="reviews-container">
            <!-- Original reviews -->
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Meera Kanneri</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "We had a fantastic experience with the Kingsland Holidays while planning our Rajasthan trip! A big
                    thanks to Rohit for considering all our requirements and arranging everything perfectly, especially
                    while traveling with elderly family members"
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Apoorv Sinha</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "Had a wonderful time in Rajasthan with Kingsland Holiday. They planned everything perfectly and
                    according to my needs - the trip covered all the places in Jodhpur, Jaisalmer and Udaipur. Special
                    mention of our cab driver Mr. Dara Singh ji who added that…"
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Jaideep singh Jatain</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "We had an amazing trip to Gujarat at Statue of Unity and all the thanks to Kingsland Holiday for
                    that. Our trip was planned by Mr. Mohit who remotely assisted us in best way possible, was always
                    available at any hour of the day and made sure of everything requirement..."
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>

            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Payal Malekar</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "I want to thank you for providing us with a wonderful travel experience with Kingsland holidays .
                    Everything was planned and organized perfectly, and we enjoyed the trip immensely. It was one of the
                    best trips we ever had!

                    Our driver Sunder Singh was very helpful throughout the journey…"
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Nitisha Chauhan</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "Had a wonderful experience with Kingsland holiday travel agency…. They have made our two dham trip
                    so comfortable that even our 6 month old baby was also enjoying d trip….. they have give every
                    minute details regarding d trip n it made me easy to carry my child…"
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>
            <!-- Duplicate reviews for smooth infinite scroll -->
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Meera Kanneri</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "We had a fantastic experience with the Kingsland Holidays while planning our Rajasthan trip! A big
                    thanks to Rohit for considering all our requirements and arranging everything perfectly, especially
                    while traveling with elderly family members."
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Apoorv Sinha</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "Had a wonderful time in Rajasthan with Kingsland Holiday. They planned everything perfectly and
                    according to my needs - the trip covered all the places in Jodhpur, Jaisalmer and Udaipur. Special
                    mention of our cab driver Mr. Dara Singh ji who added that…"
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Jaideep singh Jatain</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "We had an amazing trip to Gujarat at Statue of Unity and all the thanks to Kingsland Holiday for
                    that. Our trip was planned by Mr. Mohit who remotely assisted us in best way possible, was always
                    available at any hour of the day and made sure of everything requirement..."
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Payal Malekar</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "I want to thank you for providing us with a wonderful travel experience with Kingsland holidays .
                    Everything was planned and organized perfectly, and we enjoyed the trip immensely. It was one of the
                    best trips we ever had!

                    Our driver Sunder Singh was very helpful throughout the journey…"
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-name">Nitisha Chauhan</div>
                    <div class="review-rating">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                    </div>
                </div>
                <p class="review-text">
                    "Had a wonderful experience with Kingsland holiday travel agency…. They have made our two dham trip
                    so comfortable that even our 6 month old baby was also enjoying d trip….. they have give every
                    minute details regarding d trip n it made me easy to carry my child…"
                </p>
                <div class="review-header">
                    <div></div>
                    <img height="30" width="30"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/revision.png'); ?>"
                        alt="Google Review">
                </div>
            </div>
        </div>

    </section>

    <?php
    // Blogs Section - configurable per package (AFTER reviews)
    // Always show blog section for now
    $show_blogs_section = '1'; // Force show
    $blogs_title = get_post_meta($post_id, 'package_blogs_title', true);
    if ($blogs_title === '') { $blogs_title = 'Our Blogs'; }
    $chosen_ids = get_post_meta($post_id, 'package_selected_blog_ids', true);
    $blog_cats = get_post_meta($post_id, 'package_blog_categories', true);
    $blogs_count = intval(get_post_meta($post_id, 'package_blogs_count', true));
    if ($blogs_count <= 0) { $blogs_count = 4; }
    $view_all_url = get_post_meta($post_id, 'package_blogs_view_all', true);
    
    // Debug: Check meta values
    // echo "<!-- Debug: show_blogs_section = " . $show_blogs_section . " -->";
    // echo "<!-- Debug: blogs_title = " . $blogs_title . " -->";
    // echo "<!-- Debug: chosen_ids = " . print_r($chosen_ids, true) . " -->";
    // echo "<!-- Debug: blog_cats = " . print_r($blog_cats, true) . " -->";
    
    if ($show_blogs_section === '1') {

        // Build query: prioritize selected IDs in given order, then fill with category posts
        $primary_posts = array();
        if (is_array($chosen_ids) && !empty($chosen_ids)) {
            $primary_posts = get_posts(array(
                'post_type' => 'post',
                'post__in' => array_map('intval', $chosen_ids),
                'orderby' => 'post__in',
                'numberposts' => min($blogs_count, count($chosen_ids))
            ));
        }

        $remaining = $blogs_count - count($primary_posts);
        $secondary_posts = array();
        if ($remaining > 0) {
            $tax_query = array();
            if (is_array($blog_cats) && !empty($blog_cats)) {
                $tax_query[] = array(
                    'taxonomy' => 'category',
                    'field'    => 'term_id',
                    'terms'    => array_map('intval', $blog_cats),
                );
            }
            $exclude_ids = array_map(function($p){ return $p->ID; }, $primary_posts);
            $secondary_posts = get_posts(array(
                'post_type' => 'post',
                'posts_per_page' => $remaining,
                'post__not_in' => $exclude_ids,
                'tax_query' => !empty($tax_query) ? $tax_query : array(),
                'orderby' => 'date',
                'order' => 'DESC'
            ));
        }

        $all_blog_posts = array_merge($primary_posts, $secondary_posts);
        
        // Debug: Check if blog posts exist
        echo "<!-- Debug: Primary posts: " . count($primary_posts) . ", Secondary posts: " . count($secondary_posts) . ", Total: " . count($all_blog_posts) . " -->";
        
        // If no blog posts, create some sample ones for testing
        if (empty($all_blog_posts)) {
            // Create sample blog posts for testing
            $sample_posts = array();
            for ($i = 1; $i <= 4; $i++) {
                $sample_posts[] = (object) array(
                    'ID' => 'sample_' . $i,
                    'post_title' => 'Sample Blog Post ' . $i,
                    'post_content' => 'This is a sample blog post content for testing purposes. It will be replaced with real blog posts once they are published.',
                    'post_date' => date('Y-m-d H:i:s', strtotime('-' . $i . ' days'))
                );
            }
            $all_blog_posts = $sample_posts;
        }
        
        // Show blog section even if no posts (for testing)
        ?>
        <section class="kingscss-blogs-section" id="blogs">
            <div class="kingscss-blogs-header">
                <span class="subtitle">BLOGS</span>
                <h2>Our Blogs</h2>
            </div>
            
            <?php if (!empty($all_blog_posts)) : ?>
            <div class="kingscss-blogs-grid">
                    <?php 
                        // Featured on the LEFT (first item)
                        $featured = $all_blog_posts[0];
                        
                        // Check if this is a sample post
                        $is_sample = strpos($featured->ID, 'sample_') === 0;
                        
                        if ($is_sample) {
                            $f_thumb = '';
                            $f_link = '#';
                            $f_title = $featured->post_title;
                            $f_published = date('j M', strtotime($featured->post_date));
                            $f_read = 5;
                            $f_excerpt = $featured->post_content;
                        } else {
                            $f_thumb = get_the_post_thumbnail_url($featured->ID, 'full');
                            $f_link = get_permalink($featured->ID);
                            $f_title = get_the_title($featured->ID);
                            $f_published = get_the_date('j M', $featured->ID);
                            $f_read = max(3, intval(str_word_count(strip_tags(get_post_field('post_content', $featured->ID))) / 200) * 1);
                            $f_excerpt = wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $featured->ID)), 36, '…');
                        }
                        
                        // List on the RIGHT (next up to 3)
                        $other_posts = array_slice($all_blog_posts, 1, 3);
                    ?>
                    <div class="kingscss-blog-featured-card">
                        <div class="feat-thumb">
                            <?php if ($f_thumb): ?><img src="<?php echo esc_url($f_thumb); ?>" alt="<?php echo esc_attr($f_title); ?>" loading="lazy"><?php endif; ?>
                        </div>
                        <div class="feat-body">
                            <div class="feat-meta-row">
                                <div class="muted">Published on <?php echo esc_html($f_published); ?></div>
                                <div class="muted read"><i class="far fa-clock"></i> <?php echo esc_html($f_read); ?> minutes read</div>
                            </div>
                            <a class="feat-title" href="<?php echo esc_url($f_link); ?>"><?php echo esc_html($f_title); ?></a>
                            <?php if (!empty($f_excerpt)): ?><p class="feat-excerpt"><?php echo esc_html($f_excerpt); ?></p><?php endif; ?>
                        </div>
                    </div>
                    <div class="kingscss-blogs-list">
                        <?php foreach ($other_posts as $index => $post_obj):
                            // Check if this is a sample post
                            $is_sample = strpos($post_obj->ID, 'sample_') === 0;
                            
                            if ($is_sample) {
                                $thumb = '';
                                $permalink = '#';
                                $title = $post_obj->post_title;
                                $published = date('j M', strtotime($post_obj->post_date));
                                $read_mins = 5;
                            } else {
                                $thumb = get_the_post_thumbnail_url($post_obj->ID, 'large');
                                $permalink = get_permalink($post_obj->ID);
                                $title = get_the_title($post_obj->ID);
                                $published = get_the_date('j M', $post_obj->ID);
                                $read_mins = max(3, intval(str_word_count(strip_tags(get_post_field('post_content', $post_obj->ID))) / 200) * 1);
                            }
                            ?>
                            <a class="kingscss-blog-card compact" href="<?php echo esc_url($permalink); ?>">
                                <div class="thumb-wrap">
                                    <?php if ($thumb): ?><img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy"><?php endif; ?>
                                </div>
                                <div class="meta">
                                    <div class="muted">Published on <?php echo esc_html($published); ?></div>
                                    <div class="title"><?php echo esc_html($title); ?></div>
                                    <div class="muted read"><i class="far fa-clock"></i> <?php echo esc_html($read_mins); ?> min read</div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if (!empty($view_all_url)): ?>
                <div class="kingscss-blogs-footer"><a class="view-all" href="<?php echo esc_url($view_all_url); ?>">View All →</a></div>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <!-- No blog posts available -->
            <div class="kingscss-blogs-empty">
                <div class="empty-message">
                    <i class="fas fa-newspaper"></i>
                    <h3>No Blog Posts Available</h3>
                    <p>Blog posts will appear here once they are published. Check back soon for travel tips and stories!</p>
                </div>
            </div>
            <?php endif; ?>
        </section>
                    <style>
                .kingscss-blogs-section { 
                    padding: 18px 0 40px; 
                    background: #b3bdc7 !important; /* New background color as requested */
                }
                .kingscss-blogs-header { 
                    max-width: 1200px; 
                    margin: 0 auto 20px; 
                    text-align: center; 
                }
                .kingscss-blogs-header .subtitle { 
                    text-transform: uppercase; 
                    letter-spacing: .28em; 
                    font-size: 12px; 
                    color: #6b7280; /* Medium grey color like your screenshot */
                    display: block; 
                    margin-bottom: 10px; 
                }
                .kingscss-blogs-header h2 { 
                    font-size: 40px; 
                    margin: 0; 
                    font-weight: 800; 
                    color: #007cba; /* Medium blue color like your screenshot */
                }
                .kingscss-blogs-grid { max-width: 1200px; margin: 0 auto; display: grid; gap: 28px; grid-template-columns: 1.2fr 1fr; align-items: stretch; }
                .kingscss-blogs-list { display: grid; gap: 18px; }
                .kingscss-blog-card { position:relative; display: grid; grid-template-columns: 190px 1fr; gap: 18px; background:#fff; border:1px solid #e6eef7; border-radius: 16px; padding: 14px; text-decoration:none; color: inherit; box-shadow: 0 8px 20px rgba(2, 24, 43, 0.06); transition: transform .2s ease, box-shadow .2s ease; }
                .kingscss-blog-card::after { content:''; position:absolute; inset:0; border-radius:16px; pointer-events:none; box-shadow:0 10px 30px rgba(2,24,43,.08); opacity:0; transition:opacity .2s; }
                .kingscss-blog-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(2, 24, 43, 0.10); }
                .kingscss-blog-card .thumb-wrap { width: 100%; border-radius: 12px; overflow:hidden; background:#f3f6fb; }
                .kingscss-blog-card .thumb-wrap img { width:100%; height:100%; object-fit: cover; display:block; transform: scale(1); transition: transform .3s ease; }
                .kingscss-blog-card:hover .thumb-wrap img { transform: scale(1.03); }
                .kingscss-blog-card .meta .muted { color:#6b7280; font-size: 13px; }
                .kingscss-blog-card .meta .title { font-weight: 800; color:#0f172a; margin: 6px 0 6px; line-height:1.35; }
                .kingscss-blog-featured-card { background:#fff; border:1px solid #e6eef7; border-radius: 18px; box-shadow: 0 14px 34px rgba(2, 24, 43, 0.10); overflow:hidden; display:flex; flex-direction:column; }
                .kingscss-blog-featured-card .feat-thumb { width:100%; height:auto; }
                .kingscss-blog-featured-card .feat-thumb img { width:100%; height: 360px; object-fit: cover; display:block; }
                .kingscss-blog-featured-card .feat-body { padding: 18px 20px 20px; }
                .kingscss-blog-featured-card .feat-meta-row { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom: 12px; }
                .kingscss-blog-featured-card .feat-title { display:block; text-decoration:none; color:#0f172a; font-weight: 800; font-size: 32px; line-height:1.25; margin: 6px 0 10px; }
                .kingscss-blog-featured-card .feat-title:hover { text-decoration: underline; }
                .kingscss-blog-featured-card .feat-excerpt { color:#4b5563; font-size: 15px; line-height:1.7; margin:0; }
                .kingscss-blogs-footer { text-align: center; margin-top: 20px; }
                .kingscss-blogs-footer .view-all { display: inline-flex; align-items:center; gap:8px; padding: 12px 18px; background:#0ea5e9; color:#fff; border-radius: 28px; text-decoration:none; font-weight:700; box-shadow: 0 8px 20px rgba(14,165,233,.25); }
                .kingscss-blogs-footer .view-all:hover { background:#0284c7; }
                @media (max-width: 1024px) {
                    .kingscss-blogs-grid { grid-template-columns: 1fr; }
                    /* Featured on top for mobile/tablet */
                    .kingscss-blog-featured { order: -1; }
                }
                @media (max-width: 640px) {
                    .kingscss-blog-card { grid-template-columns: 110px 1fr; padding: 12px; gap: 12px; }
                    .kingscss-blogs-header h2 { font-size: 30px; }
                    .kingscss-blog-featured-card .feat-thumb img { height: 240px; }
                    .kingscss-blog-featured-card .feat-title { font-size: 24px; }
                }
                
                /* Empty blog state styling */
                .kingscss-blogs-empty {
                    max-width: 1200px;
                    margin: 0 auto;
                    text-align: center;
                    padding: 40px 20px;
                }
                
                .kingscss-blogs-empty .empty-message {
                    background: #fff;
                    border: 2px dashed #e5e7eb;
                    border-radius: 16px;
                    padding: 40px 20px;
                    max-width: 500px;
                    margin: 0 auto;
                }
                
                .kingscss-blogs-empty .empty-message i {
                    font-size: 48px;
                    color: #9ca3af;
                    margin-bottom: 20px;
                    display: block;
                }
                
                .kingscss-blogs-empty .empty-message h3 {
                    font-size: 24px;
                    font-weight: 700;
                    color: #374151;
                    margin: 0 0 15px 0;
                }
                
                .kingscss-blogs-empty .empty-message p {
                    color: #6b7280;
                    font-size: 16px;
                    line-height: 1.6;
                    margin: 0;
                }
                
                /* What Our Guests Say Section - Background Color */
                .google-reviews {
                    background: #fff8e7 !important;
                    padding: 40px 0;
                    width: 100% !important;
                    max-width: 100% !important;
                    margin: 0 !important;
                }
                
                .google-reviews h2 {
                    text-align: center;
                    font-size: 2.5rem;
                    font-weight: 700;
                    color: #2c3e50;
                    margin-bottom: 30px;
                }
                
                /* Reviews container - full width with proper spacing */
                .google-reviews .reviews-container {
                    max-width: 1400px !important; /* Increased container width */
                    margin: 0 auto;
                    padding: 0 20px;
                    background: #fff8e7 !important; /* Same background color */
                }
                
                /* Individual review cards */
                .google-reviews .review-card {
                    background: #ffffffff !important; /* Same background color */
                    border: 1px solid #e9ecef;
                    border-radius: 12px;
                    padding: 20px;
                    margin-bottom: 20px;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                }
            </style>
        <?php } ?>

    <!-- Full Screen Slideshow Modal -->
    <div class="kingscss-slideshow-modal" id="slideshow-modal" style="display: none;">
        <div class="kingscss-slideshow-container">
            <span class="kingscss-slideshow-close" onclick="closeSlideshow()">&times;</span>
            
            <!-- Slideshow Images -->
            <div class="kingscss-slideshow-wrapper">
                <?php 
                $slideshow_counter = 0;
                if (!empty($all_available_images)) {
                    foreach ($all_available_images as $image_url) {
                        if (!empty($image_url)): ?>
                            <div class="kingscss-slideshow-slide <?php echo $slideshow_counter === 0 ? 'active' : ''; ?>" data-slide="<?php echo $slideshow_counter; ?>">
                                <img src="<?php echo esc_url($image_url); ?>" alt="Image <?php echo $slideshow_counter + 1; ?>">
                                <div class="kingscss-slide-caption">
                                    <?php 
                                    if ($slideshow_counter === 0 && $image_url === $featured_image) {
                                        echo '<h3>Featured Image</h3>';
                                        echo '<p>' . esc_html($package['title']) . '</p>';
                                    } else {
                                        echo '<h3>Gallery Image ' . ($slideshow_counter + 1) . '</h3>';
                                        echo '<p>' . esc_html($package['location'] ?: 'Tour Package') . '</p>';
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php 
                        $slideshow_counter++;
                        endif;
                    }
                } else {
                    echo '<div class="kingscss-no-images">No images available</div>';
                }
                ?>
            </div>
            
            <!-- Navigation -->
            <?php if (!empty($all_available_images) && count($all_available_images) > 1): ?>
            <div class="kingscss-slideshow-nav">
                <button class="kingscss-slideshow-btn prev" onclick="changeSlide(-1)">❮</button>
                <button class="kingscss-slideshow-btn next" onclick="changeSlide(1)">❯</button>
            </div>
            <?php endif; ?>
            
            <!-- Slide Counter -->
            <div class="kingscss-slideshow-counter">
                <span id="current-slide">1</span> / <span id="total-slides"><?php echo count($all_available_images); ?></span>
            </div>
            <!-- Thumbnail Navigation -->
            <?php if (!empty($all_available_images) && count($all_available_images) > 1): ?>
            <div class="kingscss-slideshow-thumbs">
                <?php 
                $thumb_counter = 0;
                foreach ($all_available_images as $image_url) {
                    if (!empty($image_url)): ?>
                        <img src="<?php echo esc_url($image_url); ?>" 
                             alt="Thumbnail <?php echo $thumb_counter + 1; ?>" 
                             class="kingscss-slideshow-thumb <?php echo $thumb_counter === 0 ? 'active' : ''; ?>"
                             onclick="goToSlide(<?php echo $thumb_counter; ?>)">
                    <?php 
                    $thumb_counter++;
                    endif;
                }
                ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Package data for JavaScript
        const packageData = {
            title: "<?php echo esc_js($package['title']); ?>",
            price: <?php echo $package['price'] ? (float)$package['price'] : 10000; ?>,
            oldPrice: <?php echo $package['old_price'] ? (float)$package['old_price'] : 12000; ?>,
            location: "<?php echo esc_js($package['location']); ?>",
            duration: "<?php echo esc_js($package['duration']); ?>",
            accommodation: "<?php echo esc_js($package['accommodation']); ?>",
            phone: "<?php echo esc_js(get_option('kingsland_phone_number', '+916376983416')); ?>",
            whatsapp: "<?php echo esc_js($whatsapp_number); ?>",
            currentUrl: "<?php echo esc_js(get_permalink()); ?>",
            imageUrl: "<?php echo esc_js($featured_image); ?>"
        };

        // Update price based on adult count
        function updatePrice() {
            const adultsCount = parseInt(document.getElementById('adults-count').value);
            const basePrice = packageData.price;
            const totalPrice = basePrice * adultsCount;
            
            document.getElementById('price-amount').textContent = new Intl.NumberFormat('en-IN').format(basePrice);
            document.getElementById('total-price').innerHTML = `Total for ${adultsCount} Adult${adultsCount > 1 ? 's' : ''}: ₹${new Intl.NumberFormat('en-IN').format(totalPrice)}`;
        }

        // Call now functionality
        function callNow() {
            window.location.href = `tel:${packageData.phone}`;
        } 

        // Share package functionality
        function sharePackage() {
            const shareData = {
                title: packageData.title,
                text: `Check out this amazing ${packageData.duration} tour package to ${packageData.location} for just ₹${new Intl.NumberFormat('en-IN').format(packageData.price)}`,
                url: packageData.currentUrl
            };

            // Check if native sharing is available
            if (navigator.share) {
                navigator.share(shareData).catch(err => {
                    console.log('Error sharing:', err);
                    fallbackShare();
                });
            } else {
                fallbackShare();
            }
        }

        // Fallback share options
        function fallbackShare() {
            const shareModal = document.createElement('div');
            shareModal.className = 'share-modal';
            shareModal.innerHTML = `
                <div class="share-modal-content">
                    <h3>Share this package</h3>
                    <div class="share-options">
                        <button onclick="shareToWhatsApp()" class="share-btn whatsapp">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </button>
                        <button onclick="shareToFacebook()" class="share-btn facebook">
                            <i class="fab fa-facebook"></i> Facebook
                        </button>
                        <button onclick="shareToTwitter()" class="share-btn twitter">
                            <i class="fab fa-twitter"></i> Twitter
                        </button>
                        <button onclick="copyLink()" class="share-btn copy">
                            <i class="fas fa-copy"></i> Copy Link
                        </button>
                    </div>
                    <button onclick="closeShareModal()" class="close-share">×</button>
                </div>
            `;
            document.body.appendChild(shareModal);
        }

        // Share to WhatsApp
        function shareToWhatsApp() {
            const message = `Check out this amazing ${packageData.duration} tour package to ${packageData.location} for just ₹${new Intl.NumberFormat('en-IN').format(packageData.price)} - ${packageData.currentUrl}`;
            window.open(`https://wa.me/?text=${encodeURIComponent(message)}`, '_blank');
            closeShareModal();
        }

        // Share to Facebook
        function shareToFacebook() {
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(packageData.currentUrl)}`, '_blank');
            closeShareModal();
        }

        // Share to Twitter
        function shareToTwitter() {
            const text = `Check out this amazing ${packageData.duration} tour package to ${packageData.location} for just ₹${new Intl.NumberFormat('en-IN').format(packageData.price)}`;
            window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(packageData.currentUrl)}`, '_blank');
            closeShareModal();
        }

        // Copy link to clipboard
        function copyLink() {
            navigator.clipboard.writeText(packageData.currentUrl).then(() => {
                alert('Link copied to clipboard!');
                closeShareModal();
            }).catch(() => {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = packageData.currentUrl;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('Link copied to clipboard!');
                closeShareModal();
            });
        }

        // Close share modal
        function closeShareModal() {
            const modal = document.querySelector('.share-modal');
            if (modal) {
                modal.remove();
            }
        }

        // Toggle favorite
        function toggleFavorite() {
            const heartIcon = document.getElementById('heart-icon');
            const isFavorite = heartIcon.classList.contains('fas');
            
            if (isFavorite) {
                heartIcon.classList.remove('fas');
                heartIcon.classList.add('far');
                localStorage.removeItem(`favorite_${packageData.title}`);
                showNotification('Removed from favorites', 'info');
            } else {
                heartIcon.classList.remove('far');
                heartIcon.classList.add('fas');
                heartIcon.style.color = '#e74c3c';
                localStorage.setItem(`favorite_${packageData.title}`, 'true');
                showNotification('Added to favorites', 'success');
            }
        }

        // Show accommodation info
        function showAccommodationInfo() {
            const info = packageData.accommodation || 'Hotel accommodation included in package';
            showNotification(info, 'info');
        }

        // Show location info
        function showLocationInfo() {
            const info = `Location: ${packageData.location || 'Multiple destinations covered'}`;
            showNotification(info, 'info');
        }

        // Show guide info
        function showGuideInfo() {
            const info = 'Professional tour guide service included. Our experienced guides will enhance your travel experience with local knowledge and insights.';
            showNotification(info, 'info');
        }

        // Show meal info
        function showMealInfo() {
            const mealPlan = packageData.meal_plan || 'Meals as per itinerary';
            const info = `Meal Plan: ${mealPlan}. Please check inclusions section for detailed meal information.`;
            showNotification(info, 'info');
        }

        // Show transport info
        function showTransportInfo() {
            const transport = packageData.transportation || 'Transportation included as per itinerary';
            const info = `Transportation: ${transport}. All transfers and sightseeing transportation included.`;
            showNotification(info, 'info');
        }

        // Show sightseeing info
        function showSightseeingInfo() {
            const info = 'Comprehensive sightseeing tours included. Visit major attractions and hidden gems with our guided tours.';
            showNotification(info, 'info');
        }

        // Change hero image when thumbnail is clicked
        function changeHeroImage(imageUrl, thumbnail) {
            const heroImage = document.querySelector('.kingscss-hero-main-image');
            const allThumbs = document.querySelectorAll('.kingscss-hero-thumb');
            
            // Remove active class from all thumbnails
            allThumbs.forEach(thumb => thumb.classList.remove('active'));
            
            // Add active class to clicked thumbnail
            thumbnail.classList.add('active');
            
            // Update hero image with smooth transition
            heroImage.style.opacity = '0.5';
            setTimeout(() => {
                heroImage.src = imageUrl;
                heroImage.style.opacity = '1';
            }, 150);
        }

        // Initialize image gallery
        function initializeImageGallery() {
            const thumbnails = document.querySelectorAll('.kingscss-hero-thumb');
            
            thumbnails.forEach((thumb, index) => {
                thumb.addEventListener('click', function() {
                    const imageUrl = this.src;
                    changeHeroImage(imageUrl, this);
                });
                
                // Add keyboard navigation
                thumb.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        this.click();
                    }
                });
                
                // Add accessibility attributes
                thumb.setAttribute('tabindex', '0');
                thumb.setAttribute('role', 'button');
                thumb.setAttribute('aria-label', `View image ${index + 1}`);
            });
        }

        // Slideshow functionality
        let currentSlide = 0;
        const totalSlides = <?php echo !empty($all_available_images) ? count($all_available_images) : 0; ?>;
        
        
        function showSlide(slideIndex) {
            if (totalSlides === 0) {
                return;
            }
            
            const slides = document.querySelectorAll('.kingscss-slideshow-slide');
            const thumbs = document.querySelectorAll('.kingscss-slideshow-thumb');
            
            if (slides.length === 0) {
                return;
            }
            
            // Handle slide index boundaries
            if (slideIndex >= totalSlides) {
                currentSlide = 0;
            } else if (slideIndex < 0) {
                currentSlide = totalSlides - 1;
            } else {
                currentSlide = slideIndex;
            }
            
            // Update slides
            slides.forEach((slide, index) => {
                slide.classList.remove('active');
                if (index === currentSlide) {
                    slide.classList.add('active');
                }
            });
            
            // Update thumbnails
            thumbs.forEach((thumb, index) => {
                thumb.classList.remove('active');
                if (index === currentSlide) {
                    thumb.classList.add('active');
                }
            });
            
            // Update counter
            const currentSlideElement = document.getElementById('current-slide');
            if (currentSlideElement) {
                currentSlideElement.textContent = currentSlide + 1;
            }
            
            // Update total slides display
            const totalSlidesElement = document.getElementById('total-slides');
            if (totalSlidesElement) {
                totalSlidesElement.textContent = totalSlides;
            }
        }
        
        function changeSlide(direction) {
            showSlide(currentSlide + direction);
        }
        
        function goToSlide(index) {
            showSlide(index);
        }

        // Open slideshow modal
        function openSlideshow() {
            const modal = document.getElementById('slideshow-modal');
            if (!modal) {
                alert('Slideshow is not available');
                return;
            }
            
            if (totalSlides === 0) {
                alert('No images available for slideshow');
                return;
            }
            
            try {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
                showSlide(0); // Start from first slide
                
                // Add click outside to close
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeSlideshow();
                    }
                });
                
                // Emergency close after 5 seconds if something goes wrong
                setTimeout(() => {
                    if (modal.style.display === 'block') {
                        
                    }
                }, 1000);
                
            } catch (error) {
                closeSlideshow();
                alert('Error opening slideshow. Please try again.');
            }
        }
        
        // Close slideshow modal
        function closeSlideshow() {
            const modal = document.getElementById('slideshow-modal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Keyboard navigation for slideshow
        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('slideshow-modal');
            if (modal && modal.style.display === 'block') {
                if (e.key === 'ArrowLeft') changeSlide(-1);
                if (e.key === 'ArrowRight') changeSlide(1);
                if (e.key === 'Escape') closeSlideshow();
            }
        });
        
        // Emergency close function (double-click anywhere to force close)
        document.addEventListener('dblclick', function(e) {
            const modal = document.getElementById('slideshow-modal');
            if (modal && modal.style.display === 'block') {
                console.log('Emergency close triggered by double-click');
                closeSlideshow();
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded, initializing slideshow...');
            console.log('Total slides available:', totalSlides);
            
            // Check slideshow elements
            const modal = document.getElementById('slideshow-modal');
            const slides = document.querySelectorAll('.kingscss-slideshow-slide');
            const thumbs = document.querySelectorAll('.kingscss-slideshow-thumb');
            
            console.log('Modal found:', !!modal);
            console.log('Slides found:', slides.length);
            console.log('Thumbs found:', thumbs.length);
            
            // Check if package is in favorites
            if (localStorage.getItem(`favorite_${packageData.title}`)) {
                const heartIcon = document.getElementById('heart-icon');
                if (heartIcon) {
                    heartIcon.classList.remove('far');
                    heartIcon.classList.add('fas');
                    heartIcon.style.color = '#e74c3c';
                }
            }
            
            // Initialize price display
            updatePrice();
            
            // Ensure slideshow is properly initialized
            if (totalSlides > 0) {
                setTimeout(() => {
                    showSlide(0);
                }, 100);
            }
            
            // Add CSS animations
            // Note: CSS styles moved to holiday.css file
            
            // Initialize image gallery
            initializeImageGallery();
        });

        // Submit callback form
        function submitCallbackForm(event) {
            event.preventDefault();
            
            const form = document.getElementById('callback-form');
            const formData = new FormData(form);
            const statusDiv = document.getElementById('form-status');
            
            // Add WordPress nonce for security
            formData.append('action', 'callback_form');
            formData.append('callback_form_nonce', '<?php echo wp_create_nonce('callback_form_action'); ?>');
            formData.append('package_url', window.location.href);
            formData.append('package_title', '<?php echo esc_js($package['title']); ?>');
            
            // Show loading state
            statusDiv.innerHTML = '<div style="color: #007bff; padding: 10px; background: #f8f9fa; border-radius: 4px; text-align: center; margin-top: 10px;">Submitting...</div>';
            
            // Submit form via AJAX
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    statusDiv.innerHTML = '<div style="color: #28a745; padding: 10px; background: #d4edda; border-radius: 4px; text-align: center; margin-top: 10px;">' + data.data.message + '</div>';
                    form.reset();
                } else {
                    throw new Error(data.data.message || 'Form submission failed');
                }
            })
            .catch(error => {
                statusDiv.innerHTML = '<div style="color: #dc3545; padding: 10px; background: #f8d7da; border-radius: 4px; text-align: center; margin-top: 10px;">Error: ' + error.message + '</div>';
            });
        }
        
        // Submit mobile callback form
        function submitCallbackFormMobile(event) {
            event.preventDefault();
            
            const form = document.getElementById('callback-form-mobile');
            const formData = new FormData(form);
            const statusDiv = document.getElementById('form-status-mobile');
            
            // Add WordPress nonce for security
            formData.append('action', 'callback_form');
            formData.append('callback_form_nonce', '<?php echo wp_create_nonce('callback_form_action'); ?>');
            formData.append('package_url', window.location.href);
            formData.append('package_title', '<?php echo esc_js($package['title']); ?>');
            
            // Show loading state
            statusDiv.innerHTML = '<div style="color: #007bff; padding: 10px; background: #f8f9fa; border-radius: 4px; text-align: center; margin-top: 10px;">Submitting...</div>';
            
            // Submit form via AJAX
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    statusDiv.innerHTML = '<div style="color: #28a745; padding: 10px; background: #d4edda; border-radius: 4px; text-align: center; margin-top: 10px;">' + data.data.message + '</div>';
                    form.reset();
                } else {
                    throw new Error(data.data.message || 'Form submission failed');
                }
            })
            .catch(error => {
                statusDiv.innerHTML = '<div style="color: #dc3545; padding: 10px; background: #f8d7da; border-radius: 4px; text-align: center; margin-top: 10px;">Error: ' + error.message + '</div>';
            });
        }

        // Callback Modal Functions - Moved to wp_head to avoid timing issues
        
        // Close modal when clicking outside
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('callbackModal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeCallbackModal();
                    }
                });
            }
        });

        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.textContent = message;
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#17a2b8'};
                color: white;
                padding: 12px 20px;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10000;
                animation: slideInRight 0.3s ease;
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Add CSS for notification animations
        if (!document.getElementById('notification-styles')) {
            const style = document.createElement('style');
            style.id = 'notification-styles';
            style.textContent = `
                @keyframes slideInRight {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOutRight {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
        }
    </script>


    <!-- Contact Form Modal -->
    <div class="fromM">
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <!-- Contact form content here -->
        </div>
    </div>

    <script>
        // Accordion functionality for itinerary
        function toggleItineraryDay(dayIndex) {
            const content = document.getElementById('day-content-' + dayIndex);
            const toggle = document.querySelector('[data-day="' + dayIndex + '"] .kingscss-day-toggle');
            
            if (content.style.display === 'none' || content.style.display === '') {
                content.style.display = 'block';
                content.classList.add('active');
                toggle.classList.add('active');
            } else {
                content.style.display = 'none';
                content.classList.remove('active');
                toggle.classList.remove('active');
            }
        }

        // Initialize first day as open
        document.addEventListener('DOMContentLoaded', function() {
            const firstContent = document.getElementById('day-content-0');
            const firstToggle = document.querySelector('[data-day="0"] .kingscss-day-toggle');
            
            if (firstContent) {
                firstContent.style.display = 'block';
                firstContent.classList.add('active');
                if (firstToggle) {
                    firstToggle.classList.add('active');
                }
            }
        });

        // FAQ Toggle Function
        function toggleFaq(element) {
            const faqItem = element.closest('.kingscss-faq-item');
            const answer = faqItem.querySelector('.kingscss-faq-answer');
            const arrow = element.querySelector('.arrow i');
            
            // Toggle active class on question
            element.classList.toggle('active');
            
            // Toggle active class on answer
            if (answer.classList.contains('active')) {
                answer.classList.remove('active');
                arrow.style.transform = 'rotate(0deg)';
            } else {
                answer.classList.add('active');
                arrow.style.transform = 'rotate(180deg)';
            }
        }

        function toggleContent() {
            const shortContent = document.querySelector('.short-content');
            const fullContent = document.querySelector('.full-content');
            const btn = document.getElementById('read-more-btn');
            const btnText = document.getElementById('btn-text');
            const btnIcon = document.getElementById('btn-icon');
            
            if (fullContent && fullContent.style.display === 'none') {
                // Show full content
                shortContent.style.display = 'none';
                fullContent.style.display = 'block';
                btnText.textContent = 'Read Less';
                btnIcon.style.transform = 'rotate(180deg)';
                btn.classList.add('expanded');
                
                // Smooth scroll to content
                setTimeout(() => {
                    fullContent.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                }, 100);
            } else if (fullContent) {
                // Show short content
                shortContent.style.display = 'block';
                fullContent.style.display = 'none';
                btnText.textContent = 'Read More';
                btnIcon.style.transform = 'rotate(0deg)';
                btn.classList.remove('expanded');
            }
        }
        
        // Mobile overview content toggle function
        function toggleContentMobile() {
            const shortContent = document.querySelector('.short-content-mobile');
            const fullContent = document.querySelector('.full-content-mobile');
            const btn = document.getElementById('read-more-btn-mobile');
            const btnText = document.getElementById('btn-text-mobile');
            const btnIcon = document.getElementById('btn-icon-mobile');
            
            if (fullContent && fullContent.style.display === 'none') {
                // Show full content
                shortContent.style.display = 'none';
                fullContent.style.display = 'block';
                btnText.textContent = 'Read Less';
                btnIcon.style.transform = 'rotate(180deg)';
                btn.classList.add('expanded');
                
                // Smooth scroll to content
                setTimeout(() => {
                    fullContent.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                }, 100);
            } else if (fullContent) {
                // Show short content
                shortContent.style.display = 'block';
                fullContent.style.display = 'none';
                btnText.textContent = 'Read More';
                btnIcon.style.transform = 'rotate(0deg)';
                btn.classList.remove('expanded');
            }
        }

        // Enhanced Gallery Functions for Multi-Image System
        function openFullGallery() {
            const galleryContainer = document.querySelector('.kingsland-gallery-container');
            if (galleryContainer) {
                // Use existing gallery lightbox functionality
                const firstImage = galleryContainer.querySelector('.gallery-thumbnail');
                if (firstImage) {
                    firstImage.click(); // Trigger lightbox
                }
            }
        }

        function toggleFavorite() {
            const heartIcon = document.getElementById('heart-icon');
            const packageId = <?php echo $post_id; ?>;
            
            if (heartIcon.classList.contains('fas')) {
                // Remove from favorites
                heartIcon.classList.remove('fas');
                heartIcon.classList.add('far');
                showNotification('Removed from favorites', 'info');
                
                // AJAX call to remove from favorites (if implemented)
                // addToFavorites(packageId, false);
            } else {
                // Add to favorites
                heartIcon.classList.remove('far');
                heartIcon.classList.add('fas');
                showNotification('Added to favorites!', 'success');
                
                // AJAX call to add to favorites (if implemented)
                // addToFavorites(packageId, true);
            }
        }

        function sharePackage() {
            if (navigator.share) {
                // Use native sharing API if available
                navigator.share({
                    title: '<?php echo esc_js(get_the_title()); ?>',
                    text: 'Check out this amazing tour package!',
                    url: window.location.href
                }).catch(err => console.log('Error sharing:', err));
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(window.location.href).then(() => {
                    showNotification('Package link copied to clipboard!', 'success');
                }).catch(() => {
                    // Fallback for older browsers
                    const tempInput = document.createElement('input');
                    tempInput.value = window.location.href;
                    document.body.appendChild(tempInput);
                    tempInput.select();
                    document.execCommand('copy');
                    document.body.removeChild(tempInput);
                    showNotification('Package link copied to clipboard!', 'success');
                });
            }
        }

        // Enhanced notification system
        function showNotification(message, type = 'info') {
            // Remove existing notifications
            const existingNotifications = document.querySelectorAll('.gallery-notification');
            existingNotifications.forEach(notification => notification.remove());
            
            const notification = document.createElement('div');
            notification.className = `gallery-notification notification-${type}`;
            notification.innerHTML = `
                <div class="notification-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            // Add styles
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#17a2b8'};
                color: white;
                padding: 12px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10000;
                transform: translateX(100%);
                transition: transform 0.3s ease;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                font-size: 14px;
                max-width: 300px;
            `;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Initialize enhanced gallery features on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Add gallery enhancement styles
            const galleryStyles = document.createElement('style');
            galleryStyles.textContent = `
                .hero-fallback-image {
                    width: 100%;
                    height: 400px;
                    border-radius: 12px;
                    overflow: hidden;
                    position: relative;
                }
                
                .hero-fallback-image img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    cursor: pointer;
                    transition: transform 0.3s ease;
                }
                
                .hero-fallback-image img:hover {
                    transform: scale(1.02);
                }
                
                .gallery-count {
                    font-size: 12px;
                    margin-left: 4px;
                    background: rgba(255,255,255,0.2);
                    padding: 2px 6px;
                    border-radius: 10px;
                }
                
                .kingscss-gallery-btn {
                    position: relative;
                }
                
                .notification-content {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }
            `;
            document.head.appendChild(galleryStyles);
            
            // Check if enhanced gallery is present and initialize
            const galleryContainer = document.querySelector('.kingsland-gallery-container');
            if (galleryContainer) {
                console.log('Enhanced gallery system initialized');
            } else {
                console.log('Using fallback image display');
            }
        });

        // =============================================
        // ENHANCED STICKY TAB NAVIGATION FUNCTIONALITY
        // =============================================
        
        // Initialize sticky header behavior immediately
        const stickyContainer = document.querySelector('.kingscss-mob-tab-sticky');
        const tabContainer = document.querySelector('.kingscss-mobile-tabs');
        
        // Show/hide sticky navigation based on screen size
        function initializeStickyTabs() {
            if (stickyContainer) {
                if (window.innerWidth <= 768) {
                    stickyContainer.style.display = 'block';
                    // Ensure proper positioning after header
                    const header = document.querySelector('.modern-header, header');
                    if (header) {
                        const headerHeight = header.offsetHeight;
                        stickyContainer.style.top = headerHeight + 'px';
                    }
                } else {
                    stickyContainer.style.display = 'none';
                }
            }
        }
        
        // Initialize on load and resize
        initializeStickyTabs();
        window.addEventListener('resize', initializeStickyTabs);
        
        // Function to update active tab with enhanced scrolling
        function updateActiveTab(activeId) {
            // Remove active class from all tabs
            document.querySelectorAll('.kingscss-tab-item').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Add active class to corresponding tab
            const activeTab = document.querySelector(`.kingscss-tab-item[href="#${activeId}"]`);
            if (activeTab) {
                activeTab.classList.add('active');
                
                // Scroll tab into view if needed (for horizontal scrolling)
                if (tabContainer) {
                    setTimeout(() => {
                        activeTab.scrollIntoView({
                            behavior: 'smooth',
                            block: 'nearest',
                            inline: 'center'
                        });
                    }, 100);
                }
            }
        }
        
        // Smooth scroll for tab links with improved offset calculation
        document.querySelectorAll('.kingscss-tab-item').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href').substring(1);
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    // Calculate dynamic offset based on header + sticky tabs height
                    const headerHeight = window.innerWidth <= 768 ? 70 : 80; // Mobile vs Desktop header
                    const stickyHeight = stickyContainer ? stickyContainer.offsetHeight : 60;
                    const totalOffset = headerHeight + stickyHeight + 20; // Extra 20px padding
                    const offsetTop = targetSection.offsetTop - totalOffset;
                    
                    window.scrollTo({
                        top: Math.max(0, offsetTop),
                        behavior: 'smooth'
                    });
                    
                    // Update active tab immediately for better UX
                    updateActiveTab(targetId);
                }
            });
        });
        
        // Enhanced Intersection Observer for automatic tab highlighting
        const observerOptions = {
            root: null,
            rootMargin: '-150px 0px -60% 0px', // Account for header + sticky tabs height
            threshold: [0.1, 0.3, 0.5]
        };
        
        const sectionObserver = new IntersectionObserver((entries) => {
            // Find the most visible section to avoid flicker
            let mostVisible = null;
            let maxRatio = 0;
            
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.intersectionRatio > maxRatio) {
                    maxRatio = entry.intersectionRatio;
                    mostVisible = entry.target;
                }
            });
            
            if (mostVisible) {
                updateActiveTab(mostVisible.id);
            }
        }, observerOptions);
        
        // Observe all sections
        const sections = ['overview', 'itinerary', 'hotels', 'inclusions', 'policies', 'faq'];
        sections.forEach(sectionId => {
            const section = document.getElementById(sectionId);
            if (section) {
                sectionObserver.observe(section);
            }
        });
        
        // Enhanced sticky header scroll behavior
        let lastScrollY = window.scrollY;
        let scrollTimer = null;
        
        if (stickyContainer) {
            window.addEventListener('scroll', () => {
                const currentScrollY = window.scrollY;
                
                // Clear previous timer for performance
                if (scrollTimer) {
                    clearTimeout(scrollTimer);
                }
                
                // Add scrolled class for enhanced styling
                if (currentScrollY > 50) {
                    stickyContainer.classList.add('scrolled');
                } else {
                    stickyContainer.classList.remove('scrolled');
                }
                
                // Debounced scroll end detection
                scrollTimer = setTimeout(() => {
                    lastScrollY = currentScrollY;
                }, 100);
            });
        }
        
        // Enhanced touch and mouse support for tab scrolling
        if (tabContainer) {
            let isDown = false;
            let startX;
            let scrollLeft;
            let hasMoved = false;
            
            // Mouse events
            tabContainer.addEventListener('mousedown', (e) => {
                isDown = true;
                hasMoved = false;
                startX = e.pageX - tabContainer.offsetLeft;
                scrollLeft = tabContainer.scrollLeft;
                tabContainer.style.cursor = 'grabbing';
                tabContainer.style.userSelect = 'none';
            });
            
            tabContainer.addEventListener('mouseleave', () => {
                isDown = false;
                tabContainer.style.cursor = 'grab';
                tabContainer.style.userSelect = 'auto';
            });
            
            tabContainer.addEventListener('mouseup', () => {
                isDown = false;
                tabContainer.style.cursor = 'grab';
                tabContainer.style.userSelect = 'auto';
            });
            
            tabContainer.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                hasMoved = true;
                const x = e.pageX - tabContainer.offsetLeft;
                const walk = (x - startX) * 2;
                tabContainer.scrollLeft = scrollLeft - walk;
            });
            
            // Prevent click events when dragging
            tabContainer.addEventListener('click', (e) => {
                if (hasMoved) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            }, true);
            
            // Touch events for mobile with improved handling
            let touchStartX = 0;
            let touchScrollLeft = 0;
            
            tabContainer.addEventListener('touchstart', (e) => {
                touchStartX = e.touches[0].clientX;
                touchScrollLeft = tabContainer.scrollLeft;
            }, { passive: true });
            
            tabContainer.addEventListener('touchmove', (e) => {
                if (!touchStartX) return;
                const touchX = e.touches[0].clientX;
                const diff = touchStartX - touchX;
                tabContainer.scrollLeft = touchScrollLeft + diff;
            }, { passive: true });
            
            tabContainer.addEventListener('touchend', () => {
                touchStartX = 0;
                touchScrollLeft = 0;
            }, { passive: true });
        }
    </script>

    <?php 
    } // End while loop
} // End if have_posts()
get_footer(); ?>
