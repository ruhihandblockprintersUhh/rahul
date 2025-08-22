<?php
/**
 * Template for displaying individual destinations
 */

// Debug: Add HTML comment to identify template
echo '<!-- LOADING TEMPLATE: taxonomy-destination.php -->';

// URGENT DEBUG: Show template loading confirmation
if (WP_DEBUG) {
    echo '<div style="background: #ff6b35; color: white; padding: 10px; margin: 10px; border-radius: 5px; position: fixed; top: 0; left: 0; z-index: 9999; font-size: 12px;">';
    echo '🔥 TEMPLATE LOADED: taxonomy-destination.php | ' . date('H:i:s');
    echo '</div>';
}

get_header();

// Get destination term data
$destination_term = get_queried_object();
$destination_id = $destination_term->term_id;

// Get custom fields
$destination_description = get_term_meta($destination_id, 'destination_description', true);
$destination_highlights = get_term_meta($destination_id, 'destination_highlights', true);
$best_time_to_visit = get_term_meta($destination_id, 'best_time_to_visit', true);
$how_to_reach = get_term_meta($destination_id, 'how_to_reach', true);
$local_attractions = get_term_meta($destination_id, 'local_attractions', true);
$travel_tips = get_term_meta($destination_id, 'travel_tips', true);
$destination_image = get_term_meta($destination_id, 'destination_image', true);
$destination_highlight = get_term_meta($destination_id, 'destination_highlight', true);
$custom_content = get_term_meta($destination_id, 'destination_custom_content', true);
$custom_content_position = get_term_meta($destination_id, 'custom_content_position', true);

// Fallback image if none set
if (empty($destination_image)) {
    $destination_image = 'https://images.unsplash.com/photo-1587474260584-136574528ed5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80';
}

// Set default position if none selected
if (empty($custom_content_position)) {
    $custom_content_position = 'after_description';
}
?>

