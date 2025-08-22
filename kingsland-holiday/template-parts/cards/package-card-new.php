<?php
/**
 * Template part for displaying a package card - Exact match to design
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
    'package_features' => maybe_unserialize(get_post_meta($post_id, 'package_features', true)),
    'max_people' => get_post_meta($post_id, 'group_size', true),
    'category' => get_post_meta($post_id, 'package_type', true),
    'featured' => get_post_meta($post_id, 'featured', true),
);

// Get featured image or package gallery first image
$thumbnail_url = get_the_post_thumbnail_url($post_id, 'large');
if (!$thumbnail_url) {
    // Try to get first gallery image if no featured image
    $gallery_images = get_post_meta($post_id, 'package_gallery', true);
    if (!empty($gallery_images) && is_array($gallery_images)) {
        $first_image_id = $gallery_images[0];
        $thumbnail_url = wp_get_attachment_image_url($first_image_id, 'large');
    }
    
    // Fallback to default image
    if (!$thumbnail_url) {
        $thumbnail_url = get_template_directory_uri() . '/assets/images/default-package.jpg';
    }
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

// Default package features if none exist
$available_features = [
    'guide' => ['icon' => 'fas fa-user-tie', 'label' => 'Guide', 'fallback' => '👨‍💼'],
    'hotel' => ['icon' => 'fas fa-bed', 'label' => 'Hotel', 'fallback' => '🏨'],
    'meal' => ['icon' => 'fas fa-utensils', 'label' => 'Meal', 'fallback' => '🍽️'],
    'transportation' => ['icon' => 'fas fa-car', 'label' => 'Transportation', 'fallback' => '🚗'],
    'sightseeing' => ['icon' => 'fas fa-camera', 'label' => 'Sightseeing', 'fallback' => '📸']
];

$selected_features = $package_data['package_features'] && is_array($package_data['package_features']) 
    ? $package_data['package_features'] 
    : ['guide', 'hotel', 'meal']; // Default features
?>

<article class="package-card" data-package-id="<?php echo esc_attr($post_id); ?>">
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
            <?php echo esc_html($package_data['title']); ?>
        </h3>
        
        <?php if ($package_data['location']) : ?>
            <div class="package-location">
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo esc_html($package_data['location']); ?></span>
            </div>
        <?php endif; ?>
        
        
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
        
        <div class="package-features">
            <h4>Package Features</h4>
            <div class="features-grid">
                <?php foreach (array_slice($selected_features, 0, 5) as $feature_key) : ?>
                    <?php if (isset($available_features[$feature_key])) : ?>
                        <div class="feature-item">
                            <i class="<?php echo esc_attr($available_features[$feature_key]['icon']); ?>" aria-hidden="true">
                                <span class="icon-fallback"><?php echo esc_html($available_features[$feature_key]['fallback']); ?></span>
                            </i>
                            <span><?php echo esc_html($available_features[$feature_key]['label']); ?></span>
                        </div>
                    <?php endif; ?>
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
/* Package Card Design - Exact Match to Image */
.package-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    position: relative;
    border: 1px solid #f0f0f0;
    max-width: 320px;
    margin: 0 auto;
}

.package-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.package-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.package-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.package-card:hover .package-image img {
    transform: scale(1.05);
}

/* Category Badge (Orange) */
.package-category-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #ff6b35;
    color: white;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
    box-shadow: 0 2px 8px rgba(255, 107, 53, 0.3);
}

/* Rating Badge (Top Right) */
.package-rating-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 4px 8px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.package-rating-badge i {
    color: #ffd700;
    font-size: 12px;
}

.package-rating-badge .rating-number {
    color: #2c3e50;
    font-weight: 700;
}

.package-rating-badge .rating-count {
    color: #666;
    font-size: 11px;
}

/* Wishlist Button */
.wishlist-btn {
    position: absolute;
    bottom: 12px;
    right: 12px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.95);
    color: #666;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
}

.wishlist-btn:hover {
    background: #ff6b35;
    color: white;
    transform: scale(1.1);
}

.wishlist-btn.active {
    background: #ff6b35;
    color: white;
}

.wishlist-btn i {
    font-size: 16px;
}

/* Package Content */
.package-content {
    padding: 20px;
}

.package-title {
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
    margin: 0 0 8px 0;
    line-height: 1.3;
}

.package-location {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 12px;
    color: #666;
    font-size: 14px;
}

.package-location i {
    color: #ff6b35;
    font-size: 12px;
}

.package-description {
    color: #666;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 16px;
}

.package-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 16px;
    padding-bottom: 16px;
    border-bottom: 1px solid #f0f0f0;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #666;
    font-size: 13px;
}

.meta-item i {
    color: #ff6b35;
    font-size: 12px;
}

/* Package Features Section */
.package-features {
    margin-bottom: 20px;
}

.package-features h4 {
    font-size: 14px;
    font-weight: 600;
    color: #2c3e50;
    margin: 0 0 12px 0;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
    gap: 12px;
}

.feature-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 12px 8px;
    background: #f8f9fa;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.feature-item:hover {
    background: #fff;
    border-color: #ff6b35;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.1);
}

.feature-item i {
    color: #ff6b35;
    font-size: 18px;
    margin-bottom: 6px;
    position: relative;
    font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", "Font Awesome 6 Pro", "FontAwesome", sans-serif;
    font-weight: 900;
}

