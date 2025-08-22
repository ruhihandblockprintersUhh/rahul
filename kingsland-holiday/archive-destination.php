<?php
/**
 * Archive Template for Individual Destinations
 * This handles individual destination archive pages like /destinations/rajasthan/
 */

// Debug: Add HTML comment to identify template
echo '<!-- LOADING TEMPLATE: archive-destination.php -->';

// Debug: Log that this template is loading
if (WP_DEBUG) {
    error_log('KINGSLAND DEBUG: archive-destination.php template is loading for individual destination');
}

get_header();

// Get the current destination being viewed
$current_destination = get_queried_object();
?>

<div class="destination-archive">
    <!-- Hero Section -->
    <section class="destination-hero">
        <div class="hero-overlay"></div>
        <?php 
        $destination_image = get_term_meta($current_destination->term_id, 'destination_image', true);
        $hero_bg = $destination_image ?: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80';
        ?>
        <div class="hero-background" style="background-image: url('<?php echo esc_url($hero_bg); ?>');"></div>
        <div class="container">
            <div class="hero-content">
                <nav class="breadcrumb">
                    <a href="<?php echo home_url(); ?>"><?php _e('Home', 'kingsland-holiday'); ?></a>
                    <span>/</span>
                    <a href="<?php echo home_url('/destinations/'); ?>"><?php _e('Destinations', 'kingsland-holiday'); ?></a>
                    <span>/</span>
                    <span><?php echo esc_html($current_destination->name); ?></span>
                </nav>
                <h1 class="destination-title"><?php echo esc_html($current_destination->name); ?></h1>
                <?php 
                $destination_highlight = get_term_meta($current_destination->term_id, 'destination_highlight', true);
                $destination_description = get_term_meta($current_destination->term_id, 'destination_description', true);
                ?>
                <?php if ($destination_highlight) : ?>
                    <p class="destination-subtitle"><?php echo esc_html($destination_highlight); ?></p>
                <?php endif; ?>
                <?php if ($destination_description) : ?>
                    <p class="destination-description"><?php echo esc_html($destination_description); ?></p>
                <?php elseif ($current_destination->description) : ?>
                    <p class="destination-description"><?php echo esc_html($current_destination->description); ?></p>
                <?php endif; ?>
                <div class="destination-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $current_destination->count; ?></span>
                        <span class="stat-label"><?php _e('Tour Packages', 'kingsland-holiday'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">4.8</span>
                        <span class="stat-label"><?php _e('Rating', 'kingsland-holiday'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">1000+</span>
                        <span class="stat-label"><?php _e('Happy Travelers', 'kingsland-holiday'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Custom Content Section -->
    <?php 
    $destination_custom_content = get_term_meta($current_destination->term_id, 'destination_custom_content', true);
    
    // Debug information (remove this in production)
    if (WP_DEBUG) {
        echo '<!-- DEBUG: Destination ID: ' . $current_destination->term_id . ' -->';
        echo '<!-- DEBUG: Custom Content: ' . (empty($destination_custom_content) ? 'EMPTY' : 'FOUND (' . strlen($destination_custom_content) . ' chars)') . ' -->';
    }
    
    if (!empty($destination_custom_content)) : 
        // Count words in the content
        $word_count = str_word_count(strip_tags($destination_custom_content));
        $show_read_more = $word_count > 100;
        
        // Get first 100 words for preview
        $preview_content = '';
        $full_content = '';
        
        if ($show_read_more) {
            // Split content into words and get first 100
            $words = str_word_count(strip_tags($destination_custom_content), 1);
            $preview_words = array_slice($words, 0, 100);
            $preview_content = implode(' ', $preview_words) . '...';
            $full_content = $destination_custom_content;
        } else {
            $preview_content = $destination_custom_content;
            $full_content = $destination_custom_content;
        }
        
        // Debug information (remove this in production)
        if (WP_DEBUG) {
            echo '<!-- DEBUG: Word Count: ' . $word_count . ' -->';
            echo '<!-- DEBUG: Show Read More: ' . ($show_read_more ? 'YES' : 'NO') . ' -->';
        }
    ?>
    <section class="destination-custom-content">
        <div class="container">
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
                <div class="custom-content-actions">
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
    </section>
    <?php endif; ?>

    <!-- Tour Packages Section -->
    <section class="packages-section">
        <div class="container">
            <div class="section-header">
                <h2><?php printf(__('Tour Packages in %s', 'kingsland-holiday'), esc_html($current_destination->name)); ?></h2>
                <p><?php printf(__('Discover the best travel experiences we offer in %s', 'kingsland-holiday'), esc_html($current_destination->name)); ?></p>
            </div>

            <?php
            // Get packages for this destination
            $packages_query = new WP_Query(array(
                'post_type' => 'tour_package',
                'posts_per_page' => 12,
                'post_status' => 'publish',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'destination',
                        'field'    => 'term_id',
                        'terms'    => $current_destination->term_id,
                    ),
                ),
                'meta_query' => array(
                    'price_clause' => array(
                        'key' => 'price',
                        'compare' => 'EXISTS'
                    )
                ),
                'orderby' => array(
                    'price_clause' => 'ASC',
                    'date' => 'DESC'
                )
            ));

            if ($packages_query->have_posts()): ?>
                <!-- Packages Results Header -->
                <div class="packages-results-header">
                    <p class="results-count">
                        <?php printf(__('Found %d packages in %s', 'kingsland-holiday'), 
                            $packages_query->found_posts, 
                            esc_html($current_destination->name)
                        ); ?>
                    </p>
                </div>
                
                <div class="packages-grid">
                    <?php while ($packages_query->have_posts()): $packages_query->the_post(); ?>
                        <?php get_template_part('template-parts/cards/home-package-card'); ?>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>

                <!-- Pagination -->
                <?php if ($packages_query->max_num_pages > 1): ?>
                    <div class="pagination-wrapper">
                        <?php
                        echo paginate_links(array(
                            'total' => $packages_query->max_num_pages,
                            'current' => max(1, get_query_var('paged')),
                            'format' => '?paged=%#%',
                            'show_all' => false,
                            'end_size' => 1,
                            'mid_size' => 2,
                            'prev_next' => true,
                            'prev_text' => __('← Previous', 'kingsland-holiday'),
                            'next_text' => __('Next →', 'kingsland-holiday'),
                            'type' => 'plain'
                        ));
                        ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="no-packages">
                    <h3><?php _e('No packages found', 'kingsland-holiday'); ?></h3>
                    <p><?php printf(__('We currently don\'t have any tour packages for %s. Please check back later or contact us for custom packages.', 'kingsland-holiday'), esc_html($current_destination->name)); ?></p>
                    <a href="<?php echo home_url('/contact/'); ?>" class="btn btn-primary">
                        <?php _e('Contact Us', 'kingsland-holiday'); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Related Destinations Section -->
    <section class="related-destinations">
        <div class="container">
            <div class="section-header">
                <h2><?php _e('Other Popular Destinations', 'kingsland-holiday'); ?></h2>
                <p><?php _e('Explore more amazing destinations for your next adventure', 'kingsland-holiday'); ?></p>
            </div>

            <?php
            // Get other destinations (excluding current one)
            $related_destinations = get_terms(array(
                'taxonomy' => 'destination',
                'hide_empty' => true,
                'number' => 6,
                'exclude' => array($current_destination->term_id),
                'orderby' => 'count',
                'order' => 'DESC'
            ));

            if (!empty($related_destinations) && !is_wp_error($related_destinations)): ?>
                <div class="destinations-grid">
                    <?php foreach ($related_destinations as $destination):
                        $destination_image = get_term_meta($destination->term_id, 'destination_image', true);
                        $destination_highlight = get_term_meta($destination->term_id, 'destination_highlight', true);
                        ?>
                        <div class="destination-card">
                            <div class="destination-image">
                                <img src="<?php echo esc_url($destination_image ?: 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'); ?>" 
                                     alt="<?php echo esc_attr($destination->name); ?>">
                                <div class="destination-overlay">
                                    <span class="package-count"><?php echo $destination->count; ?> <?php _e('Packages', 'kingsland-holiday'); ?></span>
                                </div>
                            </div>
                            <div class="destination-info">
                                <h3><?php echo esc_html($destination->name); ?></h3>
                                <?php if ($destination_highlight): ?>
                                    <p class="destination-highlight"><?php echo esc_html($destination_highlight); ?></p>
                                <?php endif; ?>
                                <a href="<?php echo get_term_link($destination); ?>" class="btn btn-outline">
                                    <?php _e('Explore Packages', 'kingsland-holiday'); ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<style>
/* Destination Archive Styles */
.destination-archive {
    min-height: 100vh;
}

.destination-hero {
    position: relative;
    min-height: 70vh;
    display: flex;
    align-items: center;
    color: white;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    z-index: 1;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.4) 100%);
    z-index: 2;
}

