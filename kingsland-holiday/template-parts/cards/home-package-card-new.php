<?php
/**
 * Template part for displaying a package card on homepage - Exact match to design
 */

$post_id = get_the_ID();
$package_data = array(
    'title' => get_the_title(),
    'price' => get_post_meta($post_id, 'price', true),
    'old_price' => get_post_meta($post_id, 'old_price', true),
    'duration' => get_post_meta($post_id, 'duration', true),
    'location' => get_post_meta($post_id, 'trip_location', true),
    'rating' => get_post_meta($post_id, 'rating', true),
    'deal' => get_post_meta($post_id, 'deal', true),
    'deal_text' => get_post_meta($post_id, 'deal_text', true),
    'highlights' => maybe_unserialize(get_post_meta($post_id, 'highlights', true)),
    'max_people' => get_post_meta($post_id, 'max_people', true),
    'category' => get_post_meta($post_id, 'package_category', true),
);

$thumbnail_url = get_the_post_thumbnail_url($post_id, 'large');
if (!$thumbnail_url) {
    $thumbnail_url = 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
}

// Generate random review count if not set
$review_count = get_post_meta($post_id, 'review_count', true) ?: rand(50, 500);

// Format price
$price = $package_data['price'] ? number_format(floatval($package_data['price'])) : '18,000';
$old_price = $package_data['old_price'] ? number_format(floatval($package_data['old_price'])) : '22,000';

// Calculate discount percentage
$discount_percent = '';
if ($package_data['old_price'] && $package_data['price']) {
    $discount = (($package_data['old_price'] - $package_data['price']) / $package_data['old_price']) * 100;
    $discount_percent = round($discount) . '% OFF';
}

// Format duration
$duration = $package_data['duration'] ?: '6 Days 5 Nights';

// Format people
$max_people = $package_data['max_people'] ?: '2-25 People';

// Package category
$category = $package_data['category'] ?: 'Heritage';

// Rating
$rating = $package_data['rating'] ? number_format(floatval($package_data['rating']), 1) : '4.9';

// Default highlights if none exist
if (!$package_data['highlights'] || !is_array($package_data['highlights'])) {
    $package_data['highlights'] = ['Taj Mahal', 'Red Fort', 'Hawa Mahal'];
}
?>

<article class="home-package-card package-card" data-package-id="<?php echo esc_attr($post_id); ?>">
    <div class="package-image">
        <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($package_data['title']); ?>">
        
        <!-- Category Badge -->
        <div class="package-category-badge">
            <?php echo esc_html($category); ?>
        </div>
        
        <!-- Rating Badge -->
        <div class="package-rating-badge">
            <i class="fas fa-star"></i>
            <span class="rating-number"><?php echo esc_html($rating); ?></span>
            <span class="rating-count">(<?php echo esc_html($review_count); ?>)</span>
        </div>
        
        <!-- Wishlist Button -->
        <button class="wishlist-btn" data-package-id="<?php echo esc_attr($post_id); ?>">
            <i class="far fa-heart"></i>
        </button>
    </div>
    
    <div class="package-content">
        <h3 class="package-title">
            <a href="<?php the_permalink(); ?>"><?php echo esc_html($package_data['title']); ?></a>
        </h3>
        
        <?php if ($package_data['location']) : ?>
            <div class="package-location">
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo esc_html($package_data['location']); ?></span>
            </div>
        <?php endif; ?>
        
        <!-- <div class="package-description">
            <?php 
            $description = get_the_excerpt();
            if (!$description) {
                $description = 'Classic India tour covering three iconic cities and the magnificent Taj Mahal.';
            }
            echo wp_trim_words($description, 20, '...');
            ?>
        </div> -->
        
        <div class="package-meta">
            <div class="meta-item">
                <i class="fas fa-clock"></i>
                <span><?php echo esc_html($duration); ?></span>
            </div>
            <div class="meta-item">
                <i class="fas fa-users"></i>
                <span><?php echo esc_html($max_people); ?></span>
            </div>
        </div>
        
        <div class="package-highlights">
            <h4>Highlights</h4>
            <div class="highlights-tags">
                <?php foreach (array_slice($package_data['highlights'], 0, 3) as $highlight) : ?>
                    <span class="highlight-tag"><?php echo esc_html($highlight); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="package-footer">
            <div class="package-price">
                <div class="price-container">
                    <span class="currency">₹</span>
                    <span class="current-price"><?php echo esc_html($price); ?></span>
                    <?php if ($old_price && $old_price !== $price) : ?>
                        <span class="old-price">₹<?php echo esc_html($old_price); ?></span>
                    <?php endif; ?>
                </div>
                <div class="price-details">
                    <span class="per-person">Per Person</span>
                    <?php if ($discount_percent) : ?>
                        <span class="discount-badge"><?php echo esc_html($discount_percent); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            
            <a href="<?php the_permalink(); ?>" class="view-details-btn">
                View Details
            </a>
        </div>
    </div>
</article>

<style>
/* Home Package Card inherits from main package card styles */
.home-package-card.package-card {
    /* All styles are inherited from the main package card */
}

/* Make title clickable in homepage cards */
.home-package-card .package-title a {
    color: inherit;
    text-decoration: none;
}

.home-package-card .package-title a:hover {
    color: #ff6b35;
}
</style>