/* Icon fallback for when Font Awesome doesn't load */
.icon-fallback {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 16px;
    font-family: "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", sans-serif;
    opacity: 0;
    transition: opacity 0.3s ease;
}

/* Show fallback when Font Awesome fails to load */
.feature-item i:not([class*="fa-"]) .icon-fallback,
.feature-item i:before:empty + .icon-fallback {
    opacity: 1;
}

.feature-item span {
    font-size: 11px;
    font-weight: 500;
    color: #2c3e50;
    line-height: 1.2;
}

/* Package Footer */
.package-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
}

.package-price {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.price-container {
    display: flex;
    align-items: baseline;
    gap: 4px;
    margin-bottom: 4px;
}

.currency {
    font-size: 16px;
    font-weight: 700;
    color: #ff6b35;
}

.current-price {
    font-size: 20px;
    font-weight: 700;
    color: #ff6b35;
    line-height: 1;
}

.old-price {
    font-size: 14px;
    color: #999;
    text-decoration: line-through;
    margin-left: 4px;
}

.price-details {
    display: flex;
    align-items: center;
    gap: 8px;
}

.per-person {
    font-size: 12px;
    color: #666;
}

.discount-badge {
    background: #28a745;
    color: white;
    padding: 2px 6px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
}

/* View Details Button */
.view-details-btn {
    background: #ff6b35;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.view-details-btn:hover {
    background: #e55a2b;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
}

/* List View Adjustments */
.packages-grid.list-view .package-card {
    max-width: none;
    display: flex;
    flex-direction: row;
    align-items: stretch;
}

.packages-grid.list-view .package-image {
    width: 280px;
    height: 200px;
    flex-shrink: 0;
}

.packages-grid.list-view .package-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 24px;
}

.packages-grid.list-view .package-footer {
    margin-top: auto;
}

.packages-grid.list-view .wishlist-btn {
    position: static;
    margin-top: 12px;
    align-self: flex-start;
}

/* Responsive Design */
@media (max-width: 768px) {
    .package-card {
        max-width: 100%;
    }
    
    .packages-grid.list-view .package-card {
        flex-direction: column;
    }
    
    .packages-grid.list-view .package-image {
        width: 100%;
        height: 200px;
    }
    
    .packages-grid.list-view .package-content {
        padding: 20px;
    }
    
    .package-footer {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }
    
    .package-meta {
        flex-direction: column;
        gap: 8px;
    }
    
    .highlights-tags {
        gap: 4px;
    }
    
    .feature-item {
        padding: 8px 6px;
    }
    
    .feature-item i {
        font-size: 16px;
        margin-bottom: 4px;
    }
    
    .feature-item span {
        font-size: 10px;
    }
}

@media (max-width: 480px) {
    .package-content {
        padding: 16px;
    }
    
    .package-title {
        font-size: 16px;
    }
    
    .current-price {
        font-size: 18px;
    }
    
    .view-details-btn {
        padding: 8px 16px;
        font-size: 13px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ensure Font Awesome is loaded
    function ensureFontAwesome() {
        // Check if Font Awesome is loaded
        const testElement = document.createElement('i');
        testElement.className = 'fas fa-heart';
        testElement.style.position = 'absolute';
        testElement.style.left = '-9999px';
        document.body.appendChild(testElement);
        
        const computedStyle = window.getComputedStyle(testElement, ':before');
        const isLoaded = computedStyle.content !== 'none' && computedStyle.content !== '';
        
        document.body.removeChild(testElement);
        
        if (!isLoaded) {
            // Load Font Awesome if not already loaded
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css';
            link.integrity = 'sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==';
            link.crossOrigin = 'anonymous';
            link.referrerPolicy = 'no-referrer';
            document.head.appendChild(link);
        }
    }
    
    // Call the function
    ensureFontAwesome();
    
    // Wishlist functionality
    const wishlistBtns = document.querySelectorAll('.wishlist-btn');
    
    wishlistBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const packageId = this.dataset.packageId;
            const icon = this.querySelector('i');
            
            // Toggle wishlist state
            if (this.classList.contains('active')) {
                this.classList.remove('active');
                icon.className = 'far fa-heart';
                // Remove from localStorage
                removeFromWishlist(packageId);
            } else {
                this.classList.add('active');
                icon.className = 'fas fa-heart';
                // Add to localStorage
                addToWishlist(packageId);
            }
        });
    });
    
    // Load wishlist state from localStorage
    loadWishlistState();
    
    function addToWishlist(packageId) {
        let wishlist = JSON.parse(localStorage.getItem('kingsland_wishlist') || '[]');
        if (!wishlist.includes(packageId)) {
            wishlist.push(packageId);
            localStorage.setItem('kingsland_wishlist', JSON.stringify(wishlist));
        }
    }
    
    function removeFromWishlist(packageId) {
        let wishlist = JSON.parse(localStorage.getItem('kingsland_wishlist') || '[]');
        wishlist = wishlist.filter(id => id !== packageId);
        localStorage.setItem('kingsland_wishlist', JSON.stringify(wishlist));
    }
    
    function loadWishlistState() {
        const wishlist = JSON.parse(localStorage.getItem('kingsland_wishlist') || '[]');
        
        wishlistBtns.forEach(btn => {
            const packageId = btn.dataset.packageId;
            if (wishlist.includes(packageId)) {
                btn.classList.add('active');
                btn.querySelector('i').className = 'fas fa-heart';
            }
        });
    }
});
</script>
