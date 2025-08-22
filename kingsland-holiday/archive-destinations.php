<?php
/**
 * All Destinations Archive Template
 * Handles /destinations/ URL to show all destinations
 */

// Debug: Log that this template is loading
if (WP_DEBUG) {
    error_log('KINGSLAND DEBUG: archive-destinations.php template is loading for all destinations');
}

get_header();
?>

<div class="destinations-archive">
    <!-- Hero Section -->
    <section class="destinations-archive-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="archive-hero-content">
                <h1 class="archive-title"><?php _e('All Destinations', 'kingsland-holiday'); ?></h1>
                <p class="archive-description"><?php _e('Explore our complete collection of amazing destinations across India', 'kingsland-holiday'); ?></p>
                
                <div class="archive-stats">
                    <?php
                    $destination_count = wp_count_terms('destination');
                    $package_count = wp_count_posts('tour_package');
                    ?>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $destination_count; ?></span>
                        <span class="stat-label"><?php _e('Destinations', 'kingsland-holiday'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $package_count->publish; ?></span>
                        <span class="stat-label"><?php _e('Tour Packages', 'kingsland-holiday'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">4.8</span>
                        <span class="stat-label"><?php _e('Average Rating', 'kingsland-holiday'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="destinations-filters">
        <div class="container">
            <div class="filter-tabs">
                <button class="filter-btn active" data-filter="all"><?php _e('All Destinations', 'kingsland-holiday'); ?></button>
                <button class="filter-btn" data-filter="popular"><?php _e('Popular', 'kingsland-holiday'); ?></button>
                <button class="filter-btn" data-filter="adventure"><?php _e('Adventure', 'kingsland-holiday'); ?></button>
                <button class="filter-btn" data-filter="heritage"><?php _e('Heritage', 'kingsland-holiday'); ?></button>
                <button class="filter-btn" data-filter="beaches"><?php _e('Beaches', 'kingsland-holiday'); ?></button>
                <button class="filter-btn" data-filter="mountains"><?php _e('Mountains', 'kingsland-holiday'); ?></button>
            </div>
        </div>
    </section>

    <!-- Destinations Grid -->
    <section class="destinations-archive-grid">
        <div class="container">
            <?php
            // Get all destinations
            $destinations = get_terms(array(
                'taxonomy' => 'destination',
                'hide_empty' => false,
                'orderby' => 'count',
                'order' => 'DESC'
            ));

            if (!is_wp_error($destinations) && !empty($destinations)) :
            ?>
                <div class="destinations-grid" id="destinations-grid">
                    <?php foreach ($destinations as $destination) :
                        $destination_image = get_term_meta($destination->term_id, 'destination_image', true);
                        $destination_highlight = get_term_meta($destination->term_id, 'destination_highlight', true);
                        $destination_description = get_term_meta($destination->term_id, 'destination_description', true);
                        $destination_link = get_term_link($destination);
                        $package_count = $destination->count;
                        
                        // Fallback image if none set
                        if (!$destination_image) {
                            $fallback_images = array(
                                'https://images.unsplash.com/photo-1587474260584-136574528ed5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'https://images.unsplash.com/photo-1564507592333-c60657eea523?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
                            );
                            $destination_image = $fallback_images[array_rand($fallback_images)];
                        }
                    ?>
                        <div class="destination-card" data-category="<?php echo esc_attr(strtolower($destination->name)); ?>">
                            <a href="<?php echo esc_url($destination_link); ?>" class="destination-card-link">
                                <div class="destination-image">
                                    <img src="<?php echo esc_url($destination_image); ?>" alt="<?php echo esc_attr($destination->name); ?>">
                                    <div class="destination-overlay">
                                        <div class="packages-badge">
                                            <?php echo $package_count; ?>+ <?php _e('Packages', 'kingsland-holiday'); ?>
                                        </div>
                                        <div class="destination-content">
                                            <h3 class="destination-name"><?php echo esc_html($destination->name); ?></h3>
                                            <?php if ($destination_highlight) : ?>
                                                <p class="destination-highlight"><?php echo esc_html($destination_highlight); ?></p>
                                            <?php endif; ?>
                                            <?php if ($destination_description) : ?>
                                                <p class="destination-description"><?php echo esc_html(wp_trim_words($destination_description, 15)); ?></p>
                                            <?php elseif ($destination->description) : ?>
                                                <p class="destination-description"><?php echo esc_html(wp_trim_words($destination->description, 15)); ?></p>
                                            <?php endif; ?>
                                            <span class="destination-link">
                                                <?php _e('Explore Packages', 'kingsland-holiday'); ?> <i class="fas fa-arrow-right"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else : ?>
                <div class="no-destinations">
                    <div class="no-destinations-content">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3><?php _e('No Destinations Available', 'kingsland-holiday'); ?></h3>
                        <p><?php _e('We are working on adding amazing destinations. Please check back soon!', 'kingsland-holiday'); ?></p>
                        <a href="<?php echo home_url(); ?>" class="btn btn-primary"><?php _e('Back to Home', 'kingsland-holiday'); ?></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Featured Packages Section -->
    <section class="featured-packages-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php _e('Featured Tour Packages', 'kingsland-holiday'); ?></h2>
                <p class="section-description"><?php _e('Handpicked packages from our most popular destinations', 'kingsland-holiday'); ?></p>
            </div>

            <?php
            // Get featured packages
            $featured_packages = new WP_Query(array(
                'post_type' => 'tour_package',
                'posts_per_page' => 6,
                'meta_query' => array(
                    array(
                        'key' => 'featured',
                        'value' => '1',
                        'compare' => '='
                    )
                )
            ));

            if (!$featured_packages->have_posts()) {
                // Fallback to latest packages
                $featured_packages = new WP_Query(array(
                    'post_type' => 'tour_package',
                    'posts_per_page' => 6,
                    'orderby' => 'date',
                    'order' => 'DESC'
                ));
            }

            if ($featured_packages->have_posts()) :
            ?>
                <div class="packages-grid">
                    <?php while ($featured_packages->have_posts()) : $featured_packages->the_post(); ?>
                        <?php get_template_part('template-parts/cards/package-card-new'); ?>
                    <?php endwhile; 
                    wp_reset_postdata(); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<style>
.destinations-archive {
    padding: 0;
}

.destinations-archive-hero {
    background: linear-gradient(135deg, rgba(44, 95, 45, 0.9), rgba(76, 175, 80, 0.9)), 
                url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover;
    color: white;
    padding: 100px 0;
    text-align: center;
    position: relative;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.3);
}

.archive-hero-content {
    position: relative;
    z-index: 2;
}

.archive-title {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.archive-description {
    font-size: 1.3rem;
    margin-bottom: 2rem;
    opacity: 0.95;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.archive-stats {
    display: flex;
    justify-content: center;
    gap: 4rem;
    margin-top: 3rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.stat-label {
    font-size: 1.1rem;
    opacity: 0.9;
}

.destinations-filters {
    background: white;
    padding: 30px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-tabs {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 12px 24px;
    border: 2px solid #ddd;
    background: white;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #666;
}

.filter-btn:hover,
.filter-btn.active {
    background: #2C5F2D;
    color: white;
    border-color: #2C5F2D;
}

.destinations-archive-grid {
    padding: 80px 0;
    background: #f8f9fa;
}

.destinations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    margin-bottom: 3rem;
}

.destination-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: all 0.4s ease;
    height: 350px;
}

.destination-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.destination-card-link {
    text-decoration: none;
    color: inherit;
    display: block;
    height: 100%;
}

.destination-image {
    position: relative;
    height: 100%;
    overflow: hidden;
}

.destination-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.destination-card:hover .destination-image img {
    transform: scale(1.05);
}

.destination-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.7) 100%);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 25px;
    transition: background 0.3s ease;
}

.destination-card:hover .destination-overlay {
    background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.8) 100%);
}