<div class="destination-single-page">
    <!-- Hero Section -->
    <section class="destination-hero" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('<?php echo esc_url($destination_image); ?>');">
        <?php if (WP_DEBUG): ?>
        <div style="position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.9); padding: 10px; border-radius: 5px; font-size: 12px; z-index: 999;">
            🎯 HERO SECTION LOADED<br>
            Term: <?php echo $destination_term->name; ?><br>
            ID: <?php echo $destination_id; ?><br>
            Image: <?php echo !empty($destination_image) ? '✅' : '❌'; ?><br>
            Highlight: <?php echo !empty($destination_highlight) ? '✅' : '❌'; ?>
        </div>
        <?php endif; ?>
        <div class="hero-overlay">
            <div class="container">
                <div class="hero-content">
                    <h1 class="destination-title"><?php echo esc_html($destination_term->name); ?></h1>
                    <?php if ($destination_highlight) : ?>
                        <p class="destination-subtitle"><?php echo esc_html($destination_highlight); ?></p>
                    <?php else : ?>
                        <p class="destination-subtitle">Discover Amazing Experiences</p>
                    <?php endif; ?>
                </div>
                <div class="destination-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $destination_term->count; ?>+</span>
                        <span class="stat-label">TOUR PACKAGES</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">4.8★</span>
                        <span class="stat-label">RATING</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">HAPPY TRAVELERS</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="main-content-container">
        <div class="container">

            
            <!-- Custom Content Section -->
            <?php 
            // Debug information (remove this in production)
            if (WP_DEBUG) {
                echo '<!-- DEBUG: Destination ID: ' . $destination_id . ' -->';
                echo '<!-- DEBUG: Custom Content: ' . (empty($custom_content) ? 'EMPTY' : 'FOUND (' . strlen($custom_content) . ' chars)') . ' -->';
            }
            
            if ($custom_content) : 
                // Count words in the content
                $word_count = str_word_count(strip_tags($custom_content));
                $show_read_more = $word_count > 50;
                
                // Get first 50 words for preview
                $preview_content = '';
                $full_content = '';
                
                if ($show_read_more) {
                    // Split content into words and get first 50
                    $words = str_word_count(strip_tags($custom_content), 1);
                    $preview_words = array_slice($words, 0, 50);
                    $preview_content = implode(' ', $preview_words) . '...';
                    $full_content = $custom_content;
                } else {
                    $preview_content = $custom_content;
                    $full_content = $custom_content;
                }
                
                // Debug information (remove this in production)
                if (WP_DEBUG) {
                    echo '<!-- DEBUG: Word Count: ' . $word_count . ' -->';
                    echo '<!-- DEBUG: Show Read More: ' . ($show_read_more ? 'YES' : 'NO') . ' -->';
                }
            ?>
            <div class="custom-content-section">
                <div class="custom-content-wrapper">
                    <div class="custom-content-text">
                        <div class="content-preview">
                            <?php echo wp_kses_post($preview_content); ?>
                        </div>
                        <?php if ($show_read_more) : ?>
                        <div class="content-full" style="display: none;">
                            <?php echo wp_kses_post($full_content); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($show_read_more) : ?>
                    <div class="custom-content-actions" style="display: flex; justify-content: flex-end; width: 100%; margin-top: 1.2rem;">
                        <button class="read-more-btn" onclick="toggleCustomContent()">
                            <span class="read-more-text"><?php _e('Read More', 'kingsland-holiday'); ?></span>
                            <span class="read-less-text" style="display: none;"><?php _e('Read Less', 'kingsland-holiday'); ?></span>
                            <i class="fas fa-chevron-down read-more-icon"></i>
                            <i class="fas fa-chevron-up read-less-icon" style="display: none;"></i>
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php else : ?>
            <div class="custom-content-section">
                <div class="custom-content-wrapper">
                    <div class="custom-content-text">
                        <p><em>No custom content has been added for this destination yet. Admins can add content in the destination settings.</em></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Advanced Package Filter Section -->
            <?php
            // Get filter settings for this destination
            $filter_settings = get_term_meta($destination_id, 'filter_settings', true);
            if (!is_array($filter_settings)) {
                $filter_settings = array(
                    'enable_price_filter' => true,
                    'enable_duration_filter' => true,
                    'custom_price_ranges' => '',
                    'custom_duration_ranges' => '',
                    'custom_sort_options' => ''
                );
            }
            
            // Parse custom options
            $custom_price_ranges = array();
            $custom_duration_ranges = array();
            $custom_sort_options = array();
            
            if (!empty($filter_settings['custom_price_ranges'])) {
                $lines = explode("\n", trim($filter_settings['custom_price_ranges']));
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!empty($line) && strpos($line, '|') !== false) {
                        list($value, $label) = explode('|', $line, 2);
                        $custom_price_ranges[trim($value)] = trim($label);
                    }
                }
            }
            
            if (!empty($filter_settings['custom_duration_ranges'])) {
                $lines = explode("\n", trim($filter_settings['custom_duration_ranges']));
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!empty($line) && strpos($line, '|') !== false) {
                        list($value, $label) = explode('|', $line, 2);
                        $custom_duration_ranges[trim($value)] = trim($label);
                    }
                }
            }
            
            if (!empty($filter_settings['custom_sort_options'])) {
                $lines = explode("\n", trim($filter_settings['custom_sort_options']));
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!empty($line) && strpos($line, '|') !== false) {
                        list($value, $label) = explode('|', $line, 2);
                        $custom_sort_options[trim($value)] = trim($label);
                    }
                }
            }
            
            // Default options
            $default_price_ranges = array(
                '0-5000' => 'Under ₹5,000',
                '5000-15000' => '₹5,000 - ₹15,000',
                '15000-30000' => '₹15,000 - ₹30,000',
                '30000-50000' => '₹30,000 - ₹50,000',
                '50000+' => 'Above ₹50,000'
            );
            
            $default_duration_ranges = array(
                '1-3' => '1-3 Days',
                '4-7' => '4-7 Days',
                '8-14' => '8-14 Days',
                '15+' => '15+ Days'
            );
            
            $default_sort_options = array(
                'newest' => 'Newest First',
                'price-low' => 'Price: Low to High',
                'price-high' => 'Price: High to Low',
                'duration' => 'Duration',
                'rating' => 'Rating'
            );
            
            // Use custom or default options
            $price_ranges = !empty($custom_price_ranges) ? $custom_price_ranges : $default_price_ranges;
            $duration_ranges = !empty($custom_duration_ranges) ? $custom_duration_ranges : $default_duration_ranges;
            $sort_options = !empty($custom_sort_options) ? $custom_sort_options : $default_sort_options;
            
            // Check if any filters are enabled
            $show_filters = !empty($filter_settings['enable_price_filter']) || 
                           !empty($filter_settings['enable_duration_filter']);
            
            if ($show_filters): 
            
            // Get actual price range from packages in this destination
            $price_query = new WP_Query(array(
                'post_type' => 'tour_package',
                'posts_per_page' => -1,
                'post_status' => 'publish',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'destination',
                        'field' => 'term_id',
                        'terms' => $destination_id
                    )
                ),
                'meta_query' => array(
                    'relation' => 'OR',
                    array(
                        'key' => 'price',
                        'compare' => 'EXISTS'
                    ),
                    array(
                        'key' => 'package_price',
                        'compare' => 'EXISTS'
                    )
                ),
                'fields' => 'ids'
            ));
            
            $min_price = 0;
            $max_price = 100000;
            $prices = array();
            
            if ($price_query->have_posts()) {
                foreach ($price_query->posts as $package_id) {
                    $price = get_post_meta($package_id, 'price', true);
                    if (!$price) {
                        $price = get_post_meta($package_id, 'package_price', true);
                    }
                    
                    if ($price && is_numeric($price)) {
                        $prices[] = intval($price);
                    }
                }
                
                if (!empty($prices)) {
                    $min_price = min($prices);
                    $max_price = max($prices);
                    
                    // Round to nice numbers
                    $min_price = floor($min_price / 1000) * 1000;
                    $max_price = ceil($max_price / 1000) * 1000;
                }
            }
            wp_reset_postdata();
            
            // Get actual duration range from packages in this destination
            $duration_query = new WP_Query(array(
                'post_type' => 'tour_package',
                'posts_per_page' => -1,
                'post_status' => 'publish',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'destination',
                        'field' => 'term_id',
                        'terms' => $destination_id
                    )
                ),
                'meta_query' => array(
                    'relation' => 'OR',
                    array(
                        'key' => 'duration',
                        'compare' => 'EXISTS'
                    ),
                    array(
                        'key' => 'package_duration',
                        'compare' => 'EXISTS'
                    )
                ),
                'fields' => 'ids'
            ));
            
            $min_duration = 1;
            $max_duration = 30;
            $durations = array();
            
            if ($duration_query->have_posts()) {
                foreach ($duration_query->posts as $package_id) {
                    $duration = get_post_meta($package_id, 'duration', true);
                    if (!$duration) {
                        $duration = get_post_meta($package_id, 'package_duration', true);
                    }
                    
                    if ($duration) {
                        // Extract numeric value from duration (handle "5 Days", "10 Day", etc.)
                        $numeric_duration = 0;
                        if (is_numeric($duration)) {
                            $numeric_duration = intval($duration);
                        } else {
                            preg_match('/(\d+)/', $duration, $matches);
                            if (!empty($matches[1])) {
                                $numeric_duration = intval($matches[1]);
                            }
                        }
                        
                        if ($numeric_duration > 0) {
                            $durations[] = $numeric_duration;
                        }
                    }
                }
                
                if (!empty($durations)) {
                    $min_duration = min($durations);
                    $max_duration = max($durations);
                    
                    // Ensure reasonable bounds
                    $min_duration = max(1, $min_duration);
                    $max_duration = min(365, $max_duration);
                }
            }
            wp_reset_postdata();
            
            // Get current filter values
            $current_min = isset($_GET['min_price']) ? intval($_GET['min_price']) : $min_price;
            $current_max = isset($_GET['max_price']) ? intval($_GET['max_price']) : $max_price;
            $current_min_duration = isset($_GET['min_duration']) ? intval($_GET['min_duration']) : $min_duration;
            $current_max_duration = isset($_GET['max_duration']) ? intval($_GET['max_duration']) : $max_duration;
            $sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'newest';
            ?>
            <section class="package-filter-section">
                <div class="filter-container">
                    <form id="package-filter-form" class="package-filter-form" method="get">
                        <div class="filter-row">
                            <?php if (!empty($filter_settings['enable_price_filter']) && !empty($prices)): ?>
                            <div class="filter-group price-slider-group">
                                <label class="filter-label"><?php _e('Price Range', 'kingsland-holiday'); ?></label>
                                <div class="price-slider-container">
                                    <div class="price-range-slider">
                                        <input type="range" id="min-price" name="min_price" min="<?php echo $min_price; ?>" max="<?php echo $max_price; ?>" value="<?php echo $current_min; ?>" class="range-slider min-slider">
                                        <input type="range" id="max-price" name="max_price" min="<?php echo $min_price; ?>" max="<?php echo $max_price; ?>" value="<?php echo $current_max; ?>" class="range-slider max-slider">
                                    </div>
                                    <div class="price-display">
                                        <span class="price-value">₹<span id="min-price-display"><?php echo number_format($current_min); ?></span></span>
                                        <span class="price-separator">-</span>
                                        <span class="price-value">₹<span id="max-price-display"><?php echo number_format($current_max); ?></span></span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($filter_settings['enable_duration_filter']) && !empty($durations)): ?>
                            <div class="filter-group duration-slider-group">
                                <label class="filter-label"><?php _e('Duration (Days)', 'kingsland-holiday'); ?></label>
                                <div class="duration-slider-container">
                                    <div class="duration-range-slider">
                                        <input type="range" id="min-duration" name="min_duration" min="<?php echo $min_duration; ?>" max="<?php echo $max_duration; ?>" value="<?php echo $current_min_duration; ?>" class="range-slider min-duration-slider">
                                        <input type="range" id="max-duration" name="max_duration" min="<?php echo $min_duration; ?>" max="<?php echo $max_duration; ?>" value="<?php echo $current_max_duration; ?>" class="range-slider max-duration-slider">
                                    </div>
                                    <div class="duration-display">
                                        <span class="duration-value"><span id="min-duration-display"><?php echo $current_min_duration; ?></span> day<?php echo $current_min_duration != 1 ? 's' : ''; ?></span>
                                        <span class="duration-separator">-</span>
                                        <span class="duration-value"><span id="max-duration-display"><?php echo $current_max_duration; ?></span> day<?php echo $current_max_duration != 1 ? 's' : ''; ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </section>
            
            <script>
            // Enhanced filter functionality
            document.addEventListener('DOMContentLoaded', function() {
                const filterForm = document.getElementById('package-filter-form');
                const packagesGrid = document.querySelector('.packages-grid');
                
                // Price slider functionality
                const minSlider = document.getElementById('min-price');
                const maxSlider = document.getElementById('max-price');
                const minDisplay = document.getElementById('min-price-display');
                const maxDisplay = document.getElementById('max-price-display');
                
                // Duration slider functionality
                const minDurationSlider = document.getElementById('min-duration');
                const maxDurationSlider = document.getElementById('max-duration');
                const minDurationDisplay = document.getElementById('min-duration-display');
                const maxDurationDisplay = document.getElementById('max-duration-display');
                
                if (minSlider && maxSlider) {
                    function updateSliders() {
                        const minVal = parseInt(minSlider.value);
                        const maxVal = parseInt(maxSlider.value);
                        
                        // Ensure min doesn't exceed max
                        if (minVal >= maxVal) {
                            minSlider.value = maxVal - 1000;
                        }
                        
                        // Ensure max doesn't go below min
                        if (maxVal <= minVal) {
                            maxSlider.value = minVal + 1000;
                        }
                        
                        // Update displays
                        minDisplay.textContent = parseInt(minSlider.value).toLocaleString();
                        maxDisplay.textContent = parseInt(maxSlider.value).toLocaleString();
                        
                        // Update track fill
                        const minPercent = ((minSlider.value - minSlider.min) / (minSlider.max - minSlider.min)) * 100;
                        const maxPercent = ((maxSlider.value - minSlider.min) / (minSlider.max - minSlider.min)) * 100;
                        
                        const sliderContainer = document.querySelector('.price-range-slider');
                        if (sliderContainer) {
                            sliderContainer.style.setProperty('--track-fill-start', minPercent + '%');
                            sliderContainer.style.setProperty('--track-fill-end', maxPercent + '%');
                        }
                    }
                    
                    minSlider.addEventListener('input', updateSliders);
                    maxSlider.addEventListener('input', updateSliders);
                    
                    // Submit form when slider changes (with debounce)
                    let sliderTimeout;
                    function submitFormDelayed() {
                        clearTimeout(sliderTimeout);
                        sliderTimeout = setTimeout(() => {
                            filterForm.submit();
                        }, 800); // Wait 800ms after user stops sliding
                    }
                    
                    minSlider.addEventListener('input', submitFormDelayed);
                    maxSlider.addEventListener('input', submitFormDelayed);
                    
                    // Initial update
                    updateSliders();
                }
                
                if (minDurationSlider && maxDurationSlider) {
                    function updateDurationSliders() {
                        const minVal = parseInt(minDurationSlider.value);
                        const maxVal = parseInt(maxDurationSlider.value);
                        
                        // Ensure min doesn't exceed max
                        if (minVal >= maxVal) {
                            minDurationSlider.value = maxVal - 1;
                        }
                        
                        // Ensure max doesn't go below min
                        if (maxVal <= minVal) {
                            maxDurationSlider.value = minVal + 1;
                        }
                        
                        // Update displays with proper pluralization
                        const currentMin = parseInt(minDurationSlider.value);
                        const currentMax = parseInt(maxDurationSlider.value);
                        
                        minDurationDisplay.textContent = currentMin;
                        maxDurationDisplay.textContent = currentMax;
                        
                        // Update duration labels (singular/plural)
                        const minLabel = minDurationDisplay.parentElement;
                        const maxLabel = maxDurationDisplay.parentElement;
                        
                        minLabel.innerHTML = '<span id="min-duration-display">' + currentMin + '</span> day' + (currentMin != 1 ? 's' : '');
                        maxLabel.innerHTML = '<span id="max-duration-display">' + currentMax + '</span> day' + (currentMax != 1 ? 's' : '');
                        
                        // Update track fill for duration slider
                        const minPercent = ((minDurationSlider.value - minDurationSlider.min) / (minDurationSlider.max - minDurationSlider.min)) * 100;
                        const maxPercent = ((maxDurationSlider.value - minDurationSlider.min) / (minDurationSlider.max - minDurationSlider.min)) * 100;
                        
                        const durationSliderContainer = document.querySelector('.duration-range-slider');
                        if (durationSliderContainer) {
                            durationSliderContainer.style.setProperty('--track-fill-start', minPercent + '%');
                            durationSliderContainer.style.setProperty('--track-fill-end', maxPercent + '%');
                        }
                    }
                    
                    minDurationSlider.addEventListener('input', updateDurationSliders);
                    maxDurationSlider.addEventListener('input', updateDurationSliders);
                    
                    // Submit form when duration slider changes (with debounce)
                    let durationSliderTimeout;
                    function submitDurationFormDelayed() {
                        clearTimeout(durationSliderTimeout);
                        durationSliderTimeout = setTimeout(() => {
                            filterForm.submit();
                        }, 800); // Wait 800ms after user stops sliding
                    }
                    
                    minDurationSlider.addEventListener('input', submitDurationFormDelayed);
                    maxDurationSlider.addEventListener('input', submitDurationFormDelayed);
                    
                    // Initial update for duration sliders
                    updateDurationSliders();
                }
                
                if (filterForm && packagesGrid) {
                    // Add loading overlay
                    const loadingOverlay = document.createElement('div');
                    loadingOverlay.className = 'packages-loading-overlay';
                    loadingOverlay.innerHTML = '<div class="loading-spinner"></div><p>Filtering packages...</p>';
                    loadingOverlay.style.cssText = `
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        bottom: 0;
                        background: rgba(255,255,255,0.9);
                        display: none;
                        align-items: center;
                        justify-content: center;
                        flex-direction: column;
                        z-index: 100;
                        border-radius: 15px;
                    `;
                    
                    // Position packages section relatively for overlay
                    const packagesSection = document.querySelector('.featured-packages-section');
                    if (packagesSection) {
                        packagesSection.style.position = 'relative';
                        packagesSection.appendChild(loadingOverlay);
                    }
                    
                    // Show loading state when filter changes
                    const filterSelects = filterForm.querySelectorAll('select');
                    filterSelects.forEach(select => {
                        select.addEventListener('change', function() {
                            if (loadingOverlay) {
                                loadingOverlay.style.display = 'flex';
                            }
                            
                            // Add visual feedback
                            this.style.opacity = '0.7';
                            this.disabled = true;
                            
                            // Re-enable after a short delay (form submission will reload page anyway)
                            setTimeout(() => {
                                this.disabled = false;
                                this.style.opacity = '1';
                            }, 1000);
                        });
                    });
                }
                
                // Add clear filters functionality
                const clearFiltersBtn = document.createElement('button');
                clearFiltersBtn.type = 'button';
                clearFiltersBtn.className = 'clear-filters-btn';
                clearFiltersBtn.innerHTML = '<i class="fas fa-times"></i> Clear Filters';
                clearFiltersBtn.style.cssText = `
                    background: #e74c3c;
                    color: white;
                    border: none;
                    padding: 0.5rem 1rem;
                    border-radius: 20px;
                    font-size: 0.85rem;
                    cursor: pointer;
                    margin-left: 1rem;
                    transition: all 0.3s ease;
                    display: none;
                `;
                
                // Add clear button to filter container
                const filterContainer = document.querySelector('.filter-container');
                if (filterContainer && filterForm) {
                    filterContainer.appendChild(clearFiltersBtn);
                    
                    // Show clear button if any filters are active
                    const urlParams = new URLSearchParams(window.location.search);
                    if (urlParams.get('min_price') || urlParams.get('max_price') || 
                        urlParams.get('min_duration') || urlParams.get('max_duration') || 
                        (urlParams.get('sort_by') && urlParams.get('sort_by') !== 'newest')) {
                        clearFiltersBtn.style.display = 'inline-block';
                    }
                    
                    // Clear filters functionality
                    clearFiltersBtn.addEventListener('click', function() {
                        const currentUrl = window.location.pathname;
                        window.location.href = currentUrl;
                    });
                    
                    clearFiltersBtn.addEventListener('mouseenter', function() {
                        this.style.background = '#c0392b';
                        this.style.transform = 'translateY(-1px)';
                    });
                    
                    clearFiltersBtn.addEventListener('mouseleave', function() {
                        this.style.background = '#e74c3c';
                        this.style.transform = 'translateY(0)';
                    });
                }
            });
            </script>
            
            <style>
            .loading-spinner {
                border: 3px solid #f3f3f3;
                border-top: 3px solid #4A90E2;
                border-radius: 50%;
                width: 30px;
                height: 30px;
                animation: spin 1s linear infinite;
                margin-bottom: 10px;
            }
            
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            
            .packages-loading-overlay p {
                color: #4A90E2;
                font-weight: 600;
                margin: 0;
            }
            
            .clear-filters-btn:hover {
                box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
            }
            
            /* Price Range Slider Styles */
            .price-slider-group {
                min-width: 280px;
            }
            
            .price-slider-container {
                margin-top: 8px;
            }
            
            .price-range-slider {
                position: relative;
                height: 40px;
                margin-bottom: 15px;
            }
            
            /* Duration Range Slider Styles */
            .duration-slider-group {
                min-width: 280px;
            }
            
            .duration-slider-container {
                margin-top: 8px;
            }
            
            .duration-range-slider {
                position: relative;
                height: 40px;
                margin-bottom: 15px;
            }
            
            .duration-display {
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: #f8f9fa;
                padding: 8px 12px;
                border-radius: 8px;
                font-weight: 600;
                color: #495057;
                border: 1px solid #dee2e6;
            }
            
            .duration-value {
                color: #28a745;
                font-weight: 700;
            }
            
            .duration-separator {
                color: #6c757d;
                margin: 0 8px;
            }
            
            /* Track fill effect for duration slider */
            .duration-range-slider::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 0;
                right: 0;
                height: 6px;
                background: linear-gradient(to right, #e0e0e0 var(--track-fill-start), #28a745 var(--track-fill-start), #28a745 var(--track-fill-end), #e0e0e0 var(--track-fill-end));
                border-radius: 3px;
                transform: translateY(-50%);
                pointer-events: none;
            }
            
            .range-slider {
                position: absolute;
                top: 50%;
                width: 100%;
                height: 6px;
                -webkit-appearance: none;
                appearance: none;
                background: transparent;
                pointer-events: none;
                transform: translateY(-50%);
            }
            
            .range-slider::-webkit-slider-track {
                height: 6px;
                background: #e0e0e0;
                border-radius: 3px;
            }
            
            .range-slider::-webkit-slider-thumb {
                -webkit-appearance: none;
                appearance: none;
                height: 20px;
                width: 20px;
                border-radius: 50%;
                background: #4A90E2;
                cursor: pointer;
                border: 2px solid #fff;
                box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                pointer-events: auto;
                position: relative;
                z-index: 1;
            }
            
            .range-slider::-moz-range-track {
                height: 6px;
                background: #e0e0e0;
                border-radius: 3px;
                border: none;
            }
            
            .range-slider::-moz-range-thumb {
                height: 20px;
                width: 20px;
                border-radius: 50%;
                background: #4A90E2;
                cursor: pointer;
                border: 2px solid #fff;
                box-shadow: 0 2px 6px rgba(0,0,0,0.2);
                pointer-events: auto;
            }
            
            .price-display {
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: #f8f9fa;
                padding: 8px 12px;
                border-radius: 8px;
                font-weight: 600;
                color: #495057;
                border: 1px solid #dee2e6;
            }
            
            .price-value {
                color: #4A90E2;
                font-weight: 700;
            }
            
            .price-separator {
                color: #6c757d;
                margin: 0 8px;
            }
            
            /* Track fill effect */
            .price-range-slider::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 0;
                right: 0;
                height: 6px;
                background: linear-gradient(to right, #e0e0e0 var(--track-fill-start), #4A90E2 var(--track-fill-start), #4A90E2 var(--track-fill-end), #e0e0e0 var(--track-fill-end));
                border-radius: 3px;
                transform: translateY(-50%);
                pointer-events: none;
            }
            </style>
            <?php endif; ?>
            
            <!-- Divider Line -->
            <div class="section-divider"></div>
            
            <!-- Featured Tour Packages Section -->
            <div class="featured-packages-section">
                <div class="section-header">
                    <h2 class="section-title"><?php _e('Featured Tour Packages', 'kingsland-holiday'); ?></h2>
                    <p class="section-description"><?php _e('Handpicked packages from our most popular destinations', 'kingsland-holiday'); ?></p>
                </div>
                <div class="packages-grid">
                    <?php
                    // Get filter values from GET
                    $filter_destination = isset($_GET['filter-destination']) ? $_GET['filter-destination'] : '';
                    $min_price = isset($_GET['min_price']) ? intval($_GET['min_price']) : 0;
                    $max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 999999;
                    $min_duration = isset($_GET['min_duration']) ? intval($_GET['min_duration']) : 0;
                    $max_duration = isset($_GET['max_duration']) ? intval($_GET['max_duration']) : 999;
                    $sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'newest';

                    $meta_query = array('relation' => 'AND');
                    $tax_query = array('relation' => 'AND');
                    
                    // Filter by destination (if not on current destination page)
                    if ($filter_destination) {
                        $tax_query[] = array(
                            'taxonomy' => 'destination',
                            'field' => 'term_id',
                            'terms' => (int)$filter_destination
                        );
                    } else {
                        // Default to current destination
                        $tax_query[] = array(
                            'taxonomy' => 'destination',
                            'field' => 'term_id',
                            'terms' => $destination_id
                        );
                    }
                    
                    // Filter by price range using slider values
                    if ($min_price > 0 || $max_price < 999999) {
                        $meta_query[] = array(
                            'relation' => 'OR',
                            array(
                                'key' => 'price',
                                'value' => array($min_price, $max_price),
                                'type' => 'NUMERIC',
                                'compare' => 'BETWEEN',
                            ),
                            array(
                                'key' => 'package_price',
                                'value' => array($min_price, $max_price),
                                'type' => 'NUMERIC',
                                'compare' => 'BETWEEN',
                            )
                        );
                    }
                    
                    // Filter by duration range using slider values
                    if ($min_duration > 0 || $max_duration < 999) {
                        $meta_query[] = array(
                            'relation' => 'OR',
                            // Search in text-based duration fields
                            array(
                                'relation' => 'AND',
                                array(
                                    'key' => 'duration',
                                    'value' => '([' . $min_duration . '-' . $max_duration . ']|[0-9]+)\\s*[Dd]ay',
                                    'compare' => 'REGEXP',
                                ),
                                array(
                                    'key' => 'duration',
                                    'value' => $min_duration . ' Day',
                                    'compare' => '>=',
                                    'type' => 'CHAR'
                                )
                            ),
                            // Search in numeric duration fields
                            array(
                                'key' => 'duration',
                                'value' => array($min_duration, $max_duration),
                                'type' => 'NUMERIC',
                                'compare' => 'BETWEEN',
                            ),
                            array(
                                'key' => 'package_duration',
                                'value' => array($min_duration, $max_duration),
                                'type' => 'NUMERIC',
                                'compare' => 'BETWEEN',
                            )
                        );
                    }

                    // Set up sorting - handle both custom and default options
                    $orderby = 'date';
                    $order = 'DESC';
                    $meta_key = '';
                    
                    // Check if we're using custom sort options
                    $sort_option_found = false;
                    if (!empty($custom_sort_options) && array_key_exists($sort_by, $custom_sort_options)) {
                        $sort_option_found = true;
                        // For custom options, we'll use the same logic as defaults but allow for new custom values
                    }
                    
                    // Apply sorting logic (works for both default and custom options)
                    switch ($sort_by) {
                        case 'price-low':
                            $orderby = 'meta_value_num';
                            $meta_key = 'price';
                            $order = 'ASC';
                            break;
                        case 'price-high':
                            $orderby = 'meta_value_num';
                            $meta_key = 'price';
                            $order = 'DESC';
                            break;
                        case 'duration':
                            $orderby = 'meta_value';
                            $meta_key = 'duration';
                            $order = 'ASC';
                            break;
                        case 'rating':
                            $orderby = 'meta_value_num';
                            $meta_key = 'rating';
                            $order = 'DESC';
                            break;
                        case 'popularity':
                            // Custom sort option for popularity (could be based on views, bookings, etc.)
                            $orderby = 'meta_value_num';
                            $meta_key = 'popularity_score'; // Assumes you have a popularity meta field
                            $order = 'DESC';
                            break;
                        case 'featured':
                            // Custom sort option for featured packages
                            $orderby = 'meta_value';
                            $meta_key = 'is_featured';
                            $order = 'DESC';
                            break;
                        case 'title':
                            // Sort by package title
                            $orderby = 'title';
                            $order = 'ASC';
                            break;
                        case 'modified':
                            // Sort by last modified date
                            $orderby = 'modified';
                            $order = 'DESC';
                            break;
                        default: // newest or any unrecognized option
                            $orderby = 'date';
                            $order = 'DESC';
                            break;
                    }

                    $args = array(
                        'post_type' => 'tour_package',
                        'posts_per_page' => 6,
                        'orderby' => $orderby,
                        'order' => $order,
                        'post_status' => 'publish'
                    );
                    
                    // Apply taxonomy query (for destination filtering)
                    if (!empty($tax_query) && count($tax_query) > 1) {
                        $args['tax_query'] = $tax_query;
                    }
                    
                    // Apply meta query (for price and duration filtering)
                    if (!empty($meta_query) && count($meta_query) > 1) {
                        $args['meta_query'] = $meta_query;
                    }
                    
                    // Apply meta key for sorting (if needed)
                    if ($meta_key) {
                        $args['meta_key'] = $meta_key;
                    }
                    
                    // Ensure we're always filtering by current destination if no specific destination filter
                    if (!$filter_destination) {
                        $args['tax_query'] = array(
                            array(
                                'taxonomy' => 'destination',
                                'field' => 'term_id',
                                'terms' => $destination_id
                            )
                        );
                        
                        // If we also have meta queries, combine them
                        if (!empty($meta_query) && count($meta_query) > 1) {
                            // Keep the existing meta query
                        }
                    }
                    
                    $packages_query = new WP_Query($args);

                    // Debug: Show query args if in debug mode
                    if (WP_DEBUG && isset($_GET['debug_filters'])) {
                        echo '<div style="background:#f0f0f0; padding:10px; margin:10px 0; font-size:12px; border:1px solid #ccc; border-radius:5px;">';
                        echo '<strong>🔍 Debug Filter Information:</strong><br>';
                        echo '<strong>Query Args:</strong><br>';
                        echo '<pre>' . print_r($args, true) . '</pre>';
                        echo '<strong>Results Found:</strong> ' . $packages_query->found_posts . '<br>';
                        echo '<strong>Filter Values:</strong><br>';
                        echo 'Min Price: ₹' . number_format($min_price) . '<br>';
                        echo 'Max Price: ₹' . number_format($max_price) . '<br>';
                        echo 'Min Duration: ' . $min_duration . ' day' . ($min_duration != 1 ? 's' : '') . '<br>';
                        echo 'Max Duration: ' . $max_duration . ' day' . ($max_duration != 1 ? 's' : '') . '<br>';
                        echo 'Sort: ' . $sort_by . '<br>';
                        echo '<strong>Meta Query:</strong><br>';
                        echo '<pre>' . print_r($meta_query, true) . '</pre>';
                        echo '<strong>Tax Query:</strong><br>';
                        echo '<pre>' . print_r($tax_query, true) . '</pre>';
                        echo '</div>';
                    }
                    
                    // Add debug link if WP_DEBUG is enabled
                    if (WP_DEBUG && !isset($_GET['debug_filters'])) {
                        $debug_url = add_query_arg('debug_filters', '1');
                        echo '<div style="margin:10px 0;"><a href="' . $debug_url . '" style="background:#007cba; color:white; padding:5px 10px; text-decoration:none; border-radius:3px; font-size:11px;">🔧 Debug Filters</a></div>';
                    }

                    if ($packages_query->have_posts()) :
                        while ($packages_query->have_posts()) : $packages_query->the_post();
                            // Use the simple package card template for clean design
                            get_template_part('template-parts/cards/simple-package-card');
                        endwhile;
                        wp_reset_postdata();
                    else :
                        ?>
                        <div class="no-packages">
                            <div class="no-packages-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h3><?php _e('No Packages Available', 'kingsland-holiday'); ?></h3>
                            <?php if (($min_price > 0 || $max_price < 999999) || ($min_duration > 0 || $max_duration < 999) || ($sort_by != 'newest')) : ?>
                                <p><?php _e('No tour packages match your current filter criteria. Try adjusting your filters or clear them to see all available packages.', 'kingsland-holiday'); ?></p>
                                <button type="button" class="clear-all-filters-btn" onclick="window.location.href = window.location.pathname">
                                    <i class="fas fa-times"></i> <?php _e('Clear All Filters', 'kingsland-holiday'); ?>
                                </button>
                            <?php else : ?>
                                <p><?php _e('No tour packages are currently available for this destination. Please check back later or contact us for custom packages.', 'kingsland-holiday'); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <style>
                        .no-packages {
                            text-align: center;
                            padding: 3rem 2rem;
                            background: #f8f9fa;
                            border-radius: 15px;
                            margin: 2rem 0;
                        }
                        
                        .no-packages-icon {
                            font-size: 3rem;
                            color: #6c757d;
                            margin-bottom: 1rem;
                        }
                        
                        .no-packages h3 {
                            color: #495057;
                            margin-bottom: 1rem;
                            font-size: 1.5rem;
                        }
                        
                        .no-packages p {
                            color: #6c757d;
                            margin-bottom: 1.5rem;
                            max-width: 600px;
                            margin-left: auto;
                            margin-right: auto;
                        }
                        
                        .clear-all-filters-btn {
                            background: #4A90E2;
                            color: white;
                            border: none;
                            padding: 0.75rem 1.5rem;
                            border-radius: 25px;
                            font-size: 1rem;
                            cursor: pointer;
                            transition: all 0.3s ease;
                        }
                        
                        .clear-all-filters-btn:hover {
                            background: #357abd;
                            transform: translateY(-2px);
                            box-shadow: 0 4px 12px rgba(74, 144, 226, 0.3);
                        }
                        </style>
                        <?php
                    endif;
                    ?>
                </div>
            </div>
            
            <!-- Featured Blog Section -->
            <section class="destination-blog-section">
                <div class="blog-section-header">
                    <h2 class="blog-section-title"><?php _e('Travel Stories & Insights', 'kingsland-holiday'); ?></h2>
                    <p class="blog-section-description"><?php _e('Discover amazing stories, travel tips, and insider knowledge about your destination', 'kingsland-holiday'); ?></p>
                </div>
                
                <div class="featured-blogs-magazine">
                    <?php
                    // Get featured blogs and selected category for this destination
                    $featured_blog_ids = get_term_meta($destination_id, 'featured_blogs', true);
                    $selected_category = get_term_meta($destination_id, 'blog_category', true);
                    
                    $blog_query_args = array(
                        'post_type' => 'post',
                        'post_status' => 'publish',
                        'posts_per_page' => 4
                    );
                    
                    // If specific category is selected, filter by category
                    if (!empty($selected_category)) {
                        $blog_query_args['cat'] = $selected_category;
                    }
                    
                    // If specific blogs are selected, use those, otherwise get recent posts
                    if (!empty($featured_blog_ids) && is_array($featured_blog_ids)) {
                        $blog_query_args['post__in'] = $featured_blog_ids;
                        $blog_query_args['orderby'] = 'post__in';
                    } else {
                        $blog_query_args['orderby'] = 'date';
                        $blog_query_args['order'] = 'DESC';
                    }
                    
                    $blog_query = new WP_Query($blog_query_args);
                    
                    if ($blog_query->have_posts()) :
                        $post_count = 0;
                        ?>
                        <div class="magazine-layout">
                            <?php while ($blog_query->have_posts()) : $blog_query->the_post();
                                $post_id = get_the_ID();
                                $featured_image = get_the_post_thumbnail_url($post_id, 'large');
                                if (!$featured_image) {
                                    $featured_image = 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                                }
                                $excerpt = get_the_excerpt();
                                if (!$excerpt) {
                                    $excerpt = wp_trim_words(get_the_content(), 25, '...');
                                }
                                
                                if ($post_count === 0) : // Featured main article
                                    ?>
                                    <div class="featured-article">
                                        <div class="featured-article-image">
                                            <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                                            <div class="featured-overlay">
                                                <div class="featured-category">
                                                    <?php
                                                    $categories = get_the_category();
                                                    if (!empty($categories)) {
                                                        echo esc_html($categories[0]->name);
                                                    } else {
                                                        echo __('Featured Story', 'kingsland-holiday');
                                                    }
                                                    ?>
                                                </div>
                                                <div class="featured-content">
                                                    <h3 class="featured-title">
                                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                    </h3>
                                                    <p class="featured-excerpt"><?php echo esc_html($excerpt); ?></p>
                                                    <div class="featured-meta">
                                                        <span class="featured-author">
                                                            <i class="fas fa-user"></i>
                                                            <?php echo get_the_author(); ?>
                                                        </span>
                                                        <span class="featured-date">
                                                            <i class="fas fa-calendar"></i>
                                                            <?php echo get_the_date('M j, Y'); ?>
                                                        </span>
                                                        <span class="featured-read-time">
                                                            <i class="fas fa-clock"></i>
                                                            8 min read
                                                        </span>
                                                    </div>
                                                    <a href="<?php the_permalink(); ?>" class="featured-read-btn">
                                                        Continue Reading
                                                        <i class="fas fa-arrow-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                else : // Side articles
                                    if ($post_count === 1) echo '<div class="side-articles">';
                                    ?>
                                    <article class="side-article">
                                        <div class="side-article-image">
                                            <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                                            <div class="side-category">
                                                <?php
                                                $categories = get_the_category();
                                                if (!empty($categories)) {
                                                    echo esc_html($categories[0]->name);
                                                } else {
                                                    echo __('Travel', 'kingsland-holiday');
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="side-article-content">
                                            <h4 class="side-title">
                                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            </h4>
                                            <div class="side-meta">
                                                <span class="side-date"><?php echo get_the_date('M j'); ?></span>
                                                <span class="side-read-time">5 min</span>
                                            </div>
                                            <p class="side-excerpt"><?php echo esc_html(wp_trim_words(get_the_content(), 15, '...')); ?></p>
                                        </div>
                                    </article>
                                    <?php
                                endif;
                                $post_count++;
                            endwhile;
                            if ($post_count > 1) echo '</div>'; // Close side-articles
                            ?>
                        </div>
                        <?php
                        wp_reset_postdata();
                    else :
                        ?>
                        <div class="no-blogs-message">
                            <div class="no-blogs-icon">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <h3><?php _e('No Stories Available Yet', 'kingsland-holiday'); ?></h3>
                            <p><?php _e('We are curating amazing travel stories and insights for this destination. Check back soon for inspiring content!', 'kingsland-holiday'); ?></p>
                        </div>
                        <?php
                    endif;
                    ?>
                </div>
                
                <?php if ($blog_query->found_posts > 0) : ?>
                <div class="blog-section-footer">
                    <a href="<?php echo get_permalink(get_option('page_for_posts')) ?: home_url('/'); ?>" class="view-all-blogs-btn">
                        <?php _e('View All Blog Posts', 'kingsland-holiday'); ?>
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>

<style>
.destination-single-page {
    min-height: 100vh;
}

.destination-hero {
    height: 85vh;
    min-height: 600px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    position: relative;
}

.hero-overlay {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    color: white;
}

.hero-content {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    padding: 0 2rem;
}

.destination-title {
    font-size: 5rem;
    font-weight: 800;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
    color: #4ECDC4;
    letter-spacing: 2px;
    line-height: 1.1;
}

.destination-subtitle {
    font-size: 1.8rem;
    margin-bottom: 3rem;
    opacity: 0.95;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.6);
    font-weight: 300;
    letter-spacing: 1px;
    color: white;
}