.hero-content {
    position: relative;
    z-index: 3;
    text-align: center;
}

.breadcrumb {
    margin-bottom: 2rem;
    font-size: 0.9rem;
}

.breadcrumb a {
    color: #fff;
    text-decoration: none;
    opacity: 0.8;
    transition: opacity 0.3s ease;
}

.breadcrumb a:hover {
    opacity: 1;
}

.breadcrumb span {
    margin: 0 0.5rem;
    opacity: 0.6;
}

.destination-title {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.destination-subtitle {
    font-size: 1.3rem;
    margin-bottom: 1rem;
    opacity: 0.9;
}

.destination-description {
    font-size: 1.1rem;
    margin-bottom: 3rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    opacity: 0.9;
    line-height: 1.6;
}

.destination-stats {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin-top: 3rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 2.5rem;
    font-weight: 700;
    color: #ff6b35;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

.stat-label {
    display: block;
    font-size: 0.9rem;
    opacity: 0.8;
    margin-top: 0.5rem;
}

/* Packages Section */
.packages-section {
    padding: 5rem 0;
    background: #f8f9fa;
}

.section-header {
    text-align: center;
    margin-bottom: 4rem;
}

.section-header h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 1rem;
}

.section-header p {
    font-size: 1.1rem;
    color: #6c757d;
    max-width: 600px;
    margin: 0 auto;
}

.packages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
    justify-items: center;
}