.packages-badge {
    background: rgba(255,255,255,0.95);
    color: #2C5F2D;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 700;
    font-size: 0.9rem;
    align-self: flex-start;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.destination-content {
    color: white;
    text-align: left;
}

.destination-name {
    font-size: 1.6rem;
    font-weight: 700;
    margin-bottom: 8px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.destination-highlight {
    font-size: 1rem;
    margin-bottom: 8px;
    opacity: 0.9;
    font-weight: 500;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

.destination-description {
    font-size: 0.9rem;
    line-height: 1.4;
    margin-bottom: 15px;
    opacity: 0.85;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

.destination-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.2);
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
    border: 1px solid rgba(255,255,255,0.3);
    transition: all 0.3s ease;
}

.destination-card:hover .destination-link {
    background: rgba(255,255,255,0.9);
    color: #2C5F2D;
    transform: translateX(5px);
}

.featured-packages-section {
    padding: 80px 0;
    background: white;
}

.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-title {
    font-size: 2.5rem;
    color: #333;
    margin-bottom: 1rem;
}

.section-description {
    font-size: 1.2rem;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
}

.packages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
}

.no-destinations {
    text-align: center;
    padding: 5rem 0;
}

.no-destinations-content i {
    font-size: 4rem;
    color: #ccc;
    margin-bottom: 1rem;
}

.btn {
    display: inline-block;
    padding: 12px 24px;
    background: #2C5F2D;
    color: white;
    text-decoration: none;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn:hover {
    background: #4CAF50;
    transform: translateY(-2px);
    color: white;
    text-decoration: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .archive-title {
        font-size: 2.5rem;
    }
    
    .archive-stats {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .destinations-grid,
    .packages-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-tabs {
        justify-content: flex-start;
        overflow-x: auto;
        padding-bottom: 10px;
    }
    
    .destination-card {
        height: 300px;
    }
    
    /* Ensure package cards fit properly on mobile */
    .packages-grid .package-card {
        max-width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const destinationCards = document.querySelectorAll('.destination-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            destinationCards.forEach(card => {
                if (filter === 'all') {
                    card.style.display = 'block';
                } else {
                    const cardCategory = card.getAttribute('data-category');
                    const cardName = card.querySelector('.destination-name').textContent.toLowerCase();
                    const cardDescription = card.querySelector('.destination-description')?.textContent.toLowerCase() || '';
                    
                    let shouldShow = false;
                    
                    switch(filter) {
                        case 'popular':
                            shouldShow = cardName.includes('rajasthan') || cardName.includes('kashmir') || cardName.includes('goa');
                            break;
                        case 'adventure':
                            shouldShow = cardName.includes('himachal') || cardName.includes('kashmir') || cardDescription.includes('adventure');
                            break;
                        case 'heritage':
                            shouldShow = cardName.includes('rajasthan') || cardName.includes('golden triangle') || cardDescription.includes('heritage');
                            break;
                        case 'beaches':
                            shouldShow = cardName.includes('goa') || cardName.includes('kerala') || cardDescription.includes('beach');
                            break;
                        case 'mountains':
                            shouldShow = cardName.includes('himachal') || cardName.includes('kashmir') || cardDescription.includes('mountain');
                            break;
                    }
                    
                    card.style.display = shouldShow ? 'block' : 'none';
                }
            });
        });
    });
});
</script>

<?php get_footer(); ?>