.destination-stats {
    display: flex;
    justify-content: center;
    gap: 4rem;
    margin-top: 3rem;
}

.stat-item {
    text-align: center;
    background: rgba(255,255,255,0.1);
    padding: 1.5rem 2rem;
    border-radius: 10px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    transition: all 0.3s ease;
}

.stat-item:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-5px);
}

.stat-number {
    display: block;
    font-size: 2.5rem;
    font-weight: 800;
    color: #FFD700;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
    margin-bottom: 0.5rem;
    line-height: 1;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.9;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: white;
}

/* Responsive Design for Hero Section */
@media (max-width: 1024px) {
    .destination-title {
        font-size: 4rem;
    }
    
    .destination-subtitle {
        font-size: 1.6rem;
    }
    
    .destination-stats {
        gap: 3rem;
    }
    
    .stat-number {
        font-size: 2.2rem;
    }
}

@media (max-width: 768px) {
    .destination-hero {
        height: 80vh;
        min-height: 600px;
        max-height: 700px;
        display: flex;
        align-items: center;
    }
    
    .hero-overlay {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 2rem 1rem;
    }
    
    .hero-content {
        text-align: center;
        margin-bottom: 3rem;
        flex-shrink: 0;
        width: 100%;
    }
    
    .destination-title {
        font-size: 2.5rem;
        letter-spacing: 1px;
        margin-bottom: 1rem;
        line-height: 1.2;
    }
    
    .destination-subtitle {
        font-size: 1.2rem;
        margin-bottom: 0;
        line-height: 1.4;
    }
    
    .destination-stats {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        width: 100%;
        max-width: 280px;
        margin: 0 auto;
        padding: 0 1rem;
    }
    
    .stat-item {
        padding: 1.25rem 1.5rem;
        margin: 0;
        width: 100%;
        max-width: none;
        border-radius: 12px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.25);
    }
    
    .stat-number {
        font-size: 1.8rem;
        margin-bottom: 0.25rem;
    }
    
    .stat-label {
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
}