/* New Package Card Design */
.package-card-new {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    max-width: 600px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
}

.package-card-new:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.package-image-container {
    position: relative;
    height: 200px;
    overflow: hidden;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    flex-shrink: 0;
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

.package-content-new {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.package-title-new {
    font-size: 20px;
    font-weight: 600;
    margin: 0 0 8px 0;
    line-height: 1.3;
    color: #4A90E2;
}

.package-title-new a {
    color: #4A90E2;
    text-decoration: none;
    transition: color 0.3s ease;
}

.package-title-new a:hover {
    color: #357ABD;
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
    background: #ff6b35;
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
    background: #e55a2b;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(255, 107, 53, 0.4);
    color: white;
}

/* Ensure package cards work well in the grid */
.packages-grid .package-card {
    width: 100%;
    max-width: 320px;
}

/* Responsive adjustments for new design */
@media (max-width: 768px) {
    .package-card-new {
        max-width: 100%;
    }
    
    .package-content-new {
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
    }
}

.btn {
    padding: 0.8rem 1.5rem;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    display: inline-block;
}

.btn-primary {
    background: #ff6b35;
    color: white;
}

.btn-primary:hover {
    background: #e55a2b;
    transform: translateY(-2px);
}

.btn-outline {
    border: 2px solid #ff6b35;
    color: #ff6b35;
    background: transparent;
}

.btn-outline:hover {
    background: #ff6b35;
    color: white;
}

/* Related Destinations */
.related-destinations {
    padding: 5rem 0;
    background: white;
}

.destinations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.destination-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.destination-card:hover {
    transform: translateY(-5px);
}

.destination-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.destination-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.destination-info {
    padding: 1.5rem;
    text-align: center;
}

.destination-info h3 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #2c3e50;
}

.destination-highlight {
    color: #6c757d;
    margin-bottom: 1rem;
}

.no-packages {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.no-packages h3 {
    font-size: 1.5rem;
    color: #2c3e50;
    margin-bottom: 1rem;
}

.no-packages p {
    color: #6c757d;
    margin-bottom: 2rem;
    line-height: 1.6;
}

/* Custom Content Section */
.destination-custom-content {
    margin-top: 3rem;
    padding: 3rem 0;
    background: #f8f9fa;
}

.destination-custom-content .container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 2rem;
}

.custom-content-wrapper {
    background: #d6d6d6 !important;
    background-color: #d6d6d6 !important;
    border-radius: 20px;
    padding: 3rem;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    position: relative;
    z-index: 1;
    border: 2px solid rgba(255,255,255,0.3);
    max-width: 900px;
    margin: 0 auto;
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

.custom-content-text {
    line-height: 1.8;
    color: #2c3e50;
    margin-bottom: 1.5rem;
    padding: 1.5rem;
    background: rgba(255,255,255,0.1);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.2);
    position: relative;
    z-index: 2;
}

.content-preview,
.content-full {
    line-height: 1.8;
    color: #2c3e50;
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
    margin-bottom: 1rem;
}

.custom-content-text p {
    margin-bottom: 1rem;
}

.custom-content-text ul,
.custom-content-text ol {
    margin-bottom: 1rem;
    padding-left: 2rem;
}

.custom-content-text img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem 0;
}

