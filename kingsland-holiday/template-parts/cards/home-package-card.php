<?php
/**
 * Template part for displaying a package card - New Design
 */

// Debug: Add HTML comment to identify template part
echo '<!-- LOADING TEMPLATE PART: home-package-card.php -->';

$post_id = get_the_ID();

// Safely get package data with fallbacks
$title = get_the_title() ?: 'Tour Package';
$price = get_post_meta($post_id, 'price', true) ?: '3478';
$old_price = get_post_meta($post_id, 'old_price', true) ?: '28940';
$duration = get_post_meta($post_id, 'duration', true) ?: '4 days 3 nights';
$location = get_post_meta($post_id, 'trip_location', true) ?: 'Goa - Himachal Pradesh - Kashmir';
$rating = get_post_meta($post_id, 'rating', true) ?: '4.9';
$reviews = get_post_meta($post_id, 'reviews', true) ?: '482';
$category = get_post_meta($post_id, 'category', true) ?: 'Heritage';
$group_size = get_post_meta($post_id, 'group_size', true) ?: '2-25 People';

// Get thumbnail
$thumbnail_url = get_the_post_thumbnail_url($post_id, 'large');
if (!$thumbnail_url) {
    $thumbnail_url = 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
}

// Format numbers safely
$formatted_price = is_numeric($price) ? number_format(floatval($price)) : $price;
$formatted_old_price = ($old_price && is_numeric($old_price)) ? number_format(floatval($old_price)) : $old_price;
$formatted_rating = is_numeric($rating) ? number_format(floatval($rating), 1) : $rating;

// Get destination name for overlay
$destination_terms = wp_get_post_terms($post_id, 'destination');
$destination_name = '';

// Check if we're on a destination page and use that destination name
if (is_tax('destination')) {
    $queried_destination = get_queried_object();
    $destination_name = strtoupper($queried_destination->name);
} elseif (!empty($destination_terms)) {
    $destination_name = strtoupper($destination_terms[0]->name);
} else {
    $destination_name = 'KASHMIR';
}
?>

<article class="package-card-new" data-package-id="<?php echo esc_attr($post_id); ?>">
    <div class="package-image-container">
        <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
        
        <!-- Category Badge -->
        <div class="package-category-badge">
            <?php echo esc_html($category); ?>
        </div>
        
        <!-- Rating Badge -->
        <div class="package-rating-badge">
            <i class="fas fa-star"></i>
            <?php echo esc_html($formatted_rating); ?> (<?php echo esc_html($reviews); ?>)
        </div>
        
        <!-- Wishlist Heart -->
        <div class="package-wishlist">
            <i class="far fa-heart"></i>
        </div>
        
        <!-- Destination Title Overlay -->
        <div class="package-destination-overlay">
            <h3><?php echo esc_html($destination_name); ?></h3>
        </div>
    </div>
    
    <div class="package-content-new">
        <h3 class="package-title-new">
            <a href="<?php echo esc_url(get_permalink()); ?>"><?php echo esc_html($title); ?></a>
        </h3>
        
        <!-- Package Details -->
        <div class="package-details">
            <div class="package-location">
                <i class="fas fa-map-marker-alt"></i>
                <?php echo esc_html($location); ?>
            </div>
            
            <div class="package-info">
                <span class="package-duration-info">
                    <i class="far fa-clock"></i>
                    <?php echo esc_html($duration); ?>
                </span>
                
                <span class="package-group-info">
                    <i class="fas fa-users"></i>
                    <?php echo esc_html($group_size); ?>
                </span>
            </div>
        </div>
        
        <!-- Package Features -->
        <div class="package-features">
            <h4>Package Features</h4>
            <div class="features-icons">
                <div class="feature-item">
                    <i class="fas fa-user-tie"></i>
                    <span>Guide</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-hotel"></i>
                    <span>Hotel</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-utensils"></i>
                    <span>Meal</span>
                </div>
            </div>
        </div>
        
        <!-- Pricing Section -->
        <div class="package-pricing">
            <div class="pricing-left">
                <div class="price-main">
                    ₹<?php echo esc_html($formatted_price); ?>
                    <?php if ($formatted_old_price && $formatted_old_price !== $formatted_price) : ?>
                        <span class="price-original">₹<?php echo esc_html($formatted_old_price); ?></span>
                    <?php endif; ?>
                </div>
                <div class="price-details">
                    <span class="price-per-person">Per Person</span>
                    <span class="discount-badge">100% OFF</span>
                </div>
            </div>
            <div class="pricing-right">
                <a href="<?php echo esc_url(get_permalink()); ?>" class="view-details-btn">
                    View Details
                </a>
            </div>
        </div>
    </div>
</article>