@media (max-width: 480px) {
    .destination-hero {
        height: 70vh;
        min-height: 500px;
        max-height: 550px;
    }
    
    .hero-overlay {
        padding: 1.5rem 0.75rem;
    }
    
    .hero-content {
        margin-bottom: 2rem;
        width: 100%;
    }
    
    .destination-title {
        font-size: 2rem;
        margin-bottom: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    .destination-subtitle {
        font-size: 1.1rem;
        padding: 0 0.5rem;
    }
    
    .destination-stats {
        max-width: 260px;
        gap: 0.875rem;
        padding: 0 0.75rem;
    }
    
    .stat-item {
        padding: 1rem 1.25rem;
        border-radius: 10px;
    }
    
    .stat-number {
        font-size: 1.6rem;
    }
    
    .stat-label {
        font-size: 0.7rem;
    }
}

@media (max-width: 360px) {
    .destination-hero {
        height: 65vh;
        min-height: 450px;
        max-height: 500px;
    }
    
    .hero-overlay {
        padding: 1.25rem 0.5rem;
    }
    
    .hero-content {
        margin-bottom: 1.75rem;
        width: 100%;
    }
    
    .destination-title {
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
    }
    
    .destination-subtitle {
        font-size: 1rem;
        padding: 0 0.25rem;
    }
    
    .destination-stats {
        max-width: 240px;
        gap: 0.75rem;
        padding: 0 0.5rem;
    }
    
    .stat-item {
        padding: 0.875rem 1rem;
        border-radius: 8px;
    }
    
    .stat-number {
        font-size: 1.5rem;
    }
    
    .stat-label {
        font-size: 0.65rem;
    }
}

/* Package Filter Section Styling - Enhanced with Professional Effects */
.package-filter-section {
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    padding: 1.5rem;
    margin: 2rem 0;
    border-radius: 16px;
    box-shadow: 
        0 8px 32px rgba(0,0,0,0.06),
        0 2px 8px rgba(0,0,0,0.04),
        inset 0 1px 0 rgba(255,255,255,0.9);
    border: 1px solid rgba(255,255,255,0.8);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.package-filter-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #4A90E2 0%, #357ABD 50%, #ff6b35 100%);
    border-radius: 16px 16px 0 0;
}

.package-filter-section:hover {
    transform: translateY(-1px);
    box-shadow: 
        0 12px 40px rgba(0,0,0,0.08),
        0 4px 12px rgba(0,0,0,0.06),
        inset 0 1px 0 rgba(255,255,255,0.9);
}

.filter-container {
    max-width: 900px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

.package-filter-form {
    margin-bottom: 1.5rem;
    position: relative;
}

.filter-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    align-items: end;
    position: relative;
}

.price-range-group {
    justify-self: start;
}

.filter-group {
    position: relative;
    opacity: 0;
    animation: filterSlideIn 0.6s ease forwards;
}

.filter-group:nth-child(1) { animation-delay: 0.1s; }
.filter-group:nth-child(2) { animation-delay: 0.2s; }
.filter-group:nth-child(3) { animation-delay: 0.3s; }
.filter-group:nth-child(4) { animation-delay: 0.4s; }

@keyframes filterSlideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.filter-group label {
    display: block;
    margin-bottom: 0.75rem;
    font-weight: 700;
    color: #2d3748;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
    transition: all 0.3s ease;
}

.filter-group label::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #4A90E2, #ff6b35);
    transition: width 0.3s ease;
}