.custom-content-actions {
    text-align: left;
}

.read-more-btn {
    background: #ff6b35;
    color: white;
    border: none;
    padding: 1rem 2rem;
    border-radius: 30px;
    cursor: pointer;
    font-size: 1.1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    box-shadow: 0 6px 20px rgba(255, 107, 53, 0.4);
    border: 2px solid transparent;
}

.read-more-btn:hover {
    background: #e55a2b;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255, 107, 53, 0.5);
    border-color: rgba(255,255,255,0.3);
}

.read-more-btn i {
    transition: transform 0.3s ease;
}

.read-more-btn:hover i {
    transform: translateY(2px);
}

/* Pagination */
.pagination-wrapper {
    text-align: center;
    margin-top: 3rem;
}

.pagination-wrapper .page-numbers {
    display: inline-block;
    padding: 0.8rem 1.2rem;
    margin: 0 0.3rem;
    background: white;
    color: #2c3e50;
    text-decoration: none;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.pagination-wrapper .page-numbers:hover,
.pagination-wrapper .page-numbers.current {
    background: #ff6b35;
    color: white;
    border-color: #ff6b35;
}

/* Responsive Design */
@media (max-width: 768px) {
    .destination-title {
        font-size: 2.5rem;
    }
    
    .destination-stats {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .packages-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 0 1rem;
    }
    
    .packages-grid .package-card {
        max-width: 100%;
    }
    
    .package-footer {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .btn {
        text-align: center;
    }
    
    .custom-content-wrapper {
        padding: 2rem;
        margin: 0 1rem;
        background: #d6d6d6 !important;
        background-color: #d6d6d6 !important;
        border-radius: 16px;
    }
    
    .custom-content-wrapper::before {
        background: #d6d6d6 !important;
    }
    
    .custom-content-text {
        max-height: 150px;
    }
    
    .read-more-btn {
        width: 100%;
        justify-content: center;
        padding: 1rem;
    }
}

/* Desktop-specific styles to ensure background color visibility */
@media (min-width: 769px) {
    .custom-content-wrapper {
        background: #d6d6d6 !important;
        background-color: #d6d6d6 !important;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15), inset 0 0 0 1px rgba(0,0,0,0.05);
        padding: 3rem;
        border-radius: 20px;
    }
    
    .custom-content-wrapper::before {
        background: #d6d6d6 !important;
        border-radius: 20px;
    }
    
    .custom-content-text {
        padding: 1.5rem;
        border-radius: 16px;
    }
}

/* Force background color on all browsers */
.custom-content-wrapper {
    -webkit-background-color: #d6d6d6 !important;
    -moz-background-color: #d6d6d6 !important;
    -ms-background-color: #d6d6d6 !important;
    -o-background-color: #d6d6d6 !important;
}

/* Fallback background for older browsers */
@supports not (display: grid) {
    .custom-content-wrapper {
        background: #d6d6d6 !important;
        background-color: #d6d6d6 !important;
    }
}

/* Additional styling for loaded state */
.custom-content-wrapper.custom-content-loaded {
    background: #d6d6d6 !important;
    background-color: #d6d6d6 !important;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1), inset 0 0 0 1px rgba(0,0,0,0.05);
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

// Ensure custom content background color is applied after page load
document.addEventListener('DOMContentLoaded', function() {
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
});
</script>

<?php get_footer(); ?>
