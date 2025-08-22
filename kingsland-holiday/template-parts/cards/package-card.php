<article class="package-card">
    <div class="package-image">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('medium_large'); ?>
        <?php else : ?>
            <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="<?php the_title(); ?>">
        <?php endif; ?>
        
        <!-- Destination Overlay -->
        <div class="destination-overlay">
            <?php 
            $destinations = get_the_terms(get_the_ID(), 'destination');
            if ($destinations && !is_wp_error($destinations)) {
                echo esc_html($destinations[0]->name);
            }
            ?>
        </div>
        
        <!-- Heritage Badge -->
        <div class="heritage-badge">
            <span>Heritage</span>
        </div>
        
        <!-- Rating Badge -->
        <div class="rating-badge">
            <i class="fas fa-star"></i>
            <span>4.9 (482)</span>
        </div>
        
        <!-- Favorite Icon -->
        <div class="favorite-icon">
            <i class="fas fa-heart"></i>
        </div>
    </div>
    
    <div class="package-content">
        <h3 class="package-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>
        
        <div class="package-meta">
            <span class="package-location">
                <i class="fas fa-map-marker-alt"></i>
                <?php 
                $destinations = get_the_terms(get_the_ID(), 'destination');
                if ($destinations && !is_wp_error($destinations)) {
                    echo esc_html($destinations[0]->name);
                }
                ?>
            </span>
            <span class="package-duration">
                <i class="fas fa-clock"></i>
                <?php echo get_post_meta(get_the_ID(), 'duration', true) ?: '4 days 3 nights'; ?>
            </span>
            <span class="package-people">
                <i class="fas fa-users"></i>
                2-25 People
            </span>
        </div>
        
        <!-- Package Features -->
        <div class="package-features">
            <div class="feature-item">
                <i class="fas fa-user"></i>
                <span>Guide</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-bed"></i>
                <span>Hotel</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-utensils"></i>
                <span>Meal</span>
            </div>
        </div>
        
        <div class="package-footer">
            <div class="package-pricing">
                <div class="current-price">
                    <span class="price-amount">₹<?php echo get_post_meta(get_the_ID(), 'price', true) ?: '3,478'; ?></span>
                    <span class="price-original">₹<?php echo get_post_meta(get_the_ID(), 'original_price', true) ?: '938,949'; ?></span>
                </div>
                <div class="price-details">
                    <span class="price-note">Per Person</span>
                    <span class="discount-badge">100% OFF</span>
                </div>
            </div>
            
            <a href="<?php the_permalink(); ?>" class="view-details-btn">
                View Details
            </a>
        </div>
    </div>
</article>

<style>
.package-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    width: 100%;
    max-width: 400px;
    margin: 0 auto;
}

.package-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.2);
}

.package-image {
    position: relative;
    height: 220px;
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

/* Destination Overlay */
.destination-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 1rem 2rem;
    border-radius: 8px;
    font-size: 1.4rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    min-width: 120px;
    text-align: center;
}

/* Heritage Badge */
.heritage-badge {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: #ff6b35;
    color: white;
    padding: 0.5rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
}

/* Rating Badge */
.rating-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 0.5rem 0.8rem;
    border-radius: 20px;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
}

.rating-badge i {
    color: #ffd700;
}

/* Favorite Icon */
.favorite-icon {
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    background: white;
    color: #ff6b35;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.favorite-icon:hover {
    transform: scale(1.1);
    color: #e55a2b;
}

.favorite-icon i {
    font-size: 1.1rem;
}

.package-content {
    padding: 1.5rem;
}

.package-title {
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 1.2rem;
    line-height: 1.3;
    color: #1a5f7a;
}

.package-title a {
    color: #2c5282;
    text-decoration: none;
    transition: color 0.3s ease;
}

.package-title a:hover {
    color: #007cba;
}

.package-meta {
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    color: #6b7280;
}

.package-meta span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.package-meta i {
    color: #dc2626;
    font-size: 0.9rem;
}

/* Package Features */
.package-features {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1.5rem;
    padding: 1.2rem 0;
    border-top: 1px solid #e5e7eb;
    border-bottom: 1px solid #e5e7eb;
}

.feature-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.6rem;
    text-align: center;
    flex: 1;
}

.feature-item i {
    color: #dc2626;
    font-size: 1.3rem;
}

.feature-item span {
    font-size: 0.8rem;
    color: #6b7280;
    font-weight: 600;
}

.package-footer {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    padding-top: 1rem;
}

.package-pricing {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.current-price {
    display: flex;
    align-items: baseline;
    gap: 0.8rem;
}

.price-amount {
    font-size: 1.5rem;
    font-weight: 700;
    color: #ff6b35;
}

.price-original {
    font-size: 1rem;
    color: #9ca3af;
    text-decoration: line-through;
}

.price-details {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.price-note {
    font-size: 0.8rem;
    color: #6b7280;
}

.discount-badge {
    background: #10b981;
    color: white;
    padding: 0.2rem 0.6rem;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    align-self: flex-start;
}

.view-details-btn {
    background: #ff6b35;
    color: white;
    text-decoration: none;
    padding: 0.8rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.view-details-btn:hover {
    background: #e55a2b;
    transform: translateY(-2px);
    color: white;
    box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
}
</style>