.filter-group:hover label::after {
    width: 30px;
}

.filter-group select {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid transparent;
    border-radius: 10px;
    background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #e2e8f0, #cbd5e0) border-box;
    font-size: 0.9rem;
    color: #2d3748;
    font-weight: 500;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.75rem center;
    background-repeat: no-repeat;
    background-size: 1.25em 1.25em;
    box-shadow: 0 2px 4px rgba(0,0,0,0.04);
}

.filter-group select:hover {
    background: linear-gradient(white, #f8fafc) padding-box,
                linear-gradient(135deg, #4A90E2, #357ABD) border-box;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.filter-group select:focus {
    outline: none;
    background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #4A90E2, #ff6b35) border-box;
    box-shadow: 
        0 0 0 4px rgba(74, 144, 226, 0.1),
        0 4px 20px rgba(74, 144, 226, 0.15);
    transform: translateY(-2px);
}

.show-packages-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
    color: white;
    padding: 0.875rem 2rem;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 
        0 4px 15px rgba(74, 144, 226, 0.3),
        0 2px 8px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.show-packages-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.6s ease;
}

.show-packages-btn:hover::before {
    left: 100%;
}

.show-packages-btn:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 
        0 6px 25px rgba(74, 144, 226, 0.4),
        0 4px 15px rgba(0,0,0,0.15);
    background: linear-gradient(135deg, #357ABD 0%, #2c5aa0 100%);
}

.show-packages-btn:active {
    transform: translateY(0) scale(0.98);
}

.show-packages-btn i {
    font-size: 0.9rem;
    transition: transform 0.3s ease;
}

.show-packages-btn:hover i {
    transform: rotate(90deg);
}

.filter-results-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem 0;
    border-top: 1px solid rgba(226, 232, 240, 0.6);
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-top: 0.5rem;
    position: relative;
}

.filter-results-bar::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 1px;
    background: linear-gradient(90deg, transparent, #4A90E2, transparent);
}

.results-info {
    color: #4a5568;
    font-size: 0.95rem;
    font-weight: 600;
    padding: 0.5rem 1rem;
    background: rgba(74, 144, 226, 0.1);
    border-radius: 20px;
    border: 1px solid rgba(74, 144, 226, 0.2);
    transition: all 0.3s ease;
}

.results-info:hover {
    background: rgba(74, 144, 226, 0.15);
    transform: scale(1.05);
}

.filter-controls {
    display: flex;
    align-items: center;
    gap: 2.5rem;
}

.sort-group {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 1rem;
    background: rgba(255,255,255,0.7);
    border-radius: 12px;
    border: 1px solid rgba(226, 232, 240, 0.8);
    transition: all 0.3s ease;
}

.sort-group:hover {
    background: rgba(255,255,255,0.9);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transform: translateY(-1px);
}

.sort-group label {
    font-weight: 700;
    color: #2d3748;
    font-size: 0.9rem;
    white-space: nowrap;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.sort-group select {
    padding: 0.6rem 1rem;
    border: 2px solid transparent;
    border-radius: 8px;
    background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #e2e8f0, #cbd5e0) border-box;
    font-size: 0.9rem;
    color: #2d3748;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 160px;
}

.sort-group select:focus {
    outline: none;
    background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #4A90E2, #ff6b35) border-box;
    box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
}

.view-toggle {
    display: flex;
    border: 2px solid rgba(226, 232, 240, 0.8);
    border-radius: 12px;
    overflow: hidden;
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
}

.view-toggle:hover {
    border-color: rgba(74, 144, 226, 0.4);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.view-toggle button {
    padding: 0.75rem 1rem;
    border: none;
    background: transparent;
    color: #4a5568;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 0.9rem;
    font-weight: 600;
    position: relative;
    overflow: hidden;
}

.view-toggle button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.5s ease;
}

.view-toggle button:hover::before {
    left: 100%;
}

.view-toggle button.active {
    background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
    color: white;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);
    transform: scale(1.05);
}

.view-toggle button:hover:not(.active) {
    background: rgba(74, 144, 226, 0.1);
    color: #4A90E2;
    transform: translateY(-1px);
}

/* Responsive Design for Filter Section - Fully Mobile Optimized */
@media (max-width: 1024px) {
    .package-filter-section {
        padding: 1.25rem;
        margin: 1.5rem 0;
    }
    
    .filter-row {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1.25rem;
    }
    
    .filter-container {
        max-width: 100%;
    }
}

@media (max-width: 768px) {
    .package-filter-section {
        padding: 1rem;
        margin: 1rem;
        border-radius: 12px;
        box-shadow: 
            0 6px 24px rgba(0,0,0,0.08),
            0 2px 8px rgba(0,0,0,0.06);
    }
    
    .package-filter-section:hover {
        transform: none;
    }
    
    .filter-row {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .price-range-group {
        justify-self: stretch;
    }
    
    .filter-group {
        animation-delay: 0.1s !important;
    }
    
    .filter-group label::after {
        display: none;
    }
    
    .filter-group select {
        padding: 0.875rem 1rem;
        font-size: 0.9rem;
        border-radius: 8px;
        background-size: 1.125em 1.125em;
        background-position: right 0.875rem center;
    }
    
    .view-toggle-group {
        align-self: center;
    }
    
    .view-toggle {
        width: 100%;
        max-width: 200px;
        margin: 0 auto;
        border-radius: 8px;
    }
    
    .view-toggle button {
        padding: 0.75rem 1rem;
        font-size: 0.85rem;
    }
    
    .show-packages-btn {
        padding: 0.75rem 1.5rem;
        font-size: 0.9rem;
        border-radius: 20px;
    }
}

@media (max-width: 480px) {
    .package-filter-section {
        padding: 0.875rem;
        margin: 0.75rem;
        border-radius: 10px;
    }
    
    .package-filter-section::before {
        height: 2px;
    }
    
    .package-filter-form {
        margin-bottom: 1rem;
    }
    
    .filter-row {
        gap: 0.875rem;
    }
    
    .filter-group label {
        font-size: 0.8rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
        letter-spacing: 0.3px;
    }
    
    .filter-group select {
        padding: 0.75rem 0.875rem;
        font-size: 0.85rem;
        border-radius: 6px;
        background-size: 1em 1em;
        background-position: right 0.75rem center;
    }
    
    .view-toggle {
        max-width: 160px;
        border-radius: 6px;
    }
    
    .view-toggle button {
        padding: 0.625rem 0.875rem;
        font-size: 0.8rem;
    }
    
    .show-packages-btn {
        padding: 0.65rem 1.25rem;
        font-size: 0.85rem;
        border-radius: 16px;
    }
    
    .filter-results-center {
        margin-top: 0.875rem;
        padding-top: 0.875rem;
    }
}

@media (max-width: 360px) {
    .package-filter-section {
        padding: 0.75rem;
        margin: 0.5rem;
    }
    
    .filter-group select {
        padding: 0.65rem 0.75rem;
        font-size: 0.8rem;
    }
    
    .filter-group label {
        font-size: 0.75rem;
    }
    
    .view-toggle {
        max-width: 140px;
    }
    
    .view-toggle button {
        padding: 0.5rem 0.75rem;
        font-size: 0.75rem;
    }
    
    .show-packages-btn {
        padding: 0.6rem 1rem;
        font-size: 0.8rem;
    }
}

.destination-content-wrapper {
    padding: 80px 0;
    background: #f8f9fb;
}

.destination-content-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
    max-width: 800px;
    margin: 0 auto;
}

.destination-section {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 2rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.custom-content-section {
    margin-top: 20px;
}


.section-title {
    font-size: 1.8rem;
    color: #2980b9;
    margin-bottom: 1.5rem;
    font-weight: 600;
}

.section-content {
    line-height: 1.8;
    color: #4a5568;
}

.section-content p {
    margin-bottom: 1rem;
}

/* Custom content styling */
.custom-content-section .section-content {
    font-size: 1rem;
}

.custom-content-section .section-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 1rem 0;
}

.custom-content-section .section-content table th,
.custom-content-section .section-content table td {
    border: 1px solid #e2e8f0;
    padding: 0.75rem;
    text-align: left;
}

.custom-content-section .section-content table th {
    background: #f7fafc;
    font-weight: 600;
    color: #2d3748;
}

.custom-content-section .section-content ul,
.custom-content-section .section-content ol {
    margin: 1rem 0;
    padding-left: 2rem;
}

.custom-content-section .section-content li {
    margin-bottom: 0.5rem;
}



/* Section Divider */
.section-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 3rem auto;
    max-width: 800px;
}

/* Featured Tour Packages Section */
.featured-packages-section {
    margin-top: 2rem;
}

.section-header {
    text-align: center;
    margin-bottom: 4rem;
}

.section-title {
    font-size: 2.8rem;
    color: #2980b9 !important;
    margin-bottom: 1rem;
    font-weight: 700;
}

.section-description {
    font-size: 1.2rem;
    color: #4a5568;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.packages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
}

.no-packages {
    text-align: center;
    padding: 3rem;
    color: #4a5568;
}

@media (max-width: 768px) {
    .destination-content-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 0 1rem;
        max-width: 100%;
    }
    
    .destination-title {
        font-size: 2.5rem;
    }
    
    .destination-stats {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .packages-title {
        font-size: 2rem;
    }
    
        .packages-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 0 1rem;
    }
    
    .packages-grid .package-card {
        max-width: 100%;
    }
    
    .custom-content-wrapper {
        padding: 1.5rem;
        margin: 0 1rem;
    }

