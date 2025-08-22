<?php
/**
 * Template part for displaying a simple package card
 */

$post_id = get_the_ID();
$title = get_the_title();
$price = get_post_meta($post_id, 'price', true) ?: '15,000';
$old_price = get_post_meta($post_id, 'old_price', true) ?: '20,000';
$duration = get_post_meta($post_id, 'duration', true) ?: '5 Days 4 Nights';
$location = get_post_meta($post_id, 'trip_location', true) ?: 'India';
$rating = get_post_meta($post_id, 'rating', true) ?: '4.8';

// Get thumbnail
$thumbnail_url = get_the_post_thumbnail_url($post_id, 'large');
if (!$thumbnail_url) {
    $thumbnail_url = 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80';
}

// Format price
$formatted_price = is_numeric($price) ? number_format(floatval($price)) : $price;
$formatted_old_price = ($old_price && is_numeric($old_price)) ? number_format(floatval($old_price)) : $old_price;

// Calculate discount
$discount = '';
if ($old_price && $price && is_numeric($old_price) && is_numeric($price)) {
    $discount_amount = (($old_price - $price) / $old_price) * 100;
    $discount = round($discount_amount) . '% OFF';
}
?>

<div class="simple-package-card">
    <div class="card-image">
        <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($title); ?>">
        <?php if ($discount) : ?>
            <div class="discount-tag"><?php echo esc_html($discount); ?></div>
        <?php endif; ?>
        <div class="rating-tag">
            <i class="fas fa-star"></i>
            <?php echo esc_html($rating); ?>
        </div>
    </div>
    
    <div class="card-content">
        <h3 class="package-name"><?php echo esc_html($title); ?></h3>
        
        <div class="package-details">
            <div class="detail-item">
                <i class="fas fa-map-marker-alt"></i>
                <span><?php echo esc_html($location); ?></span>
            </div>
            <div class="detail-item">
                <i class="fas fa-calendar-alt"></i>
                <span><?php echo esc_html($duration); ?></span>
            </div>
        </div>
        
        <div class="card-footer">
            <div class="price-section">
                <div class="current-price">₹<?php echo esc_html($formatted_price); ?></div>
                <?php if ($formatted_old_price && $formatted_old_price !== $formatted_price) : ?>
                    <div class="original-price">₹<?php echo esc_html($formatted_old_price); ?></div>
                <?php endif; ?>
                <div class="price-note">Per Person</div>
            </div>
            <a href="<?php the_permalink(); ?>" class="book-now-btn">Book Now</a>
        </div>
    </div>
</div>

<style>
.simple-package-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
    max-width: 350px;
    margin: 0 auto;
}

.simple-package-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.card-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.simple-package-card:hover .card-image img {
    transform: scale(1.05);
}

.discount-tag {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #e74c3c;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
}

.rating-tag {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255, 255, 255, 0.9);
    color: #333;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 3px;
}

.rating-tag i {
    color: #f39c12;
    font-size: 11px;
}

.card-content {
    padding: 20px;
}

.package-name {
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
    margin: 0 0 15px 0;
    line-height: 1.3;
}

.package-details {
    margin-bottom: 20px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
    font-size: 14px;
    color: #7f8c8d;
}

.detail-item i {
    color: #3498db;
    font-size: 12px;
    width: 12px;
}

.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #ecf0f1;
    padding-top: 15px;
}

.price-section {
    flex: 1;
}

.current-price {
    font-size: 20px;
    font-weight: 700;
    color: #27ae60;
    line-height: 1;
}

.original-price {
    font-size: 14px;
    color: #bdc3c7;
    text-decoration: line-through;
    margin-top: 2px;
}

.price-note {
    font-size: 11px;
    color: #95a5a6;
    margin-top: 2px;
}

.book-now-btn {
    background: #3498db;
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.book-now-btn:hover {
    background: #2980b9;
    transform: translateY(-2px);
    color: white;
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
}

/* Responsive design */
@media (max-width: 768px) {
    .simple-package-card {
        max-width: 100%;
    }
    
    .card-content {
        padding: 15px;
    }
    
    .card-footer {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .book-now-btn {
        text-align: center;
        width: 100%;
    }
}
</style>