/* Main Content Container - Unified styling */
.main-content-container {
    background: #f8f9fa;
    padding: 4rem 0;
    position: relative;
}

/* Ensure custom content section background is not affected by parent container */
.custom-content-section {
    margin-top: 3rem;
    margin-bottom: 3rem;
    position: relative;
    z-index: 1;
    padding: 0 1rem;
}

.main-content-container .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Enhanced spacing for custom content */
.custom-content-section .container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Mobile Content Box Fixes */
@media (max-width: 768px) {
    .main-content-container {
        padding: 2rem 0;
    }
    
    .main-content-container .container {
        padding: 0;
        max-width: 100%;
        margin: 0;
        width: 100%;
    }
    
    .custom-content-section {
        margin-top: 2rem;
        margin-bottom: 2rem;
        padding: 0;
        width: 100%;
    }
    
    .custom-content-section .container {
        padding: 0;
        max-width: 100%;
        margin: 0;
        width: 100%;
    }
    
    .custom-content-wrapper {
        margin: 0 !important;
        border-radius: 0 !important;
        width: 100% !important;
        border: none !important;
        border-left: none !important;
        border-right: none !important;
        box-shadow: none !important;
        padding: 1.5rem 1rem !important;
    }
    
    .featured-packages-section,
    .destination-blog-section {
        margin: 0;
        padding: 0 1rem;
    }
    
    .section-header {
        padding: 0 1rem;
        margin-bottom: 2rem;
    }
    
    .packages-grid {
        padding: 0 1rem;
    }
}

@media (max-width: 480px) {
    .main-content-container {
        padding: 1.5rem 0;
    }
    
    .main-content-container .container {
        padding: 0;
        max-width: 100%;
        margin: 0;
        width: 100%;
    }
    
    .custom-content-section {
        margin-top: 1.5rem;
        margin-bottom: 1.5rem;
        padding: 0;
        width: 100%;
    }
    
    .custom-content-section .container {
        padding: 0;
        max-width: 100%;
        margin: 0;
        width: 100%;
    }
    
    .custom-content-wrapper {
        margin: 0 !important;
        border-radius: 0 !important;
        width: 100% !important;
        border: none !important;
        border-left: none !important;
        border-right: none !important;
        box-shadow: none !important;
        padding: 1rem !important;
    }
    
    .section-header {
        padding: 0 0.75rem;
        margin-bottom: 1.5rem;
    }
    
    .packages-grid {
        padding: 0 0.75rem;
    }
}

.custom-content-wrapper {
    border-radius: 20px;
    padding: 3rem;
    box-shadow: none !important;
    max-width: 900px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
    border: none !important;
}

/* Ultra-aggressive mobile border and margin removal */
@media (max-width: 768px) {
    body .custom-content-wrapper,
    .wp-site-blocks .custom-content-wrapper,
    .site-content .custom-content-wrapper,
    .main-content-container .custom-content-wrapper {
        margin: 0 !important;
        padding-left: 1rem !important;
        padding-right: 1rem !important;
        border: none !important;
        border-radius: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        position: relative !important;
        box-shadow: none !important;
        outline: none !important;
    }
    
    body .custom-content-section,
    .wp-site-blocks .custom-content-section,
    .site-content .custom-content-section {
        margin: 2rem 0 !important;
        padding: 0 !important;
        width: 100% !important;
        border: none !important;
    }
    
    body .custom-content-section .container,
    .wp-site-blocks .custom-content-section .container {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        border: none !important;
    }
}

/* Enhanced spacing for custom content */
.custom-content-section .container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Mobile responsive custom content wrapper */
@media (max-width: 768px) {
    .custom-content-wrapper {
        border-radius: 0;
        padding: 2rem 1rem;
        margin: 0;
        max-width: 100%;
        border: none !important;
        box-shadow: none;
        width: 100%;
        border-left: none !important;
        border-right: none !important;
        border-top: none !important;
        border-bottom: none !important;
        left: 0 !important;
        right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        position: relative !important;
        transform: none !important;
    }
    
    .custom-content-section .container {
        max-width: 100%;
        padding: 0;
        margin: 0;
        border: none !important;
        border-left: none !important;
        border-right: none !important;
    }
    
    .custom-content-section {
        padding: 0;
        margin: 2rem 0;
        border: none !important;
        border-left: none !important;
        border-right: none !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100% !important;
    }
}

@media (max-width: 480px) {
    .custom-content-wrapper {
        border-radius: 0;
        padding: 1.5rem 1rem;
        margin: 0;
        max-width: 100%;
        border: none !important;
        box-shadow: none;
        width: 100%;
        border-left: none !important;
        border-right: none !important;
        border-top: none !important;
        border-bottom: none !important;
        left: 0 !important;
        right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        position: relative !important;
        transform: none !important;
    }
    
    .custom-content-section .container {
        max-width: 100%;
        padding: 0;
        margin: 0;
        border: none !important;
        border-left: none !important;
        border-right: none !important;
    }
    
    .custom-content-section {
        padding: 0;
        margin: 1rem 0;
        border: none !important;
        border-left: none !important;
        border-right: none !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100% !important;
    }
}

.custom-content-text {
    line-height: 1.8;
    color: #2c3e50;
    margin-bottom: 1.5rem;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
    padding: 20px !important;
    z-index: 2;
    border-radius: 12px;
    box-sizing: border-box;
    display: block;
    margin: 20px !important;
}

/* Mobile responsive custom content text */
@media (max-width: 768px) {
    .custom-content-text {
        padding: 15px !important;
        margin: 10px 0 !important;
        border-radius: 0;
        width: 100%;
    }
}

@media (max-width: 480px) {
    .custom-content-text {
        padding: 0px !important;
        margin: 0px 0 !important;
        border-radius: 0;
        width: 100%;
        box-sizing: border-box;
    }
}

/* Ensure background color is visible on all devices */
.custom-content-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: #d6d6d6;
    background-color: #d6d6d6;
    border-radius: 20px;
    z-index: -1;
}

/* Debug styles - remove these in production if not needed */
.custom-content-wrapper {
    min-height: 100px;
    overflow: hidden;
}

/* Force background color on all browsers */
.custom-content-wrapper {
    -webkit-background-color: #d6d6d6 !important;
    -moz-background-color: #d6d6d6 !important;
    -ms-background-color: #d6d6d6 !important;
    -o-background-color: #d6d6d6 !important;
}

/* Additional styling for loaded state */
.custom-content-wrapper.custom-content-loaded {
    background: #d6d6d6 !important;
    background-color: #d6d6d6 !important;
    box-shadow: none !important;
    border: none !important;
    outline: none !important;
}

/* Fallback background for older browsers */
@supports not (display: grid) {
    .custom-content-wrapper {
        background: #d6d6d6 !important;
        background-color: #d6d6d6 !important;
        border: none !important;
        border-left: none !important;
        border-right: none !important;
        border-top: none !important;
        border-bottom: none !important;
    }
}

/* Simple border removal for content wrapper */
.custom-content-wrapper {
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
}

.content-preview,
.content-full {
    line-height: 1.8;
    color: #2c3e50;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 0.5rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.content-preview:hover,
.content-full:hover {
    background: rgba(255,255,255,0.05);
    transform: translateY(-1px);
}

.custom-content-text h2,
.custom-content-text h3,
.custom-content-text h4 {
    color: #1a252f;
    margin-bottom: 1.5rem;
    margin-top: 2.5rem;
    font-family: 'Georgia', 'Times New Roman', serif;
    font-weight: 600;
    line-height: 1.3;
}

.custom-content-text h2 {
    font-size: 1.8rem;
    color: #2c5282;
    border-bottom: 2px solid #ff6b35;
    padding-bottom: 0.5rem;
}

.custom-content-text h3 {
    font-size: 1.5rem;
    color: #1a5f7a;
}

.custom-content-text h4 {
    font-size: 1.3rem;
    color: #2d3748;
}

.custom-content-text p {
    margin-bottom: 1.2rem;
    line-height: 1.7;
    color: #2c3e50;
    font-size: 1rem;
}

.custom-content-text ul,
.custom-content-text ol {
    margin-bottom: 1.5rem;
    padding-left: 2.5rem;
    line-height: 1.7;
}

.custom-content-text li {
    margin-bottom: 0.5rem;
    color: #2c3e50;
}

.custom-content-text ul li {
    list-style-type: disc;
    color: #ff6b35;
}

.custom-content-text ul li::marker {
    color: #ff6b35;
}

.custom-content-text ol li {
    list-style-type: decimal;
    color: #2c3e50;
}

/* Blockquotes and emphasis */
.custom-content-text blockquote {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-left: 4px solid #ff6b35;
    padding: 1.5rem;
    margin: 2rem 0;
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: #495057;
    font-family: 'Georgia', 'Times New Roman', serif;
    font-size: 1.1rem;
    line-height: 1.6;
}

.custom-content-text blockquote p {
    margin: 0;
    color: #495057;
}

.custom-content-text strong {
    color: #1a252f;
    font-weight: 600;
}

.custom-content-text em {
    color: #6c757d;
    font-style: italic;
}

.custom-content-text a {
    color: #ff6b35;
    text-decoration: none;
    border-bottom: 1px solid transparent;
    transition: all 0.3s ease;
}

.custom-content-text a:hover {
    color: #e55a2b;
    border-bottom-color: #ff6b35;
}

.custom-content-text img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    margin: 1.5rem 0;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    border: 3px solid #ffffff;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    transition: all 0.3s ease;
    display: block;
}

.custom-content-text img:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    border-color: #ff6b35;
}

/* Image captions and descriptions */
.custom-content-text figure {
    margin: 2rem 0;
    text-align: center;
}

.custom-content-text figure img {
    margin: 0 0 1rem 0;
}

.custom-content-text figcaption {
    font-size: 0.9rem;
    color: #6c757d;
    font-style: italic;
    margin-top: 0.5rem;
    line-height: 1.4;
    font-family: 'Georgia', serif;
}

/* Responsive image containers */
.custom-content-text .wp-block-image {
    margin: 2rem 0;
    text-align: center;
}

.custom-content-text .wp-block-image img {
    margin: 0;
}

.custom-content-text .wp-block-image figcaption {
    margin-top: 0.8rem;
    font-size: 0.9rem;
    color: #6c757d;
    font-style: italic;
    font-family: 'Georgia', serif;
}

.custom-content-actions {
    text-align: left;
    margin-top: 1.5rem;
    padding-left: 0;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    width: 100%;
    clear: both;
}

/* Mobile responsive custom content actions */
@media (max-width: 768px) {
    .custom-content-actions {
        text-align: center;
        margin-top: 1rem;
        padding: 0;
        justify-content: center;
    }
    
    .read-more-btn {
        padding: 1rem 1.75rem;
        font-size: 0.95rem;
        border-radius: 40px;
        width: auto;
        min-width: 160px;
        letter-spacing: 0.3px;
        box-shadow: 
            0 3px 12px rgba(91, 104, 117, 0.3),
            0 1px 6px rgba(0, 0, 0, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }
    
    .read-more-btn:hover {
        transform: translateY(-1px) scale(1.01);
        letter-spacing: 0.8px;
    }
}

@media (max-width: 480px) {
    .custom-content-actions {
        text-align: center;
        margin-top: 1rem;
        padding: 0;
        justify-content: center;
        width: 100%;
    }
    
    .read-more-btn {
        padding: 0.875rem 1.5rem;
        font-size: 0.9rem;
        border-radius: 35px;
        width: auto;
        min-width: 150px;
        letter-spacing: 0.2px;
        box-shadow: 
            0 2px 10px rgba(91, 104, 117, 0.25),
            0 1px 4px rgba(0, 0, 0, 0.08),
            inset 0 1px 0 rgba(255, 255, 255, 0.15);
    }
    
    .read-more-btn:hover {
        transform: translateY(-1px) scale(1.01);
        letter-spacing: 0.6px;
    }
    
    .read-more-btn i {
        font-size: 0.9rem;
    }
}

.read-more-btn {
    background: linear-gradient(135deg, #4A90E2 0%, rgba(74, 144, 226, 0.8) 100%);
    color: white;
    border: none;
    padding: 1.125rem 2.25rem;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 600;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    text-decoration: none;
    border-radius: 50px;
    box-shadow: 
        0 4px 15px rgba(74, 144, 226, 0.3),
        0 2px 8px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.1);
    margin: 0;
    align-self: flex-start;
    position: relative;
    overflow: hidden;
    min-width: 180px;
    backdrop-filter: blur(10px);
}

.read-more-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.6s ease;
    z-index: 1;
}

.read-more-btn:hover::before {
    left: 100%;
}

.read-more-btn span,
.read-more-btn i {
    position: relative;
    z-index: 2;
}

.read-more-btn:hover {
    background: linear-gradient(135deg, #4a5561 0%, #3a434e 100%);
    transform: translateY(-2px) scale(1.02);
    box-shadow: 
        0 8px 25px rgba(91, 104, 117, 0.4),
        0 4px 15px rgba(0, 0, 0, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
    border-color: rgba(255, 255, 255, 0.2);
    letter-spacing: 1px;
}

.read-more-btn:active {
    transform: translateY(0) scale(0.98);
    box-shadow: 
        0 2px 8px rgba(91, 104, 117, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
}

.read-more-btn i {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 1rem;
    opacity: 0.9;
}

.read-more-btn:hover i {
    transform: translateX(3px) rotate(15deg);
    opacity: 1;
}

/* Package Card Styles - New Design - FORCED FOR DESKTOP */
.packages-grid .package-card-new,
.destination-single-page .package-card-new,
article.package-card-new {
    background: white !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
    transition: all 0.3s ease !important;
    max-width: 600px !important;
    margin: 0 auto !important;
    display: flex !important;
    flex-direction: column !important;
}

.packages-grid .package-card-new:hover,
.destination-single-page .package-card-new:hover,
article.package-card-new:hover {
    transform: translateY(-8px) !important;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15) !important;
}

.package-card-new .package-image-container {
    position: relative !important;
    height: 200px !important;
    overflow: hidden !important;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    flex-shrink: 0 !important;
}

.package-image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.package-card-new:hover .package-image-container img {
    transform: scale(1.05);
}

.package-category-badge {
    position: absolute;
    top: 16px;
    left: 16px;
    background: #ff6b35;
    color: white;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.3);
}

.package-rating-badge {
    position: absolute;
    top: 16px;
    right: 16px;
    background: rgba(255, 255, 255, 0.95);
    color: #333;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.package-rating-badge .fas.fa-star {
    color: #ffd700;
    font-size: 10px;
}

.package-wishlist {
    position: absolute;
    bottom: 16px;
    right: 16px;
    background: rgba(255, 255, 255, 0.95);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.package-wishlist:hover {
    background: #ff6b35;
    color: white;
    transform: scale(1.1);
}

.package-wishlist .far.fa-heart {
    font-size: 16px;
    transition: all 0.3s ease;
}

.package-destination-overlay {
    position: absolute;
    bottom: 16px;
    left: 16px;
    color: white;
}

.package-destination-overlay h3 {
    font-size: 24px;
    font-weight: 700;
    margin: 0;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    letter-spacing: 1px;
}

.package-card-new .package-content-new {
    padding: 20px !important;
    flex: 1 !important;
    display: flex !important;
    flex-direction: column !important;
}

.package-card-new .package-title-new {
    font-size: 20px !important;
    font-weight: 600 !important;
    margin: 0 0 8px 0 !important;
    line-height: 1.3 !important;
    color: #4A90E2 !important;
}

.package-card-new .package-title-new a {
    color: #4A90E2 !important;
    text-decoration: none !important;
    transition: color 0.3s ease !important;
}

.package-card-new .package-title-new a:hover {
    color: #357ABD !important;
}

.package-details {
    margin-bottom: 16px;
}

.package-location {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 8px;
    color: #ff6b35;
    font-weight: 500;
    font-size: 13px;
}

.package-location .fas.fa-map-marker-alt {
    font-size: 12px;
    color: #ff6b35;
}

.package-info {
    display: flex;
    gap: 16px;
    font-size: 13px;
    color: #718096;
}

.package-duration-info,
.package-group-info {
    display: flex;
    align-items: center;
    gap: 5px;
}

.package-duration-info .far.fa-clock,
.package-group-info .fas.fa-users {
    font-size: 11px;
    color: #ff6b35;
}

.package-features {
    margin-bottom: 16px;
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
    flex: 1;
}

.package-features h4 {
    font-size: 14px;
    color: #4A90E2;
    margin: 0 0 12px 0;
    font-weight: 600;
}

.features-icons {
    display: flex;
    justify-content: space-around;
    gap: 20px;
}

.feature-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #718096;
    text-align: center;
    flex: 1;
}

.feature-item i {
    font-size: 18px;
    color: #ff6b35;
    margin-bottom: 4px;
}

.feature-item span {
    font-weight: 500;
}

.package-pricing {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 12px;
    border-top: 1px solid #e2e8f0;
    margin-top: auto;
}

.pricing-left {
    flex: 1;
}

.price-main {
    display: flex;
    align-items: baseline;
    gap: 8px;
    margin-bottom: 6px;
    font-size: 20px;
    font-weight: 700;
    color: #ff6b35;
}

.price-original {
    font-size: 14px;
    color: #a0aec0;
    text-decoration: line-through;
    font-weight: 400;
}

.price-details {
    display: flex;
    align-items: center;
    gap: 10px;
}

.price-per-person {
    font-size: 11px;
    color: #718096;
}

.discount-badge {
    background: #48bb78;
    color: white;
    padding: 3px 6px;
    border-radius: 10px;
    font-size: 9px;
    font-weight: 600;
    text-transform: uppercase;
}

.pricing-right {
    flex-shrink: 0;
}

.view-details-btn {
    background: rgba(255, 107, 53, 0.9);
    color: white;
    padding: 10px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
    border: none;
    cursor: pointer;
}

.view-details-btn:hover {
    background: rgba(255, 107, 53, 0.9);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(255, 107, 53, 0.4);
    color: white;
}

.book-now-btn {
    background: rgba(255, 107, 53, 0.9) !important;
    color: white;
    padding: 10px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    font-size: 13px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
    border: none;
    cursor: pointer;
}

.book-now-btn:hover {
    background: rgba(255, 107, 53, 0.9);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(255, 107, 53, 0.4);
    color: white;
}

/* Grid adjustments for new card design */
.packages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2rem;
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
}

/* Ensure both old and new package cards work well in the grid */
.packages-grid .package-card,
.packages-grid .package-card-new {
    width: 100%;
    max-width: 400px;
    margin: 0 auto;
}

/* Responsive adjustments for new design */
@media (max-width: 768px) {
    .package-card-new {
        max-width: 100%;
    }
    
    .package-content_new {
        padding: 16px;
    }
    
    .features-icons {
        gap: 12px;
    }
    
    .package-pricing {
        flex-direction: column;
        gap: 12px;
        align-items: stretch;
    }
    
    .view-details-btn {
        width: 100%;
        text-align: center;
    }
    
    .package-destination-overlay h3 {
        font-size: 18px;
    }
    
    .packages-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 0 1rem;
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .main-content-container {
        padding: 2rem 0;
    }
    
    .main-content-container .container {
        padding: 0 1rem;
    }
    
    .custom-content-wrapper {
        padding: 2rem;
        margin: 0 !important;
        background: #d6d6d6 !important;
        background-color: #d6d6d6 !important;
        border: none !important;
        border-left: none !important;
        border-right: none !important;
        width: 100% !important;
        max-width: 100% !important;
        left: 0 !important;
        right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        box-sizing: border-box !important;
    }
        border-radius: 16px;
    }
    
    .custom-content-wrapper::before {
        background: #d6d6d6 !important;
    }
}

/* Universal border removal for custom content */
.custom-content-wrapper,
.custom-content-wrapper *,
.custom-content-section,
.custom-content-section *,
.custom-content-text,
.custom-content-text * {
    border: none !important;
    border-left: none !important;
    border-right: none !important;
    border-top: none !important;
    border-bottom: none !important;
    border-width: 0 !important;
    border-style: none !important;
    border-color: transparent !important;
    outline: none !important;
}

/* Ultra-aggressive border removal with high specificity */
body .custom-content-wrapper,
html body .custom-content-wrapper,
.wp-site-blocks .custom-content-wrapper,
.site-content .custom-content-wrapper,
.main-content-container .custom-content-wrapper,
.destination-single-page .custom-content-wrapper {
    border: 0 !important;
    border-width: 0 !important;
    border-style: none !important;
    border-color: transparent !important;
    border-left: 0 !important;
    border-right: 0 !important;
    border-top: 0 !important;
    border-bottom: 0 !important;
    outline: 0 !important;
    outline-width: 0 !important;
    outline-style: none !important;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

/* Remove any pseudo-element borders */
.custom-content-wrapper::before,
.custom-content-wrapper::after,
.custom-content-section::before,
.custom-content-section::after {
    border: none !important;
    outline: none !important;
}

/* Desktop-specific styles to ensure background color visibility */
@media (min-width: 769px) {
    .custom-content-wrapper {
        background: #d6d6d6 !important;
        background-color: #d6d6d6 !important;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
        padding: 0rem;
        border: none !important;
        border-left: none !important;
        border-right: none !important;
        border-top: none !important;
        border-bottom: none !important;
    }
}

/* FINAL MOBILE BORDER FIX - Ultra-aggressive approach */
@media (max-width: 768px) {
    .custom-content-wrapper {
        width: 100vw !important;
        margin-left: calc(-50vw + 50%) !important;
        margin-right: calc(-50vw + 50%) !important;
        padding: 1.5rem 1rem !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        position: relative !important;
        left: 0 !important;
        right: 0 !important;
        transform: none !important;
    }
    
    .custom-content-section {
        width: 100% !important;
        overflow: hidden !important;
        margin: 2rem 0 !important;
        padding: 0 !important;
    }
    
    .custom-content-section .container {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
}

/* Additional border removal for all screen sizes */
@media screen {
    .custom-content-wrapper,
    .custom-content-section,
    .custom-content-text {
        border: 0 !important;
        border-width: 0 !important;
        border-style: none !important;
        border-color: transparent !important;
        outline: 0 !important;
        outline-width: 0 !important;
        outline-style: none !important;
        outline-color: transparent !important;
    }
}
        border-radius: 20px;
    }
    
    .custom-content-wrapper::before {
        background: #d6d6d6 !important;
        border-radius: 20px;
    }
    
    .custom-content-text {
        padding: 0px !important;
        background: transparent !important;
    }
}
    
    .section-divider {
        margin: 2rem auto;
    }
    
    .custom-content-text h2 {
        font-size: 1.6rem;
        margin-top: 2rem;
    }
    
    .custom-content-text h3 {
        font-size: 1.4rem;
        margin-top: 2rem;
    }
    
    .custom-content-text h4 {
        font-size: 1.2rem;
        margin-top: 1.5rem;
    }
    
    .custom-content-text img {
        margin: 1rem 0;
        border-width: 2px;
    }
    
    .custom-content-text blockquote {
        padding: 1rem;
        margin: 1.5rem 0;
        font-size: 1rem;
    }
    
    .read-more-btn {
        padding: 0.7rem 1.2rem;
        font-size: 0.9rem;
        margin: 0;
        align-self: flex-start;
    }
    
    .packages-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 0;
    }
    
    .packages-grid .package-card {
        max-width: 100%;
    }
}

/* Featured Blog Section Styles */
.destination-blog-section {
    margin-top: 5rem;
    padding: 4rem 0;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    position: relative;
    overflow: hidden;
}

.destination-blog-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 107, 53, 0.3), transparent);
}

.blog-section-header {
    text-align: center;
    margin-bottom: 3rem;
    padding: 0 2rem;
}

.blog-section-title {
    font-size: 2.5rem;
    color: #2980b9 !important;
    margin-bottom: 1rem;
    font-weight: 700;
    position: relative;
}

.blog-section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #ff6b35, #e55a2b);
    border-radius: 2px;
}

.blog-section-description {
    font-size: 1.1rem;
    color: #4a5568;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.featured-blogs-magazine {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

.magazine-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
    align-items: start;
}

/* Featured Article (Large Left Side) */
.featured-article {
    position: relative;
    height: 500px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease;
}

.featured-article:hover {
    transform: translateY(-5px);
}

.featured-article-image {
    position: relative;
    width: 100%;
    height: 100%;
}

.featured-article-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.featured-article:hover .featured-article-image img {
    transform: scale(1.05);
}

.featured-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(
        transparent 0%, 
        transparent 40%, 
        rgba(0, 0, 0, 0.3) 70%, 
        rgba(0, 0, 0, 0.8) 100%
    );
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 2rem;
    color: white;
}

.featured-category {
    background: linear-gradient(135deg, #2980b9, #3498db);
    color: white;
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    width: fit-content;
    box-shadow: 0 4px 15px rgba(41, 128, 185, 0.4);
    backdrop-filter: blur(10px);
}

.featured-content {
    transform: translateY(0);
    transition: transform 0.3s ease;
}

.featured-title {
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.featured-title a {
    color: white;
    text-decoration: none;
    transition: color 0.3s ease;
}

.featured-title a:hover {
    color: #3498db;
}

.featured-excerpt {
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    opacity: 0.9;
}

.featured-meta {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    opacity: 0.8;
}

.featured-meta span {
    display: flex;
    align-items: center;
    gap: 6px;
}

.featured-meta i {
    color: #3498db;
    font-size: 0.8rem;
}

.featured-read-btn {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    padding: 12px 24px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
    width: fit-content;
}

.featured-read-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
    color: white;
}

.featured-read-btn i {
    transition: transform 0.3s ease;
}

.featured-read-btn:hover i {
    transform: translateX(3px);
}

/* Side Articles (Right Side) */
.side-articles {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.side-article {
    display: flex;
    gap: 1rem;
    background: white;
    border-radius: 15px;
    padding: 1rem;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.side-article:hover {
    transform: translateX(5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    border-color: rgba(41, 128, 185, 0.2);
}

.side-article-image {
    position: relative;
    width: 80px;
    height: 80px;
    flex-shrink: 0;
    border-radius: 12px;
    overflow: hidden;
}

.side-article-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.side-article:hover .side-article-image img {
    transform: scale(1.1);
}

.side-category {
    position: absolute;
    top: 4px;
    left: 4px;
    background: rgba(41, 128, 185, 0.9);
    color: white;
    padding: 2px 6px;
    border-radius: 8px;
    font-size: 8px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.side-article-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.side-title {
    font-size: 0.9rem;
    font-weight: 600;
    line-height: 1.3;
    margin-bottom: 0.5rem;
}

.side-title a {
    color: #2c3e50;
    text-decoration: none;
    transition: color 0.3s ease;
}

.side-title a:hover {
    color: #2980b9;
}

.side-meta {
    display: flex;
    gap: 0.8rem;
    font-size: 0.75rem;
    color: #7f8c8d;
    margin-bottom: 0.5rem;
}

.side-excerpt {
    font-size: 0.8rem;
    color: #5a6c7d;
    line-height: 1.4;
    margin: 0;
}

/* No Blogs Message */
.no-blogs-message {
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 20px;
    color: #5a6c7d;
    border: 2px dashed #cbd5e0;
}

.no-blogs-icon {
    font-size: 4rem;
    color: #2980b9;
    margin-bottom: 1.5rem;
    opacity: 0.7;
}

.no-blogs-message h3 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: #2c3e50;
    font-weight: 600;
}

.no-blogs-message p {
    font-size: 1.1rem;
    line-height: 1.6;
    max-width: 500px;
    margin: 0 auto;
}

.blog-section-footer {
    text-align: center;
    margin-top: 3rem;
    padding: 0 2rem;
}

.view-all-blogs-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #ff6b35 0%, #e55a2b 100%);
    color: white;
    padding: 12px 30px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(255, 107, 53, 0.3);
    border: 2px solid transparent;
}

.view-all-blogs-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
    border-color: rgba(255, 255, 255, 0.3);
    color: white;
}

.view-all-blogs-btn i {
    transition: transform 0.3s ease;
    font-size: 0.9rem;
}

.view-all-blogs-btn:hover i {
    transform: translateX(3px);
}

/* Responsive Design for Blog Section */
@media (max-width: 768px) {
    .destination-blog-section {
        margin-top: 1rem;
        padding: 0 1rem;
    }
    
    .blog-section-header {
        padding: 0 1rem;
        margin-bottom: 2rem;
    }
    
    .blog-section-title {
        font-size: 2rem;
        margin-bottom: 0.8rem;
    }
    
    .featured-blogs-magazine {
        padding: 0 1rem;
    }
    
    .magazine-layout {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .featured-article {
        height: 400px;
    }
    
    .featured-title {
        font-size: 1.5rem;
    }
    
    .featured-excerpt {
        font-size: 1rem;
    }
    
    .featured-meta {
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .side-articles {
        gap: 1rem;
    }
    
    .side-article {
        flex-direction: column;
        text-align: center;
    }
    
    .side-article-image {
        width: 100%;
        height: 150px;
        align-self: center;
    }
    
    .side-category {
        top: 8px;
        left: 8px;
        padding: 4px 8px;
        font-size: 10px;
    }
    
    .side-title {
        font-size: 1rem;
    }
    
    .no-blogs-message {
        padding: 3rem 1.5rem;
    }
    
    .no-blogs-icon {
        font-size: 3rem;
    }
    
    .no-blogs-message h3 {
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    .destination-blog-section {
        margin-top: 0.5rem;
        padding: 1.5rem 0;
    }
    
    .blog-section-header {
        margin-bottom: 1.5rem;
        padding: 0 1rem;
    }
    
    .blog-section-title {
        font-size: 1.8rem;
    }
    
    .featured-blogs-magazine {
        padding: 0 0.5rem;
    }
    
    .featured-article {
        height: 350px;
    }
    
    .featured-overlay {
        padding: 1.5rem;
    }
    
    .featured-title {
        font-size: 1.3rem;
    }
    
    .featured-excerpt {
        font-size: 0.9rem;
    }
    
    .featured-meta {
        font-size: 0.8rem;
    }
    
    .side-article {
        padding: 0.8rem;
    }
    
    .side-article-image {
        height: 120px;
    }
}

/* FINAL READ MORE BUTTON COLOR OVERRIDE */
.read-more-btn,
button.read-more-btn,
.custom-content-wrapper .read-more-btn {
    background: linear-gradient(135deg, #4A90E2 0%, rgba(74, 144, 226, 0.8) 100%) !important;
    box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3) !important;
}

/* FINAL SECTION TITLE COLOR OVERRIDE - FORCE #2980b9 */
.featured-packages-section .section-title,
h2.section-title,
.section-header .section-title {
    color: #2980b9 !important;
}

/* Mobile Responsive - Section Titles */
@media (max-width: 768px) {
    .featured-packages-section .section-title,
    h2.section-title,
    .section-header .section-title {
        margin-top: -57px;
    }
}
</style>

<script>
function toggleCustomContent() {
    const contentPreview = document.querySelector('.content-preview');
    const contentFull = document.querySelector('.content-full');
    const readMoreText = document.querySelector('.read-more-text');
    const readLessText = document.querySelector('.read-less-text');
    const readMoreIcon = document.querySelector('.read-more-icon');
    const readLessIcon = document.querySelector('.read-less-icon');
    
    if (contentFull.style.display === 'none' || contentFull.style.display === '') {
        // Show full content
        contentPreview.style.display = 'none';
        contentFull.style.display = 'block';
        readMoreText.style.display = 'none';
        readLessText.style.display = 'inline';
        readMoreIcon.style.display = 'none';
        readLessIcon.style.display = 'inline';
    } else {
        // Show preview content
        contentPreview.style.display = 'block';
        contentFull.style.display = 'none';
        readMoreText.style.display = 'inline';
        readLessText.style.display = 'none';
        readMoreIcon.style.display = 'inline';
        readLessIcon.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Add smooth scrolling for internal links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Auto-submit filter form when any filter changes
    const filterSelects = document.querySelectorAll('#package-filter-form select');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('package-filter-form').submit();
        });
    });
    
    // View toggle functionality
    const gridViewBtn = document.querySelector('.grid-view');
    const listViewBtn = document.querySelector('.list-view');
    const packagesGrid = document.querySelector('.packages-grid');
    
    if (gridViewBtn && listViewBtn && packagesGrid) {
        gridViewBtn.addEventListener('click', function() {
            gridViewBtn.classList.add('active');
            listViewBtn.classList.remove('active');
            packagesGrid.classList.remove('list-layout');
            packagesGrid.classList.add('grid-layout');
        });
        
        listViewBtn.addEventListener('click', function() {
            listViewBtn.classList.add('active');
            gridViewBtn.classList.remove('active');
            packagesGrid.classList.remove('grid-layout');
            packagesGrid.classList.add('list-layout');
        });
    }
    
    // Ensure custom content background color is applied
    const customContentWrapper = document.querySelector('.custom-content-wrapper');
    if (customContentWrapper) {
        // Force background color application
        customContentWrapper.style.setProperty('background', '#d6d6d6', 'important');
        customContentWrapper.style.setProperty('background-color', '#d6d6d6', 'important');
        
        // Add a class for additional styling if needed
        customContentWrapper.classList.add('custom-content-loaded');
        
        // Debug log
        console.log('Custom content wrapper background color applied:', customContentWrapper.style.background);
    }
    
    // Force padding application for custom content text
    const customContentText = document.querySelector('.custom-content-text');
    if (customContentText) {
        // Force padding application
        customContentText.style.setProperty('padding', '20px', 'important');
        customContentText.style.setProperty('margin', '20px', 'important');
        customContentText.style.setProperty('background', 'rgba(255,255,255,0.3)', 'important');
        customContentText.style.setProperty('border', 'none', 'important');
        customContentText.style.setProperty('border-width', '0', 'important');
        customContentText.style.setProperty('box-shadow', 'none', 'important');
        
        // Debug log
        console.log('Custom content text padding applied:', customContentText.style.padding);
        console.log('Custom content text styles:', customContentText.style.cssText);
    }
});
</script>

<?php get_footer(); ?>
